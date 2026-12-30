<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('purchase_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->text('message');
            $t->enum('status', ['pending', 'accepted', 'rejected', 'cancelled'])->default('pending');
            $t->timestamps();
            $t->index(['car_id', 'status']);
            $t->index(['user_id', 'status']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};
