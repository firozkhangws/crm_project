/**
 * =============================================================
 * sa-dashboard.js  (Super Admin — Dashboard)
 * Depends on: super-admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── NAV ACTIVE STATE ────────────────────────────────────────────────────
    var links       = document.querySelectorAll('.nav-link');
    var currentPage = window.location.pathname.split('/').pop() || 'dashboard';

    links.forEach(function (link) {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });

    // ─── SALES CHART (bar graph) ─────────────────────────────────────────────
    var salesData = [
        { month: 'JAN', last: 36000, current: 44000 },
        { month: 'FEB', last: 45000, current: 56000 },
        { month: 'MAR', last: 35000, current: 32000 },
        { month: 'APR', last: 45000, current: 49000 },
        { month: 'MAY', last: 68000, current: 72000 },
        { month: 'JUN', last: 33000, current: 50000 },
        { month: 'JUL', last: 45000, current: 74000 },
        { month: 'AUG', last: 54000, current: 63000 },
        { month: 'SEP', last: 60000, current: 69000 },
        { month: 'OCT', last: 55000, current: 72000 },
        { month: 'NOV', last: 45000, current: 28000 },
        { month: 'DEC', last: 33000, current: 38000 }
    ];

    var maxVal    = 80000;
    var container = document.getElementById('bars-container');

    if (container) {
        salesData.forEach(function (data) {
            var lastHeight    = (data.last    / maxVal) * 100;
            var currentHeight = (data.current / maxVal) * 100;

            container.innerHTML +=
                '<div class="month-group">' +
                    '<div class="bar-pair">' +
                        '<div class="bar last" style="height:' + lastHeight + '%" title="Last: ' + data.last + '"></div>' +
                        '<div class="bar this" style="height:' + currentHeight + '%" title="This: ' + data.current + '"></div>' +
                    '</div>' +
                    '<span class="label">' + data.month + '</span>' +
                '</div>';
        });
    }

});

// ─── SEARCH TOGGLE ───────────────────────────────────────────────────────────

function toggleSearch() {
    var el = document.getElementById('searchDropdown');
    if (el) el.classList.toggle('active');
}
