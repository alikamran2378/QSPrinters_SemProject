<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable()->unique();   // QS-2026-00001

            // 1. Customer
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('company')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();

            // 2. Product
            $table->string('category');
            $table->string('product_name');
            $table->unsignedInteger('quantity');
            $table->date('required_date');

            // 3. Specifications
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->string('unit', 10)->default('cm');
            $table->string('material')->nullable();
            $table->string('thickness')->nullable();

            // 4. Printing & finishing
            $table->string('printing')->default('No Printing');
            $table->string('sides')->nullable();
            $table->json('finishing')->nullable();

            // 5. Design
            $table->boolean('has_design')->default(true);
            $table->string('design_file_path')->nullable();
            $table->string('design_file_name')->nullable();

            // 6. Notes
            $table->text('notes')->nullable();

            // 7. Delivery
            $table->string('delivery_method')->default('Pickup');
            $table->string('delivery_city')->nullable();
            $table->string('delivery_phone', 30)->nullable();
            $table->text('delivery_notes')->nullable();

            // Admin side
            $table->string('status')->default('new');   // new, reviewing, quoted, confirmed, completed, cancelled
            $table->decimal('quoted_price', 12, 2)->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
