@extends('super_admin.layout.master')

@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="table_header_flex">
                <h2 class="main-title">All Tickets</h2>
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
                            <option selected disabled>Priority</option>
                            <option>Enterprise</option>
                            <option>Standard</option>
                            <option>Premium</option>
                            <option>Basic</option>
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
                            <p class="title">Open tickets</p>
                            <h2>27</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="card-box_clients mb-3">
                        <div>
                            <p class="title">Urgent tickets</p>
                            <h2>10</h2>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="card-box_clients mb-3">
                        <div>
                            <p class="title">Low priority ticket </p>
                            <h2>17</h2>
                        </div>

                    </div>
                </div>
            </div>
            <div class="good_to_see_up">
                <div class="btn-wrapper">
                    <button class="tab-btn active" data-tab="tab1">All Tickets</button>
                    <button class="tab-btn" data-tab="tab2">Employee Tickets</button>
                </div>
                <div class="content-wrapper_table">
                    <div class="tab-content active" id="tab1">
                        <div>
                            <div class="table_container_box table_container_title_radius">
                                <div class="performance_table_main">
                                    <table class="performance_table">
                                        <thead>
                                            <tr>
                                                <th>Company ID</th>
                                                <th>Company Name</th>
                                                <th>Issue</th>
                                                <th>Raised By</th>
                                                <th>Raised On</th>
                                                <th>Status</th>

                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            <tr>
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <th>Company ID</th>
                                                <th>Company Name</th>
                                                <th>Issue</th>
                                                <th>Raised By</th>
                                                <th>Raised On</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            <tr>
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                                                <td>#TKT-2291</td>
                                                <td>Arora Industries</td>
                                                <td>Login loop on employee panel</td>
                                                <td>Ramesh Arora</td>
                                                <td>Yesterday</td>
                                                <td>
                                                    <div class="upgred">
                                                        <button
                                                            class="urgent_active">Urgent</button>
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
                            <h3>#TKT-2291</h3>
                            <p>Today, 08:42 AM</p>
                        </div>
                        <button class="dropbtn">...</button>
                    </div>

                    <div class="drawer-body industries_ses">
                        <div class="card_title_ramesh mb-4">
                            <div class="card">
                                <div class="card-top">
                                    <div class="info">
                                        <h2 class="name">Arora Industries Pvt Ltd</h2>
                                        <p class="designation">raised by : Ramesh Arora</p>
                                    </div>
                                    <div class="upgred">
                                        <button class="urgent_active">Urgent</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card_title_ramesh mb-4">
                            <div class="card hoursing">
                                <div class="card-top">
                                    <div class="info">
                                        <h2 class="name">Total Hour taken</h2>
                                    </div>
                                    <h2 class="name">7 Hours</h2>
                                </div>

                            </div>
                        </div>

                        <div class="card_title_ramesh mb-4">
                            <div class="card">
                                <div class="card-top">
                                    <div class="info">
                                        <h2 class="name">Issue Description</h2>
                                        <p class="designation">"Since this morning our employees are
                                            getting stuck in a login loop on the employee panel.
                                            They enter credentials, the page refreshes but does not
                                            log in. This is happening on both mobile and desktop.
                                            Approximately 35 out of 42 employees are affected.
                                            Business operations are currently halted."</p>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="table_container_box active_tickets">
                            <h2 class="table-title">Internal Notes</h2>
                            <div class="performance_table_main">
                                <table class="performance_table">
                                    <thead>
                                        <tr>
                                            <th>Note Details</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body">
                                        <tr>
                                            <td>

                                                <div class="tickets_dd">
                                                    <h5>Checked server logs — session token expiry
                                                        set <br>incorrectly after last night's cron
                                                        run</h5>
                                                    <p>Added by <span> : </span> Techlipse Dev</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tickets_dd ">
                                                    <h5>Today</h5>
                                                    <h5>09:20 AM</h5>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                                <div class="tickets_dd">
                                                    <h5>Checked server logs — session token expiry
                                                        set <br>incorrectly after last night's cron
                                                        run</h5>
                                                    <p>Added by <span> : </span> Techlipse Dev</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tickets_dd ">
                                                    <h5>Today</h5>
                                                    <h5>09:20 AM</h5>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                                <div class="tickets_dd">
                                                    <h5>Checked server logs — session token expiry
                                                        set <br>incorrectly after last night's cron
                                                        run</h5>
                                                    <p>Added by <span> : </span> Techlipse Dev</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tickets_dd ">
                                                    <h5>Today</h5>
                                                    <h5>09:20 AM</h5>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                                <div class="tickets_dd">
                                                    <h5>Checked server logs — session token expiry
                                                        set <br>incorrectly after last night's cron
                                                        run</h5>
                                                    <p>Added by <span> : </span> Techlipse Dev</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tickets_dd ">
                                                    <h5>Today</h5>
                                                    <h5>09:20 AM</h5>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                                <div class="tickets_dd">
                                                    <h5>Checked server logs — session token expiry
                                                        set <br>incorrectly after last night's cron
                                                        run</h5>
                                                    <p>Added by <span> : </span> Techlipse Dev</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tickets_dd ">
                                                    <h5>Today</h5>
                                                    <h5>09:20 AM</h5>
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
@push('scripts')
    <script src="{{ asset('asset/js/super-admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sa-all-tickets.js') }}"></script>
@endpush
@endpush