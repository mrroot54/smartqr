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
        // 1. Fix Users Table (Add Role & Counter Assignment)
        Schema::table('users', function (Blueprint $table) {
            // Check if column exists to avoid error if run twice
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'staff'])->default('staff')->after('password');
            }
            if (!Schema::hasColumn('users', 'counter_id')) {
                $table->foreignId('counter_id')->nullable()->after('role')->constrained('counters')->onDelete('set null');
            }
        });

        // 2. Fix Menu Items Table (Add Order Split Logic & Stock)
        Schema::table('menu_items', function (Blueprint $table) {
            if (!Schema::hasColumn('menu_items', 'counter_id')) {
                $table->foreignId('counter_id')->nullable()->after('category_id')->constrained('counters')->onDelete('set null');
            }
            if (!Schema::hasColumn('menu_items', 'stock_quantity')) {
                $table->integer('stock_quantity')->default(0)->after('price');
            }
            if (!Schema::hasColumn('menu_items', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('stock_quantity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'counter_id']);
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['counter_id', 'stock_quantity', 'is_available']);
        });
    }
};