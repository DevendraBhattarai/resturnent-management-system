<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_item_id',
        'item_name',
        'quantity',
        'unit_price',
        'total_price',
        'special_instructions',
        'customizations',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'customizations' => 'array',
    ];

    /**
     * Get the order that owns the order item.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the menu item for the order item.
     */
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    /**
     * Get the item name (from menu item or stored name).
     */
    public function getNameAttribute()
    {
        return $this->menuItem ? $this->menuItem->name : $this->item_name;
    }

    /**
     * Get the item image (from menu item if available).
     */
    public function getImageAttribute()
    {
        return $this->menuItem ? $this->menuItem->image : null;
    }
}
