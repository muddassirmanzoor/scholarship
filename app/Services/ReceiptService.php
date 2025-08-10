<?php

namespace App\Services;

use App\Models\Receipt;
use App\Models\Disbursement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReceiptService
{
    /**
     * Upload a receipt for a disbursement
     */
    public function uploadReceipt($disbursementId, $file, array $data)
    {
        return DB::transaction(function () use ($disbursementId, $file, $data) {
            $disbursement = Disbursement::findOrFail($disbursementId);
            
            // Check if user has access to this disbursement
            if (Auth::user()->role === 'student' && $disbursement->award->application->student_id !== Auth::id()) {
                throw new \Exception('Access denied to this disbursement.');
            }

            // Check if disbursement is paid
            if ($disbursement->status !== 'paid') {
                throw new \Exception('Receipt can only be uploaded for paid disbursements.');
            }

            // Check if receipt already exists
            if ($disbursement->receipt) {
                throw new \Exception('Receipt already exists for this disbursement.');
            }

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('receipts/disbursements/' . $disbursementId, $filename, 'private');

            // Create receipt record
            $receipt = Receipt::create([
                'disbursement_id' => $disbursementId,
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'amount' => $data['amount'] ?? $disbursement->amount_paid,
                'description' => $data['description'] ?? null,
                'uploaded_by' => Auth::id(),
                'uploaded_at' => now(),
                'status' => 'pending_verification',
            ]);

            return $receipt;
        });
    }

    /**
     * Verify a receipt (admin only)
     */
    public function verifyReceipt($receiptId, array $data)
    {
        return DB::transaction(function () use ($receiptId, $data) {
            $receipt = Receipt::findOrFail($receiptId);
            
            // Check if user is admin
            if (Auth::user()->role !== 'admin') {
                throw new \Exception('Only admins can verify receipts.');
            }

            // Update receipt status
            $receipt->update([
                'status' => $data['status'],
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'verification_notes' => $data['verification_notes'] ?? null,
            ]);

            // Update disbursement receipt status
            $receipt->disbursement->update([
                'receipt_status' => $data['status'],
            ]);

            return $receipt;
        });
    }

    /**
     * Delete a receipt
     */
    public function deleteReceipt($receiptId)
    {
        return DB::transaction(function () use ($receiptId) {
            $receipt = Receipt::findOrFail($receiptId);
            
            // Check access control
            if (Auth::user()->role === 'student' && $receipt->disbursement->award->application->student_id !== Auth::id()) {
                throw new \Exception('Access denied to this receipt.');
            }

            // Delete file from storage
            if (Storage::disk('private')->exists($receipt->file_path)) {
                Storage::disk('private')->delete($receipt->file_path);
            }

            // Update disbursement receipt status
            $receipt->disbursement->update([
                'receipt_status' => 'no_receipt',
            ]);

            // Delete receipt record
            return $receipt->delete();
        });
    }

    /**
     * Get receipts for a disbursement
     */
    public function getDisbursementReceipts($disbursementId)
    {
        $disbursement = Disbursement::findOrFail($disbursementId);
        
        // Check access control
        if (Auth::user()->role === 'student' && $disbursement->award->application->student_id !== Auth::id()) {
            throw new \Exception('Access denied to this disbursement.');
        }

        return $disbursement->receipts()->orderBy('uploaded_at', 'desc')->get();
    }

    /**
     * Download a receipt
     */
    public function downloadReceipt($receiptId)
    {
        $receipt = Receipt::findOrFail($receiptId);
        
        // Check access control
        if (Auth::user()->role === 'student' && $receipt->disbursement->award->application->student_id !== Auth::id()) {
            throw new \Exception('Access denied to this receipt.');
        }

        // Check if file exists
        if (!Storage::disk('private')->exists($receipt->file_path)) {
            throw new \Exception('Receipt file not found.');
        }

        return [
            'file_path' => $receipt->file_path,
            'filename' => $receipt->original_name,
            'mime_type' => $receipt->mime_type,
        ];
    }

    /**
     * Get pending receipts for admin verification
     */
    public function getPendingReceipts($filters = [])
    {
        $query = Receipt::where('status', 'pending_verification')
            ->with(['disbursement.award.application.student', 'disbursement.award.application.scholarship']);

        // Apply filters
        if (isset($filters['date_from'])) {
            $query->where('uploaded_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('uploaded_at', '<=', $filters['date_to']);
        }

        if (isset($filters['amount_min'])) {
            $query->where('amount', '>=', $filters['amount_min']);
        }

        if (isset($filters['amount_max'])) {
            $query->where('amount', '<=', $filters['amount_max']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }
} 