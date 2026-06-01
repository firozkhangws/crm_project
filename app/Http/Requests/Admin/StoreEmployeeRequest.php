<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name'                 => 'required|string|max:255',
            'phone'                     => 'required|string|max:20',
            'dob'                       => 'nullable|string|max:255',
            'gender'                    => 'nullable|string|max:255',
            'alternate_phone'           => 'nullable|string|max:20',
            'email'                     => 'nullable|email|max:255',
            'address'                   => 'nullable|string',
            'state'                     => 'nullable|string|max:255',
            'city'                      => 'nullable|string|max:255',
            'pincode'                   => 'nullable|string|max:20',
            
            // Emergency Contact
            'emergency_name'            => 'nullable|string|max:255',
            'emergency_relationship'    => 'nullable|string|max:255',
            'emergency_phone'           => 'nullable|string|max:20',
            
            // Identity
            'aadhar_number'             => 'nullable|string|max:50',
            'pan_number'                => 'nullable|string|max:50',
            'bank_account_number'       => 'nullable|string|max:50',
            'ifsc_code'                 => 'nullable|string|max:50',
            'bank_name'                 => 'nullable|string|max:255',
            
            // Document uploads
            'offer_letter'              => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'aadhar_card'               => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'pan_card'                  => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'bank_passbook'             => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            
            // Employment Details
            'designation'               => 'nullable|string|max:255',
            'department'                => 'nullable|string|max:255',
            'employment_type'           => 'nullable|string|max:255',
            'reporting_manager'         => 'nullable|string|max:255',
            'work_location'             => 'nullable|string|max:255',
            'joining_date'              => 'nullable|string|max:255',
            'monthly_salary'            => 'nullable|string|max:255',
            'incentive_structure'       => 'nullable|string|max:255',
            'incentive_details'         => 'nullable|string|max:255',
            'monthly_sales_target'      => 'nullable|string|max:255',
            'login_email'               => 'nullable|email|max:255',
            'temporary_password'        => 'nullable|string|max:255',
            
            // Attendance Settings
            'biometric_enrolled'        => 'nullable|string|max:50',
            'biometric_device'          => 'nullable|string|max:255',
            'biometric_method'          => 'nullable|string|max:255',
            'gps_tracking'              => 'nullable|string|max:50',
            'tracking_type'             => 'nullable|string|max:255',
            'location_update_frequency' => 'nullable|string|max:255',
            'field_employee'            => 'nullable|string|max:50',
            'mark_attendance_via'       => 'nullable|string|max:255',
            'late_arrival_threshold'    => 'nullable|string|max:255',
            'overtime_tracking'         => 'nullable|string|max:50',
            
            // Status
            'status'                    => 'required|string|in:Active,Inactive,Pending,Suspended',
        ];
    }
}
