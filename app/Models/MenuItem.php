<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'counter_id',
        'name',
        'slug',
        'description',
        'price',
        'original_price', // ✅ Added
        'prep_time',       // ✅ Added
        'ingredients',     // ✅ Added
        'stock_quantity',
        'is_available',
        'is_veg',          // ✅ Added
        'image',
        'is_top_selling',
        'is_special',
        'is_recommended',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_veg' => 'boolean',       // ✅ Added
        'is_top_selling' => 'boolean',
        'is_special' => 'boolean',
        'is_recommended' => 'boolean',
        'prep_time' => 'integer',    // ✅ Added
    ];

    /**
     * Relationship: Item belongs to a Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship: Item belongs to a Counter (Kitchen Station)
     */
    public function counter()
    {
        return $this->belongsTo(Counter::class);
    }

    /**
     * ✅ ACCESSOR: Dynamic Availability Status
     * View ko string chahiye ('available', 'few_left', 'out_of_stock'), 
     * lekin DB me boolean hai. Ye function automatically convert karega.
     */
    public function getAvailabilityStatusAttribute()
    {
        // Agar admin ne manual off kar rakha hai
        if (!$this->is_available) {
            return 'out_of_stock';
        }

        // Agar stock 5 ya usse kam bache hain
        if ($this->stock_quantity <= 5 && $this->stock_quantity > 0) {
            return 'few_left';
        }

        // Agar sab badhiya hai
        return 'available';
    }
}