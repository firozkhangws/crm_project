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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique();
            $table->string('full_name');
            $table->string('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('phone');
            $table->string('alternate_phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('pincode')->nullable();
            
            // Emergency Contact
            $table->string('emergency_name')->nullable();
            $table->string('emergency_relationship')->nullable();
            $table->string('emergency_phone')->nullable();
            
            // Identity & Bank Documents
            $table->string('aadhar_number')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('bank_name')->nullable();

            // File uploads
            $table->string('offer_letter')->nullable();
            $table->string('aadhar_card')->nullable();
            $table->string('pan_card')->nullable();
            $table->string('bank_passbook')->nullable();
            
            // Employment Details
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('employment_type')->default('Full Time');
            $table->string('reporting_manager')->nullable();
            $table->string('work_location')->nullable();
            $table->string('joining_date')->nullable();
            $table->string('monthly_salary')->nullable();
            $table->string('incentive_structure')->nullable();
            $table->string('incentive_details')->nullable();
            $table->string('monthly_sales_target')->nullable();
            $table->string('login_email')->nullable();
            $table->string('temporary_password')->nullable();
            
            // Attendance & Tracking Settings
            $table->string('biometric_enrolled')->default('No');
            $table->string('biometric_device')->nullable();
            $table->string('biometric_method')->nullable();
            $table->string('gps_tracking')->default('No');
            $table->string('tracking_type')->nullable();
            $table->string('location_update_frequency')->nullable();
            $table->string('field_employee')->default('No');
            $table->string('mark_attendance_via')->nullable();
            $table->string('late_arrival_threshold')->nullable();
            $table->string('overtime_tracking')->default('No');
            
            // Status
            $table->string('status')->default('Active');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
