<?php

namespace App\Console\Commands;

use App\Models\ApplicationDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RemoveDuplicateDocuments extends Command
{
    protected $signature = 'documents:remove-duplicates';
    protected $description = 'Remove duplicate documents from the database, keeping only the first uploaded one per category/label';

    public function handle()
    {
        $this->info('Finding and removing duplicate documents...');

        // Find duplicates - group by application_id, category, label and keep only the first one
        $duplicates = DB::table('application_documents')
            ->select('application_id', 'category', 'label', DB::raw('MIN(id) as keep_id'), DB::raw('COUNT(*) as count'))
            ->whereNull('parent_document_id')
            ->groupBy('application_id', 'category', 'label')
            ->having('count', '>', 1)
            ->get();

        $totalRemoved = 0;

        foreach ($duplicates as $duplicate) {
            // Get all documents except the one to keep
            $documentsToDelete = ApplicationDocument::where('application_id', $duplicate->application_id)
                ->where('category', $duplicate->category)
                ->where(function ($query) use ($duplicate) {
                    if ($duplicate->label) {
                        $query->where('label', $duplicate->label);
                    } else {
                        $query->whereNull('label');
                    }
                })
                ->whereNull('parent_document_id')
                ->where('id', '!=', $duplicate->keep_id)
                ->get();

            foreach ($documentsToDelete as $doc) {
                // Delete file from storage
                if (Storage::disk('local')->exists($doc->file_path)) {
                    Storage::disk('local')->delete($doc->file_path);
                }
                
                $this->line("Removing duplicate: App #{$doc->application_id}, Category: {$doc->category}, Label: {$doc->label}, File: {$doc->original_filename}");
                $doc->delete();
                $totalRemoved++;
            }
        }

        $this->info("Done! Removed {$totalRemoved} duplicate documents.");

        return Command::SUCCESS;
    }
}
