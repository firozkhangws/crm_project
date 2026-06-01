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
                                                    <span class="btn_text">{{ $setting->connection_status ?? 'Connected' }}</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="register_butonn">
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>API Provider</label>
                                                        <input type="text" value="{{ $setting->api_provider ?? '' }}" readonly>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Connected Number</label>
                                                        <input type="text" value="{{ $setting->connected_number ?? '' }}" readonly>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Business Account Name</label>
                                                        <input type="text" value="{{ $setting->business_name ?? '' }}" readonly>
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Connected Since</label>
                                                        <input type="text"  value="{{ $setting->connected_since ?? '' }}" readonly>
                                                    </div>
                                                </div>


                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Last Message Sent</label>
                                                        <input type="text" value="{{ $setting->last_message_sent ?? '' }}" readonly>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-6 col-lg-4 col-xl-4">
                                                    <div class="form_group">
                                                        <label>Messages Sent This Month</label>
                                                        <input type="text" value="{{ $setting->messages_sent_month ?? '' }}" readonly>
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
                                            <button class="register_btn" onclick="openModal()">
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
                                                    @forelse($triggers as $trigger)
                                                    <tr>
                                                        <td>{{ $trigger->trigger_event }}</td>
                                                        <td>{{ $trigger->message_content }}</td>
                                                        <td><span class="status-badge status-cold">{{ ucfirst(str_replace('_', ' ', $trigger->status)) }}</span></td>
                                                    </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center">
                                                                No Trigger Found
                                                            </td>

                                                        </tr>
                                                    @endforelse
                                                 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div id="viewModal" class="side-drawer">
                                        <form id="triggerForm" action="{{ route('whatsapp.trigger.store') }}" method="POST">
                                             @csrf
                                        <input type="hidden" name="form_type" value="trigger">
                                        <div class="drawer-content">
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3>Create Message Triggers</h3>
                                                 
                                                </div>
                                                <button class="dropbtn">...</button>
                                            </div>

                                            <div class="drawer-body industries_ses">
                                                <div class="modal-body_child_title">
                                                    <div class="input-group">
                                                        <label>Trigger Event</label>
                                                        <div class="custom-select">
                                                            <input type="text" name="trigger_event" value="{{ old('trigger_event') }}" placeholder="Enter Trigger Event">
                                                        </div>
                                                         <div class="error trigger_event_error"></div>
                                                    </div>

                                                    <div class="input-group">
                                                        <label>Message Content</label>
                                                        <div class="custom-select">
                                                            <textarea name="message_content" rows="6" placeholder="Enter Message">{{ old('message_content') }}</textarea>
                                                        </div>
                                                        <div class="error message_content_error"></div>
                                                    </div>


                                                    <div class="input-group">
                                                        <label>Status</label>
                                                        <div class="custom-select">
                                                            <select name="status">

                                                                <option value="">Select Status</option>

                                                                <option value="pending"
                                                                    {{ old('status') == 'pending' ? 'selected' : '' }}>
                                                                    Pending
                                                                </option>

                                                                <option value="in_progress"
                                                                    {{ old('status') == 'in_progress' ? 'selected' : '' }}>
                                                                    In Progress
                                                                </option>

                                                                <option value="resolved"
                                                                    {{ old('status') == 'resolved' ? 'selected' : '' }}>
                                                                    Resolved
                                                                </option>

                                                                <option value="rejected"
                                                                    {{ old('status') == 'rejected' ? 'selected' : '' }}>
                                                                    Rejected
                                                                </option>

                                                                <option value="closed"
                                                                    {{ old('status') == 'closed' ? 'selected' : '' }}>
                                                                    Closed
                                                                </option>

                                                            </select>

                                                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                        </div>
                                                       <div class="error status_error"></div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="btn_containers_Cancel industries_ses">
                                                <button type="button" class="btn cancel-btn" onclick="closeModal()">Cancel</button>
                                                <button type="submit" class="btn save-btn">Submit Triggers</button>
                                            </div>
                                        </div>
                                        </form>
                                    </div>

                                </div>
                                <div class="col-12">

                                    <div class="table_container_box">
                                        <div class="message_box">
                                            <h2 class="table-title">Message Templates</h2>
                                            <button class="register_btn" onclick="openTemplateModal()">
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
                                                    @forelse($templates as $template)
                                                    <tr>
                                                        <td>{{ $template->template_id }}</td>
                                                        <td>{{ $template->template_name }}</td>
                                                        <td>{{ $template->used_for }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($template->last_edited)->format('d M Y') }}</td>
                                                        <td><span class="status-badge status-cold"> {{ ucfirst($template->status) }}</span></td>
                                                    </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">
                                                                No Template Found
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div id="templateModal" class="side-drawer">
                                        <form id="templateForm" action="{{ route('whatsapp.template.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="form_type" value="template">
                                        <div class="drawer-content">
                                            
                                            <div class="drawer-header industries industries_specesde">
                                                <div>
                                                    <h3>Create Message Template</h3>
                                                </div>
                                                            <button class="dropbtn">...</button>
                                            </div>

                                            <div class="drawer-body industries_ses">
                                                <div class="modal-body_child_title">

                                                    <!-- Template ID -->
                                                    <div class="input-group">
                                                        <label>Template ID</label>
                                                        <div class="custom-select">
                                                            <input type="text" name="template_id" value="{{ old('template_id') }}" placeholder="Enter Template ID">
                                                        </div>
                                                        <div class="error template_id_error"></div>
                                                    </div>

                                                    <!-- Template Name -->
                                                    <div class="input-group">
                                                        <label>Template Name</label>
                                                        <div class="custom-select">
                                                            <input type="text" name="template_name" value="{{ old('template_name') }}" placeholder="Enter Template Name">
                                                        </div>
                                                        <div class="error template_name_error"></div>
                                                    </div>

                                                    <!-- Used For -->
                                                    <div class="input-group">
                                                        <label>Used For</label>
                                                        <div class="custom-select">
                                                            <input type="text" name="used_for" value="{{ old('used_for') }}" placeholder="Enter Purpose">
                                                        </div>
                                                         <div class="error used_for_error"></div>
                                                    </div>

                                                    <!-- Last Edited -->
                                                    <div class="input-group">
                                                        <label>Last Edited</label>
                                                        <div class="custom-select">
                                                            <input type="date" name="last_edited" value="{{ old('last_edited') }}">
                                                        </div>
                                                    </div>
                                                    <div class="error last_edited_error"></div>

                                                    <!-- Status -->
                                                    <div class="input-group">
                                                        <label>Status</label>
                                                        <div class="custom-select">
                                                            <select name="status">

                                                                <option value="">Select Status</option>

                                                                <option value="approved"
                                                                    {{ old('status') == 'approved' ? 'selected' : '' }}>
                                                                    Approved
                                                                </option>

                                                                <option value="pending"
                                                                    {{ old('status') == 'pending' ? 'selected' : '' }}>
                                                                    Pending
                                                                </option>

                                                                <option value="draft"
                                                                    {{ old('status') == 'draft' ? 'selected' : '' }}>
                                                                    Draft
                                                                </option>

                                                                <option value="rejected"
                                                                    {{ old('status') == 'rejected' ? 'selected' : '' }}>
                                                                    Rejected
                                                                </option>

                                                            </select>

                                                            <i class="fa-solid fa-chevron-down arrow-icon"></i>
                                                        </div>
                                                        <div class="error status_error"></div>
                                                    </div>

                                                </div>
                                            </div>

                                            <!-- BUTTONS -->
                                            <div class="btn_containers_Cancel industries_ses">                                                    
                                                <button type="button" class="btn cancel-btn" onclick="closeTemplateModal()">Cancel</button>
                                                <button type="submit" class="btn save-btn">
                                                    Save Template
                                                </button>
                                            </div>

                                        </div>
                                         </form>
                                    </div>
                                </div>
                            </div>
                        </div>
       
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('asset/js/admin-common.js') }}"></script>
    <script src="{{ asset('asset/js/whatsapp-settings.js') }}"></script>
@endpush