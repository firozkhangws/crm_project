@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-0 g-md-3">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Raised</p>
                                                <h2>186</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Open</p>
                                                <h2>3</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">In Progress</p>
                                                <h2>2</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Resolved</p>
                                                <h2>9</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Invoices & Billing</h2>
                                    <div class="filter_group">
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Status</option>
                                                <option>Paid</option>
                                                <option>Pending</option>
                                                <option>Overdue</option>
                                                <option>Cancelled</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Client</option>
                                                <option>Mehta Hardware</option>
                                                <option>Sharma Traders</option>
                                                <option>Gupta Industries</option>
                                                <option>Royal Supplies</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Date Range</option>
                                                <option>Today</option>
                                                <option>This Week</option>
                                                <option>This Month</option>
                                                <option>Last 3 Months</option>
                                                <option>This Year</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Amount</option>
                                                <option>Below ₹10,000</option>
                                                <option>₹10,000 - ₹50,000</option>
                                                <option>₹50,000 - ₹1,00,000</option>
                                                <option>Above ₹1,00,000</option>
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
                                                    Create New Invoice </button>
                                            </div>
                                        </div>

                                        <div id="createInvoiceModal" class="side-drawer">
                                            <div class="drawer-content">
                                                <div class="drawer-header industries industries_specesde">
                                                    <div>
                                                        <h3>Create New Invoice</h3>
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
                                                        <span>Invoice Settings</span>
                                                    </div>
                                                    <div class="modal-body_child_title">

                                                        <div class="input-group">
                                                            <label>Invoice Format</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                        Format A — Standard GST Invoice
                                                                    </option>
                                                                    <option value="technical_issue">Technical Issue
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


                                                        <div class="row">
                                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                <div class="input-group">
                                                                    <label>Invoice Date</label>
                                                                    <div class="custom-select">
                                                                        <input type="text">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                <div class="input-group">
                                                                    <label>Due Date</label>
                                                                    <div class="custom-select">
                                                                        <input type="text">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="input-group">
                                                            <label>Payment Terms</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                        Immediate
                                                                    </option>
                                                                    <option value="technical_issue">Technical Issue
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


                                                        <div class="section-divider section_divider_hdyt ">
                                                            <span> Bill To </span>
                                                        </div>


                                                        <div class="input-group">
                                                            <label>Select Client</label>
                                                            <div class="custom-select">
                                                                <input type="text" placeholder="Search client">
                                                            </div>
                                                        </div>

                                                        <div class="section-divider section_divider_hdyt ">
                                                            <span> Invoice Items</span>
                                                        </div>

                                                        <div class="input-group input-groupsing">
                                                            <label>Items</label>

                                                            <div class="tag-box" id="tagBox">
                                                                <div class="tag">
                                                                    Item Description
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <div class="tag">
                                                                    HSN Code
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <div class="tag">
                                                                    Qty
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <div class="tag">
                                                                    Unit
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <div class="tag">
                                                                    Rate (₹)
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <div class="tag">
                                                                    Discount %
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <div class="tag">
                                                                    Taxable Amount
                                                                    <span onclick="removeTag(this)"><svg width="15"
                                                                            height="15" viewBox="0 0 12 12" fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9 3L3 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                            <path d="M3 3L9 9" stroke="white"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round" />
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <input type="text" id="tagInput" placeholder="Add Item">

                                                            </div>
                                                        </div>


                                                        <div class="section-divider section_divider_hdyt ">
                                                            <span> Tax Settings </span>
                                                        </div>

                                                        <div class="input-group">
                                                            <label>Tax Type
                                                            </label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                        CGST + SGST
                                                                    </option>
                                                                    <option value="technical_issue">CGST + SGST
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
                                                            <label>Tax Rate</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                        Tax Type
                                                                    </option>
                                                                    <option value="technical_issue">18% (default)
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
                                                            <label>Apply Tax On</label>
                                                            <div class="custom-select">
                                                                <select name="issue_category">
                                                                    <option value="" selected="" disabled="">
                                                                        All Items (default)
                                                                    </option>
                                                                    <option value="technical_issue">18% (default)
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

                                                        <div class="btn_containers_Cancel industries_ses">
                                                            <button class="btn cancel-btn">Preview Format</button>
                                                            <button class="btn save-btn" onclick="openModal()">Save & Publish</button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table_container_box">
                                    <h2 class="table-title">invoices Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Invoice ID</th>
                                                    <th> Client </th>
                                                    <th>Amount</th>
                                                    <th>Invoice Date</th>
                                                    <th>Due Date</th>
                                                    <th>Payment Mode</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                <tr>
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-new">Overdue</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-new">Overdue</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-new">Overdue</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-new">Overdue</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge medium_active">Pending</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge medium_active">Pending</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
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
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>31 Mar 2025</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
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
                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content content_boxess">
                                        <div class="overflow-hiddenderft">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3>Mehta Hardware CLI-001</h3>
                                                    <p>Mehta Hardware · ₹84,500 · Pending</p>
                                                </div>
                                                <button class="dropbtn">...</button>
                                            </div>
                                            <div class="drawer-body industries_ses">
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Invoice Information</h2>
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
                                                                    <td>Due Date</td>
                                                                    <td>05 April 2025</td>

                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Terms</td>
                                                                    <td>Net 30 Days</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Invoice Format</td>
                                                                    <td>Format B — GST Invoice with PO Number</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>PO Number</td>
                                                                    <td>PO-MH-2025-0284</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Created By</td>
                                                                    <td>Rakesh Sharma
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Approved By</td>
                                                                    <td>Ramesh Arora</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Billed To</h2>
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

                                                                        Client Name

                                                                    </td>
                                                                    <td>
                                                                        Mehta Hardware
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Contact Person
                                                                    </td>
                                                                    <td>
                                                                        Rajiv Mehta
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Address</td>
                                                                    <td>Shop 14, Focal Point Industrial Area,<br>
                                                                        Ludhiana, Punjab — 141010</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GST Number</td>
                                                                    <td>03AABCM1234F1ZK</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Phone</td>
                                                                    <td>+91 98140 22341</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>rajiv@mehtahardware.in</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title"> Billed From</h2>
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
                                                                        Company Name
                                                                    </td>
                                                                    <td>Arora Industries Pvt Ltd</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Address
                                                                    </td>
                                                                    <td>Plot 14, Industrial Area Phase 2,<br> Ludhiana,
                                                                        Punjab — 141003</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        GST Number
                                                                    </td>
                                                                    <td>03AABCM1234F1ZK</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Phone
                                                                    </td>
                                                                    <td>+91 98140 22341</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>rajiv@mehtahardware.in</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>



                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Invoice Summary</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Item Description</th>
                                                                    <th>Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>

                                                                    <td>Hydraulic Oil 68 Grade <span
                                                                            class="garades">40pcs</span></td>
                                                                    <td>₹8,550</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Industrial Bearing 6205 <span
                                                                            class="garades">200pcs</span></td>
                                                                    <td>₹62,000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Industrial Grease 5kg <span
                                                                            class="garades">10pcs</span></td>
                                                                    <td>₹5,000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">Subtotal</span>
                                                                    </td>
                                                                    <td>₹75,550</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">CGST 9%</span>
                                                                    </td>
                                                                    <td>₹6,759</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">SGST 9%</span>
                                                                    </td>
                                                                    <td>₹6,759</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">Discount</span>
                                                                    </td>
                                                                    <td>— ₹450</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">Total Amount</span>
                                                                    </td>
                                                                    <td>₹88,500</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Payment Details</h2>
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

                                                                    <td>Amount Due</td>
                                                                    <td>₹84,500</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Mode</td>
                                                                    <td>Bank Transfer</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Bank Name</td>
                                                                    <td>Punjab National Bank</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Account Number</td>
                                                                    <td>XXXX XXXX 4821</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>IFSC Code</td>
                                                                    <td>PUNB0141000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Status</td>
                                                                    <td>⏳ Pending</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Due Date</td>
                                                                    <td>05 April 2025</td>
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
                </div>
@endsection

@push('scripts')
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/invoices-billing.js') }}"></script>
@endpush