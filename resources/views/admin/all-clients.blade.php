@extends('super_admin.layout.master')

@section('content')

                        <div class="row g-3">
                            <div class="col-12">


                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Clients</p>
                                                <h2>{{ $totalClients }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Active</p>
                                                <h2>{{ $activeClients }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Prospects</p>
                                                <h2>{{ $prospects }}</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Revenue This Month</p>
                                                <h2>{{ $revenueThisMonth }}</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">All Clients</h2>
                                    <form class="filter_group" action="{{ route('admin.all_clients') }}" method="GET">
                                        <div class="dropdown_wrapper">
                                            <select name="status" class="filter_dropdown" onchange="this.form.submit()">
                                                <option value="" {{ request('status') == '' ? 'selected' : '' }} disabled>Status</option>
                                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Suspended" {{ request('status') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select name="city" class="filter_dropdown" onchange="this.form.submit()">
                                                <option value="" {{ request('city') == '' ? 'selected' : '' }} disabled>City</option>
                                                <option value="Jaipur" {{ request('city') == 'Jaipur' ? 'selected' : '' }}>Jaipur</option>
                                                <option value="Ludhiana" {{ request('city') == 'Ludhiana' ? 'selected' : '' }}>Ludhiana</option>
                                                <option value="Delhi" {{ request('city') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                                <option value="Mumbai" {{ request('city') == 'Mumbai' ? 'selected' : '' }}>Mumbai</option>
                                                <option value="Bangalore" {{ request('city') == 'Bangalore' ? 'selected' : '' }}>Bangalore</option>
                                                <option value="Chennai" {{ request('city') == 'Chennai' ? 'selected' : '' }}>Chennai</option>
                                                <option value="Kolkata" {{ request('city') == 'Kolkata' ? 'selected' : '' }}>Kolkata</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                        <div class="dropdown_wrapper">
                                            <select name="category" class="filter_dropdown" onchange="this.form.submit()">
                                                <option value="" {{ request('category') == '' ? 'selected' : '' }} disabled>Category</option>
                                                <option value="Dealer" {{ request('category') == 'Dealer' ? 'selected' : '' }}>Dealer</option>
                                                <option value="Distributor" {{ request('category') == 'Distributor' ? 'selected' : '' }}>Distributor</option>
                                                <option value="Retailer" {{ request('category') == 'Retailer' ? 'selected' : '' }}>Retailer</option>
                                                <option value="Technology" {{ request('category') == 'Technology' ? 'selected' : '' }}>Technology</option>
                                                <option value="Business" {{ request('category') == 'Business' ? 'selected' : '' }}>Business</option>
                                                <option value="Education" {{ request('category') == 'Education' ? 'selected' : '' }}>Education</option>
                                                <option value="Health" {{ request('category') == 'Health' ? 'selected' : '' }}>Health</option>
                                                <option value="Finance" {{ request('category') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>
                                        
                                        <div class="dropdown_wrapper">
                                            <select name="date_added" class="filter_dropdown" onchange="this.form.submit()">
                                                <option value="" {{ request('date_added') == '' ? 'selected' : '' }} disabled>Date Added</option>
                                                <option value="Today" {{ request('date_added') == 'Today' ? 'selected' : '' }}>Today</option>
                                                <option value="Yesterday" {{ request('date_added') == 'Yesterday' ? 'selected' : '' }}>Yesterday</option>
                                                <option value="Last 7 Days" {{ request('date_added') == 'Last 7 Days' ? 'selected' : '' }}>Last 7 Days</option>
                                                <option value="Last 30 Days" {{ request('date_added') == 'Last 30 Days' ? 'selected' : '' }}>Last 30 Days</option>
                                                <option value="Custom Range" {{ request('date_added') == 'Custom Range' ? 'selected' : '' }}>Custom Range</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>
                                        
                                        <div class="dropdown_wrapper">
                                            <button type="button" class="employee_button" onclick="openCompanyModal()">
                                                <svg width="18" height="18" viewBox="0 0 14 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7 2.91667V11.0833" stroke="white" stroke-width="1.16667"
                                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M2.91675 6.99998H11.0834" stroke="white"
                                                        stroke-width="1.16667" stroke-linecap="round"
                                                        stroke-linejoin="round"></path>
                                                </svg>
                                                Add new client</button>
                                        </div>
                                    </form>
                                </div>







                                <div id="companyModal" class="company_modal_overlay">
                                    <div class="company_modal">

                                        <form id="clientForm" action="{{ route('clients.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="client_id" id="client_id_hidden">
                                        <!-- Header -->
                                        <div class="company_modal_header">
                                            <h3 id="modal_title">Add New Client</h3>
                                            <button type="button" class="close_company_modal" onclick="closeCompanyModal()">×</button>
                                        </div>

                                        <div class="step_content active modal-body_child_title">
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Basic Information</span>
                                            </div>

                                            <div class="form_group">
                                                <label>Client / Party Name <span class="text-danger">*</span></label>
                                                <input type="text" name="client_name" id="client_name" placeholder="e.g. Mehta Hardware">
                                                <span class="text-danger error-text client_name_error"></span>
                                            </div>



                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>Category</label>
                                                    <div class="custom-select">
                                                        <select name="category" id="category">
                                                            <option value="" selected="" disabled="">Select Category</option>
                                                            <option value="Dealer">Dealer</option>
                                                            <option value="Distributor">Distributor</option>
                                                            <option value="Retailer">Retailer</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Industry / Business Type</label>
                                                    <div class="custom-select">
                                                        <select name="industry" id="industry">
                                                            <option value="" selected="" disabled="">Select Industry</option>
                                                            <option value="Industrial Supplies">Industrial Supplies</option>
                                                            <option value="Manufacturing">Manufacturing</option>
                                                            <option value="Technology">Technology</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <label>Website</label>
                                                <div class="custom-select">
                                                    <input type="text" name="website" id="website" placeholder="e.g. www.mehtahardware.in">
                                                </div>
                                            </div>

                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Contact Details </span>
                                            </div>


                                            <div class="form_group">
                                                <label>Contact Person Name</label>
                                                <input type="text" name="contact_person" id="contact_person" placeholder="e.g. Rajiv Mehta">
                                            </div>

                                            <div class="form_group">
                                                <label>Designation</label>
                                                <input type="text" name="designation" id="designation" placeholder="e.g. Owner, Purchase Manager, Director">
                                            </div>
                                            <div class="form_group">
                                                <label>Primary Phone <span class="text-danger">*</span></label>
                                                <input type="text" name="primary_phone" id="primary_phone" placeholder="e.g. +91 98140 22341">
                                                <span class="text-danger error-text primary_phone_error"></span>
                                            </div>
                                            <div class="form_group">
                                                <label>Alternate Phone</label>
                                                <input type="text" name="alternate_phone" id="alternate_phone" placeholder="e.g. +91 97230 11230">
                                            </div>
                                            <div class="form_group">
                                                <label>Email</label>
                                                <input type="email" name="email" id="email" placeholder="e.g. rajiv@mehtahardware.in">
                                                <span class="text-danger error-text email_error"></span>
                                            </div>


                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Address</span>
                                            </div>

                                            <div class="form_group">
                                                <label>Office / Shop Address</label>
                                                <input type="text" name="address" id="address" placeholder="e.g. House 14, Sector 22">
                                            </div>

                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>Country</label>
                                                    <div class="custom-select">
                                                        <select name="country" id="country">
                                                            <option value="" selected="" disabled="">Select Country</option>
                                                            <option value="India">India</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>State</label>
                                                    <div class="custom-select">
                                                        <select name="state" id="state">
                                                            <option value="" selected="" disabled="">Select State</option>
                                                            <option value="Rajasthan">Rajasthan</option>
                                                            <option value="Punjab">Punjab</option>
                                                            <option value="Delhi">Delhi</option>
                                                            <option value="Maharashtra">Maharashtra</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid_2">
                                                <div class="input-group">
                                                    <label>City <span class="text-danger">*</span></label>
                                                    <div class="custom-select">
                                                        <select name="city" id="city">
                                                            <option value="" selected="" disabled="">Select City</option>
                                                            <option value="Jaipur">Jaipur</option>
                                                            <option value="Ludhiana">Ludhiana</option>
                                                            <option value="Delhi">Delhi</option>
                                                            <option value="Mumbai">Mumbai</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                        <span class="text-danger error-text city_error"></span>
                                                    </div>
                                                </div>
                                                <div class="form_group">
                                                    <label>Pincode</label>
                                                    <input type="text" name="pincode" id="pincode" placeholder="e.g. 302001">
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Business & Tax Details </span>
                                            </div>
                                            <div class="form_group">
                                                <label>GST Number</label>
                                                <input type="text" name="gst_number" id="gst_number" placeholder="e.g. 03AABCM1234F1ZK">
                                            </div>

                                            <div class="form_group">
                                                <label>PAN Number</label>
                                                <input type="text" name="pan_number" id="pan_number" placeholder="e.g. AABCM1234F">
                                            </div>
                                            <div class="input-group">
                                                <label>GST Type</label>
                                                <div class="custom-select">
                                                    <select name="gst_type" id="gst_type">
                                                        <option value="" selected="" disabled="">Select GST Type</option>
                                                        <option value="Registered — Regular">Registered — Regular</option>
                                                        <option value="Registered — Composition">Registered — Composition</option>
                                                        <option value="Unregistered">Unregistered</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Sales Assignment </span>
                                            </div>

                                            <div class="input-group">
                                                <label>Assign Sales Executive</label>
                                                <div class="custom-select">
                                                    <select name="assigned_to" id="assigned_to">
                                                        <option value="" selected="" disabled="">Select Executive</option>
                                                        <option value="EMP-0403">Rakesh Sharma — Sales Executive</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>


                                            <div class="section-divider section_divider_hdyt mb-3">
                                                <span> Credit & Payment Terms </span>
                                            </div>


                                            <div class="form_group">
                                                <label>Credit Limit</label>
                                                <input type="number" name="credit_limit" id="credit_limit" placeholder="e.g. 150000">
                                            </div>
                                            <div class="input-group">
                                                <label>Payment Terms</label>
                                                <div class="custom-select">
                                                    <select name="payment_terms" id="payment_terms">
                                                        <option value="" selected="" disabled="">Select Payment Terms</option>
                                                        <option value="Immediate">Immediate</option>
                                                        <option value="Net 15 Days">Net 15 Days</option>
                                                        <option value="Net 30 Days">Net 30 Days</option>
                                                        <option value="Net 45 Days">Net 45 Days</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>

                                            <div class="input-group">
                                                <label>Preferred Payment Mode</label>
                                                <div class="custom-select">
                                                    <select name="payment_mode" id="payment_mode">
                                                        <option value="" selected="" disabled="">Select Payment Mode</option>
                                                        <option value="Bank Transfer">Bank Transfer</option>
                                                        <option value="UPI">UPI</option>
                                                        <option value="Cash">Cash</option>
                                                        <option value="Cheque">Cheque</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>



                                            <div class="input-group">
                                                <label>Auto Payment Reminder</label>
                                                <div class="custom-select">
                                                    <select name="auto_payment_reminder" id="auto_payment_reminder">
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>


                                            <div class="input-group">
                                                <label>Reminder Schedule</label>
                                                <div class="custom-select">
                                                    <select name="reminder_schedule" id="reminder_schedule">
                                                        <option value="" selected="" disabled="">Select Schedule</option>
                                                        <option value="3 days before due date">3 days before due date</option>
                                                        <option value="7 days before due date">7 days before due date</option>
                                                        <option value="On due date">On due date</option>
                                                    </select>
                                                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                </div>
                                            </div>
                                         
                                            <div class="modal_footer">
                                                <button type="submit" class="next_btn_modal" id="save_btn_text">
                                                    Create Client
                                                </button>
                                            </div> 
                                        </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="table_container_box">
                                    <h2 class="table-title">Clients Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Client ID</th>
                                                    <th> Client Name </th>
                                                    <th>Category</th>
                                                    <th>Contact Person</th>
                                                    <th>City</th>
                                                    <th>Phone</th>
                                                    <th>Last Order</th>
                                                    <th>Outstanding</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                @forelse($clients as $client)
                                                <tr>
                                                    <td>{{ $client->client_id }}</td>
                                                    <td>{{ $client->client_name }}</td>
                                                    <td>{{ $client->category ?? '-' }}</td>
                                                    <td>{{ $client->contact_person ?? '-' }}</td>
                                                    <td>{{ $client->city ?? '-' }}</td>
                                                    <td>{{ $client->primary_phone }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>
                                                        @if($client->status == 'Active')
                                                            <span class="status-badge status-cold">Active</span>
                                                        @elseif($client->status == 'Pending')
                                                            <span class="status-badge medium_active">Pending</span>
                                                        @elseif($client->status == 'Inactive')
                                                            <span class="status-badge status-new">Inactive</span>
                                                        @else
                                                            <span class="status-badge status-new">{{ $client->status }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn" onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="javascript:void(0)" onclick="handleEdit({{ $client->id }})">Edit</a>
                                                                <a href="javascript:void(0)" onclick="handleView({{ $client->id }})">View</a>
                                                                <a href="javascript:void(0)" onclick="handleDelete({{ $client->id }})" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="10" class="text-center">No Clients Found</td>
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

                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content content_boxess">
                                        <div class="overflow-hiddenderft">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3 id="view_client_name_title">Client Name CLI-001 </h3>
                                                    <p><span id="view_client_category">Category</span> · Client since <span id="view_client_since">Date</span></p>
                                                </div>
                                                <button class="dropbtn">...</button>
                                            </div>
                                            <div class="drawer-body industries_ses">
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Client Information</h2>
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
                                                                    <td>Industry / Business Type</td>
                                                                    <td id="view_industry">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Website</td>
                                                                    <td id="view_website">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Contact Person</td>
                                                                    <td id="view_contact_person">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Designation</td>
                                                                    <td id="view_designation">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Primary Phone</td>
                                                                    <td id="view_primary_phone">-</td>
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
                                                                    <td>GST Number</td>
                                                                    <td id="view_gst_number">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>PAN Number</td>
                                                                    <td id="view_pan_number">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GST Type</td>
                                                                    <td id="view_gst_type">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Address</td>
                                                                    <td id="view_address">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Assigned Sales Executive</td>
                                                                    <td id="view_assigned_to">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Credit Limit</td>
                                                                    <td id="view_credit_limit">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Terms</td>
                                                                    <td id="view_payment_terms">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Preferred Payment Mode</td>
                                                                    <td id="view_payment_mode">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Auto Payment Reminder</td>
                                                                    <td id="view_auto_reminder">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Reminder Schedule</td>
                                                                    <td id="view_reminder_schedule">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Business Summary</h2>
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

                                                                        Total Orders Till Date

                                                                    </td>
                                                                    <td>
                                                                        284
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Total Business Done
                                                                    </td>
                                                                    <td>
                                                                        ₹42,84,600
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Average Order Value</td>
                                                                    <td>₹1,508</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Largest Single Order</td>
                                                                    <td>₹1,24,000 — 12 Dec 2024</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Outstanding Amount</td>
                                                                    <td>₹84,500</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Terms</td>
                                                                    <td>Net 30 Days</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Preferred Payment Mode</td>
                                                                    <td>Bank Transfer</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title"> Recent Orders</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Items</th>
                                                                    <th>Delivery Status</th>
                                                                    <th>Payment Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>

                                                                        <div class="tickets_dd">
                                                                            <h5>Industrial Bearing 6205 x 200</h5>
                                                                            <p>ORD-4821 <span>.</span> ₹22,500 </p>
                                                                        </div>

                                                                    </td>
                                                                    <td>✅ Delivered</td>
                                                                    <td>⏳ Pending</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="tickets_dd">
                                                                            <h5>Hydraulic Oil 68 Grade x 40l</h5>
                                                                            <p> ORD-4821 <span>.</span> ₹22,500 </p>
                                                                        </div>
                                                                    </td>
                                                                    <td>🚚 In Transit</td>
                                                                    <td>✅ Paid</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="tickets_dd">
                                                                            <h5>Steel Rod 12mm x 500kg</h5>
                                                                            <p> ORD-4821 <span>.</span> ₹22,500 </p>
                                                                        </div>
                                                                    </td>
                                                                    <td>✅ Delivered</td>
                                                                    <td>✅ Paid</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="btn_wrapper_fildsimg">
                                                        <button class="custom_btn">View All Orders</button>
                                                    </div>
                                                </div>



                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Invoice & Payment History</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Invoice Details</th>
                                                                    <th>Due Date</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>

                                                                        <div class="tickets_dd">
                                                                            <h5>INV-2025-0318</h5>
                                                                            <p> ₹84,500 <span>.</span> 31 Mar 2025 </p>
                                                                        </div>

                                                                    </td>
                                                                    <td>05 Apr 2025</td>
                                                                    <td>⏳ Pending</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="tickets_dd">
                                                                            <h5>INV-2025-0318</h5>
                                                                            <p> ₹84,500 <span>.</span> 31 Mar 2025 </p>
                                                                        </div>
                                                                    </td>
                                                                    <td>31 Mar 2025</td>
                                                                    <td>🔴 Overdue</td>

                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="tickets_dd">
                                                                            <h5>INV-2025-0318</h5>
                                                                            <p> ₹84,500 <span>.</span> 31 Mar 2025 </p>
                                                                        </div>
                                                                    </td>
                                                                    <td>15 Mar 2025</td>
                                                                    <td>✅ Paid</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="btn_wrapper_fildsimg">
                                                        <button class="custom_btn">View Full Invoice History</button>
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
    <meta name="csrf-token"        content="{{ csrf_token() }}">
    <meta name="clients-store-url" content="{{ route('clients.store') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ asset('asset/js/all-clients.js') }}"></script>
@endpush