<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. Import SoftDeletes

class Category extends Model
{
    use HasFactory, SoftDeletes; // 2. Use SoftDeletes Trait

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'is_active',
        'order',
    ];

    /**
     * Relationship: A Category has many Menu Items.
     */
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}