/**
 * =============================================================
 * inventory-management.js
 * Page-specific JS for Admin > Inventory Management
 * Depends on: admin-common.js, jquery
 * =============================================================
 */

// CSRF Token Helper
function getMeta(name) {
    const tag = document.querySelector(`meta[name="${name}"]`);
    return tag ? tag.getAttribute('content') : '';
}

// ─── ADD / EDIT INVENTORY MODAL ───────────────────────────────────────────────

function openInventoryModal() {
    openModal('inventoryModal');

    // Default to Add mode if hidden ID is empty
    var idHidden = document.getElementById('inventory_id');
    if (idHidden && !idHidden.value) {
        document.getElementById('modal_title').textContent = 'Add New Item';
        document.getElementById('save_btn_text').textContent = 'Save & Publish';
        document.getElementById('inventoryForm').setAttribute('action', '/admin/inventory/store');
        document.getElementById('profit_margin_display').value = 'Calculated automatically';
    }
}

function closeInventoryModal() {
    closeModal('inventoryModal');

    // Reset Form
    var form = document.getElementById('inventoryForm');
    if (form) form.reset();

    // Reset Hidden ID
    var idHidden = document.getElementById('inventory_id');
    if (idHidden) idHidden.value = '';

    // Clear Errors
    document.querySelectorAll('.text-danger').forEach(function (el) {
        el.textContent = '';
    });
}

// Close modal on outside click
window.addEventListener('click', function (e) {
    var modal = document.getElementById('inventoryModal');
    if (modal && e.target === modal) {
        closeInventoryModal();
    }
});

// ─── VIEW MODAL ──────────────────────────────────────────────────────────────

function openViewModal() {
    var modal = document.getElementById('viewModal');
    if (!modal) return;
    modal.style.display = 'block';
    setTimeout(function () {
        modal.classList.add('open');
    }, 10);
}

function closeViewModal() {
    var modal = document.getElementById('viewModal');
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () {
        modal.style.display = 'none';
    }, 400);
}

// Close viewModal on outside click
window.addEventListener('click', function (e) {
    var modal = document.getElementById('viewModal');
    if (modal && e.target === modal) {
        closeViewModal();
    }
});

// ─── ACTIONS (VIEW, EDIT, DELETE) ───────────────────────────────────────────

/**
 * Fetch and display inventory item details.
 */
function viewInventory(id) {
    $.ajax({
        url: '/admin/inventory/edit/' + id,
        type: 'GET',
        success: function (response) {
            // Populate View Drawer fields
            $('#view_item_name').text(response.item_name || 'N/A');
            
            var metaText = (response.sku || '') + ' · ' + (response.category || 'N/A');
            
            // Calculate Stock Status
            var qty = parseInt(response.quantity) || 0;
            var threshold = parseInt(response.threshold) || 0;
            var statusStr = 'In Stock';
            var emoji = '✅ ';
            if (qty === 0) {
                statusStr = 'Out of Stock';
                emoji = '❌ ';
            } else if (qty <= threshold) {
                statusStr = 'Low Stock';
                emoji = '⚠️ ';
            }
            
            $('#view_item_meta').text(metaText + ' · ' + statusStr);
            $('#view_hsn_code').text(response.hsn_code || '-');
            $('#view_unit').text(response.unit || 'Pieces (Pcs)');
            $('#view_description').text(response.description || '-');
            $('#view_brand').text(response.brand || '-');
            $('#view_country_of_origin').text(response.country_of_origin || '-');
            
            var date = new Date(response.created_at);
            $('#view_created_at').text(date.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }));
            
            $('#view_status').text(emoji + statusStr);
            $('#view_quantity').text(qty + ' ' + (response.unit || 'Pcs'));
            $('#view_threshold').text(threshold + ' ' + (response.unit || 'Pcs'));
            
            if (response.last_restocked) {
                var rDate = new Date(response.last_restocked);
                $('#view_last_restocked').text(rDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }));
            } else {
                $('#view_last_restocked').text('-');
            }
            
            $('#view_purchase_price').text('₹' + (parseFloat(response.purchase_price) || 0).toFixed(2));
            $('#view_selling_price').text('₹' + (parseFloat(response.selling_price) || 0).toFixed(2));
            $('#view_profit_margin').text((parseFloat(response.profit_margin) || 0).toFixed(1) + '%');
            $('#view_gst_rate').text(response.gst_rate || '-');
            
            $('#view_supplier_name').text(response.supplier_name || '-');
            $('#view_supplier_phone').text(response.supplier_phone || '-');
            $('#view_supplier_email').text(response.supplier_email || '-');
            $('#view_supplier_address').text(response.supplier_address || '-');

            openViewModal();
        },
        error: function () {
            alert('Could not retrieve item details. Please try again.');
        }
    });
}

