/**
 * =============================================================
 * sa-system-management.js  (Super Admin — System Management)
 * Depends on: super-admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // Tab-aware pagination (multiple tabs: Storage, Cron Jobs, Security etc.)
    initTabPagination('pagination-controls', '.tab-btn', '.tab-content');

});

// ─── COMMON MODAL (viewModal) ─────────────────────────────────────────────────

function openModal() {
    var modal = document.getElementById('viewModal');
    if (modal) {
        modal.style.display = 'block';
        setTimeout(function () { modal.classList.add('open'); }, 10);
    }
}

function closeModal() {
    var modal = document.getElementById('viewModal');
    if (modal) {
        modal.classList.remove('open');
        setTimeout(function () { modal.style.display = 'none'; }, 400);
    }
}

function handleEdit() { console.log("Edit Mode"); }
function handleDelete() { console.log("Delete Action"); }
