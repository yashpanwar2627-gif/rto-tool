<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'super_admin',
                'partner',
                'admin',
                'document_processor',
                'billing_manager',
                'accessories_manager',
                'customer'
            ])->default('customer')->after('email');
            
            $table->enum('status', [
                'active',
                'inactive',
                'suspended',
                'pending'
            ])->default('pending')->after('role');
            
            $table->foreignId('partner_id')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();
            
            $table->string('phone', 20)->nullable()->after('partner_id');
            $table->text('address')->nullable()->after('phone');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['partner_id']);
            $table->dropColumn([
                'role',
                'status',
                'partner_id',
                'phone',
                'address',
                'last_login_at',
                'last_login_ip'
            ]);
        });
    }
};
