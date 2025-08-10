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
        Schema::create('community_settings', function (Blueprint $table) {
            $table->id();
            // --- Untuk Banner Notifikasi di Navbar ---
            $table->boolean('navbar_banner_enabled')->default(false); // Aktif/Tidak aktif
            $table->text('navbar_banner_text')->nullable(); // Teks banner, termasuk HTML link
            $table->string('navbar_banner_link_url')->nullable(); // URL tujuan link (opsional, bisa pakai teks)
            // --- Untuk Section di Halaman About ---
            $table->boolean('about_section_enabled')->default(true); // Aktif/Tidak aktif
            $table->string('about_section_pretitle')->nullable(); // "KOMUNITAS SATU PINTU"
            $table->string('about_section_title')->nullable(); // "Bergabung di Channel WhatsApp Kami"
            $table->text('about_section_description')->nullable(); // Deskripsi panjang
            $table->string('about_section_button_text')->nullable(); // "Bergabung Sekarang"
            $table->string('about_section_button_url')->nullable(); // URL tombol (misal: link WhatsApp)
            // --------------------------------------------
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_settings');
    }
};
