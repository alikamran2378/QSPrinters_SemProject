<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('image')->nullable();      // e.g. images/box.jpg (inside public/)
            $table->text('description');
            $table->string('sizes')->nullable();
            $table->string('material')->nullable();
            $table->string('printing')->nullable();
            $table->string('moq')->nullable();        // minimum order quantity, e.g. "100 pieces"
            $table->text('info')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
