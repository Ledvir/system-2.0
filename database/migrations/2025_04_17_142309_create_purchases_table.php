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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained();            
            $table->unsignedBigInteger('user_id');
 
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('receipt_type');
            $table->string('receipt_series')->nullable();
            $table->string('receipt_number');
            $table->dateTime('datetime', precision: 0);
            $table->decimal('tax', total: 4, places: 2);
            $table->decimal('total', total: 11, places: 2);
            $table->string('status');
            $table->timestamps();
        });

        DB::unprepared('
            CREATE TRIGGER tr_updStockPurchaseCancel AFTER UPDATE ON purchases FOR EACH ROW
                BEGIN
                    UPDATE items
                    SET stock = stock - (
                        SELECT pd.quantity
                        FROM purchase_details pd
                        WHERE pd.item_id = items.id
                        AND pd.purchase_id = NEW.id
                    )
                    WHERE id IN (
                        SELECT pd.item_id
                        FROM purchase_details pd
                        WHERE pd.purchase_id = NEW.id
                    );
                END;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
