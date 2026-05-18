@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-0 g-md-3">
                            <div class="col-12">


                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Reports Available</p>
                                                <h2>6</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Last Sync</p>
                                                <h2>Today, 08:30 AM</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Sync Status</p>
                                                <h2>✅ Synced</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Reports Downloaded</p>
                                                <h2>14</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Tally Reports</h2>
                                    <div class="filter_group">
                                        <div class="search-boxingd">
                                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M6.41667 11.0833C8.994 11.0833 11.0833 8.994 11.0833 6.41667C11.0833 3.83934 8.994 1.75 6.41667 1.75C3.83934 1.75 1.75 3.83934 1.75 6.41667C1.75 8.994 3.83934 11.0833 6.41667 11.0833Z"
                                                    stroke="#999999" stroke-width="1.16667" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M12.2504 12.25L9.71289 9.71251" stroke="#999999"
                                                    stroke-width="1.16667" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>


                                            <input type="text" placeholder="Search">
                                        </div>
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Report Type</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                                <option>Pending</option>
                                                <option>Suspended</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>Period</option>
                                                <option>Bangalore</option>
                                                <option>Delhi</option>
                                                <option>Mumbai</option>
                                                <option>Chennai</option>
                                                <option>Kolkata</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>


                                    </div>
                                </div>

                                <div class="table_container_box">
                                    <h2 class="table-title">Tally Reports Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Report ID</th>
                                                    <th>Report Type</th>
                                                    <th>Period</th>
                                                    <th>Generated On</th>
                                                    <th>Sync Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">

                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TAL-2291</td>
                                                    <td>Sales Register</td>
                                                    <td>March 2025</td>
                                                    <td>Today, 08:30 AM</td>
                                                    <td><span class="status-badge status-cold">Synced</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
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
                                    <div class="drawer-content">
                                        <!-- <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3>Raise New Ticket</h3>
                                            </div>
                                            <button class="dropbtn">...</button>
                                        </div>
                                        <div class="drawer-body industries_ses">
                                            <div class="modal-body_child_title">
                                                <div class="input-group">
                                                    <label>Issue Title</label>
                                                    <div class="custom-select">
                                                        <input type="text">
                                                    </div>
                                                </div>

                                                <div class="input-group">
                                                    <label>Issue Description</label>
                                                    <div class="custom-select">
                                                        <textarea name="" rows="6" id=""></textarea>

                                                    </div>
                                                </div>


                                                <div class="input-group">
                                                    <label>Issue Category</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category">
                                                            <option value="" selected disabled>
                                                            </option>
                                                            <option value="technical_issue">Technical Issue</option>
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
                                                    <label>Priority</label>
                                                    <div class="custom-select">
                                                        <select name="priority">
                                                            <option value="" selected disabled></option>
                                                            <option value="low">Low</option>
                                                            <option value="medium">Medium</option>
                                                            <option value="high">High</option>
                                                            <option value="urgent">Urgent</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Attachments</label>
                                                    <div class="custom-select">
                                                        <div class="custom-select_inputs">
                                                            <input type="file">
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="btn_containers_Cancel industries_ses">
                                            <button class="btn cancel-btn" onclick="closeModal()">Cancel</button>
                                            <button class="btn save-btn">Submit Ticket</button>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
@endsection

@push('scripts')
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/tally-reports.js') }}"></script>
@endpush