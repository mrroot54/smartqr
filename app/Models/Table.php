<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // Random string generate karne ke liye

class Table extends Model
{
    use HasFactory;

    /**
     * Mass Assignable Fields
     * Ye wale columns hum form se directly bhar sakte hain
     */
    protected $fillable = [
        'table_number',
        'qr_code',
        'status',
        'qr_image_path',
    ];

    /**
     * AUTO-GENERATE UNIQUE QR CODE
     * Jab bhi naya table banega, ye function chalega aur ek unique code dega.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            // Agar qr_code khali hai, to naya random code banao
            if (empty($table->qr_code)) {
                // Example: 'AB12CD99' (8 characters ka unique code)
                $table->qr_code = strtoupper(Str::random(8)); 
            }
        });
    }
}