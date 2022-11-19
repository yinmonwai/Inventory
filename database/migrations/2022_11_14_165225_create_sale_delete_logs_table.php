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
        Schema::create('sale_delete_logs', function (Blueprint $table) {
            $table->id();
            $table->date('delete_date');
            $table->unsignedInteger('store_id');
            $table->date('sale_date');
            $table->string('invoice_no')->index();
            $table->foreignId('customer_id')->nullable();
            $table->bigInteger('sub_total')->default(0);
            $table->float('discount')->default(0);
            $table->float('discount_amount')->default(0);
            $table->float('tax')->default(0);
            $table->float('tax_amount')->default(0);
            $table->bigInteger('total')->default(0);
            $table->date('due_date')->nullable();
            $table->boolean('is_paid')->default(false);
            $table->date('payment_date')->nullable();
            $table->foreignId('payment_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_user_id');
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
        Schema::dropIfExists('sale_delete_logs');
    }
};
