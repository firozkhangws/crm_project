/**
 * =============================================================
 * sa-layout.js (Super Admin — Layout/Global)
 * Handles sidebar, header dropdowns, and language switching.
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── LANGUAGE DROPDOWN ───────────────────────────────────────────────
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

    // ─── SIDEBAR LOGIC ───────────────────────────────────────────────────
    var sidebar = document.getElementById('sidebar');
    var openBtn = document.getElementById('sidebar-open');
    var closeBtn = document.getElementById('sidebar-close');

    if (sidebar && openBtn && closeBtn) {
        openBtn.addEventListener('click', function () {
            sidebar.classList.add('open');
        });
        closeBtn.addEventListener('click', function () {
            sidebar.classList.remove('open');
        });
    }

    // ─── PROFILE DROPDOWN ────────────────────────────────────────────────
    setupDropdown('profile-wrapper');

    window.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-panel').forEach(function (d) {
            d.classList.remove('show');
        });
    });

});

/**
 * Generic dropdown setup function.
 * @param {string} wrapperId
 */
function setupDropdown(wrapperId) {
    var wrapper = document.getElementById(wrapperId);
    if (!wrapper) return;

    var trigger = wrapper.children[0];
    var panel = wrapper.children[1];

    if (trigger && panel) {
        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            document.querySelectorAll('.dropdown-panel').forEach(function (d) {
                if (d !== panel) d.classList.remove('show');
            });
            panel.classList.toggle('show');
        });
    }
}

/**
 * Changes the UI language (demo implementation).
 * @param {string} lang
 * @param {string} currency
 * @param {string} countryCode
 */
function changeLang(lang, currency, countryCode) {
    var langText = document.getElementById('langText');
    var currencyText = document.getElementById('currencyText');
    var flag = document.getElementById('flag');

    if (langText) langText.innerText = lang;
    if (currencyText) currencyText.innerText = currency;
    if (flag) flag.src = `https://flagcdn.com/w40/${countryCode}.png`;

    var content = {
        EN: { title: "Welcome", desc: "This is a demo website." },
        HI: { title: "स्वागत है", desc: "यह एक डेमो वेबसाइट है।" },
        FR: { title: "Bienvenue", desc: "Ceci est un site de démonstration." }
    };

    var titleEl = document.getElementById('title');
    var descEl = document.getElementById('desc');

    if (content[lang]) {
        if (titleEl) titleEl.innerText = content[lang].title;
        if (descEl) descEl.innerText = content[lang].desc;
    }
}
