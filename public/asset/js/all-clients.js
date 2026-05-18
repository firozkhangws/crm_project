/**
 * all-clients.js
 * -------------------------------------------------------
 * All Clients Page - JavaScript Module
 * Handles: Modals, CRUD (AJAX), Pagination, Toggle, Dropdown
 * -------------------------------------------------------
 */

/* ========================================================
   1. UTILITY HELPERS
   ======================================================== */

/**
 * Read a meta tag value by name (used to pass Blade values to JS)
 * @param {string} name - meta name attribute
 * @returns {string}
 */
function getMeta(name) {
    const tag = document.querySelector(`meta[name="${name}"]`);
    return tag ? tag.getAttribute('content') : '';
}


/* ========================================================
   2. DROPDOWN
   ======================================================== */

/**
 * Toggle action dropdown for a table row.
 * Closes all other open dropdowns first.
 * @param {HTMLElement} btn - The clicked dropdown button
 */
function toggleDropdown(btn) {
    document.querySelectorAll('.dropdown-content').forEach(function (d) {
        if (d !== btn.nextElementSibling) {
            d.classList.remove('show');
        }
    });
    btn.nextElementSibling.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function (e) {
    if (!e.target.matches('.dropbtn')) {
        document.querySelectorAll('.dropdown-content').forEach(function (d) {
            d.classList.remove('show');
        });
    }
});


/* ========================================================
   3. VIEW MODAL  (#viewModal)
   ======================================================== */

/**
 * Open the view-client modal with animation.
 */
function openModal() {
    var modal = document.getElementById('viewModal');
    if (!modal) return;
    modal.style.display = 'block';
    setTimeout(function () {
        modal.classList.add('open');
    }, 10);
}

/**
 * Close the view-client modal with animation.
 */
function closeModal() {
    var modal = document.getElementById('viewModal');
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () {
        modal.style.display = 'none';
    }, 400);
}

// Close viewModal on outside click
window.addEventListener('click', function (e) {
    var modal = document.getElementById('viewModal');
    if (modal && e.target === modal) {
        closeModal();
    }
});


/* ========================================================
   4. COMPANY / ADD-EDIT MODAL  (#companyModal)
   ======================================================== */

/**
 * Open the Add/Edit client modal.
 * If no client ID is pre-filled, defaults to "Add New Client" mode.
 */
function openCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (!modal) return;
    modal.classList.add('active');

    var clientIdHidden = document.getElementById('client_id_hidden');
    if (clientIdHidden && !clientIdHidden.value) {
        var modalTitle = document.getElementById('modal_title');
        var saveBtnText = document.getElementById('save_btn_text');
        var clientForm = document.getElementById('clientForm');

        if (modalTitle) modalTitle.textContent = 'Add New Client';
        if (saveBtnText) saveBtnText.textContent = 'Create Client';
        if (clientForm) clientForm.setAttribute('action', getMeta('clients-store-url'));
    }
}

/**
 * Close the Add/Edit client modal and reset the form.
 */
function closeCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (!modal) return;
    modal.classList.remove('active');

    var form = document.getElementById('clientForm');
    if (form) form.reset();

    var clientIdHidden = document.getElementById('client_id_hidden');
    if (clientIdHidden) clientIdHidden.value = '';

    document.querySelectorAll('.error-text').forEach(function (el) {
        el.textContent = '';
    });
}

// Close companyModal on outside click
window.addEventListener('click', function (e) {
    var modal = document.getElementById('companyModal');
    if (modal && e.target === modal) {
        closeCompanyModal();
    }
});


/* ========================================================
   5. MULTI-STEP WIZARD  (inside companyModal)
   ======================================================== */

/**
 * Navigate to a specific step in the multi-step form.
 * @param {number} step - Step number to activate (1-based)
 */
