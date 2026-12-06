<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'is_active',
    ];

    /**
     * Relationship: A Counter has many Staff Members (Users).
     */
    public function staff()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relationship: A Counter prepares many Menu Items.
     * (For Order Split Logic)
     */
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
    
    /**
     * Relationship: A Counter has many Order Items to process.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}