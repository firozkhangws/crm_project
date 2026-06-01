/**
 * =============================================================
 * employees.js
 * Page-specific JS for Admin > Employees
 * Handles: Multi-step Modal, Per-Step Validation, View Drawer,
 *          CRUD (AJAX), Search/Filters, Pagination
 * =============================================================
 */

// CSRF & Meta Helper
function getMeta(name) {
    const tag = document.querySelector(`meta[name="${name}"]`);
    return tag ? tag.getAttribute('content') : '';
}

/* ========================================================
   1. DROPDOWN CONTROLS (action dropdowns in table)
   ======================================================== */
function toggleDropdown(btn) {
    document.querySelectorAll('.dropdown-content').forEach(function (d) {
        if (d !== btn.nextElementSibling) d.classList.remove('show');
    });
    btn.nextElementSibling.classList.toggle('show');
}

document.addEventListener('click', function (e) {
    if (!e.target.matches('.dropbtn')) {
        document.querySelectorAll('.dropdown-content').forEach(function (d) {
            d.classList.remove('show');
        });
    }
});

/* ========================================================
   2. VIEW DRAWER
   ======================================================== */
function openModal() {
    var modal = document.getElementById('viewModal');
    if (!modal) return;
    modal.style.display = 'block';
    setTimeout(function () { modal.classList.add('open'); }, 10);
}

function closeModal() {
    var modal = document.getElementById('viewModal');
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () { modal.style.display = 'none'; }, 400);
}

window.addEventListener('click', function (e) {
    if (e.target === document.getElementById('viewModal')) closeModal();
});

/* ========================================================
   3. ADD / EDIT EMPLOYEE WIZARD MODAL
   ======================================================== */
function openCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (!modal) return;
    modal.classList.add('active');

    var idHidden = document.getElementById('employee_id_hidden');
    if (idHidden && !idHidden.value) {
        document.getElementById('modal_title').textContent = 'Add New Employee';
        document.getElementById('save_btn_text').textContent = 'Create Employee';
        document.getElementById('employeeForm').setAttribute('action', getMeta('employees-store-url'));
        document.getElementById('employee_id').value = 'Will be generated automatically';
    }
}

function closeCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (!modal) return;
    modal.classList.remove('active');

    var form = document.getElementById('employeeForm');
    if (form) form.reset();

    var idHidden = document.getElementById('employee_id_hidden');
    if (idHidden) idHidden.value = '';

    clearAllErrors();

    // Clear file previews
    ['offer_letter', 'aadhar_card', 'pan_card', 'bank_passbook'].forEach(function (f) {
        var el = document.getElementById('file_' + f + '_preview');
        if (el) el.innerHTML = '';
    });

    goToStep(1);
}

window.addEventListener('click', function (e) {
    if (e.target === document.getElementById('companyModal')) closeCompanyModal();
});

/* ========================================================
   4. STEP NAVIGATION (with per-step client-side validation)
   ======================================================== */

/**
 * Fields required per step for client-side validation.
 * Each entry: { id: 'input_id', label: 'Human readable label' }
 */
var stepRequiredFields = {
    // Step 1: Basic Personal Information
    1: [
        { id: 'full_name', label: 'Full Name' },
        { id: 'phone', label: 'Phone Number' }
    ],
    // Step 2: Employment Details
    2: [
        { id: 'designation', label: 'Designation' },
        { id: 'department', label: 'Department' },
        { id: 'employment_type', label: 'Employment Type' },
        { id: 'reporting_manager', label: 'Reporting Manager' },
        { id: 'work_location', label: 'Work Location' },
        { id: 'joining_date', label: 'Joining Date' },
        { id: 'monthly_salary', label: 'Monthly Salary' },
        { id: 'incentive_structure', label: 'Incentive Structure' },
        { id: 'incentive_details', label: 'Incentive Details' },
        { id: 'monthly_sales_target', label: 'Monthly Sales Target' },
        { id: 'login_email', label: 'Login Email' },
        { id: 'temporary_password', label: 'Temporary Password' }
    ],
    // Step 3: System Access & Status
    3: [
        { id: 'status', label: 'Employee Status' },
        { id: 'biometric_enrolled', label: 'Biometric Enrolled' },
        { id: 'biometric_device', label: 'Biometric Device' },
        { id: 'biometric_method', label: 'Biometric Method' },
        { id: 'gps_tracking', label: 'GPS Tracking' },
        { id: 'tracking_type', label: 'Tracking Type' },
        { id: 'location_update_frequency', label: 'Location Update Frequency' },
        { id: 'field_employee', label: 'Field Employee' },
        { id: 'mark_attendance_via', label: 'Mark Attendance Via' },
        { id: 'late_arrival_threshold', label: 'Late Arrival Threshold' },
        { id: 'overtime_tracking', label: 'Overtime Tracking' }
    ],
    // Step 4: Document Uploads (optional)
    4: []
};

