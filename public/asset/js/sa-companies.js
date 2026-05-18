/**
 * =============================================================
 * sa-companies.js  (Super Admin — Companies)
 * Depends on: super-admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── COMPANIES TABLE PAGINATION ────────────────────────────────────────
    initPagination('companies-table-body', 'pagination-controls');

    // ─── TOGGLE SWITCHES ──────────────────────────────────────────────────
    document.querySelectorAll('.togalsting').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            toggle.classList.toggle('off');
        });
    });

    // ─── COMPANY MODAL BACKDROP CLICK ─────────────────────────────────────
    window.addEventListener('click', function (e) {
        var modal = document.getElementById('companyModal');
        if (modal && e.target === modal) {
            closeCompanyModal();
        }
    });

});

// ─── COMPANY MODAL ────────────────────────────────────────────────────────────

/**
 * Opens the multi-step company creation modal.
 */
function openCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (modal) modal.classList.add('active');
}

/**
 * Closes the multi-step company creation modal and resets to step 1.
 */
function closeCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (modal) modal.classList.remove('active');
    nextStep(1);
}

/**
 * Navigates to a step in the multi-step form.
 * @param {number} step
 */
function nextStep(step) {
    document.querySelectorAll('.step_content').forEach(function (item) {
        item.classList.remove('active');
    });

    document.querySelectorAll('.step_item').forEach(function (item) {
        item.classList.remove('active');
        item.classList.remove('completed');
    });

    var stepEl = document.getElementById('step' + step);
    if (stepEl) stepEl.classList.add('active');

    for (var i = 1; i <= step; i++) {
        var tab = document.getElementById('stepTab' + i);
        if (!tab) continue;
        if (i < step) tab.classList.add('completed');
        if (i === step) tab.classList.add('active');
    }
}

/**
 * Submits the company form (placeholder — replace with real AJAX).
 */
function submitCompanyForm() {
    alert('Company Added Successfully!');
    closeCompanyModal();
    nextStep(1);
}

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
