<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum to include 'uploaded' status
        DB::statement("ALTER TABLE application_documents MODIFY COLUMN status ENUM('pending', 'uploaded', 'verified', 'rejected') DEFAULT 'pending'");
        
        // Update existing pending documents for submitted applications to uploaded
        DB::statement("
            UPDATE application_documents ad
            INNER JOIN applications a ON ad.application_id = a.id
            SET ad.status = 'uploaded'
            WHERE ad.status = 'pending' 
            AND a.status IN ('submitted', 'under_review', 'verified', 'completed')
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Update uploaded back to pending
        DB::statement("UPDATE application_documents SET status = 'pending' WHERE status = 'uploaded'");
        
        // Revert enum
        DB::statement("ALTER TABLE application_documents MODIFY COLUMN status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending'");
    }
};
