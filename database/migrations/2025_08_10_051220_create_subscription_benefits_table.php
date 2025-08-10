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
        Schema::create('subscription_benefits', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul benefit
            $table->text('description'); // Deskripsi benefit
            $table->string('icon_class')->nullable(); // Opsional: class CSS untuk ikon (misal Heroicons)
            $table->unsignedInteger('sort_order')->default(0); // Urutan tampil
            $table->boolean('is_active')->default(true); // Status aktif/non-aktif
            $table->timestamps();

            // Index untuk performa query berdasarkan sort_order dan is_active
            $table->index(['sort_order', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_benefits');
    }
};
