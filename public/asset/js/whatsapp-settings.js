/**
 * =============================================================
 * OPEN / CLOSE MODALS
 * =============================================================
 */

function openModal() {

    const modal = document.getElementById("viewModal");

    modal.style.display = "block";

    setTimeout(() => {
        modal.classList.add("open");
    }, 10);
}

function closeModal() {

    const modal = document.getElementById("viewModal");

    modal.classList.remove("open");

    setTimeout(() => {
        modal.style.display = "none";
    }, 400);
}

function openTemplateModal() {

    const modal = document.getElementById("templateModal");

    modal.style.display = "block";

    setTimeout(() => {
        modal.classList.add("open");
    }, 10);
}

function closeTemplateModal() {

    const modal = document.getElementById("templateModal");

    modal.classList.remove("open");

    setTimeout(() => {
        modal.style.display = "none";
    }, 400);
}

/**
 * =============================================================
 * AJAX TRIGGER FORM SUBMIT
 * =============================================================
 */

$('#triggerForm').on('submit', function (e) {

    e.preventDefault();

    $('.error').html('');

    let formData = new FormData(this);

    $.ajax({

        url: $(this).attr('action'),

        type: 'POST',

        data: formData,

        processData: false,

        contentType: false,

        success: function (response) {

            alert(response.message);

            $('#triggerForm')[0].reset();

            closeModal();
        },

        error: function (xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                $.each(errors, function (key, value) {

                    $('.' + key + '_error').html(
                        '<small class="text-danger">' + value[0] + '</small>'
                    );
                });
            }
        }
    });
});

/**
 * =============================================================
 * AJAX TEMPLATE FORM SUBMIT
 * =============================================================
 */

$('#templateForm').on('submit', function (e) {

    e.preventDefault();

    $('.error').html('');

    let formData = new FormData(this);

    $.ajax({

        url: $(this).attr('action'),

        type: 'POST',

        data: formData,

        processData: false,

        contentType: false,

        success: function (response) {

            alert(response.message);

            $('#templateForm')[0].reset();

            closeTemplateModal();
        },

        error: function (xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                $.each(errors, function (key, value) {

                    $('.' + key + '_error').html(
                        '<small class="text-danger">' + value[0] + '</small>'
                    );
                });
            }
        }
    });
});

/**
 * =============================================================
 * CONNECT BUTTON
 * =============================================================
 */

document.addEventListener('DOMContentLoaded', function () {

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