<?php

namespace App\Repositories;

use App\Models\Document;
use App\Models\Application;

class DocumentRepository extends BaseRepository
{
    public function __construct(Document $model)
    {
        parent::__construct($model);
    }

    /**
     * Get documents for an application
     */
    public function getApplicationDocuments($applicationId, $filters = [])
    {
        $query = $this->model->where('application_id', $applicationId);

        // Apply filters
        if (isset($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        if (isset($filters['date_from'])) {
            $query->where('uploaded_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('uploaded_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get documents by type
     */
    public function getDocumentsByType($documentType, $filters = [])
    {
        $query = $this->model->where('document_type', $documentType);

        // Apply filters
        if (isset($filters['application_id'])) {
            $query->where('application_id', $filters['application_id']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get documents uploaded by a user
     */
    public function getUserDocuments($userId, $filters = [])
    {
        $query = $this->model->where('uploaded_by', $userId);

        // Apply filters
        if (isset($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        if (isset($filters['application_id'])) {
            $query->where('application_id', $filters['application_id']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get document statistics
     */
    public function getDocumentStatistics()
    {
        return [
            'total_documents' => $this->model->count(),
            'documents_by_type' => $this->model->selectRaw('document_type, COUNT(*) as count')
                ->groupBy('document_type')
                ->pluck('count', 'document_type')
                ->toArray(),
            'documents_by_month' => $this->model->selectRaw('DATE_FORMAT(uploaded_at, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->limit(12)
                ->pluck('count', 'month')
                ->toArray(),
        ];
    }

    /**
     * Search documents
     */
    public function searchDocuments($searchTerm, $filters = [])
    {
        $query = $this->model->where(function ($q) use ($searchTerm) {
            $q->where('original_name', 'like', '%' . $searchTerm . '%')
              ->orWhere('description', 'like', '%' . $searchTerm . '%');
        });

        // Apply filters
        if (isset($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        if (isset($filters['application_id'])) {
            $query->where('application_id', $filters['application_id']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }
} 