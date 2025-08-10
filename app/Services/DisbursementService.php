<?php

namespace App\Services;

use App\Repositories\DisbursementRepository;
use App\Models\Disbursement;
use App\Models\DisbursementSchedule;
use App\Models\ApplicationAwardAllocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DisbursementService
{
    protected $disbursementRepository;

    public function __construct(DisbursementRepository $disbursementRepository)
    {
        $this->disbursementRepository = $disbursementRepository;
    }

    public function createSchedule($awardId, array $data)
    {
        return DB::transaction(function () use ($awardId, $data) {
            $award = \App\Models\ApplicationAward::with('allocations')->find($awardId);
            if (!$award) {
                throw new \Exception('Award not found.');
            }

            // Validate schedule amounts against allocations
            foreach ($data['schedules'] as $scheduleData) {
                $allocation = $award->allocations()
                    ->where('cost_category_id', $scheduleData['cost_category_id'])
                    ->first();

                if (!$allocation) {
                    throw new \Exception('No allocation found for this cost category.');
                }

                // Check if scheduled amount exceeds allocated amount
                $scheduledAmount = DisbursementSchedule::where('application_award_id', $awardId)
                    ->where('cost_category_id', $scheduleData['cost_category_id'])
                    ->sum('amount');

                if (($scheduledAmount + $scheduleData['amount']) > $allocation->amount) {
                    throw new \Exception('Scheduled amount would exceed allocated amount for this category.');
                }

                // Create schedule
                DisbursementSchedule::create([
                    'application_award_id' => $awardId,
                    'cost_category_id' => $scheduleData['cost_category_id'],
                    'amount' => $scheduleData['amount'],
                    'scheduled_date' => $scheduleData['scheduled_date'],
                    'notes' => $scheduleData['notes'] ?? null,
                ]);
            }

            return $award->load('schedules.category');
        });
    }

    public function markAsPaid($disbursementId, array $data)
    {
        return DB::transaction(function () use ($disbursementId, $data) {
            $disbursement = Disbursement::find($disbursementId);
            if (!$disbursement) {
                throw new \Exception('Disbursement not found.');
            }

            // Check idempotency
            if (isset($data['idempotency_key'])) {
                $existingPayment = Disbursement::where('idempotency_key', $data['idempotency_key'])
                    ->where('id', '!=', $disbursementId)
                    ->first();

                if ($existingPayment) {
                    throw new \Exception('Payment with this idempotency key already exists.');
                }
            }

            // Validate payment amount
            $schedule = $disbursement->schedule;
            $paidAmount = Disbursement::where('disbursement_schedule_id', $schedule->id)
                ->where('status', 'paid')
                ->sum('amount');

            if (($paidAmount + $data['amount']) > $schedule->amount) {
                throw new \Exception('Payment amount would exceed scheduled amount.');
            }

            // Update disbursement
            $disbursement->update([
                'amount' => $data['amount'],
                'payment_date' => now(),
                'status' => 'paid',
                'idempotency_key' => $data['idempotency_key'] ?? null,
                'payment_method' => $data['payment_method'] ?? 'bank_transfer',
                'transaction_reference' => $data['transaction_reference'] ?? null,
            ]);

            // Create finance log
            \App\Models\FinanceLog::create([
                'disbursement_id' => $disbursement->id,
                'action' => 'payment_made',
                'amount' => $data['amount'],
                'user_id' => Auth::id(),
                'notes' => 'Payment marked as paid',
            ]);

            return $disbursement;
        });
    }

    public function getAwardDisbursements($awardId)
    {
        return $this->disbursementRepository->getAwardDisbursements($awardId);
    }

    public function getDisbursement($id)
    {
        return $this->disbursementRepository->find($id);
    }

    public function getAdminDisbursements($filters = [])
    {
        return $this->disbursementRepository->getAdminDisbursements($filters);
    }

    public function createDisbursement($scheduleId, array $data)
    {
        return DB::transaction(function () use ($scheduleId, $data) {
            $schedule = DisbursementSchedule::find($scheduleId);
            if (!$schedule) {
                throw new \Exception('Disbursement schedule not found.');
            }

            // Check if disbursement already exists
            $existingDisbursement = Disbursement::where('disbursement_schedule_id', $scheduleId)->first();
            if ($existingDisbursement) {
                throw new \Exception('Disbursement already exists for this schedule.');
            }

            return Disbursement::create([
                'disbursement_schedule_id' => $scheduleId,
                'amount' => $data['amount'],
                'status' => 'pending',
                'created_by' => Auth::id(),
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function updateDisbursement($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $disbursement = Disbursement::find($id);
            if (!$disbursement) {
                throw new \Exception('Disbursement not found.');
            }

            // Only allow updates to certain fields
            $allowedFields = ['notes', 'status'];
            $updateData = array_intersect_key($data, array_flip($allowedFields));

            return $this->disbursementRepository->update($id, $updateData);
        });
    }
} 