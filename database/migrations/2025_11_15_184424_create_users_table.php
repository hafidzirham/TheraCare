<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->text('address');

            $table->unsignedBigInteger('city_id');
            $table->foreign('city_id')->references('id')->on('cities')->cascadeOnDelete();

            $table->string('phone');

            $table->enum('role', ['admin', 'vendor', 'customer'])->default('customer');
            $table->enum('vendor_status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->rememberToken();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('users');
    }
};