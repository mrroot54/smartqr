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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Kis Order ka ye item hai
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Kaunsa Item hai (Menu Item)
            $table->foreignId('menu_item_id')->constrained()->onDelete('cascade');
            
            // Kaunsa Counter is Item ko Process karega (Auto-filled from Menu Item)
            $table->foreignId('counter_id')->constrained()->onDelete('cascade');
            
            $table->integer('quantity');
            $table->decimal('unit_price', 8, 2); // Item ka price us time par
            $table->decimal('total_price', 10, 2); // quantity * unit_price
            
            // Staff Status Update Logic
            $table->enum('status', ['pending', 'preparing', 'ready', 'served'])->default('pending');
            
            // Agar item cancel ho jaye
            $table->boolean('is_cancelled')->default(false);
            $table->text('note')->nullable(); // Extra request (e.g., "Less spicy")
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};