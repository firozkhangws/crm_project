/**
 * =============================================================
 * dashboard.js
 * Page-specific JS for Admin > Dashboard
 * Depends on: admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── NAV LINK ACTIVE STATE ───────────────────────────────────────────────
    var links       = document.querySelectorAll('.nav-link');
    var currentPage = window.location.pathname.split('/').pop();

    if (currentPage === '') {
        currentPage = 'dashboard';
    }

    links.forEach(function (link) {
        var linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });

    // ─── LANGUAGE DROPDOWN ───────────────────────────────────────────────────
    var langDropdown = document.getElementById('langDropdown');
    if (langDropdown) {
        var menu = langDropdown.querySelector('.dropdown-menu');

        langDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        });

        document.addEventListener('click', function () {
            menu.style.display = 'none';
        });
    }

});

// ─── SEARCH TOGGLE ───────────────────────────────────────────────────────────

function toggleSearch() {
    var searchDropdown = document.getElementById('searchDropdown');
    if (searchDropdown) {
        searchDropdown.classList.toggle('active');
    }
}

// ─── LANGUAGE SWITCHER ───────────────────────────────────────────────────────

function changeLang(lang, currency, countryCode) {
    var langText     = document.getElementById('langText');
    var currencyText = document.getElementById('currencyText');
    var flag         = document.getElementById('flag');

    if (langText)     langText.innerText     = lang;
    if (currencyText) currencyText.innerText = currency;
    if (flag)         flag.src               = 'https://flagcdn.com/w40/' + countryCode + '.png';

    var content = {
        EN: { title: 'Welcome',    desc: 'This is a demo website.' },
        HI: { title: 'स्वागत है', desc: 'यह एक डेमो वेबसाइट है।' },
        FR: { title: 'Bienvenue',  desc: 'Ceci est un site de démonstration.' }
    };

    if (content[lang]) {
        var titleEl = document.getElementById('title');
        var descEl  = document.getElementById('desc');
        if (titleEl) titleEl.innerText = content[lang].title;
        if (descEl)  descEl.innerText  = content[lang].desc;
    }
}
