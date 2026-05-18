/**
 * =============================================================
 * invoices-billing.js
 * Page-specific JS for Admin > Invoices & Billing
 * Depends on: admin-common.js
 * =============================================================
 */

// ─── CREATE INVOICE MODAL ─────────────────────────────────────────────────────

function openCreateInvoiceModal() {
    openModal('createInvoiceModal');
}

function closeCreateInvoiceModal() {
    closeModal('createInvoiceModal');
}

// ─── TAG INPUT (Invoice Items) ────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {

    // Pagination
    initPagination('table-body', 'pagination-controls');

    // Tag input logic
    var input  = document.getElementById('tagInput');
    var tagBox = document.getElementById('tagBox');

    if (input && tagBox) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && input.value.trim() !== '') {
                e.preventDefault();

                var tag       = document.createElement('div');
                tag.className = 'tag';
                tag.innerHTML = input.value + ' <span onclick="removeTag(this)">×</span>';

                tagBox.insertBefore(tag, input);
                input.value = '';
            }
        });
    }

});

/**
 * Removes a tag chip from the tag input box.
 * @param {HTMLElement} element - The × span inside the tag
 */
function removeTag(element) {
    element.parentElement.remove();
}
