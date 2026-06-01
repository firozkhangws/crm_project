/**
 * =============================================================
 * invoices-billing.js
 * =============================================================
 */

window.invoiceItems = [];

// OPEN MODAL
function openCreateInvoiceModal(editMode = false) {
    openModal('createInvoiceModal');
    let form = document.getElementById('invoiceForm');
    if (!form) return;

    form.action = form.dataset.storeUrl;

    if (!editMode) {
        form.reset();
        document.getElementById('invoice_id').value = '';
        document.querySelectorAll('#tagBox .tag').forEach(tag => tag.remove());
        document.getElementById('itemsInput').value = '';
        window.invoiceItems = [];
    }
}

// CLOSE MODAL
function closeCreateInvoiceModal() {
    closeModal('createInvoiceModal');
}

// VIEW MODAL
function openViewModal(invoice) {
    openModal('viewModal');

    const setText = (id, text) => {
        let el = document.getElementById(id);
        if (el) el.innerText = text;
    };

    let client = invoice.client ?? {};

    setText('view_client_name', client.client_name ?? 'N/A');
    setText('view_client_names', client.client_name ?? 'N/A');
    setText('view_client_address', client.address ?? 'N/A');
    setText('view_client_gst_number', client.gst_number ?? 'N/A');
    setText('view_client_primary_phone', client.primary_phone ?? 'N/A');
    setText('view_client_email', client.email ?? 'N/A');
    setText('view_invoice_info', `${client.client_name ?? 'N/A'} · ₹${invoice.amount ?? 0}`);
    setText('view_due_date', invoice.due_date ?? 'N/A');
    setText('view_payment_terms', invoice.payment_terms ?? 'N/A');
    setText('view_invoice_format', invoice.invoice_format ?? 'N/A');
}

// EDIT INVOICE
function editInvoice(invoice) {
    openCreateInvoiceModal(true);

    let form = document.getElementById('invoiceForm');
    if (!form) return;

    form.action = `/admin/invoice/update/${invoice.id}`;
    document.getElementById('invoice_id').value = invoice.id;

    const setVal = (name, val) => {
        let el = form.querySelector(`[name="${name}"]`);
        if (el) el.value = val ?? '';
    };

    setVal('invoice_format', invoice.invoice_format);
    setVal('invoice_date', invoice.invoice_date);
    setVal('due_date', invoice.due_date);
    setVal('payment_terms', invoice.payment_terms);
    setVal('tax_type', invoice.tax_type);
    setVal('tax_rate', invoice.tax_rate);
    setVal('apply_tax_on', invoice.apply_tax_on);
    setVal('client_id', invoice.client_id);

    // ITEMS TAGS
    window.invoiceItems = Array.isArray(invoice.items) ? invoice.items : JSON.parse(invoice.items ?? '[]');
    document.getElementById('itemsInput').value = JSON.stringify(window.invoiceItems);

    let tagBox = document.getElementById('tagBox');
    let input = document.getElementById('tagInput');
    if (tagBox && input) {
        tagBox.querySelectorAll('.tag').forEach(tag => tag.remove());
        window.invoiceItems.forEach(item => {
            let tag = document.createElement('div');
            tag.className = 'tag';
            tag.innerHTML = `${item} <span onclick="removeTag(this, '${item.replace(/'/g, "\\'")}')">×</span>`;
            tagBox.insertBefore(tag, input);
        });
    }
}

// DELETE INVOICE
function deleteInvoice(id) {
    if (!confirm('Are you sure you want to delete this invoice?')) return;

    fetch(`/admin/invoice/delete/${id}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: new URLSearchParams({ _method: 'DELETE' })
    })
        .then(res => res.json())
        .then(data => {
            alert(data.message ?? 'Invoice deleted successfully.');
            location.reload();
        })
        .catch(err => console.error('Delete Error:', err));
}

// REMOVE TAG GLOBAL
window.removeTag = function (element, value) {
    window.invoiceItems = window.invoiceItems.filter(item => item !== value);
    let itemsInput = document.getElementById('itemsInput');
    if (itemsInput) itemsInput.value = JSON.stringify(window.invoiceItems);
    element.parentElement.remove();
};

document.addEventListener('DOMContentLoaded', function () {
    // PAGINATION
    if (typeof initPagination === 'function') {
        initPagination('table-body', 'pagination-controls');
    }

    // TAG INPUT HANDLING
    let input = document.getElementById('tagInput');
    let tagBox = document.getElementById('tagBox');
    let itemsInput = document.getElementById('itemsInput');

    if (input && tagBox && itemsInput) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && input.value.trim() !== '') {
                e.preventDefault();
                let value = input.value.trim();

                window.invoiceItems.push(value);
                itemsInput.value = JSON.stringify(window.invoiceItems);

                let tag = document.createElement('div');
                tag.className = 'tag';
                tag.innerHTML = `${value} <span onclick="removeTag(this, '${value.replace(/'/g, "\\'")}')">×</span>`;
                tagBox.insertBefore(tag, input);

                input.value = '';
            }
        });
    }

    // AJAX FORM SUBMIT
    let form = document.getElementById('invoiceForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Clear old errors
            document.querySelectorAll('.text-danger').forEach(el => el.innerHTML = '');

            let formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(async response => {
                    let data = await response.json();

                    if (!response.ok) {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(key => {
                                let el = form.querySelector('.error_' + key);
                                if (el) el.innerHTML = data.errors[key][0];
                            });
                        }
                        return;
                    }

                    alert(data.message ?? 'Saved successfully.');
                    form.reset();
                    closeCreateInvoiceModal();
                    location.reload();
                })
                .catch(error => console.error('Submit Error:', error));
        });
    }
});