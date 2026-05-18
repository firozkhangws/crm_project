@extends('super_admin.layout.master')

@section('content')
    <style>
        .page_btn {
            padding: 8px 14px;
            margin: 0 4px;
            border: none;
            cursor: pointer;
            background: #eee;
            border-radius: 4px;
        }

        .page_btn.active {
            background: #007bff;
            color: white;
        }

        .page_btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
    <div class="row g-3">


                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">All Companies</h2>
                                    <div class="filter_group">
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Status</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                                <option>Pending</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Package</option>
                                                <option>Enterprise</option>
                                                <option>Standard</option>
                                                <option>Premium</option>
                                                <option>Basic</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Payment</option>
                                                <option>Paid</option>
                                                <option>Unpaid</option>
                                                <option>Overdue</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Country</option>
                                                <option>India</option>
                                                <option>USA</option>
                                                <option>UK</option>
                                                <option>UAE</option>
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
                                                Add new companies</button>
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

                                        <!-- Steps -->
                                        <!-- STEP TABS -->

                                        <div class="step_tabs">

                                            <div class="step_item active completed" id="stepTab1">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Basic Info
                                            </div>

                                            <div class="step_item" id="stepTab2">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Package & Billing
                                            </div>

                                            <div class="step_item" id="stepTab3">
                                                <span class="step_icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                Integrations
                                            </div>

                                        </div>

                                        <!-- STEP 1 -->
                                        <div class="step_content active modal-body_child_title" id="step1">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Company Details</span>
                                            </div>


                                            <div class="form_group">
                                                <label>Company Name</label>
                                                <input type="text" value="Arora Industries">
                                            </div>


                                            <div class="input-group">
                                                <label>Industry</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Format A — Standard GST Invoice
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
                                                <label>GST Number</label>
                                                <div class="custom-select">
                                                    <input type="text" placeholder="Search client">
                                                </div>
                                            </div>

                                            <div class="form_group">
                                                <label>PAN Number</label>
                                                <input type="text" value="AAEPM0111C">
                                            </div>

                                            <div class="form_group">
                                                <label>Company Address</label>
                                                <input type="text" value="Delhi India">
                                            </div>

                                            <div class="grid_2">


                                                <div class="input-group">
                                                    <label>Country</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                India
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
                                            </div>

                                            <div class="grid_2">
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

                                                <div class="form_group">
                                                    <label>Pincode</label>
                                                    <input type="text" value="110003">
                                                </div>
                                            </div>

                                            <div class="form_group">
                                                <label>Website</label>
                                                <input type="text" value="www.aroraindustries.in">
                                            </div>

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Primary Contact Person</span>
                                            </div>

                                            <div class="form_group">
                                                <label>Contact Person Name</label>
                                                <input type="text" value="Ramesh Arora">
                                            </div>

                                            <div class="form_group">
                                                <label>Designation</label>
                                                <input type="text" value="Managing Director">
                                            </div>

                                            <div class="form_group">
                                                <label>Phone</label>
                                                <input type="text" value="+91 98100 44321">
                                            </div>

                                            <div class="form_group">
                                                <label>Alternate Phone</label>
                                                <input type="text" value="+91 97110 55432">
                                            </div>

                                            <div class="form_group">
                                                <label>Email</label>
                                                <input type="email" value="ramesh@aroraindustries.in">
                                            </div>

                                            <div class="modal_footer">
                                                <button class="next_btn_modal" onclick="nextStep(2)">
                                                    Package & Billing →
                                                </button>
                                            </div>

                                        </div>

                                        <!-- STEP 2 -->
                                        <div class="step_content modal-body_child_title" id="step2">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span>Select Package </span>
                                            </div>
                                            <div class="input-group">
                                                <label>Choose Plan</label>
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

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span>Billing Details </span>
                                            </div>






                                            <div class="input-group">
                                                <label>Billing Cycle</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">Monthly</option>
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
                                                <label>Billing Start Date</label>
                                                <input type="date">
                                            </div>

                                            <div class="form_group">
                                                <label>First Invoice Date</label>
                                                <input type="date">
                                            </div>



                                            <div class="input-group">
                                                <label>Payment Mode</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">Bank Transfer</option>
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
                                                <span>Storage Allocation </span>
                                            </div>

                                            <div class="form_group">
                                                <label>Storage Allotted</label>
                                                <input type="text" value="50 GB">
                                            </div>




                                            <div class="input-group">
                                                <label>Data Archive Policy</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">Auto archive after 2 years
                                                        </option>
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
                                                <label>Archive Threshold</label>
                                                <input type="text">
                                            </div>





                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Invoice Format </span>
                                            </div>


                                            <div class="input-group">
                                                <label>Select Invoice Format</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">Format A — Standard GST Invoice
                                                        </option>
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
                                                <label>Archive Threshold</label>
                                                <select>
                                                    <option>GST Invoice</option>
                                                </select>
                                            </div>

                                            <div class="modal_footer between">
                                                <button class="back_btn_modal" onclick="nextStep(1)">
                                                    ← Integrations & Permissions
                                                </button>

                                                <button class="next_btn_modal" onclick="nextStep(3)">
                                                    Integrations →
                                                </button>
                                            </div>

                                        </div>

                                        <!-- STEP 3 -->
                                        <div class="step_content modal-body_child_title" id="step3">
                                            <!-- <div class="integration_box">
                                                <h4>API & Integrations</h4>

                                                <div class="switch_row">
                                                    <span>Tally API</span>
                                                    <input type="checkbox" checked>
                                                </div>

                                                <div class="switch_row">
                                                    <span>WhatsApp Messaging</span>
                                                    <input type="checkbox" checked>
                                                </div>

                                                <div class="switch_row">
                                                    <span>Instagram API</span>
                                                    <input type="checkbox" checked>
                                                </div>
                                            </div> -->

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> API & Integrations </span>
                                            </div>

                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Select Fields</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Field</th>
                                                                <th>Required</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>
                                                                    Tally API
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    WhatsApp Messaging
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Instagram API
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    Instagram API
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>


                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Feature Permissions </span>
                                            </div>

                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Select Fields</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Field</th>
                                                                <th>Required</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>
                                                                    Biometric Sync
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    GPS Tracking
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Multi-Login Control
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    Employee Sale Reports
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Tally CSV Reports
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Custom Invoice Format
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    Billing Field Customisation
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>



                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Security Settings </span>
                                            </div>

                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Select Fields</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Field</th>
                                                                <th>Required</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>
                                                                    2-Step Authentication
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    Multi-Login Control
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>


                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Security Settings </span>
                                            </div>




                                            <div class="input-group">
                                                <label>Assign Server</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="technical_issue">IN-MUM-01 · India Mumbai ·
                                                            Dedicated · Load 58% ✅
                                                        </option>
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
                                                <label>Server Tier</label>
                                                <input type="text">
                                            </div>

                                            <div class="modal_footer between">
                                                <button class="back_btn_modal" onclick="nextStep(2)">
                                                    ← Integrations & Permissions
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
                                    <h2 class="table-title">Active Tickets</h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Company ID</th>
                                                    <th>Company Name</th>
                                                    <th>Contact Person</th>
                                                    <th>Employees</th>
                                                    <th>Package</th>
                                                    <th>Charge</th>
                                                    <th>Allotted</th>
                                                    <th>Used</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="companies-table-body">
                                                <tr>
                                                    <td>CMP-202</td>
                                                    <td>Sunrise Logistics</td>
                                                    <td>Karan Mehta</td>
                                                    <td>18</td>
                                                    <td>Standard</td>
                                                    <td>₹5,500</td>
                                                    <td>20 GB</td>
                                                    <td>11.4 GB</td>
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
                                                    <td>CMP-203</td>
                                                    <td>MegaMart Pvt Ltd</td>
                                                    <td>Sunita Verma</td>
                                                    <td>95</td>
                                                    <td>Enterprise</td>
                                                    <td>₹18,000</td>
                                                    <td>100 GB</td>
                                                    <td>74.6 GB</td>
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
                                                    <td>CMP-204</td>
                                                    <td>Bharat Pharma</td>
                                                    <td>Devraj Patel</td>
                                                    <td>60</td>
                                                    <td>Premium</td>
                                                    <td>₹9,800</td>
                                                    <td>40 GB</td>
                                                    <td>37.8 GB</td>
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
                                                    <td>CMP-206</td>
                                                    <td>GreenTech Solutions</td>
                                                    <td>Priya Sharma</td>
                                                    <td>25</td>
                                                    <td>Basic</td>
                                                    <td>₹8,500</td>
                                                    <td>30 GB</td>
                                                    <td>19.3 GB</td>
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
                                                    <td>CMP-207</td>
                                                    <td>DataFlow Analytics</td>
                                                    <td>Vikram Singh</td>
                                                    <td>25</td>
                                                    <td>Standard</td>
                                                    <td>₹2,800</td>
                                                    <td>10 GB</td>
                                                    <td>6.4 GB</td>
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
                                                    <td>CMP-208</td>
                                                    <td>SteelCorp Ltd</td>
                                                    <td>Neha Kapoor</td>
                                                    <td>25</td>
                                                    <td>Premium</td>
                                                    <td>₹5,500</td>
                                                    <td>20 GB</td>
                                                    <td>13.7 GB</td>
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
                                                    <td>CMP-209</td>
                                                    <td>SoftTech Dynamics</td>
                                                    <td>Amit Kumar</td>
                                                    <td>25</td>
                                                    <td>Enterprise</td>
                                                    <td>₹2,800</td>
                                                    <td>10 GB</td>
                                                    <td>0.3 GB</td>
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
                                                    <td>CMP-210</td>
                                                    <td>InnoVision Systems</td>
                                                    <td>Anjali Reddy</td>
                                                    <td>25</td>
                                                    <td>Standard</td>
                                                    <td>₹9,800</td>
                                                    <td>40 GB</td>
                                                    <td>22.5 GB</td>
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
                                    <div class="drawer-content">
                                        <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3>Arora Industries Pvt Ltd</h3>
                                                <p>Active since 12 Jan 2023 · Enterprise Package</p>
                                            </div>
                                            <!-- <button class="dropbtn">...</button> -->
                                        </div>

                                        <div class="drawer-body industries_ses">
                                            <div class="card_title_ramesh mb-4">
                                                <div class="card">
                                                    <div class="card-top">
                                                        <div class="info">
                                                            <h2 class="name">Ramesh Arora</h2>
                                                            <p class="designation">MANAGING DIRECTOR</p>
                                                        </div>
                                                        <div class="status-badge">ACTIVE</div>
                                                    </div>

                                                    <hr class="divider">

                                                    <div class="card-bottom">
                                                        <div class="phone">+91 98100 44321</div>
                                                        <div class="vertical-line">|</div>
                                                        <div class="email">RAMESH@ARORAINDUSTRIES.IN</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Active Tickets</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Company ID</th>
                                                                <th>Company Name</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>Company ID</td>
                                                                <td>50 GB</td>

                                                            </tr>
                                                            <tr>
                                                                <td>Space Used</td>
                                                                <td>38.2 GB</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Storage Status</td>
                                                                <td>76% used — monitor closely</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Server Region</td>
                                                                <td>India — Mumbai</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Data Archive Policy</td>
                                                                <td>Auto-archive after 2 years or 45 GB threshold</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Last Archive Run</td>
                                                                <td>15 Feb 2025</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="table_container_box active_tickets">
                                                <h2 class="table-title">Tickets</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Issue Details</th>
                                                                <th>Priority</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>


                                                                    <div class="tickets_dd">
                                                                        <h5>Login loop on employee panel</h5>
                                                                        <p>#TKT-2291 <span>.</span>14 Mar 2025</p>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="upgred">
                                                                        <button class="urgent_active">Urgent</button>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>


                                                                    <div class="tickets_dd">
                                                                        <h5>Tally sync not reflecting</h5>
                                                                        <p>#TKT-2291 <span>.</span>14 Mar 2025</p>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="upgred">
                                                                        <button class="urgent_active">Urgent</button>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="tickets_dd">
                                                                        <h5>Biometric device not syncing</h5>
                                                                        <p>#TKT-2291 <span>.</span>14 Mar 2025</p>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="upgred">
                                                                        <button class="medium_active">Medium</button>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="tickets_dd">
                                                                        <h5>Invoice format not saving</h5>
                                                                        <p>#TKT-2291 <span>.</span>14 Mar 2025</p>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="upgred">
                                                                        <button class="medium_active">Medium</button>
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
               
@endsection

@push('scripts')
    <script src="{{ asset('asset/js/super-admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sa-companies.js') }}"></script>
@endpush