function nextStep(step) {
    // Hide all step content panels
    document.querySelectorAll('.step_content').forEach(function (item) {
        item.classList.remove('active');
    });

    // Reset all step tab indicators
    document.querySelectorAll('.step_item').forEach(function (item) {
        item.classList.remove('active', 'completed');
    });

    // Show the target step
    var targetStep = document.getElementById('step' + step);
    if (targetStep) targetStep.classList.add('active');

    // Mark previous steps as completed, current as active
    for (var i = 1; i <= step; i++) {
        var tab = document.getElementById('stepTab' + i);
        if (!tab) continue;
        if (i < step) tab.classList.add('completed');
        if (i === step) tab.classList.add('active');
    }
}


/* ========================================================
   6. HANDLE VIEW (fetch & populate viewModal)
   ======================================================== */

/**
 * Fetch client data via AJAX and populate the view modal.
 * @param {number|string} id - Client ID
 */
function handleView(id) {
    $.ajax({
        url: '/admin/clients/edit/' + id,
        type: 'GET',
        success: function (response) {
            // Header
            $('#view_client_name_title').text((response.client_name || '') + ' ' + (response.client_id || ''));
            $('#view_client_category').text(response.category || 'N/A');

            // Format date
            var date = new Date(response.created_at);
            var options = { day: '2-digit', month: 'long', year: 'numeric' };
            $('#view_client_since').text(date.toLocaleDateString('en-GB', options));

            // Business info
            $('#view_industry').text(response.industry || '-');
            $('#view_website').text(response.website || '-');

            // Contact
            $('#view_contact_person').text(response.contact_person || '-');
            $('#view_designation').text(response.designation || '-');
            $('#view_primary_phone').text(response.primary_phone || '-');
            $('#view_alternate_phone').text(response.alternate_phone || '-');
            $('#view_email').text(response.email || '-');

            // Tax
            $('#view_gst_number').text(response.gst_number || '-');
            $('#view_pan_number').text(response.pan_number || '-');
            $('#view_gst_type').text(response.gst_type || '-');

            // Address
            var addressParts = [
                response.address,
                response.city,
                response.state,
                response.pincode
            ].filter(Boolean);
            $('#view_address').text(addressParts.join(', ') || '-');

            // Billing & payment
            $('#view_assigned_to').text(response.assigned_to || '-');
            $('#view_credit_limit').text(response.credit_limit ? '₹' + response.credit_limit : '-');
            $('#view_payment_terms').text(response.payment_terms || '-');
            $('#view_payment_mode').text(response.payment_mode || '-');
            $('#view_auto_reminder').text(response.auto_payment_reminder || '-');
            $('#view_reminder_schedule').text(response.reminder_schedule || '-');

            openModal();
        },
        error: function () {
            alert('Could not load client details. Please try again.');
        }
    });
}


/* ========================================================
   7. HANDLE EDIT (fetch & populate companyModal for editing)
   ======================================================== */

/**
 * Fetch client data via AJAX and open the edit modal pre-filled.
 * @param {number|string} id - Client ID
 */
function handleEdit(id) {
    // Clear previous errors
    document.querySelectorAll('.error-text').forEach(function (el) {
        el.textContent = '';
    });

    $.ajax({
        url: '/admin/clients/edit/' + id,
        type: 'GET',
        success: function (response) {
            // Populate form fields
            $('#client_id_hidden').val(response.id);
            $('#client_name').val(response.client_name);
            $('#category').val(response.category);
            $('#industry').val(response.industry);
            $('#website').val(response.website);
            $('#contact_person').val(response.contact_person);
            $('#designation').val(response.designation);
            $('#primary_phone').val(response.primary_phone);
            $('#alternate_phone').val(response.alternate_phone);
            $('#email').val(response.email);
            $('#address').val(response.address);
            $('#country').val(response.country);
            $('#state').val(response.state);
            $('#city').val(response.city);
            $('#pincode').val(response.pincode);
            $('#gst_number').val(response.gst_number);
            $('#pan_number').val(response.pan_number);
            $('#gst_type').val(response.gst_type);
            $('#assigned_to').val(response.assigned_to);
            $('#credit_limit').val(response.credit_limit);
            $('#payment_terms').val(response.payment_terms);
            $('#payment_mode').val(response.payment_mode);
            $('#auto_payment_reminder').val(response.auto_payment_reminder);
            $('#reminder_schedule').val(response.reminder_schedule);

            // Switch modal to Edit mode
            $('#modal_title').text('Edit Client');
            $('#save_btn_text').text('Update Client');
            $('#clientForm').attr('action', '/admin/clients/update/' + response.id);

            openCompanyModal();
        },
        error: function () {
            alert('Could not load client data for editing. Please try again.');
        }
    });
}


