<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing applications to set assigned_to = customer_id where assigned_to is null
        DB::statement('UPDATE applications SET assigned_to = customer_id WHERE assigned_to IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed
    }
};
