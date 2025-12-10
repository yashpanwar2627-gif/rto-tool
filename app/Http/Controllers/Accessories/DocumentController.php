<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function show(ApplicationDocument $document): Response
    {
        $path = $document->file_path;
        
        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'Document not found');
        }

        $file = Storage::disk('local')->get($path);
        $mimeType = Storage::disk('local')->mimeType($path);

        return response($file, 200)->header('Content-Type', $mimeType);
    }

    public function download(ApplicationDocument $document): Response
    {
        $path = $document->file_path;
        
        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'Document not found');
        }

        return Storage::disk('local')->download($path, $document->original_filename);
    }
}
