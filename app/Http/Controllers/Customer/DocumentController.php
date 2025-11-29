<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentUploadRequest;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Services\DocumentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        protected DocumentService $documentService
    ) {}

    /**
     * Store a newly uploaded document.
     */
    public function store(DocumentUploadRequest $request, Application $application): JsonResponse
    {
        $this->authorize('update', $application);

        if (!$application->canBeEdited()) {
            return response()->json([
                'success' => false,
                'message' => 'Documents cannot be uploaded to this application.',
            ], 422);
        }

        try {
            $document = $this->documentService->uploadDocument(
                $application,
                $request->file('file'),
                $request->input('category'),
                $request->input('label')
            );

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully.',
                'document' => [
                    'id' => $document->id,
                    'category' => $document->category,
                    'label' => $document->label,
                    'original_filename' => $document->original_filename,
                    'file_type' => $document->file_type,
                    'file_size' => $document->file_size,
                    'status' => $document->status,
                    'created_at' => $document->created_at->format('M j, Y g:i A'),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display/download the specified document.
     */
    public function show(ApplicationDocument $document): BinaryFileResponse
    {
        $this->authorize('view', $document->application);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document not found.');
        }

        return response()->file(
            Storage::disk('local')->path($document->file_path),
            [
                'Content-Type' => $document->file_type,
                'Content-Disposition' => 'inline; filename="' . $document->original_filename . '"',
            ]
        );
    }

    /**
     * Download the specified document.
     */
    public function download(ApplicationDocument $document): StreamedResponse
    {
        $this->authorize('view', $document->application);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document not found.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_filename
        );
    }

    /**
     * Remove the specified document.
     */
    public function destroy(ApplicationDocument $document): JsonResponse
    {
        $this->authorize('update', $document->application);

        if (!$document->canBeDeleted()) {
            return response()->json([
                'success' => false,
                'message' => 'Verified documents cannot be deleted.',
            ], 422);
        }

        $deleted = $this->documentService->deleteDocument($document);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete document.',
        ], 500);
    }

    /**
     * Get document version history.
     */
    public function history(ApplicationDocument $document): JsonResponse
    {
        $this->authorize('view', $document->application);

        $history = $this->documentService->getDocumentHistory($document);

        return response()->json([
            'success' => true,
            'history' => $history->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'version' => $doc->version,
                    'original_filename' => $doc->original_filename,
                    'file_type' => $doc->file_type,
                    'file_size' => $doc->file_size,
                    'status' => $doc->status,
                    'rejection_reason' => $doc->rejection_reason,
                    'created_at' => $doc->created_at->format('M j, Y g:i A'),
                ];
            }),
        ]);
    }

    /**
     * Re-upload a rejected document.
     */
    public function reupload(DocumentUploadRequest $request, ApplicationDocument $document): JsonResponse
    {
        $this->authorize('update', $document->application);

        if (!$document->isRejected()) {
            return response()->json([
                'success' => false,
                'message' => 'Only rejected documents can be re-uploaded.',
            ], 422);
        }

        try {
            $newDocument = $this->documentService->reuploadDocument(
                $document,
                $request->file('file')
            );

            return response()->json([
                'success' => true,
                'message' => 'Document re-uploaded successfully.',
                'document' => [
                    'id' => $newDocument->id,
                    'category' => $newDocument->category,
                    'label' => $newDocument->label,
                    'original_filename' => $newDocument->original_filename,
                    'file_type' => $newDocument->file_type,
                    'file_size' => $newDocument->file_size,
                    'status' => $newDocument->status,
                    'version' => $newDocument->version,
                    'created_at' => $newDocument->created_at->format('M j, Y g:i A'),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
