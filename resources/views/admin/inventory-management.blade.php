@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-0 g-md-3">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Items

                                                </p>
                                                <h2>284</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">In Stock

                                                </p>
                                                <h2>269</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Low Stock

                                                </p>
                                                <h2>12
                                                </h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Out of Stock

                                                </p>
                                                <h2>3</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Inventory Management</h2>
                                    <div class="filter_group">
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Category</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                                <option>Pending</option>
                                                <option>Suspended</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Stock Status</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                                <option>Pending</option>
                                                <option>Suspended</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Supplier</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                                <option>Pending</option>
                                                <option>Suspended</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Date Added</option>
                                                <option>Bangalore</option>
                                                <option>Delhi</option>
                                                <option>Mumbai</option>
                                                <option>Chennai</option>
                                                <option>Kolkata</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>
                                        <div class="dropdown_wrapper">
                                            <div class="raise-button">
                                                <button onclick="openCreateInvoiceModal()"> <svg width="18" height="18"
                                                        viewBox="0 0 14 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7 2.91667V11.0833" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M2.91699 6.99998H11.0837" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    Add New Item </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="table_container_box">
                                    <h2 class="table-title"> Inventory Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>SKU</th>
                                                    <th>Item Name</th>
                                                    <th>Category</th>
                                                    <th>Supplier</th>
                                                    <th>Qty</th>
                                                    <th>Unit</th>
                                                    <th>Threshold</th>
                                                    <th>Last Restocked</th>
                                                    <th>Sync Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge status-new">Out of Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge status-new">Out of Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge status-new">Out of Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge status-new">Out of Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge medium_active">Low Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge medium_active">Low Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>


                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge  status-cold">In Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge  status-cold">In Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge  status-cold">In Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>1001</td>
                                                    <td>Industrial Bearing 6205</td>
                                                    <td>Bearings</td>
                                                    <td>Rajesh Bearings Co.</td>
                                                    <td>420</td>
                                                    <td>Pcs</td>
                                                    <td>100</td>
                                                    <td>28 Mar 2025</td>
                                                    <td><span class="status-badge  status-cold">In Stock</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#">Edit</a>
                                                                <a href="#" onclick="openModal()">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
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


                                <div id="createInvoiceModal" class="side-drawer">
                                    <div class="drawer-content">
                                        <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3>Add New Item</h3>
                                            </div>
                                            <button class="close_button" onclick="closeCreateInvoiceModal()">
                                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M1.4 14L0 12.6L5.6 7L0 1.4L1.4 0L7 5.6L12.6 0L14 1.4L8.4 7L14 12.6L12.6 14L7 8.4L1.4 14Z"
                                                        fill="black" />
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="drawer-body industries_ses">
                                            <div class="section-divider section_divider_hdyt">
                                                <span>Item Information</span>
                                            </div>
                                            <div class="modal-body_child_title">

                                                <div class="input-group">
                                                    <label>Item Name</label>
                                                    <div class="custom-select">
                                                        <input type="text" value="e.g. Industrial Bearing 6205">
                                                    </div>
                                                </div>



                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Category</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">

                                                                    </option>
                                                                    <option value="technical_issue"> Issue
                                                                    </option>
                                                                    <option value="billing_issue"> Issue
                                                                    </option>
                                                                    <option value="account_issue">Account
                                                                    </option>
                                                                    <option value="course_issue"> Issue</option>
                                                                    <option value="mentor_issue">Mentor
                                                                    </option>
                                                                    <option value="general_query">General
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Unit of Measurement</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                    </option>
                                                                    <option value="technical_issue"> Issue
                                                                    </option>
                                                                    <option value="billing_issue"> Issue
                                                                    </option>
                                                                    <option value="account_issue">Account
                                                                    </option>
                                                                    <option value="course_issue">Course
                                                                    </option>
                                                                    <option value="mentor_issue">Mentor
                                                                    </option>
                                                                    <option value="general_query">General
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>HSN Code</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                    </option>
                                                                    <option value="technical_issue"> Issue
                                                                    </option>
                                                                    <option value="billing_issue"> Issue
                                                                    </option>
                                                                    <option value="account_issue">Account
                                                                    </option>
                                                                    <option value="course_issue">Course
                                                                    </option>
                                                                    <option value="mentor_issue">Mentor
                                                                    </option>
                                                                    <option value="general_query">General
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Brand</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                    </option>
                                                                    <option value="technical_issue"> Issue
                                                                    </option>
                                                                    <option value="billing_issue"> Issue
                                                                    </option>
                                                                    <option value="account_issue">Account
                                                                    </option>
                                                                    <option value="course_issue">Course
                                                                    </option>
                                                                    <option value="mentor_issue">Mentor
                                                                    </option>
                                                                    <option value="general_query">General
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="input-group">
                                                    <label>Country of Origin</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                e.g. India
                                                            </option>
                                                            <option value="technical_issue"> Issue
                                                            </option>
                                                            <option value="billing_issue"> Issue
                                                            </option>
                                                            <option value="account_issue">Account
                                                            </option>
                                                            <option value="course_issue">Course
                                                            </option>
                                                            <option value="mentor_issue">Mentor
                                                            </option>
                                                            <option value="general_query">General
                                                            </option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Item Description</label>
                                                    <div class="custom-select">
                                                        <textarea name="" rows="6" id=""></textarea>
                                                    </div>
                                                </div>


                                                <div class="section-divider section_divider_hdyt ">
                                                    <span> Stock Details </span>
                                                </div>



                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Opening Stock Quantity</label>
                                                            <div class="custom-select">
                                                                <input type="text">
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Low Stock Threshold</label>
                                                            <div class="custom-select">
                                                                <input type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="section-divider section_divider_hdyt ">
                                                    <span> Pricing </span>
                                                </div>


                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Purchase Price</label>
                                                            <div class="custom-select">
                                                                <input type="text">
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Selling Price</label>
                                                            <div class="custom-select">
                                                                <input type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>GST Rate</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">

                                                                    </option>
                                                                    <option value="technical_issue">Technical
                                                                        Issue
                                                                    </option>
                                                                    <option value="billing_issue">Billing Issue
                                                                    </option>
                                                                    <option value="account_issue">Account Issue
                                                                    </option>
                                                                    <option value="course_issue">Course Issue
                                                                    </option>
                                                                    <option value="mentor_issue">Mentor Issue
                                                                    </option>
                                                                    <option value="general_query">General Query
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Profit Margin</label>
                                                            <div class="custom-select">
                                                                <input type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="section-divider section_divider_hdyt ">
                                                    <span> Supplier Details </span>
                                                </div>


                                                <div class="input-group">
                                                    <label>Select Existing Supplier</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected="" disabled="">
                                                                e.g. India
                                                            </option>
                                                            <option value="technical_issue">Technical
                                                                Issue
                                                            </option>
                                                            <option value="billing_issue">Billing Issue
                                                            </option>
                                                            <option value="account_issue">Account Issue
                                                            </option>
                                                            <option value="course_issue">Course Issue
                                                            </option>
                                                            <option value="mentor_issue">Mentor Issue
                                                            </option>
                                                            <option value="general_query">General Query
                                                            </option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="btn_containers_Cancel industries_ses">
                                                    <button class="btn cancel-btn"
                                                          onclick="closeCreateInvoiceModal()">Cancel</button>
                                                    <button class="btn save-btn" onclick="openModal()">Save &
                                                        Publish</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content content_boxess">
                                        <div class="overflow-hiddenderft">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3>Industrial Bearing 6205</h3>
                                                    <p>SKU-1001 · Bearings · In Stock</p>
                                                </div>
                                                <button class="dropbtn">...</button>
                                            </div>
                                            <div class="drawer-body industries_ses">
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Item Information</h2>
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
                                                                    <td>HSN Code</td>
                                                                    <td>8482</td>

                                                                </tr>
                                                                <tr>
                                                                    <td>Unit of Measurement</td>
                                                                    <td>Pieces (Pcs)</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Item Description</td>
                                                                    <td>Single row deep groove ball bearing —
                                                                        <br>suitable for high speed and low noise<br>
                                                                        applications in industrial machinery
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Brand</td>
                                                                    <td>SKF</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Country of Origin</td>
                                                                    <td>India</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Date Added</td>
                                                                    <td>Date Added</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Status</td>
                                                                    <td>✅ Active</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Stock Information</h2>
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
                                                                        Current Stock
                                                                    </td>
                                                                    <td>
                                                                        420 Pcs
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Low Stock Threshold
                                                                    </td>
                                                                    <td>
                                                                        100 Pcs
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Reorder Quantity</td>
                                                                    <td>500 Pcs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Stock Status</td>
                                                                    <td>✅ In Stock</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Last Restocked</td>
                                                                    <td>28 Mar 2025</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Restock Quantity Last Time</td>
                                                                    <td>300 Pcs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Average Monthly Consumption</td>
                                                                    <td>280 Pcs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Estimated Stock Lasts Until</td>
                                                                    <td>Approx. 24 Apr 2025</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title"> Pricing </h2>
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
                                                                        Purchase Price
                                                                    </td>
                                                                    <td>₹240 / Pcs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Selling Price
                                                                    </td>
                                                                    <td>₹310 / Pcs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Profit Margin
                                                                    </td>
                                                                    <td>29.2%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Last Purchase Price
                                                                    </td>
                                                                    <td>₹240 — 28 Mar 2025</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GST Rate</td>
                                                                    <td>18%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>HSN Code</td>
                                                                    <td>8482</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Supplier Information</h2>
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
                                                                    <td>Supplier Name</td>
                                                                    <td>Rajesh Bearings Co.</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Contact Person</td>
                                                                    <td>Rajesh Gupta</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Phone</td>
                                                                    <td>+91 98150 33241</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>rajesh@rajeshbearings.in</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Address</td>
                                                                    <td>Shop 22, Bearing Market, Ludhiana,<br> Punjab —
                                                                        141008</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Lead Time</td>
                                                                    <td>3 — 5 working days</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Payment Terms</td>
                                                                    <td>Net 15 Days</td>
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
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/inventory-management.js') }}"></script>
@endpush