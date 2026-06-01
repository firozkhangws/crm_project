@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-0 g-md-3">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Items</p>
                                                <h2>{{ $total_items }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">In Stock</p>
                                                <h2>{{ $in_stock }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Low Stock</p>
                                                <h2>{{ $low_stock }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Out of Stock</p>
                                                <h2>{{ $out_of_stock }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Inventory Management</h2>
                                    <div class="filter_group">
                                        <form id="filterForm" method="GET" action="{{ route('admin.inventory_management') }}" style="display:contents;">
                                            
                                            <!-- Search Input -->
                                            <div class="dropdown_wrapper" style="position: relative; display: flex; align-items: center;">
                                                <input type="text" name="search" class="filter_dropdown" placeholder="Search item, SKU, brand..." value="{{ request('search') }}" style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 0 10px 0 30px; height: 38px; width: 200px;">
                                                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; color: #a0aec0; font-size: 13px;"></i>
                                            </div>

                                            <!-- Category Filter -->
                                            <div class="dropdown_wrapper">
                                                <select name="category" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="" selected disabled>Category</option>
                                                    <option value="">All Categories</option>
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                    @endforeach
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <!-- Stock Status Filter -->
                                            <div class="dropdown_wrapper">
                                                <select name="status" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="" selected disabled>Stock Status</option>
                                                    <option value="">All Statuses</option>
                                                    <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                                    <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <!-- Supplier Filter -->
                                            <div class="dropdown_wrapper">
                                                <select name="supplier_name" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="" selected disabled>Supplier</option>
                                                    <option value="">All Suppliers</option>
                                                    @foreach($suppliers as $sup)
                                                        <option value="{{ $sup }}" {{ request('supplier_name') == $sup ? 'selected' : '' }}>{{ $sup }}</option>
                                                    @endforeach
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>
                                            
                                            <!-- Reset Button -->
                                            @if(request()->anyFilled(['search', 'category', 'status', 'supplier_name']))
                                                <div class="dropdown_wrapper">
                                                    <a href="{{ route('admin.inventory_management') }}" class="btn text-danger" style="display: flex; align-items: center; justify-content: center; height: 38px; border: 1px solid #fed7d7; border-radius: 6px; padding: 0 12px; background-color: #fff5f5; text-decoration: none; font-size: 13px; font-weight: 500;">Reset</a>
                                                </div>
                                            @endif
                                        </form>

                                        <!-- Add Button -->
                                        <div class="dropdown_wrapper">
                                            <div class="raise-button">
                                                <button onclick="openInventoryModal()"> <svg width="18" height="18"
                                                        viewBox="0 0 14 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7 2.91667V11.0833" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M2.91699 6.99998H11.0837" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    Add New Item </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="table_container_box">
                                    <h2 class="table-title"> Inventory Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>SKU</th>
                                                    <th>Item Name</th>
                                                    <th>Category</th>
                                                    <th>Supplier</th>
                                                    <th>Qty</th>
                                                    <th>Unit</th>
                                                    <th>Threshold</th>
                                                    <th>Last Restocked</th>
                                                    <th>Stock Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                @forelse($inventories as $item)
                                                    <tr>
                                                        <td>{{ $item->sku }}</td>
                                                        <td>{{ $item->item_name }}</td>
                                                        <td>{{ $item->category ?? 'N/A' }}</td>
                                                        <td>{{ $item->supplier_name ?? 'N/A' }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>{{ $item->unit ?? 'Pcs' }}</td>
                                                        <td>{{ $item->threshold }}</td>
                                                        <td>{{ $item->last_restocked ? \Carbon\Carbon::parse($item->last_restocked)->format('d M Y') : 'N/A' }}</td>
                                                        <td><span class="status-badge {{ $item->stock_badge_class }}">{{ $item->stock_status }}</span></td>
                                                        <td class="action-cell">
                                                            <div class="dropdown">
                                                                <button class="dropbtn"
                                                                    onclick="toggleDropdown(this)">...</button>
                                                                <div class="dropdown-content">
                                                                    <a href="#" onclick="editInventory({{ $item->id }})">Edit</a>
                                                                    <a href="#" onclick="viewInventory({{ $item->id }})">View</a>
                                                                    <a href="#" class="delete-btn" onclick="deleteInventory({{ $item->id }})">Delete</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="10" style="text-align: center;">No Inventory Items Found</td>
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


                                <!-- ADD / EDIT INVENTORY MODAL -->
                                <div id="inventoryModal" class="side-drawer">
                                    <div class="drawer-content">
                                        <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3 id="modal_title">Add New Item</h3>
                                            </div>
                                            <button class="close_button" onclick="closeInventoryModal()">
                                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M1.4 14L0 12.6L5.6 7L0 1.4L1.4 0L7 5.6L12.6 0L14 1.4L8.4 7L14 12.6L12.6 14L7 8.4L1.4 14Z"
                                                        fill="black" />
                                                </svg>
                                            </button>
                                        </div>

                                        <form id="inventoryForm" method="POST" action="{{ route('inventory.store') }}" class="drawer-body industries_ses">
                                            @csrf
                                            <input type="hidden" id="inventory_id" name="id">

                                            <div class="section-divider section_divider_hdyt">
                                                <span>Item Information</span>
                                            </div>
                                            <div class="modal-body_child_title">

                                                <div class="input-group">
                                                    <label>Item Name</label>
                                                    <div class="custom-select">
                                                        <input type="text" name="item_name" id="item_name" placeholder="e.g. Industrial Bearing 6205">
                                                    </div>
                                                    <small class="text-danger error_item_name"></small>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Category</label>
                                                            <div class="custom-select">
                                                                <select name="category" id="category">
                                                                    <option value="" selected disabled>Select Category</option>
                                                                    <option value="Bearings">Bearings</option>
                                                                    <option value="Lubricants">Lubricants</option>
                                                                    <option value="Electrical">Electrical</option>
                                                                    <option value="Hardware">Hardware</option>
                                                                    <option value="Pipes">Pipes</option>
                                                                    <option value="Others">Others</option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_category"></small>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Unit of Measurement</label>
                                                            <div class="custom-select">
                                                                <select name="unit" id="unit">
                                                                    <option value="" selected disabled>Select Unit</option>
                                                                    <option value="Pcs">Pieces (Pcs)</option>
                                                                    <option value="Box">Boxes</option>
                                                                    <option value="Kg">Kilograms (Kg)</option>
                                                                    <option value="Ltr">Liters (Ltr)</option>
                                                                    <option value="Mtr">Meters (Mtr)</option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_unit"></small>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>HSN Code</label>
                                                            <div class="custom-select">
                                                                <input type="text" name="hsn_code" id="hsn_code" placeholder="e.g. 8482">
                                                            </div>
                                                            <small class="text-danger error_hsn_code"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Brand</label>
                                                            <div class="custom-select">
                                                                <input type="text" name="brand" id="brand" placeholder="e.g. SKF">
                                                            </div>
                                                            <small class="text-danger error_brand"></small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="input-group">
                                                    <label>Country of Origin</label>
                                                    <div class="custom-select">
                                                        <input type="text" name="country_of_origin" id="country_of_origin" placeholder="e.g. India">
                                                    </div>
                                                    <small class="text-danger error_country_of_origin"></small>
                                                </div>

                                                <div class="input-group">
                                                    <label>Item Description</label>
                                                    <div class="custom-select">
                                                        <textarea name="description" id="description" rows="4" placeholder="Enter item description..."></textarea>
                                                    </div>
                                                    <small class="text-danger error_description"></small>
                                                </div>


                                                <div class="section-divider section_divider_hdyt ">
                                                    <span> Stock Details </span>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Opening Stock Quantity</label>
                                                            <div class="custom-select">
                                                                <input type="number" name="quantity" id="quantity" value="0">
                                                            </div>
                                                            <small class="text-danger error_quantity"></small>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Low Stock Threshold</label>
                                                            <div class="custom-select">
                                                                <input type="number" name="threshold" id="threshold" value="10">
                                                            </div>
                                                            <small class="text-danger error_threshold"></small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="section-divider section_divider_hdyt ">
                                                    <span> Pricing </span>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Purchase Price (₹)</label>
                                                            <div class="custom-select">
                                                                <input type="number" step="0.01" name="purchase_price" id="purchase_price" placeholder="0.00">
                                                            </div>
                                                            <small class="text-danger error_purchase_price"></small>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Selling Price (₹)</label>
                                                            <div class="custom-select">
                                                                <input type="number" step="0.01" name="selling_price" id="selling_price" placeholder="0.00">
                                                            </div>
                                                            <small class="text-danger error_selling_price"></small>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>GST Rate</label>
                                                            <div class="custom-select">
                                                                <select name="gst_rate" id="gst_rate">
                                                                    <option value="" selected disabled>Select GST Rate</option>
                                                                    <option value="0%">0%</option>
                                                                    <option value="5%">5%</option>
                                                                    <option value="12%">12%</option>
                                                                    <option value="18%">18%</option>
                                                                    <option value="28%">28%</option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_gst_rate"></small>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Profit Margin (%)</label>
                                                            <div class="custom-select">
                                                                <input type="text" id="profit_margin_display" readonly placeholder="Calculated automatically" style="background-color: #f8fafc;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="section-divider section_divider_hdyt ">
                                                    <span> Supplier Details </span>
                                                </div>

                                                <div class="input-group">
                                                    <label>Supplier Name</label>
                                                    <div class="custom-select">
                                                        <input type="text" name="supplier_name" id="supplier_name" placeholder="e.g. Rajesh Bearings Co.">
                                                    </div>
                                                    <small class="text-danger error_supplier_name"></small>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Supplier Phone</label>
                                                            <div class="custom-select">
                                                                <input type="text" name="supplier_phone" id="supplier_phone" placeholder="e.g. +91 98150 33241">
                                                            </div>
                                                            <small class="text-danger error_supplier_phone"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        <div class="input-group">
                                                            <label>Supplier Email</label>
                                                            <div class="custom-select">
                                                                <input type="email" name="supplier_email" id="supplier_email" placeholder="e.g. rajesh@bearings.com">
                                                            </div>
                                                            <small class="text-danger error_supplier_email"></small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="input-group">
                                                    <label>Supplier Address</label>
                                                    <div class="custom-select">
                                                        <textarea name="supplier_address" id="supplier_address" rows="3" placeholder="Enter supplier address..."></textarea>
                                                    </div>
                                                    <small class="text-danger error_supplier_address"></small>
                                                </div>

                                                <div class="btn_containers_Cancel industries_ses">
                                                    <button type="button" class="btn cancel-btn" onclick="closeInventoryModal()">Cancel</button>
                                                    <button type="submit" id="save_btn_text" class="btn save-btn">Save & Publish</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>


                                <!-- VIEW INVENTORY DETAILS MODAL -->
                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content content_boxess">
                                        <div class="overflow-hiddenderft">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3 id="view_item_name">Item Name</h3>
                                                    <p id="view_item_meta">SKU · Category · Status</p>
                                                </div>
                                                <button class="close_button" onclick="closeViewModal()">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M1.4 14L0 12.6L5.6 7L0 1.4L1.4 0L7 5.6L12.6 0L14 1.4L8.4 7L14 12.6L12.6 14L7 8.4L1.4 14Z"
                                                            fill="black" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="drawer-body industries_ses">
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Item Information</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>HSN Code</td>
                                                                    <td id="view_hsn_code">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Unit of Measurement</td>
                                                                    <td id="view_unit">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Item Description</td>
                                                                    <td id="view_description">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Brand</td>
                                                                    <td id="view_brand">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Country of Origin</td>
                                                                    <td id="view_country_of_origin">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Date Added</td>
                                                                    <td id="view_created_at">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Stock Information</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Current Stock</td>
                                                                    <td id="view_quantity">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Low Stock Threshold</td>
                                                                    <td id="view_threshold">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Stock Status</td>
                                                                    <td id="view_status">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Last Restocked</td>
                                                                    <td id="view_last_restocked">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title"> Pricing </h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Purchase Price</td>
                                                                    <td id="view_purchase_price">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Selling Price</td>
                                                                    <td id="view_selling_price">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Profit Margin</td>
                                                                    <td id="view_profit_margin">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GST Rate</td>
                                                                    <td id="view_gst_rate">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Supplier Information</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Supplier Name</td>
                                                                    <td id="view_supplier_name">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Phone</td>
                                                                    <td id="view_supplier_phone">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td id="view_supplier_email">-</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Address</td>
                                                                    <td id="view_supplier_address">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/inventory-management.js') }}"></script>
@endpush