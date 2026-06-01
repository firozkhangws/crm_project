@extends('super_admin.layout.master')

@section('content')
<div class="row g-3">
    <div class="col-12">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card-box_clients card-box_clients_blnk mb-3">
                    <div>
                        <p class="title">Total Employees</p>
                        <h2>{{ $totalEmployees }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card-box_clients card-box_clients_blnk mb-3">
                    <div>
                        <p class="title">Active</p>
                        <h2>{{ $activeEmployees }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card-box_clients card-box_clients_blnk mb-3">
                    <div>
                        <p class="title">On Field Today</p>
                        <h2>{{ $onFieldToday }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card-box_clients card-box_clients_blnk mb-3">
                    <div>
                        <p class="title">Biometric Enrolled</p>
                        <h2>{{ $biometricEnrolled }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="table_header_flex">
            <h2 class="main-title">All Employees</h2>
            <form class="filter_group" action="{{ route('admin.employees') }}" method="GET" id="filterForm">
                <!-- Search Input -->
                <div class="dropdown_wrapper">
                    <input type="text" name="search" class="filter_dropdown" placeholder="Search name, ID..." value="{{ request('search') }}" style="border: 1px solid #ccc; padding: 6px 12px; border-radius: 4px; font-size: 14px; width: 180px;">
                </div>

                <div class="dropdown_wrapper">
                    <select name="status" class="filter_dropdown" onchange="this.form.submit()">
                        <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>Status (All)</option>
                        <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Suspended" {{ request('status') === 'Suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    <i class="fa-solid fa-chevron-down custom-arrow"></i>
                </div>

                <div class="dropdown_wrapper">
                    <select name="department" class="filter_dropdown" onchange="this.form.submit()">
                        <option value="" {{ request('department') === null || request('department') === '' ? 'selected' : '' }}>Department (All)</option>
                        <option value="HR" {{ request('department') === 'HR' ? 'selected' : '' }}>HR</option>
                        <option value="Sales" {{ request('department') === 'Sales' ? 'selected' : '' }}>Sales</option>
                        <option value="IT" {{ request('department') === 'IT' ? 'selected' : '' }}>IT</option>
                        <option value="Accounts" {{ request('department') === 'Accounts' ? 'selected' : '' }}>Accounts</option>
                        <option value="Support" {{ request('department') === 'Support' ? 'selected' : '' }}>Support</option>
                    </select>
                    <i class="fa-solid fa-chevron-down custom-arrow"></i>
                </div>

                <div class="dropdown_wrapper">
                    <select name="biometric" class="filter_dropdown" onchange="this.form.submit()">
                        <option value="" {{ request('biometric') === null || request('biometric') === '' ? 'selected' : '' }}>Biometric (All)</option>
                        <option value="Yes" {{ request('biometric') === 'Yes' ? 'selected' : '' }}>Enrolled</option>
                        <option value="No" {{ request('biometric') === 'No' ? 'selected' : '' }}>Not Enrolled</option>
                    </select>
                    <i class="fa-solid fa-chevron-down custom-arrow"></i>
                </div>

                <div class="dropdown_wrapper">
                    <select name="gps" class="filter_dropdown" onchange="this.form.submit()">
                        <option value="" {{ request('gps') === null || request('gps') === '' ? 'selected' : '' }}>GPS (All)</option>
                        <option value="Yes" {{ request('gps') === 'Yes' ? 'selected' : '' }}>Enabled</option>
                        <option value="No" {{ request('gps') === 'No' ? 'selected' : '' }}>Disabled</option>
                    </select>
                    <i class="fa-solid fa-chevron-down custom-arrow"></i>
                </div>

                <div class="dropdown_wrapper">
                    <button type="button" class="employee_button" onclick="openCompanyModal()">
                        <svg width="18" height="18" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 2.91667V11.0833" stroke="white" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M2.91675 6.99998H11.0834" stroke="white" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        Add new employee
                    </button>
                </div>
            </form>
        </div>

        <!-- Add / Edit Modal -->
        <div id="companyModal" class="company_modal_overlay">
            <form id="employeeForm" action="{{ route('employees.store') }}" method="POST" class="company_modal" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="employee_id_hidden">

                <!-- Header -->
                <div class="company_modal_header">
                    <h3 id="modal_title">Add New Employee</h3>
                    <button type="button" class="close_company_modal" onclick="closeCompanyModal()">×</button>
                </div>

                <!-- Validation Card -->
                <!-- <div class="alert alert-danger d-none mx-4 my-2" id="validation-card" style="border: 1px solid #f5c2c7; background-color: #f8d7da; color: #842029; padding: 12px; border-radius: 6px;">
                    <h5 style="margin: 0 0 8px 0; font-size: 14px; font-weight: bold;"><i class="fa-solid fa-triangle-exclamation"></i> Please resolve the following errors:</h5>
                    <ul id="validation-errors-list" style="margin: 0; padding-left: 20px; font-size: 12px; line-height: 1.5;"></ul>
                </div> -->

                <!-- Step Tabs Navigation -->
                <div class="step_tabs deedwww">
                    <div class="step_item active completed" id="stepTab1">
                        <span class="step_icon"><i class="fa-solid fa-check"></i></span>
                        Personal Info
                    </div>
                    <div class="step_item" id="stepTab2">
                        <span class="step_icon"><i class="fa-solid fa-check"></i></span>
                        Employment Details
                    </div>
                    <div class="step_item" id="stepTab3">
                        <span class="step_icon"><i class="fa-solid fa-check"></i></span>
                        Attendance & Tracking
                    </div>
                    <div class="step_item" id="stepTab4">
                        <span class="step_icon"><i class="fa-solid fa-check"></i></span>
                        Documents
                    </div>
                </div>

                <!-- STEP 1: Personal Info -->
                <div class="step_content active modal-body_child_title" id="step1">
                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Basic Details</span>
                    </div>
                    <div class="form_group">
                        <label>Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" id="full_name" placeholder="e.g. Rakesh Sharma">
                        <span class="text-danger error-text error_full_name"></span>
                    </div>
                    <div class="grid_2">
                        <div class="form_group">
                            <label>Date of Birth</label>
                            <input type="date" name="dob" id="dob">
                            <span class="text-danger error-text error_dob"></span>
                        </div>
                        <div class="input-group">
                            <label>Gender</label>
                            <div class="custom-select">
                                <select name="gender" id="gender">
                                    <option value="" selected disabled>Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_gender"></span>
                        </div>
                    </div>
                    <div class="form_group">
                        <label>Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="phone" placeholder="e.g. +91 97110 23456">
                        <span class="text-danger error-text error_phone"></span>
                    </div>
                    <div class="form_group">
                        <label>Alternate Phone</label>
                        <input type="text" name="alternate_phone" id="alternate_phone" placeholder="e.g. +91 96210 44567">
                        <span class="text-danger error-text error_alternate_phone"></span>
                    </div>
                    <div class="form_group">
                        <label>Personal Email</label>
                        <input type="email" name="email" id="email" placeholder="e.g. rakesh.sharma@gmail.com">
                        <span class="text-danger error-text error_email"></span>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Address Details</span>
                    </div>
                    <div class="form_group">
                        <label>Current Address</label>
                        <input type="text" name="address" id="address" placeholder="House / Flat number, Street, Area">
                        <span class="text-danger error-text error_address"></span>
                    </div>
                    <div class="grid_2">
                        <div class="input-group">
                            <label>State</label>
                            <div class="custom-select">
                                <select name="state" id="state">
                                    <option value="" selected disabled>Select State</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Punjab">Punjab</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_state"></span>
                        </div>
                        <div class="input-group">
                            <label>City</label>
                            <div class="custom-select">
                                <select name="city" id="city">
                                    <option value="" selected disabled>Select City</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Ludhiana">Ludhiana</option>
                                    <option value="Jaipur">Jaipur</option>
                                    <option value="Mumbai">Mumbai</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_city"></span>
                        </div>
                    </div>
                    <div class="form_group">
                        <label>Pincode</label>
                        <input type="text" name="pincode" id="pincode" placeholder="e.g. 141003">
                        <span class="text-danger error-text error_pincode"></span>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Emergency Contact</span>
                    </div>
                    <div class="form_group">
                        <label>Emergency Contact Name</label>
                        <input type="text" name="emergency_name" id="emergency_name" placeholder="e.g. Ramesh Arora">
                        <span class="text-danger error-text error_emergency_name"></span>
                    </div>
                    <div class="input-group">
                        <label>Relationship</label>
                        <div class="custom-select">
                            <select name="emergency_relationship" id="emergency_relationship">
                                <option value="" selected disabled>Select Relationship</option>
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Spouse">Spouse</option>
                                <option value="Sibling">Sibling</option>
                                <option value="Other">Other</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_emergency_relationship"></span>
                    </div>
                    <div class="form_group">
                        <label>Emergency Contact Phone</label>
                        <input type="text" name="emergency_phone" id="emergency_phone" placeholder="e.g. +91 96210 44567">
                        <span class="text-danger error-text error_emergency_phone"></span>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Identity Documents</span>
                    </div>
                    <div class="form_group">
                        <label>Aadhar Number</label>
                        <input type="text" name="aadhar_number" id="aadhar_number" placeholder="e.g. XXXX XXXX 4521">
                        <span class="text-danger error-text error_aadhar_number"></span>
                    </div>
                    <div class="form_group">
                        <label>PAN Number</label>
                        <input type="text" name="pan_number" id="pan_number" placeholder="e.g. ABCDE1234F">
                        <span class="text-danger error-text error_pan_number"></span>
                    </div>
                    <div class="form_group">
                        <label>Bank Account Number</label>
                        <input type="text" name="bank_account_number" id="bank_account_number" placeholder="e.g. XXXX XXXX XXXX 4821">
                        <span class="text-danger error-text error_bank_account_number"></span>
                    </div>
                    <div class="form_group">
                        <label>IFSC Code</label>
                        <input type="text" name="ifsc_code" id="ifsc_code" placeholder="e.g. PUNB0141000">
                        <span class="text-danger error-text error_ifsc_code"></span>
                    </div>
                    <div class="form_group">
                        <label>Bank Name</label>
                        <input type="text" name="bank_name" id="bank_name" placeholder="e.g. Punjab National Bank">
                        <span class="text-danger error-text error_bank_name"></span>
                    </div>
                    <div class="modal_footer">
                        <button type="button" class="next_btn_modal" onclick="nextStep(1,2)">
                            Employment Details →
                        </button>
                    </div>
                </div>

                <!-- STEP 2: Employment Details -->
                <div class="step_content modal-body_child_title" id="step2">
                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Role & Department</span>
                    </div>
                    <div class="form_group">
                        <label>Employee ID</label>
                        <input type="text" name="employee_id" id="employee_id" placeholder="Will be generated automatically" readonly>
                    </div>
                    <div class="form_group">
                        <label>Designation</label>
                        <input type="text" name="designation" id="designation" placeholder="e.g. Sales Executive">
                        <span class="text-danger error-text error_designation"></span>
                    </div>
                    <div class="grid_2">
                        <div class="input-group">
                            <label>Department</label>
                            <div class="custom-select">
                                <select name="department" id="department">
                                    <option value="" selected disabled>Select Department</option>
                                    <option value="HR">HR</option>
                                    <option value="Sales">Sales</option>
                                    <option value="IT">IT</option>
                                    <option value="Accounts">Accounts</option>
                                    <option value="Support">Support</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_department"></span>
                        </div>
                        <div class="input-group">
                            <label>Employment Type</label>
                            <div class="custom-select">
                                <select name="employment_type" id="employment_type">
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                    <option value="Contract">Contract</option>
                                    <option value="Internship">Internship</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_employment_type"></span>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Reporting Manager</label>
                        <div class="custom-select">
                            <select name="reporting_manager" id="reporting_manager">
                                <option value="" selected disabled>Select Manager</option>
                                <option value="Ramesh Arora">Ramesh Arora</option>
                                <option value="Sanjay Gupta">Sanjay Gupta</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_reporting_manager"></span>
                    </div>
                    <div class="input-group">
                        <label>Work Location</label>
                        <div class="custom-select">
                            <select name="work_location" id="work_location">
                                <option value="" selected disabled>Select Work Location</option>
                                <option value="Ludhiana">Ludhiana</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Mumbai">Mumbai</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_work_location"></span>
                    </div>
                    <div class="form_group">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" id="joining_date">
                        <span class="text-danger error-text error_joining_date"></span>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Compensation</span>
                    </div>
                    <div class="form_group">
                        <label>Monthly Salary</label>
                        <input type="text" name="monthly_salary" id="monthly_salary" placeholder="e.g. ₹28,000">
                        <span class="text-danger error-text error_monthly_salary"></span>
                    </div>
                    <div class="input-group">
                        <label>Incentive Structure</label>
                        <div class="custom-select">
                            <select name="incentive_structure" id="incentive_structure">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_incentive_structure"></span>
                    </div>
                    <div class="form_group">
                        <label>Incentive Details</label>
                        <input type="text" name="incentive_details" id="incentive_details" placeholder="e.g. 2% on sales above monthly target">
                        <span class="text-danger error-text error_incentive_details"></span>
                    </div>
                    <div class="form_group">
                        <label>Monthly Sales Target</label>
                        <input type="text" name="monthly_sales_target" id="monthly_sales_target" placeholder="e.g. ₹1,00,000">
                        <span class="text-danger error-text error_monthly_sales_target"></span>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Login Credentials</span>
                    </div>
                    <div class="form_group">
                        <label>Login Email</label>
                        <input type="email" name="login_email" id="login_email" placeholder="e.g. ramesh.sharma@aroraindustries.in">
                        <span class="text-danger error-text error_login_email"></span>
                    </div>
                    <div class="form_group">
                        <label>Temporary Password</label>
                        <input type="text" name="temporary_password" id="temporary_password" placeholder="e.g. AI@Rk2025">
                        <span class="text-danger error-text error_temporary_password"></span>
                    </div>
                    <div class="modal_footer between">
                        <button type="button" class="back_btn_modal" onclick="nextStep(2,1)">
                            ← Personal Info
                        </button>
                        <button type="button" class="next_btn_modal" onclick="nextStep(2,3)">
                            Attendance & Tracking →
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Attendance & Tracking -->
                <div class="step_content modal-body_child_title" id="step3">
                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Biometric Settings</span>
                    </div>
                    <div class="input-group">
                        <label>Enroll in Biometric</label>
                        <div class="custom-select">
                            <select name="biometric_enrolled" id="biometric_enrolled">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_biometric_enrolled"></span>
                    </div>
                    <div class="grid_2">
                        <div class="input-group">
                            <label>Assign Biometric Device</label>
                            <div class="custom-select">
                                <select name="biometric_device" id="biometric_device">
                                    <option value="" selected disabled>Select Device</option>
                                    <option value="BIO-001 — Main Gate Entry">BIO-001 — Main Gate Entry</option>
                                    <option value="BIO-002 — Back Gate Entry">BIO-002 — Back Gate Entry</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_biometric_device"></span>
                        </div>
                        <div class="input-group">
                            <label>Biometric Method</label>
                            <div class="custom-select">
                                <select name="biometric_method" id="biometric_method">
                                    <option value="Fingerprint">Fingerprint</option>
                                    <option value="Face Recognition">Face Recognition</option>
                                    <option value="RFID Card">RFID Card</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_biometric_method"></span>
                        </div>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>GPS Tracking</span>
                    </div>
                    <div class="grid_2">
                        <div class="input-group">
                            <label>Enable GPS Tracking</label>
                            <div class="custom-select">
                                <select name="gps_tracking" id="gps_tracking">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_gps_tracking"></span>
                        </div>
                        <div class="input-group">
                            <label>Tracking Type</label>
                            <div class="custom-select">
                                <select name="tracking_type" id="tracking_type">
                                    <option value="Working Hours Only">Working Hours Only</option>
                                    <option value="24 Hours">24 Hours</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_tracking_type"></span>
                        </div>
                    </div>
                    <div class="grid_2">
                        <div class="input-group">
                            <label>Location Update Frequency</label>
                            <div class="custom-select">
                                <select name="location_update_frequency" id="location_update_frequency">
                                    <option value="Every 15 minutes">Every 15 minutes</option>
                                    <option value="Every 30 minutes">Every 30 minutes</option>
                                    <option value="Every 1 hour">Every 1 hour</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_location_update_frequency"></span>
                        </div>
                        <div class="input-group">
                            <label>Field Employee</label>
                            <div class="custom-select">
                                <select name="field_employee" id="field_employee">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                            </div>
                            <span class="text-danger error-text error_field_employee"></span>
                        </div>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Attendance Settings</span>
                    </div>
                    <div class="input-group">
                        <label>Mark Attendance Via</label>
                        <div class="custom-select">
                            <select name="mark_attendance_via" id="mark_attendance_via">
                                <option value="Biometric Device">Biometric Device</option>
                                <option value="GPS Mobile App">GPS Mobile App</option>
                                <option value="Manual Entry">Manual Entry</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_mark_attendance_via"></span>
                    </div>
                    <div class="form_group">
                        <label>Late Arrival Threshold</label>
                        <input type="text" name="late_arrival_threshold" id="late_arrival_threshold" placeholder="e.g. 15 minutes">
                        <span class="text-danger error-text error_late_arrival_threshold"></span>
                    </div>
                    <div class="input-group">
                        <label>Overtime Tracking</label>
                        <div class="custom-select">
                            <select name="overtime_tracking" id="overtime_tracking">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_overtime_tracking"></span>
                    </div>

                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Management Status</span>
                    </div>
                    <div class="input-group">
                        <label>Employee Status <span class="text-danger">*</span></label>
                        <div class="custom-select">
                            <select name="status" id="status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Pending">Pending</option>
                                <option value="Suspended">Suspended</option>
                            </select>
                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                        </div>
                        <span class="text-danger error-text error_status"></span>
                    </div>

                    <div class="modal_footer between">
                        <button type="button" class="back_btn_modal" onclick="nextStep(3,2)">
                            ← Employment Details
                        </button>
                        <button type="button" class="submit_btn_modal" onclick="nextStep(3,4)">
                            Next to Documents →
                        </button>
                    </div>
                </div>

                <!-- STEP 4: Documents Upload Status -->
                <div class="step_content modal-body_child_title" id="step4">
                    <div class="section-divider section_divider_hdyt mb-3">
                        <span>Identity Proofs Upload Status</span>
                    </div>
                    <div class="table_container_box active_tickets mb-4">
                        <h2 class="table-title">Select Fields</h2>
                        <div class="performance_table_main">
                            <table class="performance_table">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Offer Letter</td>
                                        <td>
                                            <input type="file" name="offer_letter" id="offer_letter" class="filter_dropdown" style="width: 100%; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px;">
                                            <span class="text-danger error-text error_offer_letter" style="display: block; margin-top: 4px; font-size: 11px;"></span>
                                            <div id="file_offer_letter_preview" class="mt-1" style="font-size: 11px;"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aadhar Card</td>
                                        <td>
                                            <input type="file" name="aadhar_card" id="aadhar_card" class="filter_dropdown" style="width: 100%; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px;">
                                            <span class="text-danger error-text error_aadhar_card" style="display: block; margin-top: 4px; font-size: 11px;"></span>
                                            <div id="file_aadhar_card_preview" class="mt-1" style="font-size: 11px;"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>PAN Card</td>
                                        <td>
                                            <input type="file" name="pan_card" id="pan_card" class="filter_dropdown" style="width: 100%; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px;">
                                            <span class="text-danger error-text error_pan_card" style="display: block; margin-top: 4px; font-size: 11px;"></span>
                                            <div id="file_pan_card_preview" class="mt-1" style="font-size: 11px;"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Bank Passbook</td>
                                        <td>
                                            <input type="file" name="bank_passbook" id="bank_passbook" class="filter_dropdown" style="width: 100%; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px;">
                                            <span class="text-danger error-text error_bank_passbook" style="display: block; margin-top: 4px; font-size: 11px;"></span>
                                            <div id="file_bank_passbook_preview" class="mt-1" style="font-size: 11px;"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal_footer between">
                        <button type="button" class="back_btn_modal" onclick="nextStep(4,3)">
                            ← Attendance & Tracking
                        </button>
                        <button type="submit" class="submit_btn_modal" id="save_btn_text">
                            Create Employee
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Employees List Table -->
        <div class="table_container_box">
            <h2 class="table-title">Employees Listing</h2>
            <div class="performance_table_main">
                <table class="performance_table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Phone</th>
                            <th>Biometric</th>
                            <th>GPS Status</th>
                            <th>Target Sales</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->employee_id }}</td>
                            <td>{{ $employee->full_name }}</td>
                            <td>{{ $employee->designation ?? '-' }}</td>
                            <td>{{ $employee->department ?? '-' }}</td>
                            <td>{{ $employee->phone }}</td>
                            <td>
                                @if($employee->biometric_enrolled == 'Yes')
                                    ✅ Enrolled
                                @else
                                    ❌ Not Enrolled
                                @endif
                            </td>
                            <td>
                                @if($employee->gps_tracking == 'Yes')
                                    @if($employee->field_employee == 'Yes')
                                        📍 On Field
                                    @else
                                        🏢 In Office
                                    @endif
                                @else
                                    ❌ Disabled
                                @endif
                            </td>
                            <td>{{ $employee->monthly_sales_target ? '₹' . number_format((float)str_replace(',', '', $employee->monthly_sales_target)) : '-' }}</td>
                            <td>
                                @if($employee->status == 'Active')
                                    <span class="status-badge status-cold">Active</span>
                                @elseif($employee->status == 'Pending')
                                    <span class="status-badge medium_active">Pending</span>
                                @elseif($employee->status == 'Inactive')
                                    <span class="status-badge status-new">Inactive</span>
                                @else
                                    <span class="status-badge status-new">{{ $employee->status }}</span>
                                @endif
                            </td>
                            <td class="action-cell">
                                <div class="dropdown">
                                    <button class="dropbtn" onclick="toggleDropdown(this)">...</button>
                                    <div class="dropdown-content">
                                        <a href="javascript:void(0)" onclick="handleEdit({{ $employee->id }})">Edit</a>
                                        <a href="javascript:void(0)" onclick="handleView({{ $employee->id }})">View</a>
                                        <a href="javascript:void(0)" onclick="handleDelete({{ $employee->id }})" class="delete-btn">Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">No Employees Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pagination_wrapper">
            <div class="pagination_container" id="pagination-controls">
                <button class="page_btn prev_btn">Prev</button>
                <button class="page_btn next_btn">Next</button>
            </div>
        </div>

        <!-- View Drawer Modal -->
        <div id="viewModal" class="side-drawer">
            <div class="drawer-content content_boxess">
                <div class="overflow-hiddenderft">
                    <div class="drawer-header industries industries_specesde">
                        <div>
                            <h3 id="view_full_name_title">Employee Details</h3>
                            <p id="view_designation_dept">-</p>
                        </div>
                        <button class="close_drawer_btn" onclick="closeModal()" style="background: none; border: none; font-size: 24px; color: #fff; cursor: pointer;">×</button>
                    </div>
                    <div class="drawer-body industries_ses">
                        <div class="table_container_box active_tickets mb-4">
                            <h2 class="table-title">Personal Information</h2>
                            <div class="performance_table_main">
                                <table class="performance_table">
                                    <thead>
                                        <tr>
                                            <th>Field</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Full Name</td>
                                            <td id="view_full_name">-</td>
                                        </tr>
                                        <tr>
                                            <td>Employee ID</td>
                                            <td id="view_employee_id">-</td>
                                        </tr>
                                        <tr>
                                            <td>Date of Birth</td>
                                            <td id="view_dob">-</td>
                                        </tr>
                                        <tr>
                                            <td>Gender</td>
                                            <td id="view_gender">-</td>
                                        </tr>
                                        <tr>
                                            <td>Phone</td>
                                            <td id="view_phone">-</td>
                                        </tr>
                                        <tr>
                                            <td>Alternate Phone</td>
                                            <td id="view_alternate_phone">-</td>
                                        </tr>
                                        <tr>
                                            <td>Email</td>
                                            <td id="view_email">-</td>
                                        </tr>
                                        <tr>
                                            <td>Address</td>
                                            <td id="view_address">-</td>
                                        </tr>
                                        <tr>
                                            <td>Emergency Contact Name</td>
                                            <td id="view_emergency_name">-</td>
                                        </tr>
                                        <tr>
                                            <td>Emergency Relationship</td>
                                            <td id="view_emergency_relationship">-</td>
                                        </tr>
                                        <tr>
                                            <td>Emergency Contact Phone</td>
                                            <td id="view_emergency_phone">-</td>
                                        </tr>
                                        <tr>
                                            <td>Aadhar Number</td>
                                            <td id="view_aadhar_number">-</td>
                                        </tr>
                                        <tr>
                                            <td>PAN Number</td>
                                            <td id="view_pan_number">-</td>
                                        </tr>
                                        <tr>
                                            <td>Bank Name</td>
                                            <td id="view_bank_name">-</td>
                                        </tr>
                                        <tr>
                                            <td>Account Number</td>
                                            <td id="view_bank_account_number">-</td>
                                        </tr>
                                        <tr>
                                            <td>IFSC Code</td>
                                            <td id="view_ifsc_code">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="table_container_box active_tickets mb-4">
                            <h2 class="table-title">Employment Details</h2>
                            <div class="performance_table_main">
                                <table class="performance_table">
                                    <thead>
                                        <tr>
                                            <th>Field</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Designation</td>
                                            <td id="view_designation">-</td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td id="view_department">-</td>
                                        </tr>
                                        <tr>
                                            <td>Employment Type</td>
                                            <td id="view_employment_type">-</td>
                                        </tr>
                                        <tr>
                                            <td>Reporting Manager</td>
                                            <td id="view_reporting_manager">-</td>
                                        </tr>
                                        <tr>
                                            <td>Work Location</td>
                                            <td id="view_work_location">-</td>
                                        </tr>
                                        <tr>
                                            <td>Joining Date</td>
                                            <td id="view_joining_date">-</td>
                                        </tr>
                                        <tr>
                                            <td>Monthly Salary</td>
                                            <td id="view_monthly_salary">-</td>
                                        </tr>
                                        <tr>
                                            <td>Incentive Structure</td>
                                            <td id="view_incentive_structure">-</td>
                                        </tr>
                                        <tr>
                                            <td>Incentive Details</td>
                                            <td id="view_incentive_details">-</td>
                                        </tr>
                                        <tr>
                                            <td>Monthly Sales Target</td>
                                            <td id="view_monthly_sales_target">-</td>
                                        </tr>
                                        <tr>
                                            <td>Login Email</td>
                                            <td id="view_login_email">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="table_container_box active_tickets mb-4">
                            <h2 class="table-title">Attendance & GPS Tracking Settings</h2>
                            <div class="performance_table_main">
                                <table class="performance_table">
                                    <thead>
                                        <tr>
                                            <th>Field</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Biometric Enrolled</td>
                                            <td id="view_biometric_enrolled">-</td>
                                        </tr>
                                        <tr>
                                            <td>Biometric Device</td>
                                            <td id="view_biometric_device">-</td>
                                        </tr>
                                        <tr>
                                            <td>Biometric Method</td>
                                            <td id="view_biometric_method">-</td>
                                        </tr>
                                        <tr>
                                            <td>GPS Tracking</td>
                                            <td id="view_gps_tracking">-</td>
                                        </tr>
                                        <tr>
                                            <td>Tracking Type</td>
                                            <td id="view_tracking_type">-</td>
                                        </tr>
                                        <tr>
                                            <td>Location Update Frequency</td>
                                            <td id="view_location_update_frequency">-</td>
                                        </tr>
                                        <tr>
                                            <td>Field Employee</td>
                                            <td id="view_field_employee">-</td>
                                        </tr>
                                        <tr>
                                            <td>Mark Attendance Via</td>
                                            <td id="view_mark_attendance_via">-</td>
                                        </tr>
                                        <tr>
                                            <td>Late Arrival Threshold</td>
                                            <td id="view_late_arrival_threshold">-</td>
                                        </tr>
                                        <tr>
                                            <td>Overtime Tracking</td>
                                            <td id="view_overtime_tracking">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <meta name="csrf-token"          content="{{ csrf_token() }}">
    <meta name="employees-store-url" content="{{ route('employees.store') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/employees.js') }}"></script>
@endpush