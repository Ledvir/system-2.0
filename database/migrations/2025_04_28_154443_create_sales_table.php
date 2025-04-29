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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('people');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('receipt_type');
            $table->string('receipt_series')->nullable();
            $table->string('receipt_number');
            $table->dateTime('datetime');
            $table->decimal('tax', 4, 2);
            $table->decimal('total', 10, 2);
            $table->string('status');
            $table->timestamps();
        });

        DB::unprepared('
            CREATE TRIGGER tr_updStockSaleCancel AFTER UPDATE ON sales FOR EACH ROW
            BEGIN
                UPDATE items
                SET stock = stock + (
                    SELECT sd.quantity 
                    FROM sale_details sd
                    WHERE sd.item_id = items.id AND sd.sale_id = NEW.id
                )
                WHERE EXISTS (
                    SELECT 1 
                    FROM sale_details sd
                    WHERE sd.item_id = items.id AND sd.sale_id = NEW.id
                );
            END;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
