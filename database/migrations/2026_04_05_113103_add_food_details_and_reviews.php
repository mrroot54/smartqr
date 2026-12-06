<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Menu Items Table Me Naye Columns Add Karo
        Schema::table('menu_items', function (Blueprint $table) {
            $table->boolean('is_veg')->default(true)->after('image');
            $table->decimal('original_price', 8, 2)->nullable()->after('price');
            $table->integer('prep_time')->nullable()->after('original_price');
            $table->json('ingredients')->nullable()->after('description');
            $table->enum('availability_status', ['available', 'few_left', 'out_of_stock'])->default('available')->after('stock_quantity');
        });

        // 2. Reviews Table Banao
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->tinyInteger('rating')->default(5);
            $table->text('comment')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['is_veg', 'original_price', 'prep_time', 'ingredients', 'availability_status']);
        });
    }
};