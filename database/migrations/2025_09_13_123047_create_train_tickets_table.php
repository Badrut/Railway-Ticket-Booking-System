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
        Schema::create('train_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('customers')->nullable()->onDelete('set null');
            $table->foreignId('carriage_id')->constrained('carriages')->onDelete('cascade');
            $table->string('seat_number');
            $table->varchar('code_oder', 100)->unique();
            $table->enum('status', ['booked', 'canceled', 'used'])->default('booked');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('train_tickets');
    }
};
