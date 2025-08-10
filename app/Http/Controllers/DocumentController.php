<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Application;
use App\Http\Resources\DocumentResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    /**
     * Upload documents for an application
     */
    public function store(Request $request, Application $application): JsonResponse
    {
        // Check if user can upload documents for this application
        if (Auth::user()->role !== 'admin' && $application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'documents.*' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
            'document_types.*' => 'required|string|in:transcript,recommendation,essay,other',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $uploadedDocuments = [];

        foreach ($request->file('documents') as $index => $file) {
            $documentType = $request->input('document_types')[$index] ?? 'other';
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('documents/' . $application->id, $filename, 'public');

            $document = Document::create([
                'application_id' => $application->id,
                'filename' => $filename,
                'file_path' => $filePath,
                'document_type' => $documentType,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);

            $uploadedDocuments[] = new DocumentResource($document);
        }

        return response()->json([
            'message' => 'Documents uploaded successfully',
            'data' => $uploadedDocuments
        ], 201);
    }

    /**
     * Display documents for an application
     */
    public function index(Application $application): JsonResponse
    {
        // Check if user can view documents for this application
        if (Auth::user()->role !== 'admin' && $application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $documents = $application->documents;

        return response()->json([
            'data' => DocumentResource::collection($documents)
        ]);
    }

    /**
     * Display a specific document
     */
    public function show(Document $document): JsonResponse
    {
        // Check if user can view this document
        if (Auth::user()->role !== 'admin' && $document->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'data' => new DocumentResource($document)
        ]);
    }

    /**
     * Download a document
     */
    public function download(Document $document): JsonResponse
    {
        // Check if user can download this document
        if (Auth::user()->role !== 'admin' && $document->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        if (!Storage::disk('public')->exists($document->file_path)) {
            return response()->json([
                'message' => 'File not found'
            ], 404);
        }

        return response()->json([
            'download_url' => $document->file_url
        ]);
    }

    /**
     * Delete a document
     */
    public function destroy(Document $document): JsonResponse
    {
        // Check if user can delete this document
        if (Auth::user()->role !== 'admin' && $document->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'message' => 'Document deleted successfully'
        ]);
    }
} 