/**
 * Clear only errors within a specific step panel
 * @param {number} step
 */
function clearStepErrors(step) {
    var panel = document.getElementById('step' + step);
    if (!panel) return;
    panel.querySelectorAll('.error-text').forEach(function (el) {
        el.textContent = '';
    });
}

/**
 * Clear ALL errors across all steps and the validation card.
 */
function clearAllErrors() {
    document.querySelectorAll('.error-text').forEach(function (el) {
        el.textContent = '';
    });
    hideValidationCard();
}

/**
 * Show the validation card with a list of errors.
 * @param {string[]} messages
 */
function showValidationCard(messages) {
    var card = document.getElementById('validation-card');
    var list = document.getElementById('validation-errors-list');
    if (!card || !list) return;

    list.innerHTML = '';
    messages.forEach(function (msg) {
        var li = document.createElement('li');
        li.textContent = msg;
        list.appendChild(li);
    });

    card.classList.remove('d-none');

    // Scroll modal to top so card is visible
    var companyModal = document.querySelector('.company_modal');
    if (companyModal) companyModal.scrollTop = 0;
}

function hideValidationCard() {
    var card = document.getElementById('validation-card');
    var list = document.getElementById('validation-errors-list');
    if (card) card.classList.add('d-none');
    if (list) list.innerHTML = '';
}

/**
 * Validate a single step client-side.
 * Shows inline errors and the validation card.
 * @param {number} step
 * @returns {boolean} - true if valid, false if errors found
 */
function validateStep(step) {
    clearStepErrors(step);
    hideValidationCard();

    var required = stepRequiredFields[step] || [];
    var errors = [];
    var valid = true;

    required.forEach(function (field) {
        var el = document.getElementById(field.id);
        if (!el) return;
        var val = el.value ? el.value.trim() : '';
        if (!val) {
            valid = false;
            errors.push(field.label + ' is required.');
            // Show inline error
            var errSpan = document.querySelector('.error_' + field.id);
            if (errSpan) errSpan.textContent = field.label + ' is required.';
        }
    });

    if (!valid) {
        showValidationCard(errors);
    }

    return valid;
}

/**
 * Navigate to a step directly (no validation — used internally after error returns from server).
 * @param {number} step
 */
function goToStep(step) {
    document.querySelectorAll('.step_content').forEach(function (item) {
        item.classList.remove('active');
    });
    document.querySelectorAll('.step_item').forEach(function (item) {
        item.classList.remove('active', 'completed');
    });

    var currentContent = document.getElementById('step' + step);
    if (currentContent) currentContent.classList.add('active');

    for (var i = 1; i <= step; i++) {
        var tab = document.getElementById('stepTab' + i);
        if (!tab) continue;
        if (i < step)  tab.classList.add('completed');
        if (i === step) tab.classList.add('active');
    }
}

/**
 * Validate current step then advance — called from "Next" buttons.
 * @param {number} fromStep  - step we are leaving
 * @param {number} toStep    - step we want to go to
 */
function nextStep(fromStep, toStep) {
    // When going forward, validate the current step first
    if (toStep > fromStep) {
        if (!validateStep(fromStep)) {
            return; // Stay on current step
        }
    } else {
        // Going back — just clear errors silently
        clearAllErrors();
    }

    goToStep(toStep);
}

/* ========================================================
   5. AJAX CRUD ACTIONS
   ======================================================== */

/**
 * View Employee Details in Side Drawer
 */
