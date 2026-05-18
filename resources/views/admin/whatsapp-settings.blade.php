@extends('super_admin.layout.master')

@section('content')
                        <div id="overviewsing" class="tab-contentsing active-contentsing">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="card_header_title table_container_boxty">
                                        <div class="card_heade">
                                            <h2>WhatsApp API Status</h2>
                                            <div class="register_buttonsing">
                                                <button class="register_btn active" id="connectBtn">
                                                    <span class="toggle_icon"></span>
                                                    <span class="btn_text">Connected</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="register_butonn">
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>API Provider</label>
                                                        <input type="text" value="Meta Business API">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Connected Number</label>
                                                        <input type="text" value="+91 98100 44321">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Business Account Name</label>
                                                        <input type="text" value="Arora Industries Pvt Ltd">
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Connected Since</label>
                                                        <input type="text" value="15 February 2023">
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Last Message Sent</label>
                                                        <input type="text" value="Today, 08:45 AM">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Messages Sent This Month</label>
                                                        <input type="text" value="842">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">

                                    <div class="table_container_box ">

                                        <div class="message_box">
                                            <h2 class="table-title">Auto Message Triggers</h2>
                                            <button class="register_btn">
                                                Edit Triggers
                                            </button>
                                        </div>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Trigger Event</th>
                                                        <th>Message Type</th>
                                                        <th>Status</th>

                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <tr>
                                                        <td>New Invoice Generated</td>
                                                        <td>Invoice notification with PDF link</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>New Invoice Generated</td>
                                                        <td>Invoice notification with PDF link</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>New Invoice Generated</td>
                                                        <td>Invoice notification with PDF link</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>New Invoice Generated</td>
                                                        <td>Invoice notification with PDF link</td>
                                                        <td><span class="status-badge status-cold">Active</span></td>
                                                    </tr>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">

                                    <div class="table_container_box">
                                        <div class="message_box">
                                            <h2 class="table-title">Message Templates</h2>
                                            <button class="register_btn">
                                             Create New Template
                                            </button>
                                        </div>
                                        <div class="performance_table_main">
                                            <table class="performance_table">
                                                <thead>
                                                    <tr>
                                                        <th>Template ID</th>
                                                        <th>Template Name</th>
                                                        <th>Used For</th>
                                                        <th>Last Edited</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <tr>
                                                        <td>TPL-001</td>
                                                        <td>Invoice Notification</td>
                                                        <td>New invoice generated</td>
                                                        <td>10 Mar 2025</td>
                                                        <td><span class="status-badge status-cold">Approved</span></td>
                                                    </tr>

                                                    
                                                    <tr>
                                                        <td>TPL-001</td>
                                                        <td>Invoice Notification</td>
                                                        <td>New invoice generated</td>
                                                        <td>10 Mar 2025</td>
                                                        <td><span class="status-badge status-cold">Approved</span></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td>TPL-001</td>
                                                        <td>Invoice Notification</td>
                                                        <td>New invoice generated</td>
                                                        <td>10 Mar 2025</td>
                                                        <td><span class="status-badge status-cold">Approved</span></td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td>TPL-001</td>
                                                        <td>Invoice Notification</td>
                                                        <td>New invoice generated</td>
                                                        <td>10 Mar 2025</td>
                                                        <td><span class="status-badge status-cold">Approved</span></td>
                                                    </tr>
                                                    

                                                   

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
       
@endsection

@push('scripts')
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/whatsapp-settings.js') }}"></script>
@endpush