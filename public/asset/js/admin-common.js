/**
 * =============================================================
 * admin-common.js
 * Shared utility functions for all Admin pages.
 * Includes: Dropdown, Modal (Drawer), Pagination
 * =============================================================
 */

// ─── 1. DROPDOWN TOGGLE ───────────────────────────────────────────────────────

/**
 * Toggles a dropdown menu. Closes all others first.
 * Usage: onclick="toggleDropdown(this)"
 * @param {HTMLElement} btn - The clicked button element
 */
function toggleDropdown(btn) {
    document.querySelectorAll('.dropdown-content').forEach(function (d) {
        if (d !== btn.nextElementSibling) {
            d.classList.remove('show');
        }
    });
    btn.nextElementSibling.classList.toggle('show');
}

// ─── 2. SIDE DRAWER / MODAL ───────────────────────────────────────────────────

/**
 * Opens a side drawer modal by its ID.
 * @param {string} [modalId='viewModal'] - The ID of the modal element
 */
function openModal(modalId) {
    modalId = modalId || 'viewModal';
    var modal = document.getElementById(modalId);
    if (!modal) return;
    modal.style.display = 'block';
    setTimeout(function () {
        modal.classList.add('open');
    }, 10);
}

/**
 * Closes a side drawer modal by its ID.
 * @param {string} [modalId='viewModal'] - The ID of the modal element
 */
function closeModal(modalId) {
    modalId = modalId || 'viewModal';
    var modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () {
        modal.style.display = 'none';
    }, 400);
}

// ─── 3. GLOBAL CLICK HANDLER ─────────────────────────────────────────────────

/**
 * Closes dropdowns when clicking outside them.
 * Closes the modal when clicking the backdrop.
 * Attach once per page using data-modal-id on body or just call this.
 */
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

        // Close createInvoiceModal on backdrop click (if present)
        var createModal = document.getElementById('createInvoiceModal');
        if (createModal && event.target === createModal) {
            closeModal('createInvoiceModal');
        }

        // Close companyModal on backdrop click (if present)
        var companyModal = document.getElementById('companyModal');
        if (companyModal && event.target === companyModal) {
            // closeCompanyModal is defined in all-clients.js — check before calling
            if (typeof closeCompanyModal === 'function') {
                closeCompanyModal();
            } else {
                companyModal.classList.remove('active');
            }
        }
    });
});

// ─── 4. PAGINATION ────────────────────────────────────────────────────────────

/**
 * Initialises client-side pagination for a table.
 * @param {string} tableBodyId       - ID of the <tbody> element
 * @param {string} paginationId      - ID of the pagination container
 * @param {number} [rowsPerPage=5]   - Rows to show per page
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

        rows.forEach(function (row, index) {
            row.style.display = (index >= start && index < end) ? '' : 'none';
        });

        updateActiveButton();
        updateButtons();
    }

    function createPageButtons() {
        paginationContainer.querySelectorAll('.page_number').forEach(function (btn) {
            btn.remove();
        });

        for (var i = 1; i <= totalPages; i++) {
            (function (pageNum) {
                var btn = document.createElement('button');
                btn.classList.add('page_btn', 'page_number');
                btn.innerText = pageNum.toString().padStart(2, '0');
                btn.addEventListener('click', function () {
                    showPage(pageNum);
                });
                paginationContainer.insertBefore(btn, nextBtn);
            })(i);
        }
    }

    function updateActiveButton() {
        paginationContainer.querySelectorAll('.page_number').forEach(function (btn, index) {
            btn.classList.toggle('active', index + 1 === currentPage);
        });
    }

    function updateButtons() {
        if (prevBtn) prevBtn.disabled = (currentPage === 1);
        if (nextBtn) nextBtn.disabled = (currentPage === totalPages);
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (currentPage > 1) showPage(currentPage - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            if (currentPage < totalPages) showPage(currentPage + 1);
        });
    }

    createPageButtons();
    showPage(1);
}
