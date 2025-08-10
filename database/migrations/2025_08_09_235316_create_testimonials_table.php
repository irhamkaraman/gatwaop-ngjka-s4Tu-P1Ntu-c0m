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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            // Kolom untuk teks testimoni
            $table->text('text_start')->nullable();     // Bagian awal teks
            $table->text('text_highlight')->nullable(); // Bagian yang disorot
            $table->text('text_end')->nullable();      // Bagian akhir teks
            // Kolom untuk informasi penulis
            $table->string('author_name')->nullable();  // Nama penulis
            $table->string('author_title')->nullable(); // Gelar/Jabatan penulis
            // Kolom tambahan
            $table->boolean('is_active')->default(true); // Status aktif/non-aktif
            $table->integer('sort_order')->default(0);    // Urutan tampil
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
