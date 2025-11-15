<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // Добавляем cart_id
            $table->foreignId('cart_id')->nullable()->after('id');
            
            // Создаем связь после добавления данных
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
            
            // Удаляем старый user_id (если нужно)
            $table->dropColumn('user_id');
        });
    }

    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['cart_id']);
            $table->dropColumn('cart_id');
            $table->foreignId('user_id')->nullable(); // восстанавливаем старую структуру
        });
    }
};