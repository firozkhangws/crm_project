@extends('super_admin.layout.master')

@section('content')
    <div class="row g-3">
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-box_clients">
                <div>
                    <p class="title">TOTAL ACTIVE CLIENTS</p>
                    <h2>34</h2>
                </div>
                <div class="icon">
                    <i class="fas fa-plus"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-box_clients">
                <div>
                    <p class="title">Open Leads</p>
                    <h2>148</h2>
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
                    <h2>27</h2>
                </div>
                <div class="icon">
                    <i class="fas fa-plus"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-box_clients">
                <div>
                    <p class="title">Revenue This Month</p>
                    <h2>₹4,12,500</h2>
                </div>
                <div class="icon">
                    <i class="fas fa-plus"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-box_clients">
                <div>
                    <p class="title">Mobile App Downloads</p>
                    <h2>3,840</h2>
                </div>
                <div class="icon">
                    <i class="fas fa-plus"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-box_clients">
                <div>
                    <p class="title">Pending Payments</p>
                    <h2>₹68,000</h2>
                </div>
                <div class="icon">
                    <i class="fas fa-plus"></i>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="chart-containers">
                <div class="header_chart">
                    <h2>Sales Performance</h2>
                    <div class="legend">
                        <div class="item"><span class="dot last"></span> Last month</div>
                        <div class="item"><span class="dot this"></span> This month</div>
                    </div>
                </div>

                <div class="chart-wrapper">
                    <div class="y-axis">
                        <span>80K</span>
                        <span>70K</span><span>60K</span><span>50K</span><span>40K</span><span>30K</span><span>20K</span><span>0</span>
                    </div>

                    <div class="chart-area">
                        <div class="grid-lines">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div id="bars-container">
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
                                <th>Lead Name</th>
                                <th>Company</th>
                                <th>Source</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Harpreet Singh</td>
                                <td>Singh Traders</td>
                                <td>Instagram</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-new">New</span></td>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>Meera Joshi</td>
                                <td>Joshi Retail Pvt Ltd</td>
                                <td>Website</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-followup">Follow-up</span></td>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>Arjun Nambiar</td>
                                <td>KeraCo Exports</td>
                                <td>Referral</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-proposal">Proposal Sent</span>
                                </td>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>Faisal Ahmed</td>
                                <td>Gulf Freight Co.</td>
                                <td>LinkedIn</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-cold">Cold</span></td>
                                <td class="action-cell">...</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>


        <div class="col-12">
            <div class="table_container_box">
                <h2 class="table-title">Active Tickets</h2>
                <div class="performance_table_main">
                    <table class="performance_table">
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Client</th>
                                <th>Issue</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#TKT-2291</td>
                                <td>Arora Industries</td>
                                <td>Login loop on employee panel</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-new">Urgent</span></td>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>#TKT-2291</td>
                                <td>Sunrise Logistics</td>
                                <td>GST report export failing</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-new">Urgent</span></td>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>#TKT-2291</td>
                                <td>MegaMart Pvt Ltd</td>
                                <td>WhatsApp API not triggering</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-proposal">Medium</span>
                                </td>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>#TKT-2291</td>
                                <td>Bharat Pharma</td>
                                <td>Biometric sync error – 3 devices</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-proposal">Medium</span>
                                <td class="action-cell">...</td>
                            </tr>
                            <tr>
                                <td>#TKT-2280</td>
                                <td>CityBuild Infra</td>
                                <td>Invoice custom field missing</td>
                                <td>25 Oct 26</td>
                                <td><span class="status-badge status-cold">Cold</span></td>
                                <td class="action-cell">...</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>


    </div>
        
@endsection

@push('scripts')
    <script src="{{ asset('asset/js/super-admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sa-dashboard.js') }}"></script>
@endpush