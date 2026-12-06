<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'order_type',      // 'dine_in', 'takeaway', 'delivery'
        'table_number',
        'order_number',    // Unique Order ID (e.g., ORD-001)
        'subtotal',
        'tax',
        'total_amount',
        'status',
        'payment_status',
        'notes',
    ];

    /**
     * Relationship: Order belongs to a Customer.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relationship: Order has many Items.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Helper: Generate Unique Order Number.
     */
    public static function generateOrderNumber()
    {
        $lastOrder = self::withTrashed()->latest('id')->first();
        $lastId = $lastOrder ? $lastOrder->id : 0;
        return 'ORD-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Helper: Check if order is Dine-in.
     */
    public function isDineIn()
    {
        return $this->order_type === 'dine_in';
    }

    /**
     * Helper: Get table display text.
     */
    public function getTableDisplayText()
    {
        if ($this->isDineIn() && $this->table_number) {
            return 'Table ' . $this->table_number;
        }
        return null;
    }
}