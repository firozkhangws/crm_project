/**
 * =============================================================
 * whatsapp-settings.js
 * Page-specific JS for Admin > WhatsApp Settings
 * Depends on: admin-common.js
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── CONNECT / DISCONNECT BUTTON TOGGLE ──────────────────────────────────
    var connectBtn = document.getElementById('connectBtn');

    if (connectBtn) {
        var btnText = connectBtn.querySelector('.btn_text');

        connectBtn.addEventListener('click', function () {
            connectBtn.classList.toggle('active');

            if (connectBtn.classList.contains('active')) {
                btnText.innerText = 'Connected';
            } else {
                btnText.innerText = 'Disconnected';
            }
        });
    }

});
