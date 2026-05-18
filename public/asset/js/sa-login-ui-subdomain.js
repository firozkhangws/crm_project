/**
 * =============================================================
 * sa-login-ui-subdomain.js  (Super Admin — Login UI / Subdomain)
 * Depends on: super-admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── TABLE PAGINATION ─────────────────────────────────────────────────
    initPagination('table-body', 'pagination-controls');

    // ─── COLOR PICKER SYNC ───────────────────────────────────────────────
    bindColorPicker('primaryColor', 'colorCode');
    bindColorPicker('bgColor',      'bgColorCode');
    bindColorPicker('btnColor',     'btnColorCode');
    bindColorPicker('textColor',    'textColorCode');

    // ─── LOGIN PAGE BACKGROUND RADIO SWITCHER ────────────────────────────
    var radios   = document.querySelectorAll('input[name="bgType"]');
    var sections = {
        solid:    document.getElementById('solidSection'),
        gradient: document.getElementById('gradientSection'),
        image:    document.getElementById('imageSection')
    };
    var options = document.querySelectorAll('.optionad');

    radios.forEach(function (radio, index) {
        radio.addEventListener('change', function () {
            Object.values(sections).forEach(function (sec) {
                if (sec) sec.classList.remove('active');
            });
            var target = sections[radio.value];
            if (target) target.classList.add('active');

            options.forEach(function (opt) { opt.classList.remove('active'); });
            if (options[index]) options[index].classList.add('active');
        });
    });

    // ─── MODAL CANCEL BUTTON ─────────────────────────────────────────────
    var cancelBtn = document.querySelector('.cancel-btn');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            closeModal();
        });
    }

});

/**
 * Syncs a color input value to a text span.
 * @param {string} inputId
 * @param {string} textId
 */
function bindColorPicker(inputId, textId) {
    var input = document.getElementById(inputId);
    var text  = document.getElementById(textId);
    if (input && text) {
        input.addEventListener('input', function () {
            text.textContent = input.value;
        });
    }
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