/**
 * Fetch data and open the edit drawer.
 */
function editInventory(id) {
    // Clear previous error messages
    document.querySelectorAll('.text-danger').forEach(function (el) {
        el.textContent = '';
    });

    $.ajax({
        url: '/admin/inventory/edit/' + id,
        type: 'GET',
        success: function (response) {
            // Populate form fields
            $('#inventory_id').val(response.id);
            $('#item_name').val(response.item_name);
            $('#category').val(response.category);
            $('#unit').val(response.unit);
            $('#hsn_code').val(response.hsn_code);
            $('#brand').val(response.brand);
            $('#country_of_origin').val(response.country_of_origin);
            $('#description').val(response.description);
            
            $('#quantity').val(response.quantity);
            $('#threshold').val(response.threshold);
            
            $('#purchase_price').val(response.purchase_price);
            $('#selling_price').val(response.selling_price);
            $('#gst_rate').val(response.gst_rate);
            
            $('#supplier_name').val(response.supplier_name);
            $('#supplier_phone').val(response.supplier_phone);
            $('#supplier_email').val(response.supplier_email);
            $('#supplier_address').val(response.supplier_address);

            // Trigger margin calculation
            calculateProfitMargin();

            // Set up Edit Mode properties
            $('#modal_title').text('Edit Item (' + response.sku + ')');
            $('#save_btn_text').text('Update Item');
            $('#inventoryForm').attr('action', '/admin/inventory/update/' + response.id);

            openInventoryModal();
        },
        error: function () {
            alert('Could not retrieve item data for editing. Please try again.');
        }
    });
}

/**
 * Delete item with confirmation.
 */
function deleteInventory(id) {
    if (!confirm('Are you sure you want to delete this inventory item? This action cannot be undone.')) return;

    $.ajax({
        url: '/admin/inventory/delete/' + id,
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': getMeta('csrf-token'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        data: {
            _token: getMeta('csrf-token')
        },
        success: function (response) {
            alert(response.success || 'Item deleted successfully.');
            location.reload();
        },
        error: function () {
            alert('Something went wrong. Could not delete the inventory item.');
        }
    });
}

/**
 * Calculate dynamic profit margin based on purchase and selling price.
 */
function calculateProfitMargin() {
    var purchase = parseFloat($('#purchase_price').val()) || 0;
    var selling = parseFloat($('#selling_price').val()) || 0;

    if (purchase > 0) {
        var margin = ((selling - purchase) / purchase) * 100;
        $('#profit_margin_display').val(margin.toFixed(2) + '%');
    } else {
        $('#profit_margin_display').val('0.00%');
    }
}

// ─── INITIALIZE ON DOM READY ─────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {

    // Initialise Table Pagination using admin-common.js helper
    initPagination('table-body', 'pagination-controls');

    // On-the-fly profit margin calculation triggers
    $('#purchase_price, #selling_price').on('keyup change', function () {
        calculateProfitMargin();
    });

    // Form submission handle (Add or Update via AJAX)
    $('#inventoryForm').on('submit', function (e) {
        e.preventDefault();

        var form = $(this);
        var url = form.attr('action');
        var formData = new FormData(this);

        // Clear previous error messages
        $('.text-danger').text('');

        $.ajax({
            url: url,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': getMeta('csrf-token'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                alert(response.success || 'Item saved successfully.');
                closeInventoryModal();
                location.reload();
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('.error_' + key).text(value[0]);
                    });
                } else {
                    alert('Something went wrong. Please check inputs and try again.');
                }
            }
        });
    });

});
