<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DocumentService
{
    /**
     * Upload a document for an application
     */
    public function uploadDocument($applicationId, $file, array $data)
    {
        return DB::transaction(function () use ($applicationId, $file, $data) {
            $application = Application::findOrFail($applicationId);
            
            // Check if user has access to this application
            if (Auth::user()->role === 'student' && $application->student_id !== Auth::id()) {
                throw new \Exception('Access denied to this application.');
            }

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('documents/applications/' . $applicationId, $filename, 'private');

            // Create document record
            $document = Document::create([
                'application_id' => $applicationId,
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'document_type' => $data['document_type'] ?? 'other',
                'description' => $data['description'] ?? null,
                'uploaded_by' => Auth::id(),
                'uploaded_at' => now(),
            ]);

            return $document;
        });
    }

    /**
     * Delete a document
     */
    public function deleteDocument($documentId)
    {
        return DB::transaction(function () use ($documentId) {
            $document = Document::findOrFail($documentId);
            
            // Check access control
            if (Auth::user()->role === 'student' && $document->application->student_id !== Auth::id()) {
                throw new \Exception('Access denied to this document.');
            }

            // Delete file from storage
            if (Storage::disk('private')->exists($document->file_path)) {
                Storage::disk('private')->delete($document->file_path);
            }

            // Delete document record
            return $document->delete();
        });
    }

    /**
     * Get documents for an application
     */
    public function getApplicationDocuments($applicationId)
    {
        $application = Application::findOrFail($applicationId);
        
        // Check access control
        if (Auth::user()->role === 'student' && $application->student_id !== Auth::id()) {
            throw new \Exception('Access denied to this application.');
        }

        return $application->documents()->orderBy('uploaded_at', 'desc')->get();
    }

    /**
     * Download a document
     */
    public function downloadDocument($documentId)
    {
        $document = Document::findOrFail($documentId);
        
        // Check access control
        if (Auth::user()->role === 'student' && $document->application->student_id !== Auth::id()) {
            throw new \Exception('Access denied to this document.');
        }

        // Check if file exists
        if (!Storage::disk('private')->exists($document->file_path)) {
            throw new \Exception('Document file not found.');
        }

        return [
            'file_path' => $document->file_path,
            'filename' => $document->original_name,
            'mime_type' => $document->mime_type,
        ];
    }

    /**
     * Update document metadata
     */
    public function updateDocument($documentId, array $data)
    {
        $document = Document::findOrFail($documentId);
        
        // Check access control
        if (Auth::user()->role === 'student' && $document->application->student_id !== Auth::id()) {
            throw new \Exception('Access denied to this document.');
        }

        $document->update($data);
        return $document;
    }
} 