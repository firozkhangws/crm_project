@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">AI & Auto Reply</h2>
                                    <div class="top-barsing">
                                        <div class="actionssdeee">
                                            <div class="toggle-btn" id="toggleBtn">
                                                <div class="toggle-circle"></div>
                                                <span>Enable Auto Reply</span>
                                            </div>
                                            <button class="add-btn" onclick="openModal()">Add New Rule</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="good_to_see_up">
                                    <div class="btn-wrapper">
                                        <button class="tab-btn active" data-tab="tab1">Auto Reply Settings</button>
                                        <button class="tab-btn" data-tab="tab2">Auto Suggest Reply</button>
                                        <button class="tab-btn" data-tab="tab3">Own Dataset AI</button>

                                    </div>
                                    <div class="content-wrapper_table">
                                        <div class="tab-content active" id="tab1">
                                            <div>
                                                <div class="table_container_box table_container_title_radius">
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Rule ID</th>
                                                                    <th>Trigger </th>
                                                                    <th>Reply Type</th>
                                                                    <th>Applies To</th>

                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AR-001</td>
                                                                    <td>New ticket raised</td>
                                                                    <td>Acknowledgement reply</td>
                                                                    <td>All companies</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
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
                                                                    <th>Suggestion ID</th>
                                                                    <th>Subdomain</th>
                                                                    <th>Trigger Message</th>
                                                                    <th>AI Suggested Reply</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Accepted
                                                                        </div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="near_threshold">Rejected</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Accepted
                                                                        </div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Accepted
                                                                        </div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="near_threshold">Rejected</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Accepted
                                                                        </div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SUG-0841</td>
                                                                    <td>
                                                                        Arora Industries Pvt Ltd
                                                                    </td>
                                                                    <td class="white_spece_leading">
                                                                        Login loop affecting 35 employees since 7:30 AM
                                                                    </td>
                                                                    <td class="white_spece_leading">We have identified
                                                                        the issue as a session token conflict and are
                                                                        working on a fix. ETA 20 minutes.</td>

                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Accepted
                                                                        </div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="openModal()">Edit</a>
                                                                                <a href="#">View</a>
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
                                        <div class="tab-content" id="tab3">
                                            <div>
                                                <div class="table_container_box table_container_title_radius">
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Company</th>
                                                                    <th>Account / Email </th>
                                                                    <th>Violation</th>
                                                                    <th>IPs Detected</th>
                                                                    <th>Time</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Sunrise Logistics</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">ACTIVE</div>
                                                                    </td>
                                                                    <td class="action-cell">
                                                                        <div class="dropdown">
                                                                            <button class="dropbtn"
                                                                                onclick="toggleDropdown(this)">...</button>
                                                                            <div class="dropdown-content">
                                                                                <a href="#"
                                                                                    onclick="handleEdit()">Edit</a>
                                                                                <a href="#">View</a>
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
                                    <div class="pagination_wrapper">
                                        <div class="pagination_container" id="pagination-controls">
                                            <button class="page_btn prev_btn">Prev</button>
                                            <button class="page_btn next_btn">Next</button>
                                        </div>
                                    </div>
                                </div>
                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content">
                                        <div class="drawer-header create_new_format industries_specesde">
                                            <h3>Add New Auto Reply Rule</h3>
                                        </div>

                                        <div class="drawer-body industries_ses">
                                            <div class="modal-body_child_title">

                                                <div class="input-group">
                                                    <label>Trigger Event</label>
                                                    <div class="custom-select">
                                                        <select>
                                                            <option value="" selected="">
                                                                New Ticket Raised </option>
                                                            <option value="text">Indian Rupee</option>
                                                            <option value="number">Indian Rupee</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Applies To</label>
                                                    <div class="custom-select">
                                                        <select>
                                                            <option value="" selected="">All Companies</option>
                                                            <option value="text">Indian Rupee</option>
                                                            <option value="number">Indian Rupee</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Reply Message</label>
                                                    <div class="custom-select">
                                                        <input type="text"
                                                            placeholder="e.g. Thank you for reaching out. ">
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- SOLID -->
                                            <div class="btn_containers_Cancel">
                                                <button class="btn cancel-btn" onclick="closeModal()">Cancel</button>
                                                <button class="btn save-btn">Save SEO Settings</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
    @endsection

    @push('scripts')
    <script src="{{ asset('asset/js/super-admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sa-ai-auto-reply.js') }}"></script>
@endpush