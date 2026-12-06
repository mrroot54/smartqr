<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Sirf tab add karo agar column exist nahi karta
            if (!Schema::hasColumn('menu_items', 'original_price')) {
                $table->decimal('original_price', 8, 2)->nullable()->after('price');
            }

            if (!Schema::hasColumn('menu_items', 'prep_time')) {
                $table->integer('prep_time')->default(10)->after('original_price');
            }

            if (!Schema::hasColumn('menu_items', 'ingredients')) {
                $table->text('ingredients')->nullable()->after('prep_time');
            }

            if (!Schema::hasColumn('menu_items', 'is_special')) {
                $table->boolean('is_special')->default(false)->after('is_available');
            }

            if (!Schema::hasColumn('menu_items', 'is_recommended')) {
                $table->boolean('is_recommended')->default(false)->after('is_special');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn([
                'original_price',
                'prep_time',
                'ingredients',
                'is_special',
                'is_recommended'
            ]);
        });
    }
};