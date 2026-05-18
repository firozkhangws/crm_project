@extends('super_admin.layout.master')

@section('content')


                        <div class="row g-3">
                            <div class="col-12">


                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Employees</p>
                                                <h2>42</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Active</p>
                                                <h2>38</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">On Field Today</p>
                                                <h2>14</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Biometric Enrolled </p>
                                                <h2>36</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">All Employees</h2>
                                    <div class="filter_group">
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Status</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                                <option>Pending</option>
                                                <option>Suspended</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Department</option>
                                                <option>HR</option>
                                                <option>Sales</option>
                                                <option>IT</option>
                                                <option>Accounts</option>
                                                <option>Support</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>


                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Biometric</option>
                                                <option>Enabled</option>
                                                <option>Disabled</option>
                                                <option>Not Configured</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>GPS</option>
                                                <option>Enabled</option>
                                                <option>Disabled</option>
                                                <option>No Signal</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <button class="employee_button" onclick="openCompanyModal()">
                                                <svg width="18" height="18" viewBox="0 0 14 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7 2.91667V11.0833" stroke="white" stroke-width="1.16667"
                                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M2.91675 6.99998H11.0834" stroke="white"
                                                        stroke-width="1.16667" stroke-linecap="round"
                                                        stroke-linejoin="round"></path>
                                                </svg>
                                            Add new employee</button>
                                        </div>
                                    </div>
                                </div>







                                <div id="companyModal" class="company_modal_overlay">
                                    <div class="company_modal">

                                        <!-- Header -->
                                        <div class="company_modal_header">
                                            <h3>Add new companies</h3>
                                            <button class="close_company_modal" onclick="closeCompanyModal()">×</button>
                                        </div>

                                  

                                        <div class="step_tabs deedwww">

                                            <div class="step_item active completed" id="stepTab1">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Personal Info
                                            </div>

                                            <div class="step_item" id="stepTab2">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Employment Details
                                            </div>

                                            <div class="step_item" id="stepTab3">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Attendance & Tracking
                                            </div>

                                            <div class="step_item" id="stepTab4">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Documents
                                            </div>


                                        </div>

                                        <!-- STEP 1 -->
                                        <div class="step_content active modal-body_child_title" id="step1">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Basic Details</span>
                                            </div>
                                            <div class="form_group">
                                                <label>Full Name</label>
                                                <input type="text" value="e.g. Rakesh Sharma">
                                            </div>
                                            <div class="grid_2">
                                                <div class="form_group">
                                                    <label>Date of Birth</label>
                                                    <input type="text">
                                                </div>
                                                <div class="input-group">
                                                    <label>Gender</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Male
                                                            </option>
                                                            <option value="technical_issue">Male
                                                            </option>
                                                            <option value="technical_issue">Male
                                                            </option>

                                                            <option value="technical_issue">Male
                                                            </option>
                                                            <option value="technical_issue">Male
                                                            </option>
                                                            <option value="technical_issue">Male
                                                            </option>
                                                            <option value="technical_issue">Male
                                                            </option>

                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <label>Phone Number</label>
                                                <div class="custom-select">
                                                    <input type="text" placeholder="e.g. +91 97110 23456">
                                                </div>
                                            </div>
                                            <div class="form_group">
                                                <label>Alternate Phone</label>
                                                <input type="text" value="e.g. +91 96210 44567">
                                            </div>
                                            <div class="form_group">
                                                <label>Personal Email</label>
                                                <input type="text" value="e.g. rakesh.sharma@gmail.com">
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Basic Details</span>
                                            </div>
                                            <div class="form_group">
                                                <label>Current Address</label>
                                                <input type="text" value="House / Flat number, Street, Area">
                                            </div>
                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>State</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Delhi
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>City</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Delhi
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form_group">
                                                <label>Pincode</label>
                                                <input type="text" value="e.g. 141003">
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Emergency Contact</span>
                                            </div>
                                            <div class="form_group">
                                                <label>Emergency Contact Name</label>
                                                <input type="text" value="Ramesh Arora">
                                            </div>
                                            <div class="input-group">
                                                <label>Relationship</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Rajasthan
                                                        </option>
                                                        <option value="technical_issue">Manufacturing
                                                        </option>
                                                        <option value="billing_issue">Billing Issue</option>
                                                        <option value="account_issue">Account Issue</option>
                                                        <option value="course_issue">Course Issue</option>
                                                        <option value="mentor_issue">Mentor Issue</option>
                                                        <option value="general_query">General Query</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="form_group">
                                                <label>Emergency Contact Phone</label>
                                                <input type="text" value="e.g. +91 96210 44567">
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Identity Documents </span>
                                            </div>
                                            <div class="form_group">
                                                <label>Aadhar Number</label>
                                                <input type="text" value="e.g. XXXX XXXX 4521">
                                            </div>
                                            <div class="form_group">
                                                <label>PAN Number</label>
                                                <input type="text" value="e.g. ABCDE1234F">
                                            </div>
                                            <div class="form_group">
                                                <label>Bank Account Number</label>
                                                <input type="email" value="e.g. XXXX XXXX XXXX 4821">
                                            </div>
                                            <div class="form_group">
                                                <label>IFSC Code</label>
                                                <input type="email" value="e.g. XXXX XXXX XXXX 4821">
                                            </div>
                                            <div class="form_group">
                                                <label>IFSC Code</label>
                                                <input type="email" value="e.g. PUNB0141000">
                                            </div>
                                            <div class="form_group">
                                                <label>Bank Name</label>
                                                <input type="email" value="e.g. PUNB0141000">
                                            </div>
                                            <div class="modal_footer">
                                                <button class="next_btn_modal" onclick="nextStep(2)">
                                                    Employment Details →
                                                </button>
                                            </div>
                                        </div>
                                        <!-- STEP 2 -->
                                        <div class="step_content modal-body_child_title" id="step2">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Role & Department </span>
                                            </div>
                                            <div class="form_group">
                                                <label>Employee ID</label>
                                                <input type="text" value="EMP-0443">
                                            </div>
                                            <div class="form_group">
                                                <label>Designation</label>
                                                <input type="text" value="e.g. Sales Executive">
                                            </div>
                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>Department</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Sales
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Employment Type</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Full Time (default)
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <label>Reporting Manager</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">Basic — ₹2,800 / month</option>
                                                        </option>
                                                        <option value="billing_issue">Billing Issue</option>
                                                        <option value="account_issue">Account Issue</option>
                                                        <option value="course_issue">Course Issue</option>
                                                        <option value="mentor_issue">Mentor Issue</option>
                                                        <option value="general_query">General Query</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <label>Work Location</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">e.g. Ludhiana — Field Sales
                                                        </option>

                                                        <option value="billing_issue">Billing Issue</option>
                                                        <option value="account_issue">Account Issue</option>
                                                        <option value="course_issue">Course Issue</option>
                                                        <option value="mentor_issue">Mentor Issue</option>
                                                        <option value="general_query">General Query</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Schedule </span>
                                            </div>
                                            <div class="form_group">
                                                <label>Joining Date</label>
                                                <input type="text" value="House / Flat number, Street, Area">
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Compensation </span>
                                            </div>
                                            <div class="form_group">
                                                <label>Monthly Salary</label>
                                                <input type="text" value="e.g. ₹28,000">
                                            </div>
                                            <div class="input-group">
                                                <label>Incentive Structure</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">Yes</option>
                                                        </option>
                                                        <option value="billing_issue">No</option>

                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="form_group">
                                                <label>Incentive Details</label>
                                                <input type="text" value="e.g. 2% on sales above monthly target">
                                            </div>
                                            <div class="form_group">
                                                <label>Monthly Sales Target</label>
                                                <input type="text" value="e.g. ₹1,00,000">
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span>Login Credentials </span>
                                            </div>
                                            <div class="form_group">
                                                <label>Login Email</label>
                                                <input type="text" value="e.g. ramesh.sharma@aroraindustries.in">
                                            </div>
                                            <div class="form_group">
                                                <label>Temporary Password</label>
                                                <input type="text" value="e.g. AI@Rk2025">
                                            </div>
                                            <div class="modal_footer between">
                                                <button class="back_btn_modal" onclick="nextStep(1)">
                                                    ← Employment Details
                                                </button>

                                                <button class="next_btn_modal" onclick="nextStep(3)">
                                                    Attendance & Tracking →
                                                </button>
                                            </div>
                                        </div>
                                        <!-- STEP 3 -->
                                        <div class="step_content modal-body_child_title" id="step3">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Biometric </span>
                                            </div>
                                            <div class="input-group">
                                                <label>Enroll in Biometric</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option selected="" disabled="" value="Yes">Yes
                                                        </option>
                                                        <option value="Yes">Yes
                                                        </option>
                                                        <option value="No">No
                                                        </option>

                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>Assign Biometric Device</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                BIO-001 — Main Gate Entry
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Biometric Method</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Fingerprint (default)
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> GPS Tracking </span>
                                            </div>
                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>Enable GPS Tracking</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Yes
                                                            </option>
                                                            <option value="technical_issue">Yes
                                                            </option>
                                                            <option value="billing_issue">no Yes</option>
                                                            <option value="account_issue">no </option>
                                                            <option value="course_issue">yes </option>
                                                            <option value="mentor_issue">no </option>
                                                            <option value="general_query">yes </option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Tracking Type</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Working Hours Only
                                                            </option>
                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>Location Update Frequency</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Every 15 minutes
                                                            </option>

                                                            <option value="technical_issue">Manufacturing
                                                            </option>
                                                            <option value="billing_issue">Billing Issue</option>
                                                            <option value="account_issue">Account Issue</option>
                                                            <option value="course_issue">Course Issue</option>
                                                            <option value="mentor_issue">Mentor Issue</option>
                                                            <option value="general_query">General Query</option>

                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Field Employee</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                Yes
                                                            </option>

                                                            <option value="technical_issue">Yes
                                                            </option>
                                                            <option value="billing_issue">no Yes</option>
                                                            <option value="account_issue">no </option>
                                                            <option value="course_issue">yes </option>
                                                            <option value="mentor_issue">no </option>
                                                            <option value="general_query">yes </option>


                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Attendance Settings </span>
                                            </div>
                                            <div class="input-group">
                                                <label>Mark Attendance Via</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">

                                                            Biometric Device
                                                        </option>

                                                        <option value="billing_issue">Billing Issue</option>
                                                        <option value="account_issue">Account Issue</option>
                                                        <option value="course_issue">Course Issue</option>
                                                        <option value="mentor_issue">Mentor Issue</option>
                                                        <option value="general_query">General Query</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="form_group">
                                                <label>Late Arrival Threshold</label>
                                                <input type="text" value="e.g. 15 minutes">
                                            </div>
                                            <div class="input-group">
                                                <label>Overtime Tracking</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">
                                                            Yes
                                                        </option>
                                                        <option value="account_issue">No</option>

                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Login Credentials</span>
                                            </div>
                                            <div class="form_group">
                                                <label>Login Email</label>
                                                <input type="text" value="e.g. ramesh.sharma@aroraindustries.in">
                                            </div>
                                            <div class="form_group">
                                                <label>Temporary Password</label>
                                                <input type="text" value="e.g. AI@Rk2025">
                                            </div>
                                            <div class="modal_footer between">
                                                <button class="back_btn_modal" onclick="nextStep(2)">
                                                    ← Integrations & Permissions
                                                </button>

                                                <button class="submit_btn_modal" onclick="nextStep(4)">
                                                    Submit →
                                                </button>

                                            </div>
                                        </div>
                                        <!-- STEP 4 -->
                                        <div class="step_content modal-body_child_title" id="step4">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> API & Integrations
                                                </span>
                                            </div>
                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Select Fields</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Document</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    Offer Letter
                                                                </td>
                                                                <td>
                                                                    ✅ Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <g clip-path="url(#clip0_1105_3057)">
                                                                                <path
                                                                                    d="M0.75 9C0.75 9 3.75 3 9 3C14.25 3 17.25 9 17.25 9C17.25 9 14.25 15 9 15C3.75 15 0.75 9 0.75 9Z"
                                                                                    stroke="#007AFF" stroke-width="2"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                                <path
                                                                                    d="M9 11.25C10.2426 11.25 11.25 10.2426 11.25 9C11.25 7.75736 10.2426 6.75 9 6.75C7.75736 6.75 6.75 7.75736 6.75 9C6.75 10.2426 7.75736 11.25 9 11.25Z"
                                                                                    stroke="#007AFF" stroke-width="2"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round" />
                                                                            </g>
                                                                            <defs>
                                                                                <clipPath id="clip0_1105_3057">
                                                                                    <rect width="18" height="18"
                                                                                        fill="white" />
                                                                                </clipPath>
                                                                            </defs>
                                                                        </svg>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Aadhar Card
                                                                </td>
                                                                <td>
                                                                    ⚠️ Not Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M15.75 11.25V14.25C15.75 14.6478 15.592 15.0294 15.3107 15.3107C15.0294 15.592 14.6478 15.75 14.25 15.75H3.75C3.35218 15.75 2.97064 15.592 2.68934 15.3107C2.40804 15.0294 2.25 14.6478 2.25 14.25V11.25"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M12.75 6L9 2.25L5.25 6"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M9 2.25V11.25" stroke="#007AFF"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    PAN Card
                                                                </td>
                                                                <td>
                                                                    ⚠️ Not Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M15.75 11.25V14.25C15.75 14.6478 15.592 15.0294 15.3107 15.3107C15.0294 15.592 14.6478 15.75 14.25 15.75H3.75C3.35218 15.75 2.97064 15.592 2.68934 15.3107C2.40804 15.0294 2.25 14.6478 2.25 14.25V11.25"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M12.75 6L9 2.25L5.25 6"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M9 2.25V11.25" stroke="#007AFF"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    10th Marksheet
                                                                </td>
                                                                <td>
                                                                    ⚠️ Not Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M15.75 11.25V14.25C15.75 14.6478 15.592 15.0294 15.3107 15.3107C15.0294 15.592 14.6478 15.75 14.25 15.75H3.75C3.35218 15.75 2.97064 15.592 2.68934 15.3107C2.40804 15.0294 2.25 14.6478 2.25 14.25V11.25"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M12.75 6L9 2.25L5.25 6"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M9 2.25V11.25" stroke="#007AFF"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Bank Account DetailsF
                                                                </td>
                                                                <td>
                                                                    ⚠️ Not Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M15.75 11.25V14.25C15.75 14.6478 15.592 15.0294 15.3107 15.3107C15.0294 15.592 14.6478 15.75 14.25 15.75H3.75C3.35218 15.75 2.97064 15.592 2.68934 15.3107C2.40804 15.0294 2.25 14.6478 2.25 14.25V11.25"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M12.75 6L9 2.25L5.25 6"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M9 2.25V11.25" stroke="#007AFF"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Previous Employment Letter
                                                                </td>
                                                                <td>
                                                                    ⚠️ Not Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M15.75 11.25V14.25C15.75 14.6478 15.592 15.0294 15.3107 15.3107C15.0294 15.592 14.6478 15.75 14.25 15.75H3.75C3.35218 15.75 2.97064 15.592 2.68934 15.3107C2.40804 15.0294 2.25 14.6478 2.25 14.25V11.25"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M12.75 6L9 2.25L5.25 6"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M9 2.25V11.25" stroke="#007AFF"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Passport Size Photo
                                                                </td>
                                                                <td>
                                                                    ⚠️ Not Uploaded
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M15.75 11.25V14.25C15.75 14.6478 15.592 15.0294 15.3107 15.3107C15.0294 15.592 14.6478 15.75 14.25 15.75H3.75C3.35218 15.75 2.97064 15.592 2.68934 15.3107C2.40804 15.0294 2.25 14.6478 2.25 14.25V11.25"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M12.75 6L9 2.25L5.25 6"
                                                                                stroke="#007AFF" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M9 2.25V11.25" stroke="#007AFF"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                    
                                            <div class="modal_footer between">
                                                <button class="back_btn_modal" onclick="nextStep(3)">
                                                ← Attendance & Tracking
                                                </button>

                                                <button class="submit_btn_modal"
                                                    onclick="submitCompanyForm(); openModal();">
                                                    Submit → 
                                                </button>
                                            </div>







                                        </div>

                                    </div>
                                </div>

                                <div class="table_container_box">
                                    <h2 class="table-title">Employees Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Employee ID</th>
                                                    <th> Name</th>
                                                    <th>Designation</th>
                                                    <th>Department</th>
                                                    <th>Phone</th>
                                                    <th>Biometric</th>
                                                    <th>GPS Status</th>
                                                    <th>Sales</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>✅ Enrolled</td>
                                                    <td>🏢 In Office</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-cold">Active</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>✅ Enrolled</td>
                                                    <td>🏢 In Office</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-cold">Active</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>



                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>✅ Enrolled</td>
                                                    <td>📍 On Field</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-cold">Active</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>


                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>❌ Not Enrolled</td>
                                                    <td>📍 On Field</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-cold">Active</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>✅ Enrolled</td>
                                                    <td>📍 On Field</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-new">Inactive</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>✅ Enrolled</td>
                                                    <td>📍 On Field</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-new">Inactive</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>EMP-0401</td>
                                                    <td>Ramesh Arora</td>
                                                    <td>Managing Director</td>
                                                    <td>Management</td>
                                                    <td>+91 98100 44321</td>
                                                    <td>✅ Enrolled</td>
                                                    <td>📍 On Field</td>
                                                    <td>₹1,24,000</td>
                                                    <td><span class="status-badge status-cold">Active</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="handleEdit()">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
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



                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content content_boxess">
                                        <div class="overflow-hiddenderft">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3>Rakesh Sharma EMP-0403</h3>
                                                    <p>Sales Executive · Sales Department</p>
                                                </div>
                                                <button class="dropbtn">...</button>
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
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Full Name</td>
                                                                    <td>Rakesh Sharma</td>

                                                                </tr>
                                                                <tr>
                                                                    <td>Employee ID</td>
                                                                    <td>EMP-0403</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Date of Birth</td>
                                                                    <td>12 August 1994</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Gender</td>
                                                                    <td>Male</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Phone</td>
                                                                    <td>+91 97110 23456
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>rakesh.sharma@example.com</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Address</td>
                                                                    <td>House 14, Sector 22, Ludhiana, Punjab — 141003
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Aadhar Number</td>
                                                                    <td>XXXX XXXX 4521</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Sales Performance</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Metric</th>
                                                                    <th>Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>

                                                                        Sales This Month

                                                                    </td>
                                                                    <td>
                                                                        ₹1,24,000
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>

                                                                        Monthly Target

                                                                    </td>
                                                                    <td>
                                                                        ₹1,00,000
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Achievement %</td>
                                                                    <td>124% ✅</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Total Deals Closed This Month</td>
                                                                    <td>18</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Avg Deal Value</td>
                                                                    <td>₹6,888</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Best Month Ever</td>
                                                                    <td>December 2024 — ₹1,38,400</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Consecutive Target Achieved</td>
                                                                    <td>4 months</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Month on Month Performance</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Month</th>
                                                                    <th>Target</th>
                                                                    <th>Sales</th>
                                                                    <th>Achievement</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>January 2025</td>
                                                                    <td>₹90,000</td>
                                                                    <td>₹84,200</td>
                                                                    <td>93.6%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>January 2025</td>
                                                                    <td>₹90,000</td>
                                                                    <td>₹84,200</td>
                                                                    <td>93.6%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>January 2025</td>
                                                                    <td>₹90,000</td>
                                                                    <td>₹84,200</td>
                                                                    <td>93.6%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="btn_wrapper_fildsimg">
                                                        <button class="custom_btn">View Full Sales Report</button>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">This Month's Attendance Log</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Date</th>
                                                                    <th>Check-in</th>
                                                                    <th>Check-out</th>
                                                                    <th>Hours Worked</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>31 Mar 2025</td>
                                                                    <td>09:02 AM</td>
                                                                    <td>—</td>
                                                                    <td>—</td>
                                                                    <td>✅ Present</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>29 Mar 2025</td>
                                                                    <td>09:28 AM</td>
                                                                    <td>06:32 PM</td>
                                                                    <td>9h 04m</td>
                                                                    <td>⚠️ Late</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>28 Mar 2025</td>
                                                                    <td>—</td>
                                                                    <td>—</td>
                                                                    <td>—</td>
                                                                    <td>🔴 Absent</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="btn_wrapper_fildsimg">
                                                        <button class="custom_btn">View Full Attendance Log</button>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets">
                                                    <h2 class="table-title">Documents</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Document</th>
                                                                    <th>Value</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Offer Letter</td>
                                                                    <td>✅ Uploaded</td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn paddings_dawn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Aadhar Card</td>
                                                                    <td>✅ Uploaded</td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn paddings_dawn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                                <tr>
                                                                    <td>PAN Card</td>
                                                                    <td>✅ Uploaded</td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn paddings_dawn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Bank Account Details</td>
                                                                    <td>✅ Uploaded</td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn paddings_dawn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                                <tr>
                                                                    <td>Previous Employment Letter</td>
                                                                    <td>✅ Uploaded</td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn paddings_dawn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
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
                    </div>
                </main>
            </div>
        </div>
    </div>
    @endsection

@push('scripts')
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/employees.js') }}"></script>
@endpush