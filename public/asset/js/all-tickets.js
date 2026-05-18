/**
 * =============================================================
 * all-tickets.js
 * Page-specific JS for Admin > All Tickets
 * Depends on: jQuery, admin-common.js
 * =============================================================
 */

// ─── HELPERS ─────────────────────────────────────────────────────────────────

function getMeta(name) {
    var el = document.querySelector('meta[name="' + name + '"]');
    return el ? el.getAttribute('content') : '';
}

// ─── MODAL OPEN (Ticket-specific: resets form) ───────────────────────────────

function openTicketCreateModal() {
    $('#ticketForm')[0].reset();
    $('#ticket_id_hidden').val('');
    $('#modal_title').text('Raise New Ticket');
    $('#ticketForm').attr('action', getMeta('tickets-store-url'));
    $('.error-text').text('');
    $('#current_attachment_div').hide();
    $('#current_attachment_link').attr('href', '#');
    $('#save_btn_text').text('Submit Ticket');
    openModal('viewModal');
}

// ─── EDIT HANDLER ─────────────────────────────────────────────────────────────

function handleEdit(id) {
    $('.error-text').text('');

    $.ajax({
        url: getMeta('tickets-edit-url') + '/' + id,
        type: 'GET',
        success: function (response) {
            $('#ticket_id_hidden').val(response.id);
            $('#issue_title').val(response.issue_title);
            $('#issue_description').val(response.issue_description);
            $('#issue_category').val(response.issue_category);
            $('#priority').val(response.priority);

            $('#modal_title').text('Edit Ticket');
            $('#ticketForm').attr('action', getMeta('tickets-update-url') + '/' + id);
            $('#save_btn_text').text('Update Ticket');

            if (response.attachment) {
                $('#current_attachment_div').show();
                $('#current_attachment_link').attr('href', getMeta('tickets-asset-url') + '/' + response.attachment);
            } else {
                $('#current_attachment_div').hide();
                $('#current_attachment_link').attr('href', '#');
            }

            openModal('viewModal');
        }
    });
}

// ─── DELETE HANDLER ───────────────────────────────────────────────────────────

function handleDelete(id) {
    if (confirm('Are you sure you want to delete this ticket?')) {
        $.ajax({
            url: getMeta('tickets-delete-url') + '/' + id,
            type: 'DELETE',
            data: { _token: getMeta('csrf-token') },
            success: function () {
                alert('Ticket Deleted Successfully');
                location.reload();
            }
        });
    }
}

// ─── FORM SUBMIT ─────────────────────────────────────────────────────────────

$(document).ready(function () {

    // Pagination
    initPagination('table-body', 'pagination-controls');

    // Form submit
    $('#ticketForm').submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('.error-text').text('');

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function () {
                alert('Ticket Saved Successfully');
                $('#ticketForm')[0].reset();
                closeModal('viewModal');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('.' + key + '_error').text(value[0]);
                    });
                }
            }
        });
    });

    // Clear error on input change
    $('input, textarea, select').on('keyup change', function () {
        var name = $(this).attr('name');
        $('.' + name + '_error').text('');
    });

});
