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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['motor', 'mobil'])->index();
            $table->string('brand')->index();
            $table->unsignedSmallInteger('model_year')->nullable();
            $table->string('license_plate')->nullable();
            $table->enum('transmission', ['matic', 'manual'])->default('matic');
            $table->string('fuel_type')->default('bensin');
            $table->string('engine_capacity')->nullable(); // e.g. 155 cc, 1500 cc
            $table->unsignedTinyInteger('capacity')->default(2); // seating capacity
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('price_per_week', 12, 2)->nullable();
            $table->decimal('price_per_month', 12, 2)->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('images')->nullable();
            $table->json('features')->nullable(); // e.g. ['Keyless', 'Bagasi Luas', 'USB Charger']
            $table->json('facilities_included')->nullable(); // e.g. ['2 Helm SNI', 'Jas Hujan', 'Phone Holder']
            $table->text('description')->nullable();
            $table->text('rental_requirements')->nullable();
            $table->enum('status', ['available', 'rented', 'maintenance'])->default('available')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
