<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            #item -> id, item_code, item_name, item_sub_id, unit, purchase_price, sales_price, reorder, opening_qty, current_qty
            $table->id();
            $table->foreignId('item_sub_id')->constrained()->restrictOnDelete();
            $table->string('item_code')->unique();
            $table->string('item_name');
            $table->string('unit');
            $table->bigInteger('purchase_price')->default(0);
            $table->bigInteger('sales_price')->default(0);
            $table->unsignedInteger('reorder');
            $table->float('opening_qty')->default(0);
            $table->float('current_qty')->default(0);
            $table->unsignedInteger('created_user_id');
            $table->unsignedInteger('updated_user_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('items');
    }
};
