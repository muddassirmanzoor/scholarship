<?php

namespace App\Http\Controllers;

use App\Models\Disbursement;
use App\Models\Receipt;
use App\Models\FinanceLog;
use App\Http\Resources\ReceiptResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReceiptController extends Controller
{
    /**
     * Upload receipt for a disbursement
     */
    public function store(Request $request, Disbursement $disbursement): JsonResponse
    {
        // Check if user can upload receipt for this disbursement
        if (Auth::user()->role !== 'admin' && $disbursement->schedule->award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'receipt' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
            'notes' => 'sometimes|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if receipt already exists
        if ($disbursement->receipts()->exists()) {
            return response()->json([
                'message' => 'Receipt already exists for this disbursement'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $file = $request->file('receipt');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('receipts/' . $disbursement->id, $filename, 'public');

            $receipt = Receipt::create([
                'disbursement_id' => $disbursement->id,
                'filename' => $filename,
                'file_path' => $filePath,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'verification_status' => 'pending',
            ]);

            // Log receipt upload
            FinanceLog::create([
                'entity_type' => 'receipt',
                'entity_id' => $receipt->id,
                'action' => 'receipt_uploaded',
                'amount' => $disbursement->paid_amount,
                'metadata' => [
                    'disbursement_id' => $disbursement->id,
                    'filename' => $filename,
                    'file_size' => $file->getSize(),
                ],
                'user_id' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Receipt uploaded successfully',
                'data' => new ReceiptResource($receipt)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error uploading receipt: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error uploading receipt'
            ], 500);
        }
    }

    /**
     * Display receipts for a disbursement
     */
    public function index(Disbursement $disbursement): JsonResponse
    {
        // Check if user can view receipts for this disbursement
        if (Auth::user()->role !== 'admin' && $disbursement->schedule->award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $receipts = $disbursement->receipts;

        return response()->json([
            'data' => ReceiptResource::collection($receipts)
        ]);
    }

    /**
     * Display the specified receipt
     */
    public function show(Receipt $receipt): JsonResponse
    {
        // Check if user can view this receipt
        if (Auth::user()->role !== 'admin' && $receipt->disbursement->schedule->award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'data' => new ReceiptResource($receipt)
        ]);
    }

    /**
     * Verify or reject a receipt (admin only)
     */
    public function verify(Request $request, Receipt $receipt): JsonResponse
    {
        // Only admins can verify receipts
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'verification_status' => 'required|in:verified,rejected',
            'rejection_reason' => 'required_if:verification_status,rejected|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $receipt->update([
                'verification_status' => $request->verification_status,
                'rejection_reason' => $request->rejection_reason,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            // Log verification action
            FinanceLog::create([
                'entity_type' => 'receipt',
                'entity_id' => $receipt->id,
                'action' => 'receipt_' . $request->verification_status,
                'amount' => $receipt->disbursement->paid_amount,
                'metadata' => [
                    'disbursement_id' => $receipt->disbursement_id,
                    'verification_status' => $request->verification_status,
                    'rejection_reason' => $request->rejection_reason,
                ],
                'user_id' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Receipt ' . $request->verification_status . ' successfully',
                'data' => new ReceiptResource($receipt)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error verifying receipt: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error verifying receipt'
            ], 500);
        }
    }

    /**
     * Download a receipt
     */
    public function download(Receipt $receipt): JsonResponse
    {
        // Check if user can download this receipt
        if (Auth::user()->role !== 'admin' && $receipt->disbursement->schedule->award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        if (!Storage::disk('public')->exists($receipt->file_path)) {
            return response()->json([
                'message' => 'File not found'
            ], 404);
        }

        return response()->json([
            'download_url' => $receipt->file_url
        ]);
    }

    /**
     * Delete a receipt
     */
    public function destroy(Receipt $receipt): JsonResponse
    {
        // Check if user can delete this receipt
        if (Auth::user()->role !== 'admin' && $receipt->disbursement->schedule->award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            DB::beginTransaction();

            // Delete file from storage
            if (Storage::disk('public')->exists($receipt->file_path)) {
                Storage::disk('public')->delete($receipt->file_path);
            }

            // Log deletion
            FinanceLog::create([
                'entity_type' => 'receipt',
                'entity_id' => $receipt->id,
                'action' => 'receipt_deleted',
                'amount' => $receipt->disbursement->paid_amount,
                'metadata' => [
                    'disbursement_id' => $receipt->disbursement_id,
                    'filename' => $receipt->filename,
                ],
                'user_id' => Auth::id(),
            ]);

            $receipt->delete();

            DB::commit();

            return response()->json([
                'message' => 'Receipt deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting receipt: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error deleting receipt'
            ], 500);
        }
    }
} 