/* ========================================================
   8. HANDLE DELETE
   ======================================================== */

/**
 * Confirm and delete a client via AJAX.
 * @param {number|string} id - Client ID
 */
function handleDelete(id) {
    if (!confirm('Are you sure you want to delete this client?')) return;

    $.ajax({
        url: '/admin/clients/delete/' + id,
        type: 'DELETE',
        data: {
            _token: getMeta('csrf-token')
        },
        success: function (response) {
            alert(response.success || 'Client deleted successfully.');
            location.reload();
        },
        error: function () {
            alert('Something went wrong. Could not delete the client.');
        }
    });
}


/* ========================================================
   9. CLIENT FORM SUBMIT (Add / Update via AJAX)
   ======================================================== */

$(document).ready(function () {

    /* ---------- 9a. Form submit ---------- */
    $('#clientForm').on('submit', function (e) {
        e.preventDefault();

        var form = $(this);
        var url = form.attr('action');
        var formData = new FormData(this);

        // Clear previous errors
        $('.error-text').text('');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                alert(response.success || 'add successful.');
                closeCompanyModal();
                location.reload();
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('.' + key + '_error').text(value[0]);
                    });
                } else {
                    alert('Something went wrong. Please try again.');
                }
            }
        });
    });

    /* ---------- 9b. Toggle switches ---------- */
    document.querySelectorAll('.togalsting').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            toggle.classList.toggle('off');
        });
    });

});


/* ========================================================
   10. PAGINATION  (for #table-body inside view modal)
   ======================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var tableBody = document.getElementById('table-body');
    if (!tableBody) return; // Guard: exit if element not present

    var rowsPerPage = 5;
    var rows = Array.from(tableBody.querySelectorAll('tr'));
    var paginationContainer = document.getElementById('pagination-controls');
    var prevBtn = document.querySelector('.prev_btn');
    var nextBtn = document.querySelector('.next_btn');

    if (!paginationContainer || !prevBtn || !nextBtn) return; // Guard

    var currentPage = 1;
    var totalPages = Math.ceil(rows.length / rowsPerPage);

    /** Show only rows belonging to the given page */
    function showPage(page) {
        currentPage = page;
        var start = (page - 1) * rowsPerPage;
        var end = start + rowsPerPage;

        rows.forEach(function (row, index) {
            row.style.display = (index >= start && index < end) ? '' : 'none';
        });

        updateActiveButton();
        updateNavButtons();
    }

    /** Create numbered page buttons and insert before nextBtn */
    function createPageButtons() {
        document.querySelectorAll('.page_number').forEach(function (btn) {
            btn.remove();
        });

        for (var i = 1; i <= totalPages; i++) {
            (function (pageNum) {
                var btn = document.createElement('button');
                btn.classList.add('page_btn', 'page_number');
                btn.innerText = pageNum.toString().padStart(2, '0'); // 01, 02 …
                btn.addEventListener('click', function () {
                    showPage(pageNum);
                });
                paginationContainer.insertBefore(btn, nextBtn);
            })(i);
        }
    }

    /** Highlight the active page button */
    function updateActiveButton() {
        document.querySelectorAll('.page_number').forEach(function (btn, index) {
            btn.classList.toggle('active', index + 1 === currentPage);
        });
    }

    /** Disable prev/next when at boundaries */
    function updateNavButtons() {
        prevBtn.disabled = (currentPage === 1);
        nextBtn.disabled = (currentPage === totalPages);
    }

    prevBtn.addEventListener('click', function () {
        if (currentPage > 1) showPage(currentPage - 1);
    });

    nextBtn.addEventListener('click', function () {
        if (currentPage < totalPages) showPage(currentPage + 1);
    });

    // Initialise
    createPageButtons();
    showPage(1);
});
