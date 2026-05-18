@extends('super_admin.layout.master')

@section('content')
                        <div id="overviewsing" class="tab-contentsing active-contentsing">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="card_header_title modal-body_child_title">
                                        <div class="card_heade">
                                            <h2>Biometric Settings</h2>
                                            <button class="register_btn">
                                                Register New Device
                                            </button>
                                        </div>

                                        <div class="register_butonn">
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Biometric Status</label>
                                                        <input type="text" value="Enabled">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Total Devices Registered</label>
                                                        <input type="text" value="6">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Active Devices</label>
                                                        <input type="text" value="6">
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Biometric Method</label>
                                                        <input type="text" value="Fingerprint">
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Last Sync</label>
                                                        <input type="text" value="Today, 08:45 AM">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Sync Frequency</label>
                                                        <input type="text" value="Every 2 hours">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="table_container_box table_container_boxser">

                                        <h2 class="table-title">Registered Devices</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Device ID</th>
                                                        <th>Device Name</th>
                                                        <th>Location</th>
                                                        <th>Last Sync</th>
                                                        <th>Sync Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <tr>
                                                        <td>October 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td >94.3%</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>
                                                     <tr>
                                                        <td>October 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td >94.3%</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>
                                                <tr>
                                                        <td>October 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td >94.3%</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>

                                                     <tr>
                                                        <td>October 2024</td>
                                                        <td>₹14,00,000</td>
                                                        <td>₹13,20,000</td>
                                                        <td >94.3%</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>
                                              
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                       <div class="col-12">
                                    <div class="card_header_title modal-body_child_title">
                                        <div class="card_heade">
                                            <h2>GPS Settings</h2>
                                        </div>

                                        <div class="register_butonn">
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>GPS Tracking Status</label>
                                                        <input type="text" value="Enabled">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Tracking Applies To</label>
                                                        <input type="text" value="Field Sales Employees Only">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Total Employees Tracked</label>
                                                        <input type="text" value="14">
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Location Update Frequency</label>
                                                        <input type="text" value="Every 15 minutes">
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Working Hours Tracking Only</label>
                                                        <input type="text" value="Yes — 09:00 AM to 06:00 PM">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Last Location Update</label>
                                                        <input type="text" value="Today, 10:42 AM">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="table_container_box table_container_boxser">

                                        <h2 class="table-title">GPS Tracked Employees</h2>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Employee</th>
                                                        <th>Designation</th>
                                                        <th>Current Location</th>
                                                        <th>Last Update</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <tr>
                                                        <td>Rakesh Sharma</td>
                                                        <td>Sales Executive</td>
                                                        <td>Giaspura Industrial Area, Ludhiana</td>
                                                        <td>Today, 08:45 AM</td>
                                                        <td><span class="status-badge status-cold">On Field</span></td>
                                                    </tr>
                                                   
                                                    <tr>
                                                        <td>Rakesh Sharma</td>
                                                        <td>Sales Executive</td>
                                                        <td>Giaspura Industrial Area, Ludhiana</td>
                                                        <td>Today, 08:45 AM</td>
                                                        <td><span class="status-badge status-cold">On Field</span></td>
                                                    </tr>
                                              
                                                    <tr>
                                                        <td>Rakesh Sharma</td>
                                                        <td>Sales Executive</td>
                                                        <td>Giaspura Industrial Area, Ludhiana</td>
                                                        <td>Today, 08:45 AM</td>
                                                        <td><span class="status-badge status-cold">On Field</span></td>
                                                    </tr>

                                                 
                                                    <tr>
                                                        <td>Rakesh Sharma</td>
                                                        <td>Sales Executive</td>
                                                        <td>Giaspura Industrial Area, Ludhiana</td>
                                                        <td>Today, 08:45 AM</td>
                                                        <td><span class="status-badge status-cold">On Field</span></td>
                                                    </tr>
                                              
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
@endsection

