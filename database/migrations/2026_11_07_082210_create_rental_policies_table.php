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
        Schema::create('rental_policies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('badge')->nullable(); // e.g. "Wajib", "Gratis", "Penting"
            $table->string('icon')->nullable(); // e.g. "document-check", "truck", "shield-check"
            $table->enum('type', ['persyaratan', 'prosedur', 'fasilitas', 'keunggulan'])->default('persyaratan');
            $table->text('summary')->nullable();
            $table->text('content');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_policies');
    }
};
