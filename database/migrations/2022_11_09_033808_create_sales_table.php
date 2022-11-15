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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('store')->restrictOnDelete();
            $table->date('sale_date');
            $table->string('invoice_no')->index();
            $table->foreignId('customer_id')->nullable()->constrained()->restrictOnDelete();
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
            $table->foreignId('cash_bank_id')->nullable()->constrained()->restrictOnDelete();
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
        Schema::dropIfExists('sales');
    }
};
