@extends('super_admin.layout.master')

@section('content')
            
            <div class="row g-3">
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Packages & Billing</h2>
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
                                                <option selected disabled>Business Type</option>
                                                <option>Business Type</option>
                                                <option>Business Type</option>
                                                <option>Business Type</option>
                                                <option>Business Type</option>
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

                                                Add New Package
                                            </button>
                                        </div>
                                    </div>
                                </div>


                                <div id="companyModal" class="company_modal_overlay">
                                    <div class="company_modal">

                                        <!-- Header -->
                                        <div class="company_modal_header">
                                            <h3>Add New Package</h3>
                                            <button class="close_company_modal" onclick="closeCompanyModal()">×</button>
                                        </div>



                                        <!-- STEP 1 -->
                                        <div class="step_content active modal-body_child_title" id="step1">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Basic Information</span>
                                            </div>


                                            <div class="form_group">
                                                <label>Package Name</label>
                                                <input type="text" value="e.g. Enterprise, Studio Lite, Export Pro">
                                            </div>


                                            <div class="input-group">
                                                <label>Package Description</label>
                                                <div class="custom-select">
                                                    <textarea name="" rows="6" id=""></textarea>

                                                </div>
                                            </div>


                                            <div class="input-group">
                                                <label>Target Business Type</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Manufacturing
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


                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Pricing</span>
                                            </div>

                                            <div class="input-group">
                                                <label>Monthly Charge</label>
                                                <div class="custom-select">
                                                    <input type="text" placeholder="e.g. ₹9,800">
                                                </div>
                                            </div>

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Storage & Server </span>
                                            </div>




                                            <div class="input-group">
                                                <label>Storage Allotted</label>
                                                <div class="custom-select">
                                                    <input type="text" placeholder="e.g. ₹9,800">
                                                </div>
                                            </div>




                                            <div class="input-group">
                                                <label>Target Business Type</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Manufacturing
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
                                                <label>Data Archive Policy</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Auto-archive after 2 years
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
                                                <label>Archive Threshold</label>
                                                <input type="text" value="e.g. 36 GB">
                                            </div>
                                            <div class="form_group">
                                                <label>Max Users / Employees</label>
                                                <input type="text" value="e.g. 60">
                                            </div>

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Storage & Server </span>
                                            </div>


                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Select Fields</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Integration</th>
                                                                <th>Include in Package</th>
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
                                                                    Custom Third-Party API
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
                                                                <th>Feature</th>
                                                                <th>Include in Package</th>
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
                                                            <tr>
                                                                <td>
                                                                    Login UI Customisation
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Subdomain Creation
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Inventory Management
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Billing Management
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Auto Reply AI
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>


                                                            <tr>
                                                                <td>
                                                                    AI Suggest Reply
                                                                </td>
                                                                <td>
                                                                    <div class="togalsting" id="toggleBtn"></div>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    2-Step Authentication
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
                                                <span> Billing Settings</span>
                                            </div>
                                            <div class="input-group">
                                                <label>Default Invoice Format</label>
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
                                                <label>Billing Custom Fields</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Yes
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
                                                <label>Default Payment Terms</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            Net 30 Days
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
                                                <label>Grace Period for Overdue Payments</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                            7 days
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
                                                <label>Auto Suspend on Non Payment</label>
                                                <div class="custom-select">
                                                    <select name="issue_category">
                                                        <option value="" selected="" disabled="">
                                                      Yes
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



                                            <div class="modal_footer">
                                                <button class="next_btn_modal"  href="#" onclick="openModal()">
                                               Create Package
                                                </button>
                                            </div>

                                        </div>


                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients mb-3">
                                            <div>
                                                <p class="title">total tickets</p>
                                                <h2>84</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients mb-3">
                                            <div>
                                                <p class="title">Active Enrollments</p>
                                                <h2>148</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients mb-3">
                                            <div>
                                                <p class="title">Revenue This Month</p>
                                                <h2>₹4,12,500</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients mb-3">
                                            <div>
                                                <p class="title">Overdue Accounts </p>
                                                <h2>11</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="good_to_see_up">
                                    <div>
                                        <div class="table_container_box ">
                                            <h2 class="table-title">All Packages</h2>
                                            <div class="performance_table_main">
                                                <table class="performance_table">
                                                    <thead>
                                                        <tr>
                                                            <th>Package ID</th>
                                                            <th>Enterprise</th>
                                                            <th>Business Type</th>
                                                            <th>Monthly Charge</th>
                                                            <th>Storage</th>
                                                            <th>API Access</th>
                                                            <th>Companies Enrolled</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="packages-table-body">
                                                        <tr>
                                                            <td>PAC-101</td>
                                                            <td>Basic</td>
                                                            <td>General / Small Business</td>
                                                            <td>₹2,800</td>
                                                            <td>10 GB</td>
                                                            <td>None</td>
                                                            <td>24</td>
                                                            <td>
                                                                <div class="status_badgess_ystem">ACTIVE</div>
                                                            </td>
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
                                                            <td>PAC-101</td>
                                                            <td>Basic</td>
                                                            <td>General / Small Business</td>
                                                            <td>₹2,800</td>
                                                            <td>10 GB</td>
                                                            <td>None</td>
                                                            <td>24</td>
                                                            <td>
                                                                <div class="status_badgess_ystem">ACTIVE</div>
                                                            </td>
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
                                                            <td>PAC-101</td>
                                                            <td>Basic</td>
                                                            <td>General / Small Business</td>
                                                            <td>₹2,800</td>
                                                            <td>10 GB</td>
                                                            <td>None</td>
                                                            <td>24</td>
                                                            <td>
                                                                <div class="status_badgess_ystem">ACTIVE</div>
                                                            </td>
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
                                                            <td>PAC-101</td>
                                                            <td>Basic</td>
                                                            <td>General / Small Business</td>
                                                            <td>₹2,800</td>
                                                            <td>10 GB</td>
                                                            <td>None</td>
                                                            <td>24</td>
                                                            <td>
                                                                <div class="status_badgess_ystem">ACTIVE</div>
                                                            </td>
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
                                                            <td>PAC-101</td>
                                                            <td>Basic</td>
                                                            <td>General / Small Business</td>
                                                            <td>₹2,800</td>
                                                            <td>10 GB</td>
                                                            <td>None</td>
                                                            <td>24</td>
                                                            <td>
                                                                <div class="status_badgess_ystem">ACTIVE</div>
                                                            </td>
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
                                                            <td>PAC-101</td>
                                                            <td>Basic</td>
                                                            <td>General / Small Business</td>
                                                            <td>₹2,800</td>
                                                            <td>10 GB</td>
                                                            <td>None</td>
                                                            <td>24</td>
                                                            <td>
                                                                <div class="status_badgess_ystem">ACTIVE</div>
                                                            </td>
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
                                    </div>




                                    <div class="pagination_wrapper">
                                        <div class="pagination_container" id="pagination-controls">
                                            <button class="page_btn prev_btn">Prev</button>
                                            <button class="page_btn next_btn">Next</button>
                                        </div>
                                    </div>

                                </div>

                                <div id="viewModal" class="side-drawer side-drawerser">
                                    <div class="drawer-content">
                                        <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3>Premium Package PKG-003</h3>
                                                <p>41 companies enrolled · ₹9,800 / month</p>
                                            </div>
                                            <button class="dropbtn">...</button>
                                        </div>

                                        <div class="drawer-body  industries_spece">

                                            <div class="table_container_box active_tickets  mb-4">
                                                <h2 class="table-title">Package Overview</h2>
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
                                                                <td>
                                                                    Business Type
                                                                </td>
                                                                <td>
                                                                    Manufacturing / Pharma
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Monthly Charge
                                                                </td>
                                                                <td>
                                                                    ₹9,800
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Storage Allotted
                                                                </td>
                                                                <td>
                                                                    40 GB
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Data Archive Trigger
                                                                </td>
                                                                <td>
                                                                    After 2 years or 36 GB threshold
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Server Tier
                                                                </td>
                                                                <td>
                                                                    Shared Premium
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Created On
                                                                </td>
                                                                <td>
                                                                    05 March 2023
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card_title_ramesh mb-4">
                                                <div class="card">
                                                    <div class="card-top">
                                                        <div class="info">
                                                            <h2 class="name">Features Included</h2>
                                                        </div>
                                                        <div class="feature_wrapper_mains">
                                                            <span class="feature_tag">Biometric Sync</span>
                                                            <span class="feature_tag">GPS Tracking</span>
                                                            <span class="feature_tag">Multi-Login Control</span>
                                                            <span class="feature_tag">Employee Sale Reports</span>
                                                            <span class="feature_tag">Tally CSV Reports</span>
                                                            <span class="feature_tag">Custom Invoice Format</span>
                                                            <span class="feature_tag">Billing Field
                                                                Customisation</span>
                                                            <span class="feature_tag">Login UI Customisation</span>
                                                            <span class="feature_tag">Subdomain</span>
                                                        </div>


                                                    </div>

                                                </div>
                                            </div>

                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Billing Field Customisation</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Field Details</th>
                                                                <th>Field Type</th>
                                                                <th>Field </th>
                                                                <th>Editable </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>
                                                                    PO Number
                                                                    <a href="#">
                                                                        <svg width="16" height="16" viewBox="0 0 16 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M4.42285 10.7513L7.21162 10.7418L13.2985 4.71304C13.5374 4.47417 13.6688 4.15693 13.6688 3.81947C13.6688 3.48202 13.5374 3.16478 13.2985 2.92591L12.2962 1.92364C11.8185 1.44589 10.985 1.44842 10.511 1.92175L4.42285 7.95176V10.7513ZM11.4027 2.81721L12.4068 3.81758L11.3976 4.81732L10.3954 3.81568L11.4027 2.81721ZM5.68674 8.4788L9.49736 4.7042L10.4996 5.70646L6.68964 9.4798L5.68674 9.48296V8.4788Z"
                                                                                fill="#3B0080" />
                                                                            <path
                                                                                d="M3.1594 13.2709H12.0066C12.7037 13.2709 13.2705 12.704 13.2705 12.007V6.52929L12.0066 7.79318V12.007H5.15508C5.13865 12.007 5.12158 12.0133 5.10515 12.0133C5.0843 12.0133 5.06345 12.0076 5.04196 12.007H3.1594V3.15976H7.48632L8.75021 1.89587H3.1594C2.46236 1.89587 1.89551 2.46273 1.89551 3.15976V12.007C1.89551 12.704 2.46236 13.2709 3.1594 13.2709Z"
                                                                                fill="#3B0080" />
                                                                        </svg>
                                                                    </a>
                                                                </td>
                                                                <td>Text</td>
                                                                <td>No</td>
                                                                <td>Yes</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    GST Number
                                                                    <a href="#">
                                                                        <svg width="16" height="16" viewBox="0 0 16 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M4.42285 10.7513L7.21162 10.7418L13.2985 4.71304C13.5374 4.47417 13.6688 4.15693 13.6688 3.81947C13.6688 3.48202 13.5374 3.16478 13.2985 2.92591L12.2962 1.92364C11.8185 1.44589 10.985 1.44842 10.511 1.92175L4.42285 7.95176V10.7513ZM11.4027 2.81721L12.4068 3.81758L11.3976 4.81732L10.3954 3.81568L11.4027 2.81721ZM5.68674 8.4788L9.49736 4.7042L10.4996 5.70646L6.68964 9.4798L5.68674 9.48296V8.4788Z"
                                                                                fill="#3B0080" />
                                                                            <path
                                                                                d="M3.1594 13.2709H12.0066C12.7037 13.2709 13.2705 12.704 13.2705 12.007V6.52929L12.0066 7.79318V12.007H5.15508C5.13865 12.007 5.12158 12.0133 5.10515 12.0133C5.0843 12.0133 5.06345 12.0076 5.04196 12.007H3.1594V3.15976H7.48632L8.75021 1.89587H3.1594C2.46236 1.89587 1.89551 2.46273 1.89551 3.15976V12.007C1.89551 12.704 2.46236 13.2709 3.1594 13.2709Z"
                                                                                fill="#3B0080" />
                                                                        </svg>
                                                                    </a>
                                                                </td>
                                                                <td>Text</td>
                                                                <td>No</td>
                                                                <td>Yes</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    HSN Code
                                                                    <a href="#">
                                                                        <svg width="16" height="16" viewBox="0 0 16 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M4.42285 10.7513L7.21162 10.7418L13.2985 4.71304C13.5374 4.47417 13.6688 4.15693 13.6688 3.81947C13.6688 3.48202 13.5374 3.16478 13.2985 2.92591L12.2962 1.92364C11.8185 1.44589 10.985 1.44842 10.511 1.92175L4.42285 7.95176V10.7513ZM11.4027 2.81721L12.4068 3.81758L11.3976 4.81732L10.3954 3.81568L11.4027 2.81721ZM5.68674 8.4788L9.49736 4.7042L10.4996 5.70646L6.68964 9.4798L5.68674 9.48296V8.4788Z"
                                                                                fill="#3B0080" />
                                                                            <path
                                                                                d="M3.1594 13.2709H12.0066C12.7037 13.2709 13.2705 12.704 13.2705 12.007V6.52929L12.0066 7.79318V12.007H5.15508C5.13865 12.007 5.12158 12.0133 5.10515 12.0133C5.0843 12.0133 5.06345 12.0076 5.04196 12.007H3.1594V3.15976H7.48632L8.75021 1.89587H3.1594C2.46236 1.89587 1.89551 2.46273 1.89551 3.15976V12.007C1.89551 12.704 2.46236 13.2709 3.1594 13.2709Z"
                                                                                fill="#3B0080" />
                                                                        </svg>
                                                                    </a>
                                                                </td>
                                                                <td>Text</td>
                                                                <td>No</td>
                                                                <td>Yes</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Discount %
                                                                    <a href="#">
                                                                        <svg width="16" height="16" viewBox="0 0 16 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M4.42285 10.7513L7.21162 10.7418L13.2985 4.71304C13.5374 4.47417 13.6688 4.15693 13.6688 3.81947C13.6688 3.48202 13.5374 3.16478 13.2985 2.92591L12.2962 1.92364C11.8185 1.44589 10.985 1.44842 10.511 1.92175L4.42285 7.95176V10.7513ZM11.4027 2.81721L12.4068 3.81758L11.3976 4.81732L10.3954 3.81568L11.4027 2.81721ZM5.68674 8.4788L9.49736 4.7042L10.4996 5.70646L6.68964 9.4798L5.68674 9.48296V8.4788Z"
                                                                                fill="#3B0080" />
                                                                            <path
                                                                                d="M3.1594 13.2709H12.0066C12.7037 13.2709 13.2705 12.704 13.2705 12.007V6.52929L12.0066 7.79318V12.007H5.15508C5.13865 12.007 5.12158 12.0133 5.10515 12.0133C5.0843 12.0133 5.06345 12.0076 5.04196 12.007H3.1594V3.15976H7.48632L8.75021 1.89587H3.1594C2.46236 1.89587 1.89551 2.46273 1.89551 3.15976V12.007C1.89551 12.704 2.46236 13.2709 3.1594 13.2709Z"
                                                                                fill="#3B0080" />
                                                                        </svg>
                                                                    </a>
                                                                </td>
                                                                <td>Text</td>
                                                                <td>No</td>
                                                                <td>Yes</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Notes / Remarks
                                                                    <a href="#">
                                                                        <svg width="16" height="16" viewBox="0 0 16 16"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M4.42285 10.7513L7.21162 10.7418L13.2985 4.71304C13.5374 4.47417 13.6688 4.15693 13.6688 3.81947C13.6688 3.48202 13.5374 3.16478 13.2985 2.92591L12.2962 1.92364C11.8185 1.44589 10.985 1.44842 10.511 1.92175L4.42285 7.95176V10.7513ZM11.4027 2.81721L12.4068 3.81758L11.3976 4.81732L10.3954 3.81568L11.4027 2.81721ZM5.68674 8.4788L9.49736 4.7042L10.4996 5.70646L6.68964 9.4798L5.68674 9.48296V8.4788Z"
                                                                                fill="#3B0080" />
                                                                            <path
                                                                                d="M3.1594 13.2709H12.0066C12.7037 13.2709 13.2705 12.704 13.2705 12.007V6.52929L12.0066 7.79318V12.007H5.15508C5.13865 12.007 5.12158 12.0133 5.10515 12.0133C5.0843 12.0133 5.06345 12.0076 5.04196 12.007H3.1594V3.15976H7.48632L8.75021 1.89587H3.1594C2.46236 1.89587 1.89551 2.46273 1.89551 3.15976V12.007C1.89551 12.704 2.46236 13.2709 3.1594 13.2709Z"
                                                                                fill="#3B0080" />
                                                                        </svg>
                                                                    </a>
                                                                </td>
                                                                <td>Text</td>
                                                                <td>No</td>
                                                                <td>Yes</td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="btn_wrapper_fildsimg">
                                                    <button class="custom_btn" data-bs-toggle="modal"
                                                        data-bs-target="#staticBackdrop">Add Custom Field</button>
                                                </div>

                                            </div>

                                            <div class="table_container_box active_tickets mb-4">
                                                <h2 class="table-title">Custom Invoice Formats</h2>
                                                <div class="performance_table_main">
                                                    <table class="performance_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Format ID</th>
                                                                <th>Format Name</th>
                                                                <th>Used By </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body">
                                                            <tr>
                                                                <td>FMT-001</td>
                                                                <td>Standard GST Invoice</td>
                                                                <td>28 companies</td>
                                                            </tr>
                                                            <tr>
                                                                <td>FMT-002</td>
                                                                <td> Invoice with PO Number </td>
                                                                <td> 9 companies </td>
                                                            </tr>
                                                            <tr>
                                                                <td>FMT-003</td>
                                                                <td>Export Invoice (USD)</td>
                                                                <td> 4 companies </td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="btn_wrapper_fildsimg">
                                                    <!-- <button class="custom_btn">Create New Format</button> -->
                                                    <button class="custom_btn" onclick="openCreateModal()">Create New
                                                        Format</button>
                                                </div>
                                            </div>



                                            <div class="creat_modal-new">
                                                <div id="createModal" class="side-drawer">
                                                    <div class="drawer-content">

                                                        <div class="drawer-header create_new_format industries_ses">
                                                            <h3>Create New Format</h3>
                                                            <button onclick="closeCreateModal()">✖</button>
                                                        </div>

                                                        <div class="drawer-body industries_specesde">
                                                            <div class="section-divider section_divider_hdyt">
                                                                <span>BASIC INFO</span>
                                                            </div>
                                                            <div class="modal-body_child_title">
                                                                <div class="input-group">
                                                                    <label>Format Name</label>
                                                                    <div class="custom-select">
                                                                        <input type="text"
                                                                            placeholder="e.g. Export Invoice">
                                                                    </div>
                                                                </div>
                                                                <div class="input-group">
                                                                    <label>Format Description</label>
                                                                    <div class="custom-select">
                                                                        <textarea name="" rows="6" id=""></textarea>

                                                                    </div>
                                                                </div>

                                                                <div class="input-group">
                                                                    <label>Default Currency Dropdown</label>
                                                                    <div class="custom-select">
                                                                        <select>
                                                                            <option value="" selected="">
                                                                                e.g. ₹ INR — Indian Rupee </option>
                                                                            <option value="text">Indian Rupee</option>
                                                                            <option value="number">Indian Rupee</option>
                                                                        </select>
                                                                        <i
                                                                            class="fa-solid fa-chevron-down arrow-icon"></i>
                                                                    </div>
                                                                </div>


                                                                <div class="input-group">
                                                                    <label>Applicable Business Type</label>
                                                                    <div class="custom-select">
                                                                        <select>
                                                                            <option value="" selected="">
                                                                                e.g. ₹ INR — Indian Rupee </option>
                                                                            <option value="text">Indian Rupee</option>
                                                                            <option value="number">Indian Rupee</option>
                                                                        </select>
                                                                        <i
                                                                            class="fa-solid fa-chevron-down arrow-icon"></i>
                                                                    </div>
                                                                </div>


                                                            </div>

                                                            <div class="section-divider section_divider_hdyt">
                                                                <span>Select Fields to Include</span>
                                                            </div>





                                                            <div class="table_container_box active_tickets mb-4">
                                                                <h2 class="table-title">Select Fields </h2>
                                                                <div class="performance_table_main">
                                                                    <table class="performance_table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Field</th>
                                                                                <th>Include</th>
                                                                                <th>Required</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody id="table-body">
                                                                            <tr>
                                                                                <td>
                                                                                    Invoice Number
                                                                                </td>
                                                                                <td>
                                                                                    ✅ Always on
                                                                                </td>
                                                                                <td>-</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td>Invoice Date</td>
                                                                                <td> ✅ Always on</td>
                                                                                <td>-</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td>Client Name & Address</td>
                                                                                <td> ✅ Always on</td>
                                                                                <td>-</td>
                                                                            </tr>





                                                                            <tr>
                                                                                <td>GST Number</td>

                                                                                <td>

                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>

                                                                                </td>

                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>PO Number</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>HSN Code</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>





                                                                            <tr>
                                                                                <td>
                                                                                    Item Description
                                                                                </td>
                                                                                <td>
                                                                                    ✅ Always on
                                                                                </td>
                                                                                <td>-</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td>Quantity & Unit</td>
                                                                                <td> ✅ Always on</td>
                                                                                <td>-</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td>Rate / Unit Price</td>
                                                                                <td> ✅ Always on</td>
                                                                                <td>-</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td>Discount %</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>


                                                                            <tr>
                                                                                <td>Taxable Amount</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>



                                                                            <tr>
                                                                                <td>CGST / SGST / IGST</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Total Amount</td>
                                                                                <td> ✅ Always on</td>
                                                                                <td>-</td>
                                                                            </tr>



                                                                            <tr>
                                                                                <td>Amount in Words</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Bank Details</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox"
                                                                                                checked>
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>




                                                                            <tr>
                                                                                <td>Notes / Remarks</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>


                                                                            <tr>
                                                                                <td>Authorised Signature</td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label class="switch_on_off">
                                                                                            <input type="checkbox">
                                                                                            <span class="slider"></span>
                                                                                        </label>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>





                                                            <div class="section-divider section_divider_hdyt">
                                                                <span>Format Settings</span>
                                                            </div>





                                                            <div class="modal-body_child_title">


                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <div class="input-group">
                                                                            <label>Show Company Logo on Invoice</label>
                                                                            <div class="toggle-group"
                                                                                id="required-toggle">
                                                                                <button class="toggle-btn active"
                                                                                    data-value="yes">Yes</button>
                                                                                <button class="toggle-btn"
                                                                                    data-value="no">No</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6">
                                                                        <div class="input-group">
                                                                            <label>Show Techlipse Branding</label>
                                                                            <div class="toggle-group"
                                                                                id="editable-toggle">
                                                                                <button class="toggle-btn active"
                                                                                    data-value="yes">Yes</button>
                                                                                <button class="toggle-btn"
                                                                                    data-value="no">No</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>




                                                                <div class="input-group">
                                                                    <label>Upload logo</label>
                                                                    <div class="custom-select">
                                                                        <div class="custom-select_inputs">
                                                                            <input type="file">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="input-group">
                                                                    <label>Page Size</label>
                                                                    <div class="custom-select">
                                                                        <select>
                                                                            <option value="" disabled="" selected="">A4
                                                                                (default)</option>
                                                                            <option value="text">Text</option>
                                                                            <option value="number">Number</option>
                                                                        </select>
                                                                        <i
                                                                            class="fa-solid fa-chevron-down arrow-icon"></i>
                                                                    </div>
                                                                </div>

                                                                <div class="input-group">
                                                                    <label>Invoice Color Theme</label>
                                                                    <div class="custom-select">
                                                                        <select>
                                                                            <option>Default — White & Black</option>
                                                                            <option>Before GST Number</option>
                                                                        </select>
                                                                        <i
                                                                            class="fa-solid fa-chevron-down arrow-icon"></i>
                                                                    </div>
                                                                </div>


                                                                <div class="btn_groupdty">
                                                                    <button class="btn_outline">Preview Format</button>
                                                                    <button class="btn_filled">Save & Publish</button>
                                                                </div>

                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                </div>

                                <!-- Add Custom Field Modal start  -->
                     
                                <!-- Add Custom Field Modal start  -->

                            </div>
                        </div>
                         <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static"
                                    data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Custom Field
                                                </h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="modal-body_child_title">
                                                    <div class="input-group">
                                                        <label>FIELD TYPE</label>
                                                        <div class="custom-select">
                                                            <select>
                                                                <option value="" disabled selected>Select type</option>
                                                                <option value="text">Text</option>
                                                                <option value="number">Number</option>
                                                            </select>
                                                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="input-group">
                                                                <label>REQUIRED FIELD</label>
                                                                <div class="toggle-group" id="required-toggle">
                                                                    <button class="toggle-btn active"
                                                                        data-value="yes">Yes</button>
                                                                    <button class="toggle-btn"
                                                                        data-value="no">No</button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6">
                                                            <div class="input-group">
                                                                <label>EDITABLE BY CLIENT</label>
                                                                <div class="toggle-group" id="editable-toggle">
                                                                    <button class="toggle-btn active"
                                                                        data-value="yes">Yes</button>
                                                                    <button class="toggle-btn"
                                                                        data-value="no">No</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="input-group">
                                                        <label>FIELD POSITION DROPDOWN</label>
                                                        <div class="custom-select">
                                                            <select>
                                                                <option>After GST Number</option>
                                                                <option>Before GST Number</option>
                                                            </select>
                                                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                        </div>
                                                    </div>

                                                    <button class="save-btn">Save Field</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                    
@endsection

@push('scripts')
@push('scripts')
    <script src="{{ asset('asset/js/super-admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sa-packages-billing.js') }}"></script>
@endpush
@endpush