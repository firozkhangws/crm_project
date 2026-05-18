@extends('super_admin.layout.master')

@section('content')
<style>
    .high_active{
    background:#ffe7c7;
    color:#ff9800;
}
</style>
                        <div class="row g-0 g-md-3">
                            <div class="col-12">


                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Total Raised</p>
                                                <h2>{{ $totalRaised }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Open</p>
                                                <h2>{{ $openTickets }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">In Progress</p>
                                                <h2>{{ $inProgressTickets }}</h2>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <div class="card-box_clients card-box_clients_blnk mb-3">
                                            <div>
                                                <p class="title">Resolved</p>
                                                <h2>{{ $resolvedTickets }}</h2>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table_header_flex">
                                    <h2 class="main-title">All Tickets</h2>
                                    <div class="filter_group">
                                        <form id="filterForm" action="{{ route('admin.all_tickets') }}" method="GET" style="display:flex; gap:10px; align-items:center;">
                                            <div class="dropdown_wrapper">
                                                <select name="status" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="">All Status</option>
                                                    <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                                                    <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                                    <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <div class="dropdown_wrapper">
                                                <select name="priority" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="">All Priority</option>
                                                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                                    <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>

                                            <div class="dropdown_wrapper">
                                                <select name="issue_category" class="filter_dropdown" onchange="document.getElementById('filterForm').submit()">
                                                    <option value="">All Category</option>
                                                    <option value="technical_issue" {{ request('issue_category') == 'technical_issue' ? 'selected' : '' }}>Technical Issue</option>
                                                    <option value="billing_issue" {{ request('issue_category') == 'billing_issue' ? 'selected' : '' }}>Billing Issue</option>
                                                    <option value="account_issue" {{ request('issue_category') == 'account_issue' ? 'selected' : '' }}>Account Issue</option>
                                                    <option value="course_issue" {{ request('issue_category') == 'course_issue' ? 'selected' : '' }}>Course Issue</option>
                                                    <option value="mentor_issue" {{ request('issue_category') == 'mentor_issue' ? 'selected' : '' }}>Mentor Issue</option>
                                                    <option value="general_query" {{ request('issue_category') == 'general_query' ? 'selected' : '' }}>General Query</option>
                                                </select>
                                                <i class="fa-solid fa-chevron-down custom-arrow"></i>
                                            </div>
                                            
                                            <div class="dropdown_wrapper">
                                                <a href="{{ route('admin.all_tickets') }}" class="btn cancel-btn" style="height: 40px; display: flex; align-items: center; padding: 0 15px; text-decoration:none;">Clear</a>
                                            </div>
                                        </form>

                                        <div class="dropdown_wrapper">
                                            <div class="raise-button">
                                                <button onclick="openModal()"> <svg width="18" height="18"
                                                        viewBox="0 0 14 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7 2.91667V11.0833" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M2.91699 6.99998H11.0837" stroke="white"
                                                            stroke-width="1.16667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    Raise New Ticket</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table_container_box">
                                    <h2 class="table-title">Tickets Listing </h2>
                                    <div class="performance_table_main">
                                        <table class="performance_table">
                                            <thead>
                                                <tr>
                                                    <th>Ticket ID</th>
                                                    <th> Issue </th>
                                                    <th>Priority</th>
                                                    <th>Status</th>
                                                    <th>Raised By</th>
                                                    <th>Raised on</th>
                                                    <th>Last Update</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                @forelse($tickets as $ticket)
                                                <tr>
                                                    <td>{{ $ticket->ticket_id }}</td>
                                                    <td>{{ $ticket->issue_title }}</td>
                                                    <td>

                                                        @if($ticket->priority == 'urgent')

                                                            <span class="status-badge status-new">
                                                                {{ ucfirst($ticket->priority) }}
                                                            </span>

                                                        @elseif($ticket->priority == 'high')

                                                            <span class="status-badge high_active">
                                                                {{ ucfirst($ticket->priority) }}
                                                            </span>

                                                        @elseif($ticket->priority == 'medium')

                                                            <span class="status-badge medium_active">
                                                                {{ ucfirst($ticket->priority) }}
                                                            </span>

                                                        @else

                                                            <span class="status-badge status-cold">
                                                                {{ ucfirst($ticket->priority) }}
                                                            </span>

                                                        @endif

                                                    </td>
                                                    <td>{{ $ticket->status }}</td>
                                                    <td>{{ $ticket->raised_by }}</td>
                                                    <td>{{ date('d M Y', strtotime($ticket->created_at)) }}</td>
                                                    <td>{{ date('d M Y', strtotime($ticket->updated_at)) }}</td>
                                                    <td class="action-cell">
                                                        <div class="dropdown">
                                                            <button class="dropbtn"
                                                                onclick="toggleDropdown(this)">...</button>
                                                            <div class="dropdown-content">
                                                                <a href="javascript:void(0)" onclick="handleEdit({{ $ticket->id }})">Edit</a>
                                                                <a href="#">View</a>
                                                                <a href="javascript:void(0)" onclick="handleDelete({{ $ticket->id }})" class="delete-btn">Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">
                                                        No Tickets Found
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
                                    <form id="ticketForm" action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="drawer-content">
                                            @csrf
                                            <input type="hidden" name="ticket_id" id="ticket_id_hidden">
                                        <div class="drawer-header industries industries_specesde">
                                            <div>
                                                <h3 id="modal_title">Raise New Ticket</h3>
                                            </div>
                                            <button class="dropbtn">...</button>
                                        </div>

                                        <div class="drawer-body industries_ses">
                                            <div class="modal-body_child_title">
                                                <div class="input-group">
                                                    <label>Issue Title</label>
                                                    <div class="custom-select">
                                                        <input type="text" name="issue_title" value="{{ old('issue_title') }}" id="issue_title">
                                                    </div>
                                                        <span class="text-danger error-text issue_title_error"></span>
                                                </div>

                                                <div class="input-group">
                                                    <label>Issue Description</label>
                                                    <div class="custom-select">
                                                        <textarea name="issue_description" id="issue_description" rows="6">{{ old('issue_description') }}</textarea>
                                                    </div>
                                                    <span class="text-danger error-text issue_description_error"></span>
                                                </div>


                                                <div class="input-group">
                                                    <label>Issue Category</label>
                                                    <div class="custom-select">
                                                        <select name="issue_category" id="issue_category">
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
                                                    <span class="text-danger error-text issue_category_error"></span>
                                                </div>

                                                <div class="input-group">
                                                    <label>Priority</label>
                                                    <div class="custom-select">
                                                        <select name="priority" id="priority">
                                                            <option value="" selected disabled></option>
                                                            <option value="low">Low</option>
                                                            <option value="medium">Medium</option>
                                                            <option value="high">High</option>
                                                            <option value="urgent">Urgent</option>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                    </div>
                                                    <span class="text-danger error-text priority_error"></span>
                                                </div>
                                                <div class="input-group">
                                                    <label>Attachments</label>
                                                    <div class="custom-select">
                                                        <div class="custom-select_inputs">
                                                            <input type="file" name="attachment">
                                                        </div>
                                                    </div>
                                                    <div id="current_attachment_div" style="display:none; margin-top:10px;">
                                                        <a href="" id="current_attachment_link" target="_blank" style="color:blue; text-decoration:underline;">View Current Attachment</a>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>


                                        <div class="btn_containers_Cancel industries_ses">
                                            <button class="btn cancel-btn" onclick="closeModal()">Cancel</button>
                                            <button type="submit" class="btn save-btn" id="save_btn_text">Submit Ticket</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
@endsection

@push('scripts')
    <meta name="csrf-token"          content="{{ csrf_token() }}">
    <meta name="tickets-store-url"   content="{{ route('tickets.store') }}">
    <meta name="tickets-edit-url"    content="{{ url('admin/tickets/edit') }}">
    <meta name="tickets-update-url"  content="{{ url('admin/tickets/update') }}">
    <meta name="tickets-delete-url"  content="{{ url('admin/tickets/delete') }}">
    <meta name="tickets-asset-url"   content="{{ asset('uploads/tickets') }}">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/all-tickets.js') }}"></script>
@endpush