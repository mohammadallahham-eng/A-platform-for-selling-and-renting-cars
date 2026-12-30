<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('cars', function (Blueprint $t) {
      $t->id();
      $t->foreignId('user_id')->constrained()->restrictOnDelete();
      $t->string('title', 180);
      $t->string('brand', 90);
      $t->string('model', 90);
      $t->unsignedSmallInteger('year');
      $t->enum('condition', ['new', 'used']);
      $t->enum('listing_type', ['sale', 'rent']);
      $t->decimal('price', 13, 3);
      $t->string('currency', 3)->default('ل.س');
      $t->unsignedInteger('mileage')->default(0);
      $t->string('city', 100);
      $t->text('description');
      $t->enum('transmission', ['automatic', 'manual'])->default('automatic');
      $t->enum('fuel', ['petrol', 'diesel', 'hybrid', 'electric'])->default('petrol');
      $t->enum('status', ['pending', 'approved', 'rejected', 'archived', 'sold'])->default('pending');
      $t->text('moderation_note')->nullable();
      $t->timestamp('approved_at')->nullable();
      $t->timestamps();
      $t->index(['status', 'listing_type', 'price']);
      $t->index(['brand', 'model']);
      $t->index(['city', 'year']);
    });
  }
  public function down(): void
  {
    Schema::dropIfExists('cars');
  }
};
