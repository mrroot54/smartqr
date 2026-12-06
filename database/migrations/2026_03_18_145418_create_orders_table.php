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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Order belong to which customer
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
            
            // Order Type from QR Scan: 'dine_in', 'takeaway', 'delivery'
            $table->enum('order_type', ['dine_in', 'takeaway', 'delivery'])->default('dine_in');
            
            // If Dine-in, which table?
            $table->string('table_number')->nullable();
            
            // Unique Order ID for tracking (e.g., ORD-0001)
            $table->string('order_number')->unique();
            
            // Financials
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            
            // Status Tracking
            $table->enum('status', ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            
            // Special instructions
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // Important for keeping history even if deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};