function handleView(id) {
    $.ajax({
        url: '/admin/employees/edit/' + id,
        type: 'GET',
        success: function (response) {
            $('#view_full_name_title').text(response.full_name + ' (' + (response.employee_id || 'Pending') + ')');
            $('#view_designation_dept').text((response.designation || 'Staff') + ' · ' + (response.department || 'N/A') + ' Department');

            $('#view_full_name').text(response.full_name || '-');
            $('#view_employee_id').text(response.employee_id || '-');
            $('#view_dob').text(response.dob || '-');
            $('#view_gender').text(response.gender || '-');
            $('#view_phone').text(response.phone || '-');
            $('#view_alternate_phone').text(response.alternate_phone || '-');
            $('#view_email').text(response.email || '-');

            var addressText = [response.address, response.city, response.state, response.pincode].filter(Boolean).join(', ');
            $('#view_address').text(addressText || '-');

            $('#view_emergency_name').text(response.emergency_name || '-');
            $('#view_emergency_relationship').text(response.emergency_relationship || '-');
            $('#view_emergency_phone').text(response.emergency_phone || '-');
            $('#view_aadhar_number').text(response.aadhar_number || '-');
            $('#view_pan_number').text(response.pan_number || '-');
            $('#view_bank_name').text(response.bank_name || '-');
            $('#view_bank_account_number').text(response.bank_account_number || '-');
            $('#view_ifsc_code').text(response.ifsc_code || '-');

            $('#view_designation').text(response.designation || '-');
            $('#view_department').text(response.department || '-');
            $('#view_employment_type').text(response.employment_type || '-');
            $('#view_reporting_manager').text(response.reporting_manager || '-');
            $('#view_work_location').text(response.work_location || '-');
            $('#view_joining_date').text(response.joining_date || '-');
            $('#view_monthly_salary').text(response.monthly_salary || '-');
            $('#view_incentive_structure').text(response.incentive_structure || 'No');
            $('#view_incentive_details').text(response.incentive_details || '-');
            $('#view_monthly_sales_target').text(response.monthly_sales_target || '-');
            $('#view_login_email').text(response.login_email || '-');

            $('#view_biometric_enrolled').text(response.biometric_enrolled || 'No');
            $('#view_biometric_device').text(response.biometric_device || '-');
            $('#view_biometric_method').text(response.biometric_method || '-');
            $('#view_gps_tracking').text(response.gps_tracking || 'No');
            $('#view_tracking_type').text(response.tracking_type || '-');
            $('#view_location_update_frequency').text(response.location_update_frequency || '-');
            $('#view_field_employee').text(response.field_employee || 'No');
            $('#view_mark_attendance_via').text(response.mark_attendance_via || '-');
            $('#view_late_arrival_threshold').text(response.late_arrival_threshold || '-');
            $('#view_overtime_tracking').text(response.overtime_tracking || 'No');

            openModal();
        },
        error: function () {
            alert('Could not load employee details.');
        }
    });
}

/**
 * Edit Employee — pre-fill all form fields and open modal
 */
function handleEdit(id) {
    clearAllErrors();

    $.ajax({
        url: '/admin/employees/edit/' + id,
        type: 'GET',
        success: function (response) {
            // Step 1
            $('#employee_id_hidden').val(response.id);
            $('#employee_id').val(response.employee_id);
            $('#full_name').val(response.full_name);
            $('#dob').val(response.dob);
            $('#gender').val(response.gender);
            $('#phone').val(response.phone);
            $('#alternate_phone').val(response.alternate_phone);
            $('#email').val(response.email);
            $('#address').val(response.address);
            $('#state').val(response.state);
            $('#city').val(response.city);
            $('#pincode').val(response.pincode);
            $('#emergency_name').val(response.emergency_name);
            $('#emergency_relationship').val(response.emergency_relationship);
            $('#emergency_phone').val(response.emergency_phone);
            $('#aadhar_number').val(response.aadhar_number);
            $('#pan_number').val(response.pan_number);
            $('#bank_account_number').val(response.bank_account_number);
            $('#ifsc_code').val(response.ifsc_code);
            $('#bank_name').val(response.bank_name);

            // Step 2
            $('#designation').val(response.designation);
            $('#department').val(response.department);
            $('#employment_type').val(response.employment_type);
            $('#reporting_manager').val(response.reporting_manager);
            $('#work_location').val(response.work_location);
            $('#joining_date').val(response.joining_date);
            $('#monthly_salary').val(response.monthly_salary);
            $('#incentive_structure').val(response.incentive_structure);
            $('#incentive_details').val(response.incentive_details);
            $('#monthly_sales_target').val(response.monthly_sales_target);
            $('#login_email').val(response.login_email);
            $('#temporary_password').val(response.temporary_password);

            // Step 3
            $('#biometric_enrolled').val(response.biometric_enrolled);
            $('#biometric_device').val(response.biometric_device);
            $('#biometric_method').val(response.biometric_method);
            $('#gps_tracking').val(response.gps_tracking);
            $('#tracking_type').val(response.tracking_type);
            $('#location_update_frequency').val(response.location_update_frequency);
            $('#field_employee').val(response.field_employee);
            $('#mark_attendance_via').val(response.mark_attendance_via);
            $('#late_arrival_threshold').val(response.late_arrival_threshold);
            $('#overtime_tracking').val(response.overtime_tracking);
            $('#status').val(response.status);

            // Step 4 — show existing file links
            renderFilePreview('offer_letter',  response.offer_letter,  'Offer Letter');
            renderFilePreview('aadhar_card',   response.aadhar_card,   'Aadhar Card');
            renderFilePreview('pan_card',      response.pan_card,      'PAN Card');
            renderFilePreview('bank_passbook', response.bank_passbook, 'Bank Passbook');

            $('#modal_title').text('Edit Employee (' + response.employee_id + ')');
            $('#save_btn_text').text('Update Employee');
            $('#employeeForm').attr('action', '/admin/employees/update/' + response.id);

            openCompanyModal();
        },
        error: function () {
            alert('Could not load employee data.');
        }
    });
}

