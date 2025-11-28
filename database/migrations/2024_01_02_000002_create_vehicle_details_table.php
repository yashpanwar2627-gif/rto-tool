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
        Schema::create('vehicle_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('applications')->onDelete('cascade');
            
            // Basic Information
            $table->string('vehicle_rc', 20)->nullable();
            $table->string('insurance_policy', 50)->nullable();
            $table->date('insurance_expiry')->nullable();
            $table->string('pucc_number', 30)->nullable();
            $table->date('pucc_expiry')->nullable();
            $table->string('aadhar_number', 12)->nullable();
            
            // Ownership Details
            $table->string('owner_name', 100)->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('co_owner_name', 100)->nullable();
            $table->string('mobile_number', 10)->nullable();
            $table->string('location', 255)->nullable();
            
            // Vehicle Details
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('vehicle_number', 20)->nullable();
            $table->string('chassis_number', 17)->nullable();
            $table->string('engine_number', 20)->nullable();
            $table->string('registration_form_number', 30)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_details');
    }
};
