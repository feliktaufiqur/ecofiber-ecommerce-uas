<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('invoice')->unique();
        $table->string('customer_name');
        $table->string('phone');
        $table->text('address');
        $table->unsignedBigInteger('subtotal');
        $table->unsignedBigInteger('shipping')->default(10000);
        $table->unsignedBigInteger('total');
        $table->enum('status',['pending','confirmed','processing','done'])->default('pending');
        $table->enum('payment_status',['unpaid','waiting','paid','rejected'])->default('unpaid');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
