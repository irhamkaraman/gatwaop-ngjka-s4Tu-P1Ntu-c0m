<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunitySetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'navbar_banner_enabled',
        'navbar_banner_text',
        'navbar_banner_link_url',
        'about_section_enabled',
        'about_section_pretitle',
        'about_section_title',
        'about_section_description',
        'about_section_button_text',
        'about_section_button_url',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'navbar_banner_enabled' => 'boolean',
        'about_section_enabled' => 'boolean',
    ];

    /**
     * Karena hanya akan ada satu set pengaturan, kita bisa membuat helper untuk mendapatkannya dengan mudah.
     * Misalnya, method untuk mendapatkan instance singleton.
     */
    public static function getData(): self
    {
        return static::firstOrCreate([], static::getDefaultAttributes());
    }

    /**
     * Atribut default saat membuat record pertama kali.
     * Ini memastikan data awal ada.
     */
    public static function getDefaultAttributes(): array
    {
        return [
            'navbar_banner_enabled' => true,
            'navbar_banner_text' => 'Bergabung dengan channel WhatsApp untuk update layanan dan diskon terbaru: <a href="https://wa.me/6281234567890" style="color: #ec4899; text-decoration: underline; font-weight: bold;">Bergabung Sekarang</a>',
            'navbar_banner_link_url' => 'https://wa.me/6281234567890',
            'about_section_enabled' => true,
            'about_section_pretitle' => 'KOMUNITAS SATU PINTU',
            'about_section_title' => 'Bergabung di Channel WhatsApp Kami',
            'about_section_description' => 'Jadilah yang pertama tahu! Dapatkan update terbaru ekstensi Satu Pintu, fitur-fitur premium, tips keamanan online, dan promo spesial langsung dari tim kami. Komunitas aktif dengan ribuan pengguna Satu Pintu siap berbagi pengalaman.',
            'about_section_button_text' => 'Bergabung Sekarang',
            'about_section_button_url' => 'https://wa.me/6281234567890',
        ];
    }
}
