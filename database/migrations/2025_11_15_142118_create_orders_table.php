<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->text('address');
            $table->enum('payment_method', ['МИР', 'VISA', 'MASTERCARD']);
            $table->string('delivery_method');
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['Новая', 'В работе', 'Отменена'])->default('Новая');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};