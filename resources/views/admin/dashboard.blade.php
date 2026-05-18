@extends('super_admin.layout.master')

@section('content')


                         <div class="row g-0 g-md-3">

                            <div class="col-12">
                                <div class="table_header_flex table_header_flex_nowrap">
                                    <h2 class="main-title mb-0">Dashboard</h2>
                                    <div class="filter_group">
                                        <div class="dropdown_wrapper">
                                            <select class="filter_dropdown">
                                                <option selected disabled>This Month</option>
                                                <option>Today</option>
                                                <option>Yesterday</option>
                                                <option>Last 7 Days</option>
                                                <option>Last 15 Days</option>
                                                <option>This Month</option>
                                                <option>Last Month</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card-box_clients">
                                    <div>
                                        <p class="title">Total Employees</p>
                                        <h2>42</h2>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card-box_clients">
                                    <div>
                                        <p class="title">Open Tickets</p>
                                        <h2>3</h2>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card-box_clients">
                                    <div>
                                        <p class="title">Sales This Month</p>
                                        <h2>₹18,64,000</h2>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card-box_clients">
                                    <div>
                                        <p class="title">Pending Invoices</p>
                                        <h2>₹2,40,000</h2>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card-box_clients">
                                    <div>
                                        <p class="title">Inventory Items</p>
                                        <h2>284</h2>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card-box_clients">
                                    <div>
                                        <p class="title">Biometric Active Devices</p>
                                        <h2>6</h2>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6 col-lg-8 col-xl-8">
                                        <div class="chart_container chart_containersde">
                                            <div class="chart-box">
                                                <!-- Header -->
                                                <div class="header">
                                                    <h2>Sales Performance</h2>
                                                    <div class="legend">
                                                        <div class="item"><span class="dot orange"></span> Last
                                                            month
                                                        </div>
                                                        <div class="item"><span class="dot blue"></span> This month
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Chart -->
                                                <div class="chart-wrapper wrapperdes">
                                                    <!-- Y Axis -->
                                                    <div class="y-axis">
                                                        <span>80K</span>
                                                        <span>70K</span>
                                                        <span>60K</span>
                                                        <span>50k</span>
                                                        <span>40K</span>
                                                        <span>30K</span>
                                                        <span>20K</span>
                                                        <span>10K</span>
                                                    </div>

                                                    <!-- SVG Chart -->
                                                    <div class="chart">
                                                            <div id="bars-container"></div>

                                                        <svg viewBox="0 0 600 200" width="100%" height="100%">

                                                            <defs>
                                                                <linearGradient id="blueFill" x1="0" y1="0" x2="0"
                                                                    y2="1">
                                                                    <stop offset="5%" stop-color="#645EFD33" />
                                                                    <stop offset="95%" stop-color="#645EFD00" />
                                                                </linearGradient>

                                                                <linearGradient id="orangeFill" x1="0" y1="0" x2="0"
                                                                    y2="1">
                                                                    <stop offset="5%" stop-color="#FF9D0033" />
                                                                    <stop offset="95%" stop-color="#FF9D0000" />
                                                                </linearGradient>
                                                            </defs>

                                                            <!-- Previous Year -->
                                                            <path
                                                                d="M0,160 C50,170 100,100 150,120 S250,50 300,100 S400,20 450,50 S550,150 600,140"
                                                                stroke="#FF9D00" fill="none" stroke-width="2" />

                                                            <path
                                                                d="M0,160 C50,170 100,100 150,120 S250,50 300,100 S400,20 450,50 S550,150 600,140 L600,200 L0,200 Z"
                                                                fill="url(#orangeFill)" />

                                                            <!-- This Year -->
                                                            <path
                                                                d="M0,190 C50,150 100,140 150,80 S250,100 300,40 S400,150 450,130 S550,60 600,180"
                                                                stroke="#645EFD" fill="none" stroke-width="2" />

                                                            <path
                                                                d="M0,190 C50,150 100,140 150,80 S250,100 300,40 S400,150 450,130 S550,60 600,180 L600,200 L0,200 Z"
                                                                fill="url(#blueFill)" />

                                                        </svg>
                                                    </div>
                                                </div>

                                                <!-- X Axis -->
                                                <div class="x-axis">
                                                    <span>JAN</span><span>FEB</span><span>MAR</span><span>APR</span>
                                                    <span>MAY</span><span>JUN</span><span>JUL</span><span>AUG</span>
                                                    <span>SEP</span><span>OCT</span><span>NOV</span><span>DEC</span>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                        <div class="table_container_box table_container_ticketsder">
                                            <h2 class="table-title">Open Tickets</h2>
                                            <div class="performance_table_main table_main_tickets">
                                                <table class="performance_table">
                                                    <thead>
                                                        <tr>
                                                            <th>Ticket Details</th>
                                                            <th>Status</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">Login loop on employee
                                                                        panel</div>
                                                                    <div class="ticket-meta">
                                                                        <span
                                                                            class="urgent urgents_colors">URGENT</span>
                                                                        <span class="dot"></span>
                                                                        <span class="time">TODAY, 08:42 AM</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><span class="status-badge status-followup">Open</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">Tally sync not
                                                                        reflecting</div>
                                                                    <div class="ticket-meta">
                                                                        <span class="urgent medium_colors">Medium
                                                                        </span>
                                                                        <span class="dot"></span>
                                                                        <span class="time">14 Mar 2025</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="status-badge status-proposal">In
                                                                    Progress</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">Tally sync not
                                                                        reflecting</div>
                                                                    <div class="ticket-meta">
                                                                        <span class="urgent medium_colors">Medium
                                                                        </span>
                                                                        <span class="dot"></span>
                                                                        <span class="time">14 Mar 2025</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="status-badge status-proposal">In
                                                                    Progress</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">Tally sync not
                                                                        reflecting</div>
                                                                    <div class="ticket-meta">
                                                                        <span class="urgent medium_colors">Medium
                                                                        </span>
                                                                        <span class="dot"></span>
                                                                        <span class="time">14 Mar 2025</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="status-badge status-cold">Closed</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_container_box">
                                    <h2 class="table-title">Recent Leads</h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Rank</th>
                                                    <th>Employee</th>
                                                    <th>Designation</th>
                                                    <th>Sales</th>
                                                    <th>Target</th>
                                                    <th>Sales</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>🥇 1</td>
                                                    <td>Rakesh Sharma</td>
                                                    <td>Sales Executive</td>
                                                    <td>₹1,24,000</td>
                                                    <td>₹1,00,000</td>
                                                    <td>124%</td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                                <tr>
                                                    <td>🥈 2</td>
                                                    <td>Sunil Tiwari</td>
                                                    <td>Sr. Sales Executive</td>
                                                    <td>₹1,18,400</td>
                                                    <td>₹1,00,000</td>
                                                    <td>118.4%</td>
                                                    <td class="action-cell">...</td>
                                                </tr>

                                                <tr>
                                                    <td>🥉 3</td>
                                                    <td>Anjali Mehta</td>
                                                    <td>Sales Officer</td>
                                                    <td>₹98,600</td>
                                                    <td>₹90,000</td>
                                                    <td>109.6%</td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>Vikas Rana</td>
                                                    <td>Sales Executive</td>
                                                    <td>₹84,200</td>
                                                    <td>₹90,000</td>
                                                    <td>93.6%</td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_container_box">
                                    <h2 class="table-title">Recent Invoices</h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Invoice ID</th>
                                                    <th>Party / Client</th>
                                                    <th>Amount</th>
                                                    <th>Due Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹84,500</td>
                                                    <td>25 Oct 26</td>
                                                    <td><span class="status-badge status-new">Pending</span></td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                                <tr>
                                                    <td>INV-2025-0318</td>
                                                    <td>Mehta Hardware</td>
                                                    <td>₹72,200</td>
                                                    <td>25 Oct 26</td>
                                                    <td><span class="status-badge status-new">Pending</span></td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                                <tr>
                                                    <td>INV-2025-0316</td>
                                                    <td>Rajput Auto Works</td>
                                                    <td>₹48,600</td>
                                                    <td>25 Oct 26</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                                <tr>
                                                    <td>INV-2025-0315</td>
                                                    <td>Singh Fabricators</td>
                                                    <td>₹34,700</td>
                                                    <td>25 Oct 26</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                                <tr>
                                                    <td>INV-2025-0314</td>
                                                    <td>Sharma Trading Co.</td>
                                                    <td>₹28,400</td>
                                                    <td>25 Oct 26</td>
                                                    <td><span class="status-badge status-cold">Paid</span></td>
                                                    <td class="action-cell">...</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6 col-lg-8 col-xl-8">
                                        <div class="table_container_box table_button_container_box">
                                            <h2 class="table-title">Inventory Alerts</h2>
                                            <div class="performance_table_main">
                                                <table class="performance_table">
                                                    <thead>
                                                        <tr>
                                                            <th>SKU</th>
                                                            <th>Item Name</th>
                                                            <th>Category</th>
                                                            <th>Current Stock</th>
                                                            <th>Threshold</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>SKU-1004</td>
                                                            <td>Hydraulic Cylinder 50mm</td>
                                                            <td>Raw Material</td>
                                                            <td>0</td>
                                                            <td>20</td>
                                                            <td><span class="status-badge status-new">Out of
                                                                    Stock</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td>SKU-1008</td>
                                                            <td>Industrial Grease 5kg</td>
                                                            <td>Consumables</td>
                                                            <td>0</td>
                                                            <td>15</td>
                                                            <td><span class="status-badge status-new">Out of
                                                                    Stock</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td>SKU-1011</td>
                                                            <td>Bearing Housing 6205</td>
                                                            <td>Raw Material</td>
                                                            <td>0</td>
                                                            <td>25</td>
                                                            <td><span class="status-badge status-proposal">Low
                                                                    Stock</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td>SKU-1011</td>
                                                            <td>Bearing Housing 6205</td>
                                                            <td>Raw Material</td>
                                                            <td>0</td>
                                                            <td>25</td>
                                                            <td><span class="status-badge status-proposal">Low
                                                                    Stock</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td>SKU-1011</td>
                                                            <td>Bearing Housing 6205</td>
                                                            <td>Raw Material</td>
                                                            <td>0</td>
                                                            <td>25</td>
                                                            <td><span class="status-badge status-proposal">Low
                                                                    Stock</span></td>
                                                        </tr>


                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                        <div class="table_container_box table_button_container_box">
                                            <h2 class="table-title">Tally Sync Status</h2>
                                            <div class="performance_table_main table_main_tickets">
                                                <table class="performance_table">
                                                    <thead>
                                                        <tr>
                                                            <th>Report Details</th>
                                                            <th>Status</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">Sales Register</div>
                                                                    <div class="ticket-meta">
                                                                        <span class="time">TODAY, 08:42 AM</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="status-badge status-followup">Synced</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">Purchase Register
                                                                    </div>
                                                                    <div class="ticket-meta">
                                                                        <span class="time">TODAY, 08:42 AM</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="status-badge status-followup">Synced</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <div class="tickets-ad">
                                                                    <div class="ticket-title">GST Report</div>
                                                                    <div class="ticket-meta">
                                                                        <span class="time">TODAY, 08:42 AM</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="status-badge status-followup">Synced</span>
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
      @endsection

@push('scripts')
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/dashboard.js') }}"></script>
@endpush