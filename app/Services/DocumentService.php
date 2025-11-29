<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    // File size limits in bytes
    const MAX_IMAGE_SIZE = 5 * 1024 * 1024; // 5MB
    const MAX_PDF_SIZE = 10 * 1024 * 1024;  // 10MB
    const MAX_VIDEO_SIZE = 50 * 1024 * 1024; // 50MB

    // Allowed file types
    const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/jpg'];
    const ALLOWED_PDF_TYPES = ['application/pdf'];
    const ALLOWED_VIDEO_TYPES = ['video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/avi'];

    /**
     * Upload a document for an application.
     *
     * @param Application $application
     * @param UploadedFile $file
     * @param string $category
     * @param string|null $label
     * @return ApplicationDocument
     * @throws \Exception
     */
    public function uploadDocument(
        Application $application,
        UploadedFile $file,
        string $category,
        ?string $label = null
    ): ApplicationDocument {
        // Validate the file
        $validation = $this->validateFile($file, $category);
        if (!$validation['valid']) {
            throw new \Exception($validation['error']);
        }

        // Generate unique filename
        $storedFilename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filePath = "applications/{$application->id}/documents";

        // Store the file
        $path = $file->storeAs($filePath, $storedFilename, 'local');

        // Create document record
        return ApplicationDocument::create([
            'application_id' => $application->id,
            'category' => $category,
            'label' => $label,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $storedFilename,
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => ApplicationDocument::STATUS_PENDING,
            'version' => 1,
        ]);
    }

    /**
     * Validate a file for upload.
     *
     * @param UploadedFile $file
     * @param string $category
     * @return array{valid: bool, error: string|null}
     */
    public function validateFile(UploadedFile $file, string $category): array
    {
        $mimeType = $file->getMimeType();
        $size = $file->getSize();

        // Check if it's an image
        if (in_array($mimeType, self::ALLOWED_IMAGE_TYPES)) {
            if ($size > self::MAX_IMAGE_SIZE) {
                return [
                    'valid' => false,
                    'error' => 'Image file size must not exceed 5MB.',
                ];
            }
            return ['valid' => true, 'error' => null];
        }

        // Check if it's a PDF
        if (in_array($mimeType, self::ALLOWED_PDF_TYPES)) {
            if ($size > self::MAX_PDF_SIZE) {
                return [
                    'valid' => false,
                    'error' => 'PDF file size must not exceed 10MB.',
                ];
            }
            return ['valid' => true, 'error' => null];
        }

        // Check if it's a video
        if (in_array($mimeType, self::ALLOWED_VIDEO_TYPES)) {
            if ($size > self::MAX_VIDEO_SIZE) {
                return [
                    'valid' => false,
                    'error' => 'Video file size must not exceed 50MB.',
                ];
            }
            return ['valid' => true, 'error' => null];
        }

        return [
            'valid' => false,
            'error' => 'Invalid file type. Only JPG, PNG, and PDF files are allowed.',
        ];
    }

    /**
     * Delete a document.
     *
     * @param ApplicationDocument $document
     * @return bool
     */
    public function deleteDocument(ApplicationDocument $document): bool
    {
        // Cannot delete verified documents
        if ($document->isVerified()) {
            return false;
        }

        // Delete the file from storage
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        // Delete the record
        $document->delete();

        return true;
    }

    /**
     * Get documents grouped by category.
     *
     * @param Application $application
     * @return Collection
     */
    public function getDocumentsByCategory(Application $application): Collection
    {
        return $application->documents()
            ->whereNull('parent_document_id') // Only get latest versions
            ->get()
            ->groupBy('category');
    }

    /**
     * Get document version history.
     *
     * @param ApplicationDocument $document
     * @return Collection
     */
    public function getDocumentHistory(ApplicationDocument $document): Collection
    {
        // If this document has a parent, get the root document
        $rootDocument = $document;
        while ($rootDocument->parent_document_id) {
            $rootDocument = $rootDocument->parentDocument;
        }

        // Get all versions including the root
        $versions = collect([$rootDocument]);
        $versions = $versions->merge($rootDocument->previousVersions);

        return $versions->sortByDesc('version');
    }

    /**
     * Re-upload a document (create new version).
     *
     * @param ApplicationDocument $document
     * @param UploadedFile $file
     * @return ApplicationDocument
     * @throws \Exception
     */
    public function reuploadDocument(ApplicationDocument $document, UploadedFile $file): ApplicationDocument
    {
        // Validate the file
        $validation = $this->validateFile($file, $document->category);
        if (!$validation['valid']) {
            throw new \Exception($validation['error']);
        }

        // Generate unique filename
        $storedFilename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filePath = "applications/{$document->application_id}/documents";

        // Store the file
        $path = $file->storeAs($filePath, $storedFilename, 'local');

        // Create new document record with incremented version
        return ApplicationDocument::create([
            'application_id' => $document->application_id,
            'category' => $document->category,
            'label' => $document->label,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $storedFilename,
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => ApplicationDocument::STATUS_PENDING,
            'version' => $document->version + 1,
            'parent_document_id' => $document->id,
        ]);
    }

    /**
     * Validate that all required vehicle photos are present.
     *
     * @param Application $application
     * @return array{valid: bool, missing: array}
     */
    public function validateVehiclePhotos(Application $application): array
    {
        $requiredLabels = ApplicationDocument::getVehiclePhotoLabels();
        
        $existingLabels = $application->documents()
            ->where('category', ApplicationDocument::CATEGORY_VEHICLE_PHOTO)
            ->whereNull('parent_document_id')
            ->pluck('label')
            ->toArray();

        $missing = array_diff($requiredLabels, $existingLabels);

        return [
            'valid' => empty($missing),
            'missing' => array_values($missing),
        ];
    }

    /**
     * Get the count of documents requiring attention (rejected).
     *
     * @param Application $application
     * @return int
     */
    public function getDocumentsRequiringAttention(Application $application): int
    {
        return $application->documents()
            ->where('status', ApplicationDocument::STATUS_REJECTED)
            ->whereNull('parent_document_id')
            ->count();
    }
}
