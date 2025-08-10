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
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('blog_categories')->onDelete('cascade'); // Relasi ke kategori
            $table->string('title'); // Judul postingan
            $table->string('slug')->unique(); // Slug postingan harus unik
            // Thumbnail disimpan sebagai path string
            $table->string('thumbnail_path')->nullable(); // Path ke gambar thumbnail
            $table->text('excerpt')->nullable(); // Ringkasan/deskripsi singkat
            $table->longText('content'); // Konten utama (HTML)
            $table->string('meta_title')->nullable(); // SEO Meta Title
            $table->string('meta_description')->nullable(); // SEO Meta Description
            $table->string('meta_keywords')->nullable(); // SEO Meta Keywords
            $table->boolean('is_published')->default(false); // Status publikasi
            $table->timestamp('published_at')->nullable(); // Tanggal publikasi
            // Author: Misalnya, jika Anda ingin melacak siapa yang menulis
            // Tambahkan foreignId ke model User/admin jika diperlukan
            // $table->foreignId('author_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes(); // Soft deletes

            // Index untuk performa dan unique constraint
            $table->index('slug');
            $table->index('category_id');
            $table->index('is_published');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
