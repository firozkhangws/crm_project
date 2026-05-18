/**
 * =============================================================
 * super-admin-common.js
 * Shared utility functions for all Super Admin pages.
 * Includes: Dropdown, Modal (Drawer), Tab-aware Pagination
 * =============================================================
 */

// ─── 1. DROPDOWN TOGGLE ───────────────────────────────────────────────────────

/**
 * Toggles a dropdown menu. Closes all others first.
 * Usage: onclick="toggleDropdown(this)"
 * @param {HTMLElement} btn
 */
function toggleDropdown(btn) {
    document.querySelectorAll('.dropdown-content').forEach(function (d) {
        if (d !== btn.nextElementSibling) d.classList.remove('show');
    });
    btn.nextElementSibling.classList.toggle('show');
}

// ─── 2. SIDE DRAWER / MODAL ───────────────────────────────────────────────────

/**
 * Opens a side drawer modal.
 * @param {string} [modalId='viewModal']
 */
function openModal(modalId) {
    modalId = modalId || 'viewModal';
    var modal = document.getElementById(modalId);
    if (!modal) return;
    modal.style.display = 'block';
    setTimeout(function () { modal.classList.add('open'); }, 10);
}

/**
 * Closes a side drawer modal.
 * @param {string} [modalId='viewModal']
 */
function closeModal(modalId) {
    modalId = modalId || 'viewModal';
    var modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () { modal.style.display = 'none'; }, 400);
}

// ─── 3. GLOBAL CLICK HANDLER ─────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {
    window.addEventListener('click', function (event) {
        // Close all dropdowns on outside click
        if (!event.target.matches('.dropbtn')) {
            document.querySelectorAll('.dropdown-content').forEach(function (d) {
                d.classList.remove('show');
            });
        }
        // Close viewModal on backdrop click
        var viewModal = document.getElementById('viewModal');
        if (viewModal && event.target === viewModal) {
            closeModal('viewModal');
        }
    });
});

// ─── 4. SIMPLE PAGINATION (single table) ─────────────────────────────────────

/**
 * Initialises client-side pagination for a single table.
 * @param {string} tableBodyId
 * @param {string} paginationId
 * @param {number} [rowsPerPage=5]
 */
function initPagination(tableBodyId, paginationId, rowsPerPage) {
    rowsPerPage = rowsPerPage || 5;

    var tableBody = document.getElementById(tableBodyId);
    if (!tableBody) return;

    var rows = Array.from(tableBody.querySelectorAll('tr'));
    if (rows.length === 0) return;

    var paginationContainer = document.getElementById(paginationId);
    if (!paginationContainer) return;

    var prevBtn = paginationContainer.querySelector('.prev_btn');
    var nextBtn = paginationContainer.querySelector('.next_btn');
    var currentPage = 1;
    var totalPages  = Math.ceil(rows.length / rowsPerPage);

    function showPage(page) {
        currentPage = page;
        var start = (page - 1) * rowsPerPage;
        var end   = start + rowsPerPage;
        rows.forEach(function (row, i) {
            row.style.display = (i >= start && i < end) ? '' : 'none';
        });
        updateActive();
        updateButtons();
    }

    function createPageButtons() {
        paginationContainer.querySelectorAll('.page_number').forEach(function (b) { b.remove(); });
        for (var i = 1; i <= totalPages; i++) {
            (function (pageNum) {
                var btn = document.createElement('button');
                btn.classList.add('page_btn', 'page_number');
                btn.innerText = pageNum.toString().padStart(2, '0');
                btn.addEventListener('click', function () { showPage(pageNum); });
                paginationContainer.insertBefore(btn, nextBtn);
            })(i);
        }
    }

    function updateActive() {
        paginationContainer.querySelectorAll('.page_number').forEach(function (b, i) {
            b.classList.toggle('active', i + 1 === currentPage);
        });
    }

    function updateButtons() {
        if (prevBtn) prevBtn.disabled = (currentPage === 1);
        if (nextBtn) nextBtn.disabled = (currentPage === totalPages);
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { if (currentPage > 1) showPage(currentPage - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { if (currentPage < totalPages) showPage(currentPage + 1); });

    createPageButtons();
    showPage(1);
}

// ─── 5. TAB-AWARE PAGINATION (for pages with tab switcher) ───────────────────

/**
 * Initialises tab-aware pagination.
 * Automatically re-paginates when a tab changes.
 * @param {string} paginationId       - pagination container ID
 * @param {string} tabBtnSelector     - CSS selector for tab buttons
 * @param {string} tabContentSelector - CSS selector for tab content panels
 * @param {number} [rowsPerPage=5]
 */
function initTabPagination(paginationId, tabBtnSelector, tabContentSelector, rowsPerPage) {
    rowsPerPage      = rowsPerPage || 5;
    tabBtnSelector   = tabBtnSelector   || '.tab-btn';
    tabContentSelector = tabContentSelector || '.tab-content';

    var paginationContainer = document.getElementById(paginationId);
    if (!paginationContainer) return;

    var prevBtn = paginationContainer.querySelector('.prev_btn');
    var nextBtn = paginationContainer.querySelector('.next_btn');

    var currentPage = 1;
    var activeRows  = [];
    var totalPages  = 1;

    function getActiveRows() {
        var activeTab = document.querySelector(tabContentSelector + '.active');
        if (!activeTab) return [];
        return Array.from(activeTab.querySelectorAll('tbody tr'));
    }

    function showPage(page) {
        currentPage = page;
        var start = (page - 1) * rowsPerPage;
        var end   = start + rowsPerPage;
        activeRows.forEach(function (row, i) {
            row.style.display = (i >= start && i < end) ? '' : 'none';
        });
        updateActive();
        updateNavButtons();
    }

    function createPageButtons() {
        paginationContainer.querySelectorAll('.page_number').forEach(function (b) { b.remove(); });
        for (var i = 1; i <= totalPages; i++) {
            (function (pageNum) {
                var btn = document.createElement('button');
                btn.classList.add('page_btn', 'page_number');
                btn.innerText = pageNum.toString().padStart(2, '0');
                btn.addEventListener('click', function () { showPage(pageNum); });
                paginationContainer.insertBefore(btn, nextBtn);
            })(i);
        }
    }

    function updateActive() {
        paginationContainer.querySelectorAll('.page_number').forEach(function (b, i) {
            b.classList.toggle('active', i + 1 === currentPage);
        });
    }

    function updateNavButtons() {
        if (prevBtn) prevBtn.disabled = (currentPage === 1);
        if (nextBtn) nextBtn.disabled = (currentPage === totalPages);
    }

    function reinit() {
        activeRows  = getActiveRows();
        totalPages  = Math.ceil(activeRows.length / rowsPerPage) || 1;
        currentPage = 1;
        createPageButtons();
        showPage(1);
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { if (currentPage > 1) showPage(currentPage - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { if (currentPage < totalPages) showPage(currentPage + 1); });

    // Tab switching
    document.querySelectorAll(tabBtnSelector).forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll(tabBtnSelector).forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            document.querySelectorAll(tabContentSelector).forEach(function (c) { c.classList.remove('active'); });
            var target = btn.getAttribute('data-tab');
            if (target) {
                var el = document.getElementById(target);
                if (el) el.classList.add('active');
            }
            reinit();
        });
    });

    reinit();
}
