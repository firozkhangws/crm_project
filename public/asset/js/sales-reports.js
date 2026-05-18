/**
 * =============================================================
 * sales-reports.js
 * Page-specific JS for Admin > Sales Reports
 * Depends on: admin-common.js
 * =============================================================
 */

// ─── TAB SWITCHER ────────────────────────────────────────────────────────────

/**
 * Switches the active tab on the Sales Reports page.
 * @param {Event}  event - Click event from the tab button
 * @param {string} tabId - ID of the tab content to show
 */
function showTab(event, tabId) {
    document.querySelectorAll('.tab-btns_title').forEach(function (button) {
        button.classList.remove('active');
    });

    document.querySelectorAll('.tab-contentsing').forEach(function (content) {
        content.classList.remove('active-contentsing');
    });

    event.currentTarget.classList.add('active');

    var target = document.getElementById(tabId);
    if (target) {
        target.classList.add('active-contentsing');
    }
}

// ─── INIT ON DOM READY ───────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {

    // Multi-table pagination (each tab has its own table and pagination)
    initPagination('table-body-1', 'pagination-controls-1');
    initPagination('table-body-2', 'pagination-controls-2');
    initPagination('table-body-3', 'pagination-controls-3');

});
