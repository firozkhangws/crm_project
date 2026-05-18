@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">System Management</h2>
                                </div>
                                <div class="good_to_see_up">
                                    <div class="btn-wrapper">
                                        <button class="tab-btn active" data-tab="tab1">Employee Sale Reports</button>
                                        <button class="tab-btn" data-tab="tab2">Biometric & GPS</button>
                                        <button class="tab-btn" data-tab="tab3">Multi-Login Control</button>
                                        <button class="tab-btn" data-tab="tab4">Data Archive</button>
                                        <button class="tab-btn" data-tab="tab5">Cron Settings</button>
                                        <button class="tab-btn" data-tab="tab6"> 2-Step Authentication</button>
                                    </div>
                                    <div class="content-wrapper_table">
                                        <div class="tab-content active" id="tab1">
                                            <div>
                                                <div class="table_container_box table_container_title_radius">
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Server ID</th>
                                                                    <th>Server Name </th>
                                                                    <th>Region</th>
                                                                    <th>Tier</th>
                                                                    <th>Clients Hosted</th>
                                                                    <th>Storage Used</th>
                                                                    <th>Load</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem">ACTIVE</div>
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
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SRV-001</td>
                                                                    <td>IN-MUM-01</td>
                                                                    <td>India — Mumbai</td>
                                                                    <td>Dedicated</td>
                                                                    <td>22</td>
                                                                    <td>1.8 TB / 4 TB</td>
                                                                    <td>58%</td>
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
                                                                    <th>Company</th>
                                                                    <th>Biometric </th>
                                                                    <th>Devices Synced</th>
                                                                    <th>Last Sync</th>
                                                                    <th>GPS</th>
                                                                    <th>Sync Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Sunrise Logistics</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>MegaMart Pvt Ltd</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Bharat Pharma</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>CityBuild Infra</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GreenTech Solutions</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
                                                                    <td>6</td>
                                                                    <td>Today, 08:45 AM</td>
                                                                    <td>
                                                                        <button class="enable_active">
                                                                            Enable
                                                                        </button>
                                                                    </td>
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
                                                                    <th>Sync Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Sunrise Logistics</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>MegaMart Pvt Ltd</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Bharat Pharma</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>CityBuild Infra</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GreenTech Solutions</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>DataFlow Analytics</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                                                                <a href="#"
                                                                                    onclick="openModal()">View</a>
                                                                                <a href="#" onclick="handleDelete()"
                                                                                    class="delete-btn">Delete</a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Arora Industries</td>
                                                                    <td>admin@megatradelink.com</td>
                                                                    <td>3 failed logins from different IPs</td>
                                                                    <td>192.168.1.4, 103.45.XX</td>
                                                                    <td>Today, 07:22 AM</td>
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
                                            <!-- input form start  -->
                                            <div>
                                                <div class="settings-cardsde">
                                                    <div class="card-header">
                                                        <h2>Multi-Login Settings</h2>
                                                    </div>

                                                    <form class="card-body">
                                                        <div class="input-grid">
                                                            <div class="form-group">
                                                                <label>Max Sessions Per Account</label>
                                                                <input type="text" placeholder="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Action on Violation</label>
                                                                <input type="text" placeholder="">
                                                            </div>


                                                        </div>
                                                        <div class="input_grid_col_3">
                                                            <div class="form-group">
                                                                <label>Auto Block After Violations</label>
                                                                <input type="text" placeholder="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Notify Super Admin</label>
                                                                <input type="text" placeholder="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Notify Company Admin</label>
                                                                <input type="text" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="card-footer">
                                                            <button type="submit" class="btn-primary">Save &
                                                                Publish</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- input form end  -->
                                        </div>
                                        <div class="tab-content" id="tab4">
                                            <div>
                                                <div class="table_container_box table_container_title_radius">
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Company</th>
                                                                    <th>Storage Used </th>
                                                                    <th>Threshold</th>
                                                                    <th>Archive Policy</th>
                                                                    <th>Last Archive</th>
                                                                    <th>Archive Size</th>
                                                                    <th>Sync Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Healthy</div>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="near_threshold">Near Threshold</div>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Healthy</div>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Healthy</div>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">No Archive
                                                                            Yet</div>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">No Archive
                                                                            Yet</div>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>38.2 GB</td>
                                                                    <td>45 GB</td>
                                                                    <td>2 Years / 45 GB</td>
                                                                    <td>15 Feb 2025</td>
                                                                    <td>12.4 GB</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem "> Archive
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
                                        <div class="tab-content" id="tab5">
                                            <div>
                                                <div class="table_container_box table_container_title_radius">
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Cron ID</th>
                                                                    <th>Job Name</th>
                                                                    <th>Related Feature</th>
                                                                    <th>Frequency</th>
                                                                    <th>Last Run</th>
                                                                    <th>Last Run Status</th>
                                                                    <th>Next Run</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Success</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="near_threshold">Failed</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Success</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Success</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Success</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Success</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                                                    <td>CRN-001</td>
                                                                    <td>Ticket Auto Escalation</td>
                                                                    <td>Ticketing System</td>
                                                                    <td>Every 6 hours</td>
                                                                    <td>Today, 06:00 AM</td>
                                                                    <td>
                                                                        <div class="status_badgess_ystem ">Success</div>
                                                                    </td>
                                                                    <td>Today, 12:00 PM</td>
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
                                        <div class="tab-content" id="tab6">
                                            <div>
                                                <div class="table_container_box table_container_title_radius">
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Company</th>
                                                                    <th>2FA Status </th>
                                                                    <th>Method</th>
                                                                    <th>Users Enrolled</th>
                                                                    <th>Last 2FA Activity</th>
                                                                    <th>Failed Attempts</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                                                    <td>Arora Industries</td>
                                                                    <td>
                                                                        <div class="enable_active">
                                                                            Enable
                                                                        </div>
                                                                    </td>
                                                                    <td>Google Authenticator</td>
                                                                    <td>38</td>
                                                                    <td>Today, 09:10 AM</td>
                                                                    <td>2</td>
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
                                            <!-- input form start  -->
                                            <div>
                                                <div class="settings-cardsde">
                                                    <div class="card-header">
                                                        <h2>Global 2FA Settings</h2>
                                                    </div>

                                                    <form class="card-body">
                                                        <div class="input-grid">
                                                            <div class="form-group">
                                                                <label>Default 2FA Method</label>
                                                                <input type="text" placeholder="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Force 2FA for All Companies</label>
                                                                <input type="text" placeholder="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Grace Period After Enabling</label>
                                                                <input type="text" placeholder="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Notify Admin on Failed Attempts</label>
                                                                <input type="text" placeholder="">
                                                            </div>
                                                        </div>

                                                        <div class="card-footer">
                                                            <button type="submit" class="btn-primary">Save &
                                                                Publish</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- input form end  -->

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
                                                <h3>
                                                    System Management
                                                </h3>
                                                <!-- <p>Sales Executive · Arora Industries Pvt Ltd · March 2025</p> -->
                                            </div>
                                            <button class="dropbtn">...</button>
                                        </div>

                                        <div class="drawer-body industries_ses">
                                            AAJIR KHAN
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    @endsection

    @push('scripts')
@push('scripts')
    <script src="{{ asset('asset/js/super-admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/sa-system-management.js') }}"></script>
@endpush
     @endpush