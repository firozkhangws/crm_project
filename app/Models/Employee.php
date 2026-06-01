<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'full_name',
        'dob',
        'gender',
        'phone',
        'alternate_phone',
        'email',
        'address',
        'state',
        'city',
        'pincode',
        'emergency_name',
        'emergency_relationship',
        'emergency_phone',
        'aadhar_number',
        'pan_number',
        'bank_account_number',
        'ifsc_code',
        'bank_name',
        'offer_letter',
        'aadhar_card',
        'pan_card',
        'bank_passbook',
        'designation',
        'department',
        'employment_type',
        'reporting_manager',
        'work_location',
        'joining_date',
        'monthly_salary',
        'incentive_structure',
        'incentive_details',
        'monthly_sales_target',
        'login_email',
        'temporary_password',
        'biometric_enrolled',
        'biometric_device',
        'biometric_method',
        'gps_tracking',
        'tracking_type',
        'location_update_frequency',
        'field_employee',
        'mark_attendance_via',
        'late_arrival_threshold',
        'overtime_tracking',
        'status',
    ];
}
