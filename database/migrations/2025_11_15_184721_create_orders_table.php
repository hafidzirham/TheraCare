<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('users')->cascadeOnDelete();

            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('users')->cascadeOnDelete();

            $table->string('order_code');
            $table->date('order_date');

            $table->enum('payment_method', ['cod', 'debit']);
            $table->integer('total_price');

            $table->enum('order_status', [
                'tertunda',
                'menunggu_pembayaran',
                'diproses',
                'dalam_perjalanan',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');

            // alamat final saat transaksi
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->text('receiver_address');

            $table->unsignedBigInteger('receiver_city_id');
            $table->foreign('receiver_city_id')->references('id')->on('cities')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};
