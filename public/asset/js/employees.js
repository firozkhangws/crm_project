/**
 * =============================================================
 * employees.js
 * Page-specific JS for Admin > Employees
 * Depends on: admin-common.js
 * =============================================================
 */

// ─── ADD EMPLOYEE MULTI-STEP MODAL ────────────────────────────────────────────

function openCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (modal) modal.classList.add('active');
}

function closeCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (modal) modal.classList.remove('active');
}

/**
 * Navigates to a specific step in the multi-step Add Employee form.
 * @param {number} step - Step number to activate (1-based)
 */
function nextStep(step) {
    // Hide all step content panels
    document.querySelectorAll('.step_content').forEach(function (item) {
        item.classList.remove('active');
    });

    // Reset all step tabs
    document.querySelectorAll('.step_item').forEach(function (item) {
        item.classList.remove('active', 'completed');
    });

    // Show current step content
    var currentContent = document.getElementById('step' + step);
    if (currentContent) currentContent.classList.add('active');

    // Mark previous steps as completed, current as active
    for (var i = 1; i <= step; i++) {
        var tab = document.getElementById('stepTab' + i);
        if (!tab) continue;
        if (i < step)    tab.classList.add('completed');
        if (i === step)  tab.classList.add('active');
    }
}

function submitCompanyForm() {
    alert('Employee Added Successfully!');
    closeCompanyModal();
    nextStep(1);
}

// ─── TOGGLE SWITCHES ─────────────────────────────────────────────────────────

function initToggles() {
    document.querySelectorAll('.togalsting').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            toggle.classList.toggle('off');
        });
    });
}

// ─── INIT ON DOM READY ───────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {

    // Pagination
    initPagination('table-body', 'pagination-controls');

    // Toggle switches
    initToggles();

});
