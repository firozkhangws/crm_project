/**
 * =============================================================
 * inventory-management.js
 * Page-specific JS for Admin > Inventory Management
 * Depends on: admin-common.js
 * =============================================================
 */

// ─── ADD NEW ITEM MODAL ───────────────────────────────────────────────────────

function openCreateInvoiceModal() {
    openModal('createInvoiceModal');
}

function closeCreateInvoiceModal() {
    closeModal('createInvoiceModal');
}

// ─── INIT ON DOM READY ───────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {

    // Pagination for main table
    initPagination('table-body', 'pagination-controls');

    // Tag input (if present on page)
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
 * Removes a tag chip.
 * @param {HTMLElement} element - The × span inside the tag
 */
function removeTag(element) {
    element.parentElement.remove();
}
