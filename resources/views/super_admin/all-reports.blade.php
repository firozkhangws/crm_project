@extends('super_admin.layout.master')

@section('content')
             
    <div class="row g-3">
        <div class="col-12">
            <div class="table_header_flex">
                <h2 class="main-title">All Reports</h2>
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
                            <option selected disabled>Company</option>
                            <option>Paid</option>
                            <option>Unpaid</option>
                            <option>Overdue</option>
                        </select>
                        <i class="fa-solid fa-chevron-down custom-arrow"></i>
                    </div>

                    <div class="dropdown_wrapper">
                        <select class="filter_dropdown">
                            <option selected disabled>Date Range</option>
                            <option>India</option>
                            <option>USA</option>
                            <option>UK</option>
                            <option>UAE</option>
                        </select>
                        <i class="fa-solid fa-chevron-down custom-arrow"></i>
                    </div>
                </div>
            </div>

            <div class="good_to_see_up">
                <div class="btn-wrapper">
                    <button class="tab-btn active" data-tab="tab1">Employee Sale Reports</button>
                    <button class="tab-btn" data-tab="tab2">Tally Reports</button>
                </div>
                <div class="content-wrapper_table">
                    <div class="tab-content active" id="tab1">
                        <div>
                            <div class="table_container_box table_container_title_radius">
                                <div class="performance_table_main">
                                    <table class="performance_table">
                                        <thead>
                                            <tr>
                                                <th>Employee Name</th>
                                                <th>Company </th>
                                                <th>Designation</th>
                                                <th>Sales</th>
                                                <th>Target</th>
                                                <th>Achievement</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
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
                    </div>
                    <div class="tab-content" id="tab2">
                        <div>
                            <div class="table_container_box table_container_title_radius">
                                <div class="performance_table_main">
                                    <table class="performance_table">
                                        <thead>
                                            <tr>
                                                <th>Employee Name</th>
                                                <th>Company </th>
                                                <th>Designation</th>
                                                <th>Sales</th>
                                                <th>Target</th>
                                                <th>Achievement</th>
                                                <th>Status</th>

                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
                                                            <a href="#" onclick="handleDelete()"
                                                                class="delete-btn">Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Rakesh Sharma</td>
                                                <td>Arora Industries</td>
                                                <td>Sales Executive</td>
                                                <td>₹1,24,000</td>
                                                <td>₹1,00,000</td>
                                                <td>124%</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="achieved_active">Achieved</button>
                                                    </div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="dropdown">
                                                        <button class="dropbtn"
                                                            onclick="toggleDropdown(this)">...</button>
                                                        <div class="dropdown-content">
                                                            <a href="#"
                                                                onclick="handleEdit()">Edit</a>
                                                            <a href="#"
                                                                onclick="openModal()">View</a>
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
                    </div>
                </div>
                <div class="pagination_wrapper">
                    <div class="pagination_container" id="pagination-controls">
                        <button class="page_btn prev_btn">Prev</button>
                        <button class="page_btn next_btn">Next</button>
                    </div>
                </div>
            </div>
            <div id="viewModal" class="side-drawer">
                <div class="drawer-content">
                    <div class="drawer-header industries industries_specesde">
                        <div>
                            <h3>Rakesh Sharma — Sales Report</h3>
                            <p>Sales Executive · Arora Industries Pvt Ltd · March 2025</p>
                        </div>
                        <button class="dropbtn">...</button>
                    </div>

                    <div class="drawer-body industries_ses">

                        <div class="table_container_box active_tickets mb-4">
                            <h2 class="table-title">Employee Overview</h2>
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
                                                <div class="tickets_dd">

                                                    <p>Rakesh Sharma</p>
                                                </div>
                                            </td>
                                            <td>
                                                Rakesh Sharma
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Employee ID</p>
                                                </div>
                                            </td>
                                            <td>EMP-0412</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Designation</p>
                                                </div>
                                            </td>
                                            <td>Sales Executive</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Company</p>
                                                </div>
                                            </td>
                                            <td>Arora Industries Pvt Ltd</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Reporting Manager</p>
                                                </div>
                                            </td>
                                            <td>Ramesh Arora</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Email</p>
                                                </div>
                                            </td>
                                            <td>rakesh.sharma@aroraindustries.in</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Phone</p>
                                                </div>
                                            </td>
                                            <td>+91 97110 23456</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Report Period</p>
                                                </div>
                                            </td>
                                            <td>March 2025</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="table_container_box active_tickets">
                            <h2 class="table-title">Employee Overview</h2>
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
                                                <div class="tickets_dd">

                                                    <p>Monthly Target</p>
                                                </div>
                                            </td>
                                            <td>
                                                ₹1,00,000
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Total Sales Achieved</p>
                                                </div>
                                            </td>
                                            <td>
                                                ₹1,24,000
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Achievement %</p>
                                                </div>
                                            </td>
                                            <td>
                                                124%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Total Deals Closed</p>
                                                </div>
                                            </td>
                                            <td>
                                                18
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Avg Deal Value</p>
                                                </div>
                                            </td>
                                            <td>
                                                ₹6,888
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Highest Single Deal</p>
                                                </div>
                                            </td>
                                            <td>
                                                ₹22,500
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Lowest Single Deal</p>
                                                </div>
                                            </td>
                                            <td>
                                                ₹1,200
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="tickets_dd">
                                                    <p>Status</p>
                                                </div>
                                            </td>
                                            <td>
                                                ✅ Target Achieved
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
    <script src="{{ asset('asset/js/sa-all-reports.js') }}"></script>
@endpush
