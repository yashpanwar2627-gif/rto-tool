<?php

namespace App\Http\Controllers\DistrictAdmin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Display/view the specified document.
     */
    public function show(ApplicationDocument $document): BinaryFileResponse
    {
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
        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document not found.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_filename
        );
    }
}
