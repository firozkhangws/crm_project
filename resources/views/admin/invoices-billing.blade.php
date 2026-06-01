@extends('super_admin.layout.master')

@section('content')
                        <div class="row g-0 g-md-3">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Billed</p>
                                                <h2>₹18,64,000</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Collected</p>
                                                <h2>₹14,22,300</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Pending</p>
                                                <h2>₹2,40,000</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Overdue</p>
                                                <h2>₹2,01,700</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">Invoices & Billing</h2>
                                    <div class="filter_group">
                                        <form id="filterForm" method="GET" action="{{ route('admin.invoices_billing') }}" style="display:contents;">
                                            <div class="dropdown_wrapper">
                                                <select class="filter_dropdown">
                                                    <option selected disabled>Status</option>
                                                    <option value="Paid">Paid</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="Overdue">Overdue</option>
                                                    <option value="Cancelled">Cancelled</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <div class="dropdown_wrapper">
                                                <select name="client_id" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="" selected disabled>Client</option>
                                                    @foreach($clients as $client)
                                                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                                        {{ $client->client_name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <div class="dropdown_wrapper">
                                                <select name="date_range" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="" selected disabled>Date Range</option>
                                                    <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                                                    <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>This Week</option>
                                                    <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month</option>
                                                    <option value="3months" {{ request('date_range') == '3months' ? 'selected' : '' }}>Last 3 Months</option>
                                                    <option value="year" {{ request('date_range') == 'year' ? 'selected' : '' }}>This Year</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <div class="dropdown_wrapper">
                                                <select class="filter_dropdown">
                                                    <option selected disabled>Amount</option>
                                                    <option value="below10k">Below ₹10,000</option>
                                                    <option value="10to50">₹10,000 - ₹50,000</option>
                                                    <option value="50to100">₹50,000 - ₹1,00,000</option>
                                                    <option value="above100">Above ₹1,00,000</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>
                                        </form>

                                        <div class="dropdown_wrapper">
                                            <div class="raise-button">
                                                <button onclick="openCreateInvoiceModal()"> <svg width="18" height="18"
                                                        viewBox="0 0 14 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7 2.91667V11.0833" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M2.91699 6.99998H11.0837" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    Create New Invoice </button>
                                            </div>
                                        </div>
                                    </div>

                                        <div id="createInvoiceModal" class="side-drawer">
                                            <div class="drawer-content">
                                                <div class="drawer-header industries industries_specesde">
                                                    <div>
                                                        <h3>Create New Invoice</h3>
                                                    </div>
                                                    <button class="close_button" onclick="closeCreateInvoiceModal()">
                                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M1.4 14L0 12.6L5.6 7L0 1.4L1.4 0L7 5.6L12.6 0L14 1.4L8.4 7L14 12.6L12.6 14L7 8.4L1.4 14Z"
                                                                fill="black" />
                                                        </svg>
                                                    </button>
                                                </div>

                                                <form id="invoiceForm" data-store-url="{{ route('invoice.store') }}" method="POST" class="drawer-body industries_ses">
                                                    @csrf
                                                     <input type="hidden" id="invoice_id">
                                                    <div class="section-divider section_divider_hdyt">
                                                        <span>Invoice Settings</span>
                                                    </div>
                                                    <div class="modal-body_child_title">

                                                        <div class="input-group">
                                                            <label>Invoice Format</label>
                                                            <div class="custom-select">
                                                                <select name="invoice_format">
                                                                    <option value="" selected="" disabled="">
                                                                        Select Invoice Format
                                                                    </option>
                                                                    <option value="Format A">
                                                                        Format A — Standard GST Invoice
                                                                    </option>

                                                                    <option value="Format B">
                                                                        Format B — Service Invoice
                                                                    </option>

                                                                    <option value="Format C">
                                                                        Format C — Tax Invoice
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                              <small class="text-danger error_invoice_format"></small>
                                                        </div>


                                                        <div class="row">
                                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                <div class="input-group">
                                                                    <label>Invoice Date</label>
                                                                    <div class="custom-select">
                                                                        <input type="date" name="invoice_date" value="{{ old('invoice_date') }}">
                                                                    </div>
                                                                       <small class="text-danger error_invoice_date"></small>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                <div class="input-group">
                                                                    <label>Due Date</label>
                                                                    <div class="custom-select">
                                                                        <input type="date" name="due_date" value="{{ old('due_date') }}">
                                                                    </div>
                                                                     <small class="text-danger error_due_date"></small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="input-group">
                                                            <label>Payment Terms</label>
                                                            <div class="custom-select">
                                                                <select name="payment_terms">
                                                                    <option value="">Select Payment Terms</option>

                                                                    <option value="Immediate">
                                                                        Immediate
                                                                    </option>

                                                                    <option value="7 Days">
                                                                        7 Days
                                                                    </option>

                                                                    <option value="15 Days">
                                                                        15 Days
                                                                    </option>

                                                                    <option value="30 Days">
                                                                        30 Days
                                                                    </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_payment_terms"></small>
                                                        </div>


                                                        <div class="section-divider section_divider_hdyt ">
                                                            <span> Bill To </span>
                                                        </div>


                                                        <div class="input-group">

                                                            <label>Select Client</label>

                                                            <div class="custom-select">

                                                                <select name="client_id">

                                                                    <option value="">
                                                                        Search Client
                                                                    </option>

                                                                    @foreach($clients as $client)

                                                                        <option value="{{ $client->id }}">

                                                                            {{ $client->client_name }}

                                                                        </option>

                                                                    @endforeach

                                                                </select>

                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>

                                                            </div>

                                                                <small class="text-danger error_client_id"></small>

                                                        </div>

                                                        <div class="section-divider section_divider_hdyt">
                                                            <span>Invoice Items</span>
                                                        </div>

                                                        <div class="input-group input-groupsing">

                                                            <label>Items</label>

                                                            <div class="tag-box" id="tagBox">

                                                                <input type="hidden" name="items" id="itemsInput">

                                                                <input type="text"
                                                                    id="tagInput"
                                                                    placeholder="Add Item">

                                                            </div>

                                                            <small class="text-danger error_items"></small>

                                                        </div>


                                                        <div class="section-divider section_divider_hdyt ">
                                                            <span> Tax Settings </span>
                                                        </div>

                                                        <div class="input-group">
                                                            <label>Tax Type
                                                            </label>
                                                            <div class="custom-select">
                                                                <select name="tax_type">
                                                                        <option value="">Select Tax Type</option>

                                                                        <option value="CGST + SGST">
                                                                            CGST + SGST
                                                                        </option>

                                                                        <option value="IGST">
                                                                            IGST
                                                                        </option>

                                                                        <option value="No Tax">
                                                                            No Tax
                                                                        </option>
                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_tax_type"></small>
                                                        </div>


                                                        <div class="input-group">
                                                            <label>Tax Rate</label>
                                                            <div class="custom-select">
                                                                <select name="tax_rate">

                                                                    <option value="">Select Tax Rate</option>

                                                                    <option value="0%">
                                                                        0%
                                                                    </option>

                                                                    <option value="5%">
                                                                        5%
                                                                    </option>

                                                                    <option value="12%">
                                                                        12%
                                                                    </option>

                                                                    <option value="18%">
                                                                        18%
                                                                    </option>

                                                                    <option value="28%">
                                                                        28%
                                                                    </option>

                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_tax_rate"></small>

                                                        </div>




                                                        <div class="input-group">
                                                            <label>Apply Tax On</label>
                                                            <div class="custom-select">
                                                                <select name="apply_tax_on">

                                                                    <option value="">Select Option</option>

                                                                    <option value="All Items">
                                                                        All Items
                                                                    </option>

                                                                    <option value="Selected Items">
                                                                        Selected Items
                                                                    </option>

                                                                    <option value="Taxable Items Only">
                                                                        Taxable Items Only
                                                                    </option>

                                                                </select>
                                                                <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                            </div>
                                                            <small class="text-danger error_apply_tax_on"></small>
                                                        </div>

                                                        <div class="btn_containers_Cancel industries_ses">
                                                            <button class="btn cancel-btn">Preview Format</button>
                                                            <button type="submit" class="btn save-btn">Save & Publish</button>
                                                        </div>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table_container_box">
                                    <h2 class="table-title">invoices Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Invoice ID</th>
                                                    <th> Client </th>
                                                    <th>Amount</th>
                                                    <th>Invoice Date</th>
                                                    <th>Due Date</th>
                                                    <th>Payment Mode</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                @forelse($invoices as $invoice)
                                                <tr>
                                                    <td> INV-{{ $invoice->id }}</td>
                                                    <td>{{ $invoice->client->client_name ?? 'N/A' }}</td>
                                                    <td>₹84,500</td>
                                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</td>
                                                    <td>Bank Transfer</td>
                                                    <td><span class="status-badge status-new">Overdue</span></td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="#"
                                                                    onclick='editInvoice(@json($invoice->load("client")))'>

                                                                        Edit

                                                                </a>
                                                                <a href="#"
                                                                onclick='openViewModal(@json($invoice->load("client")))'>
                                                                    View
                                                                </a>
                                                                <a href="#" class="delete-btn" onclick="deleteInvoice({{ $invoice->id }})">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>

                                                    <td colspan="8" style="text-align:center">

                                                        No Invoice Found

                                                    </td>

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
                                <div id="viewModal" class="side-drawer">
                                    <div class="drawer-content content_boxess">
                                        <div class="overflow-hiddenderft">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3 id="view_client_name">Client Name</h3>
                                                    <p>Mehta Hardware · ₹84,500 · Pending</p>
                                                </div>
                                                <button class="dropbtn">...</button>
                                            </div>
                                            <div class="drawer-body industries_ses">
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Invoice Information</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>Due Date</td>
                                                                    <td id="view_due_date">05 April 2025</td>

                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Terms</td>
                                                                    <td id="view_payment_terms">Net 30 Days</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Invoice Format</td>
                                                                    <td id="view_invoice_format">Format B — GST Invoice with PO Number</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>PO Number</td>
                                                                    <td>PO-MH-2025-0284</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Created By</td>
                                                                    <td>Rakesh Sharma
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Approved By</td>
                                                                    <td>Ramesh Arora</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Billed To</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>

                                                                        Client Name

                                                                    </td>
                                                                    <td id="view_client_names">
                                                                        Mehta Hardware
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Contact Person
                                                                    </td>
                                                                    <td>
                                                                        Rajiv Mehta
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Address</td>
                                                                    <td id="view_client_address">Shop 14, Focal Point Industrial Area,<br>
                                                                        Ludhiana, Punjab — 141010</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GST Number</td>
                                                                    <td id="view_client_gst_number">03AABCM1234F1ZK</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Phone</td>
                                                                    <td id="view_client_primary_phone">+91 98140 22341</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td id="view_client_email">rajiv@mehtahardware.in</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title"> Billed From</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>
                                                                    <td>
                                                                        Company Name
                                                                    </td>
                                                                    <td>Arora Industries Pvt Ltd</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Address
                                                                    </td>
                                                                    <td>Plot 14, Industrial Area Phase 2,<br> Ludhiana,
                                                                        Punjab — 141003</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        GST Number
                                                                    </td>
                                                                    <td>03AABCM1234F1ZK</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Phone
                                                                    </td>
                                                                    <td>+91 98140 22341</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>rajiv@mehtahardware.in</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>



                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Invoice Summary</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Item Description</th>
                                                                    <th>Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>

                                                                    <td>Hydraulic Oil 68 Grade <span
                                                                            class="garades">40pcs</span></td>
                                                                    <td>₹8,550</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Industrial Bearing 6205 <span
                                                                            class="garades">200pcs</span></td>
                                                                    <td>₹62,000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Industrial Grease 5kg <span
                                                                            class="garades">10pcs</span></td>
                                                                    <td>₹5,000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">Subtotal</span>
                                                                    </td>
                                                                    <td>₹75,550</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">CGST 9%</span>
                                                                    </td>
                                                                    <td>₹6,759</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">SGST 9%</span>
                                                                    </td>
                                                                    <td>₹6,759</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">Discount</span>
                                                                    </td>
                                                                    <td>— ₹450</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>
                                                                        <span class="garades">Total Amount</span>
                                                                    </td>
                                                                    <td>₹88,500</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                                <div class="table_container_box active_tickets mb-4">
                                                    <h2 class="table-title">Payment Details</h2>
                                                    <div class="performance_table_main">
                                                        <table class="performance_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Field</th>
                                                                    <th>Details</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table-body">
                                                                <tr>

                                                                    <td>Amount Due</td>
                                                                    <td>₹84,500</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Mode</td>
                                                                    <td>Bank Transfer</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Bank Name</td>
                                                                    <td>Punjab National Bank</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Account Number</td>
                                                                    <td>XXXX XXXX 4821</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>IFSC Code</td>
                                                                    <td>PUNB0141000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Status</td>
                                                                    <td>⏳ Pending</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Payment Due Date</td>
                                                                    <td>05 April 2025</td>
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
                    </div>
                </div>
@endsection

@push('scripts')

    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/invoices-billing.js') }}"></script>
@endpush