function renderFilePreview(field, path, label) {
    var el = document.getElementById('file_' + field + '_preview');
    if (!el) return;
    if (path) {
        el.innerHTML = '<a href="/' + path + '" target="_blank" style="color:#0d6efd;text-decoration:underline;font-size:12px;">📄 View ' + label + '</a>';
    } else {
        el.innerHTML = '';
    }
}

/**
 * Delete Employee
 */
function handleDelete(id) {
    if (!confirm('Are you sure you want to delete this employee?')) return;

    $.ajax({
        url: '/admin/employees/delete/' + id,
        type: 'DELETE',
        data: { _token: getMeta('csrf-token') },
        success: function (response) {
            alert(response.message || 'Employee deleted successfully.');
            location.reload();
        },
        error: function () {
            alert('Something went wrong. Could not delete employee.');
        }
    });
}

/* ========================================================
   6. SERVER-SIDE FIELD → STEP MAP (for post-submit errors)
   ======================================================== */
var fieldStepMap = {
    full_name: 1, dob: 1, gender: 1, phone: 1, alternate_phone: 1, email: 1,
    address: 1, state: 1, city: 1, pincode: 1,
    emergency_name: 1, emergency_relationship: 1, emergency_phone: 1,
    aadhar_number: 1, pan_number: 1, bank_account_number: 1, ifsc_code: 1, bank_name: 1,

    designation: 2, department: 2, employment_type: 2, reporting_manager: 2,
    work_location: 2, joining_date: 2, monthly_salary: 2,
    incentive_structure: 2, incentive_details: 2, monthly_sales_target: 2,
    login_email: 2, temporary_password: 2,

    biometric_enrolled: 3, biometric_device: 3, biometric_method: 3,
    gps_tracking: 3, tracking_type: 3, location_update_frequency: 3,
    field_employee: 3, mark_attendance_via: 3, late_arrival_threshold: 3,
    overtime_tracking: 3, status: 3,

    offer_letter: 4, aadhar_card: 4, pan_card: 4, bank_passbook: 4
};

/* ========================================================
   7. FORM SUBMIT + SERVER VALIDATION ERROR HANDLING
   ======================================================== */
$(document).ready(function () {

    // Live clearing of inline errors when user starts typing/selecting
    $(document).on('input change', '#employeeForm input, #employeeForm select, #employeeForm textarea', function () {
        var name = $(this).attr('name');
        if (name) {
            var span = document.querySelector('.error_' + name);
            if (span) span.textContent = '';
        }
    });

    $('#employeeForm').on('submit', function (e) {
        e.preventDefault();

        // Client-side validation of ALL steps before submitting
        var allValid = true;
        var allErrors = [];
        var firstBadStep = 5;

        [1, 2, 3, 4].forEach(function (step) {
            var required = stepRequiredFields[step] || [];
            required.forEach(function (field) {
                var el = document.getElementById(field.id);
                if (!el) return;
                var val = el.value ? el.value.trim() : '';
                if (!val) {
                    allValid = false;
                    allErrors.push(field.label + ' is required.');
                    var errSpan = document.querySelector('.error_' + field.id);
                    if (errSpan) errSpan.textContent = field.label + ' is required.';
                    if (step < firstBadStep) firstBadStep = step;
                }
            });
        });

        if (!allValid) {
            showValidationCard(allErrors);
            goToStep(firstBadStep);
            return;
        }

        var url  = $(this).attr('action');
        var data = new FormData(this);

        hideValidationCard();
        clearAllErrors();

        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            contentType: false,
            processData: false,
            success: function (response) {
                alert(response.message || 'Saved successfully.');
                closeCompanyModal();
                location.reload();
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    var messages = [];
                    var firstBad = 5;

                    $.each(errors, function (key, value) {
                        var msg = value[0];
                        messages.push(msg);

                        // Inline error
                        var span = document.querySelector('.error_' + key);
                        if (span) span.textContent = msg;

                        var step = fieldStepMap[key];
                        if (step && step < firstBad) firstBad = step;
                    });

                    showValidationCard(messages);
                    if (firstBad < 5) goToStep(firstBad);

                } else {
                    alert('Something went wrong. Please try again.');
                }
            }
        });
    });

    // Pagination
    initPagination('table-body', 'pagination-controls');
});
