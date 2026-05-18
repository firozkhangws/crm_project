/**
 * =============================================================
 * sa-all-reports.js  (Super Admin — All Reports)
 * Depends on: super-admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // Tab-aware pagination (Employee Reports tab / Tally Reports tab)
    initTabPagination('pagination-controls', '.tab-btn', '.tab-content');

});
