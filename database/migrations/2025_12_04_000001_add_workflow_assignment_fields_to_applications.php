<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * New workflow:
     * 1. Document Processor creates application and assigns to Accessories Manager
     * 2. Accessories Manager can assign to Section Manager OR send to Billing Manager
     */
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Accessories Manager assigned to this application
            $table->foreignId('assigned_accessories_manager_id')->nullable()->after('assigned_to')
                ->constrained('users')->nullOnDelete();
            
            // Section Manager assigned to this application
            $table->foreignId('assigned_section_manager_id')->nullable()->after('assigned_accessories_manager_id')
                ->constrained('users')->nullOnDelete();
            
            // Billing Manager assigned to this application
            $table->foreignId('assigned_billing_manager_id')->nullable()->after('assigned_section_manager_id')
                ->constrained('users')->nullOnDelete();
            
            // Payment status for billing workflow
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending')
                ->after('status');
            
            // Payment amount
            $table->decimal('payment_amount', 10, 2)->nullable()->after('payment_status');
            
            // Payment date
            $table->timestamp('paid_at')->nullable()->after('payment_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['assigned_accessories_manager_id']);
            $table->dropForeign(['assigned_section_manager_id']);
            $table->dropForeign(['assigned_billing_manager_id']);
            $table->dropColumn([
                'assigned_accessories_manager_id',
                'assigned_section_manager_id',
                'assigned_billing_manager_id',
                'payment_status',
                'payment_amount',
                'paid_at',
            ]);
        });
    }
};
