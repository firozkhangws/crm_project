/**
 * =============================================================
 * sa-packages-billing.js  (Super Admin — Packages & Billing)
 * Depends on: super-admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── PACKAGES TABLE PAGINATION ────────────────────────────────────────
    initPagination('packages-table-body', 'pagination-controls');

    // ─── TOGGLE SWITCH BUTTONS (Yes/No groups) ────────────────────────────
    document.querySelectorAll('.toggle-group').forEach(function (group) {
        var buttons = group.querySelectorAll('.toggle-btn');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var active = group.querySelector('.active');
                if (active) active.classList.remove('active');
                btn.classList.add('active');
            });
        });
    });

    // ─── TOGALSTING SWITCHES ──────────────────────────────────────────────
    document.querySelectorAll('.togalsting').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            toggle.classList.toggle('off');
        });
    });

});

// ─── CREATE INVOICE FORMAT MODAL ─────────────────────────────────────────────

function openCreateModal() {
    var modal = document.getElementById('createModal');
    if (!modal) return;
    modal.style.display = 'block';
    setTimeout(function () { modal.classList.add('open'); }, 10);
}

function closeCreateModal() {
    var modal = document.getElementById('createModal');
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () { modal.style.display = 'none'; }, 400);
}

// ─── COMPANY MODAL ────────────────────────────────────────────────────────────

function openCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (modal) modal.style.display = 'flex';
}

function closeCompanyModal() {
    var modal = document.getElementById('companyModal');
    if (modal) modal.style.display = 'none';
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
