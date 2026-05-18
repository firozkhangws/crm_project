@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Login UI & Subdomain</h2>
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
                                                <option selected disabled>Package</option>
                                                <option>Enterprise</option>
                                                <option>Standard</option>
                                                <option>Premium</option>
                                                <option>Basic</option>
                                            </select>
                                            <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                        </div>

                                    </div>
                                </div>
                                <div class="table_container_box">
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Company </th>
                                                    <th>Subdomain</th>
                                                    <th>Logo</th>
                                                    <th>Brand Name</th>
                                                    <th>Brand Color</th>
                                                    <th>Login UI Status</th>
                                                    <th>Subdomain Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries Pvt Ltd</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td>✅ Uploaded</td>
                                                    <td>Arora Industries</td>
                                                    <td>
                                                        <div class="color-chose">
                                                            <div class="industries_box"></div> #1A3C6E
                                                        </div>
                                                    </td>
                                                    <td>
                                                        ✅ Customised
                                                    </td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Active</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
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
                                <div class="pagination_wrapper">
                                    <div class="pagination_container" id="pagination-controls">
                                        <button class="page_btn prev_btn">Prev</button>
                                        <button class="page_btn next_btn">Next</button>
                                    </div>
                                </div>
                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content">
                                        <div class="drawer-header create_new_format industries_specesde">
                                            <h3>Edit Login UI & Subdomain</h3>
                                        </div>

                                        <div class="drawer-body industries_ses">
                                            <div class="section-divider section_divider_hdyt">
                                                <span>Subdomain Settings</span>
                                            </div>
                                            <div class="modal-body_child_title">
                                                <div class="input-group">
                                                    <label>Change Subdomain</label>
                                                    <div class="custom-select">
                                                        <input type="text"
                                                            placeholder="e.g. aroraindustries .techlipse.in">
                                                    </div>
                                                </div>

                                                <div class="section-divider section_divider_hdyt">
                                                    <span> Brand Identity</span>
                                                </div>


                                                <div class="input-group">
                                                    <label>Brand / Company Name</label>
                                                    <div class="custom-select">
                                                        <input type="text" placeholder="Name shown on login page">
                                                    </div>
                                                </div>

                                                <div class="input-group">
                                                    <label>Upload logo</label>
                                                    <div class="custom-select">
                                                        <div class="custom-select_inputs">
                                                            <input type="file">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="input-group">
                                                    <label>Favicon Upload</label>
                                                    <div class="custom-select">
                                                        <div class="custom-select_inputs">
                                                            <input type="file">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="section-divider section_divider_hdyt">
                                                <span>Login Page Appearance</span>
                                            </div>
                                            <div class="modal-body_child_title">
                                                <div class="input-group">
                                                    <label>Primary Brand Color</label>
                                                    <div class="custom-select">
                                                        <div class="color-box">
                                                            <input type="color" id="primaryColor" value="#1A3C6E">
                                                            <span id="colorCode">#1A3C6E</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Login Page Background</label>
                                                    <div class="optionsing">
                                                        <label class="optionad active">
                                                            <input type="radio" name="bgType" value="solid" checked>
                                                            Solid Color
                                                        </label>
                                                        <label class="optionad">
                                                            <input type="radio" name="bgType" value="gradient">
                                                            Gradient
                                                        </label>
                                                        <label class="optionad">
                                                            <input type="radio" name="bgType" value="image">
                                                            Custom Image
                                                        </label>
                                                    </div>
                                                </div>
                                                <!-- SOLID -->
                                                <div class="sectionsd active" id="solidSection">
                                                    <div class="input-group">
                                                        <label>Background Color</label>
                                                        <div class="color-box sfehelo">
                                                            <input type="color" id="bgColor" value="#1A3C6E">
                                                            <span id="bgColorCode">#1A3C6E</span>
                                                        </div>
                                                    </div>
                                                    <div class="input-group">
                                                        <label>Button Color</label>
                                                        <div class="color-box sfehelo">
                                                            <input type="color" id="btnColor" value="#1A3C6E">
                                                            <span id="btnColorCode">#1A3C6E</span>
                                                        </div>
                                                    </div>
                                                    <div class="input-group">
                                                        <label>Button Text Color</label>
                                                        <div class="color-box sfehelo">
                                                            <input type="color" id="textColor" value="#1A3C6E">
                                                            <span id="textColorCode">#1A3C6E</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- GRADIENT -->
                                                <div class="sectionsd" id="gradientSection">
                                                    <div class="input-group">
                                                        <label>Gradient Colors</label>
                                                        <div class="color-box sfehelo">
                                                            <input type="color" id="grad1" value="#1A3C6E">
                                                            <input type="color" id="grad2" value="#ff00ff">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- IMAGE -->
                                                <div class="sectionsd" id="imageSection">
                                                    <div class="input-group">
                                                        <label>Upload Image</label>
                                                        <div class="custom-select custom-select_inputs">
                                                            <input type="file">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="btn_containers_Cancel">
                                                    <button class="btn cancel-btn"
                                                        onclick="closeModal()">Cancel</button>
                                                    <button class="btn save-btn">Save SEO Settings</button>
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
    <script src="{{ asset('asset/js/sa-login-ui-subdomain.js') }}"></script>
@endpush
@endpush