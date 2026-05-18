 @extends('super_admin.layout.master')

@section('content')
                    <div>



                        <!-- Tabs Buttons -->
                        <div class="tabs-wrapper_12">
                            <button class="tab-btns_title active" onclick="showTab(event, 'overviewsing')">
                                Overview
                            </button>

                            <button class="tab-btns_title" onclick="showTab(event, 'employeesingd')">
                                Employee Wise
                            </button>

                            <button class="tab-btns_title" onclick="showTab(event, 'clientsingd')">
                                Client Wise
                            </button>

                            <button class="tab-btns_title" onclick="showTab(event, 'productsingd')">
                                Product Wise
                            </button>
                        </div>






                        <!-- Tab Contents -->
                        <div id="overviewsing" class="tab-contentsing active-contentsing">
                            <div class="row g-0 g-md-3">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-6 col-12">
                                            <div class="card-box_clients card-box_clients_blnk mb-3">
                                                <div>
                                                    <p class="title">Total Sales This Month</p>
                                                    <h2>₹18,64,000</h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-12">
                                            <div class="card-box_clients card-box_clients_blnk mb-3">
                                                <div>
                                                    <p class="title">Target This Month</p>
                                                    <h2>₹16,00,000</h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-12">
                                            <div class="card-box_clients card-box_clients_blnk mb-3">
                                                <div>
                                                    <p class="title">Achievement</p>
                                                    <h2>116.5% ✅</h2>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-12">
                                            <div class="card-box_clients card-box_clients_blnk mb-3">
                                                <div>
                                                    <p class="title">Total Deals Closed</p>
                                                    <h2>248</h2>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="table_container_box">
                                        <h2 class="table-title">Month on Month Comparison</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Month</th>
                                                        <th> Target </th>
                                                        <th>Sales</th>
                                                        <th class="text-end">Achievement</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <tr>
                                                        <td>October 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td class="text-end">94.3%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>November 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td class="text-end">94.3%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>December 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td class="text-end">94.3%</td>
                                                    </tr>

                                                    <tr>
                                                        <td>January 2025</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td class="text-end">94.3%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>February 2025</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td class="text-end">94.3%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>March 2025</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td class="text-end">94.3%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="table_container_box">
                                        <h2 class="table-title">Top 3 Performers This Month</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Rank</th>
                                                        <th>Employee</th>
                                                        <th>Sales</th>
                                                        <th>Target</th>
                                                        <th class="text-end">Achievement</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <tr>
                                                        <td>🥇 1</td>
                                                        <td>Rakesh Sharma</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td class="text-end">124%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>🥈 2</td>
                                                        <td>Sunil Tiwari</td>
                                                        <td>₹1,18,400</td>
                                                        <td>₹1,00,000</td>
                                                        <td class="text-end">118.4%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>🥉 3</td>
                                                        <td>Anjali Mehta</td>
                                                        <td>₹98,600</td>
                                                        <td>₹90,000</td>
                                                        <td class="text-end">109.6%</td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content">
                                        <div class="drawer-header industries industries_specesde">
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
                                        </div>
                                    </div>
                                </div> -->
                                </div>
                            </div>
                        </div>

                        <div id="employeesingd" class="tab-contentsing">
                            <div class="row">
                                <div class="col-12">
                                    <div class="table_container_box">
                                        <h2 class="table-title">Employee Wise</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Employee</th>
                                                        <th> Designation </th>
                                                        <th>Sales This Month</th>
                                                        <th>Target</th>
                                                        <th>Achievement</th>
                                                        <th>Deals Closed</th>
                                                        <th>Avg Deal Value</th>
                                                        <th>Priority</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-body-1">

                                                    <tr>
                                                        <td>Ramesh Arora</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-cold">Achieved</span></td>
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
                                                        <td>Karan Mehta</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-cold">Achieved</span></td>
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
                                                        <td>Sunita Verma</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-cold">Achieved</span></td>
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
                                                        <td>Devraj Patel</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-cold">Achieved</span></td>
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
                                                        <td>Ajay Rawat</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge medium_active">Near Target</span>
                                                        </td>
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
                                                        <td>Priya Sharma</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge medium_active">Near Target</span>
                                                        </td>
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
                                                        <td>Vikram Singh</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-new">Below Target</span>
                                                        </td>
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
                                                        <td>Neha Kapoor</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-new">Below Target</span>
                                                        </td>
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
                                                        <td>Amit Kumar</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-new">Below Target</span>
                                                        </td>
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
                                                        <td>Anjali Reddy</td>
                                                        <td>Sales Executive</td>
                                                        <td>₹1,24,000</td>
                                                        <td>₹1,00,000</td>
                                                        <td>124%</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td><span class="status-badge status-new">Below Target</span>
                                                        </td>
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
                                        <div class="pagination_container" id="pagination-controls-1">
                                            <button class="page_btn prev_btn">Prev</button>
                                            <button class="page_btn next_btn">Next</button>
                                        </div>
                                    </div>
                                    <!-- <div id="viewModal" class="side-drawer">
                                        <div class="drawer-content">
                                            <div class="drawer-header industries industries_specesde">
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
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                        <div id="clientsingd" class="tab-contentsing">
                            <div class="row">
                                <div class="col-12">
                                    <div class="table_container_box">
                                        <h2 class="table-title">Client Wise</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Client</th>
                                                        <th> Category </th>
                                                        <th>City</th>
                                                        <th>Sales This Month</th>
                                                        <th>Orders</th>
                                                        <th>Avg Deal Value</th>
                                                        <th>Outstanding</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-body-2">
                                                    <tr>
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                                        <td>Mehta Hardware</td>
                                                        <td>Dealer</td>
                                                        <td>Ludhiana</td>
                                                        <td>₹1,24,000</td>
                                                        <td>18</td>
                                                        <td>₹6,888</td>
                                                        <td>₹84,500</td>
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
                                        <div class="pagination_container" id="pagination-controls-2">
                                            <button class="page_btn prev_btn">Prev</button>
                                            <button class="page_btn next_btn">Next</button>
                                        </div>
                                    </div>
                                    <!-- <div id="viewModal" class="side-drawer">
                                        <div class="drawer-content">
                                            <div class="drawer-header industries industries_specesde">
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
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                        <div id="productsingd" class="tab-contentsing">
                            <div class="row">
                                <div class="col-12">
                                    <div class="table_container_box">
                                        <h2 class="table-title">Product Wise</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>SKU</th>
                                                        <th> Product Name </th>
                                                        <th>Category</th>
                                                        <th>Units Sold</th>
                                                        <th>Revenue</th>
                                                        <th>Avg Selling Price</th>
                                                        <th>Top Buyer</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-body-3">

                                                    <tr>
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                                        <td>SKU-1001</td>
                                                        <td>Industrial Bearing 6205</td>
                                                        <td>Raw Material</td>
                                                        <td>1,240 pcs</td>
                                                        <td>₹3,84,400</td>
                                                        <td>₹310</td>
                                                        <td>Mehta Hardware</td>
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
                                        <div class="pagination_container" id="pagination-controls-3">
                                            <button class="page_btn prev_btn">Prev</button>
                                            <button class="page_btn next_btn">Next</button>
                                        </div>
                                    </div>
                                    <!-- <div id="viewModal" class="side-drawer">
                                        <div class="drawer-content">
                                            <div class="drawer-header industries industries_specesde">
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
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                    </div>
@endsection

@push('scripts')
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sales-reports.js') }}"></script>
@endpush