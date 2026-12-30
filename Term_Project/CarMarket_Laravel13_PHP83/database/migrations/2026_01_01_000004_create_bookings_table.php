<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->date('start_date');
            $t->date('end_date');
            $t->decimal('daily_rate', 13, 3);
            $t->decimal('total_price', 13, 3);
            $t->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled', 'completed'])->default('pending');
            $t->text('note')->nullable();
            $t->timestamps();
            $t->index(['car_id', 'status', 'start_date', 'end_date']);
            $t->index(['user_id', 'status']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
