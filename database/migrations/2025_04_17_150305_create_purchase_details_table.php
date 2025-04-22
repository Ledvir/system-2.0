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
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained();
            $table->integer('quantity');
            $table->decimal('price', total: 11, places: 2);            
        });

        DB::unprepared('
            CREATE TRIGGER tr_updStockPurchase AFTER INSERT ON purchase_details
                FOR EACH ROW BEGIN
                UPDATE items SET stock = stock + NEW.quantity
                WHERE items.id = NEW.item_id;
            END;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};
