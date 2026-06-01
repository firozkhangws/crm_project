<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventories';

    protected $fillable = [
        'sku',
        'item_name',
        'category',
        'unit',
        'hsn_code',
        'brand',
        'country_of_origin',
        'description',
        'quantity',
        'threshold',
        'purchase_price',
        'selling_price',
        'gst_rate',
        'profit_margin',
        'supplier_name',
        'supplier_phone',
        'supplier_email',
        'supplier_address',
        'last_restocked',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'threshold' => 'integer',
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'last_restocked' => 'date',
    ];

    /**
     * Get stock status string dynamically.
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity == 0) {
            return 'Out of Stock';
        }
        if ($this->quantity <= $this->threshold) {
            return 'Low Stock';
        }
        return 'In Stock';
    }

    /**
     * Get stock status badge CSS class dynamically.
     */
    public function getStockBadgeClassAttribute(): string
    {
        if ($this->quantity == 0) {
            return 'status-new';
        }
        if ($this->quantity <= $this->threshold) {
            return 'medium_active';
        }
        return 'status-cold';
    }
}
