@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Knowledge Base</h2>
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
                                                    <th>Meta Title</th>
                                                    <th>Meta Keywords</th>
                                                    <th>Meta Description</th>

                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                <tr>
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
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
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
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
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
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
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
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
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#" >View</a>
                                                                <a href="#" onclick="handleDelete()"
                                                                    class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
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
                                                    <td>Arora Industries</td>
                                                    <td>arora.techlipse.in</td>
                                                    <td class="white_spece_leading">Arora Industries — Industrial Parts
                                                        & Manufacturing</td>
                                                    <td class="white_spece_leading">industrial parts, bearings,
                                                        hydraulic, manufacturing</td>
                                                    <td class="white_spece_leading">Leading supplier of industrial
                                                        components and manufacturing solutions in Punjab</td>
                                                    <td>
                                                        <div class="status_badgess_ystem ">Configured</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#" onclick="openModal()">Edit</a>
                                                                <a href="#" >View</a>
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
                                        <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3>Edit SEO Settings</h3>
                                            </div>
                                            <button class="dropbtn">...</button>
                                        </div>
                                        <div class="drawer-body industries_ses">
                                            <div class="modal-body_child_title">
                                                <div class="input-group">
                                                    <label>Meta Title</label>
                                                    <div class="custom-select">
                                                        <input type="text" placeholder="e.g. Arora Industries">
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Meta Keywords</label>
                                                    <div class="custom-select">
                                                        <input type="text"
                                                            placeholder="e.g. industrial parts, bearings">
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label>Meta Description</label>
                                                    <div class="custom-select">
                                                        <textarea name="" rows="6" id=""
                                                            placeholder="e.g. Leading supplier of industrial components..."></textarea>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="btn_containers_Cancel industries_ses">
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
    <script src="{{ asset('asset/js/sa-knowledge-base.js') }}"></script>
@endpush