<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->string('phone')->nullable();
    $table->text('description');
    // Images: image1 required, image2 & image3 optional
    $table->string('image1'); // required
    $table->string('image2')->nullable();
    $table->string('image3')->nullable();

    // Payment fields
    $table->decimal('amount', 10, 2)->default(0);
    $table->string('payment_method')->nullable();
    $table->string('trx_id')->nullable();

    // Status: 0 = Pending, 1 = Processing, 2 = Approved, 3 = Rejected
    $table->tinyInteger('status')->default(0);

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
