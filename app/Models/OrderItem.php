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
        'counter_id',
        'quantity',
        'unit_price',
        'total_price',
        'status',        // pending, preparing, ready, served
        'is_cancelled',
        'note',
    ];

    /**
     * Relationship: Item belongs to an Order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship: Item refers to a Menu Item.
     */
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    /**
     * Relationship: Item is assigned to a specific Counter for processing.
     */
    public function counter()
    {
        return $this->belongsTo(Counter::class);
    }
}