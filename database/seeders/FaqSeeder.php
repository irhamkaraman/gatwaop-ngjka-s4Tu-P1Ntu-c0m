<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Apa itu Satu Pintu dan bagaimana cara kerjanya?',
                'answer' => 'Satu Pintu adalah ekstensi browser revolusioner yang memungkinkan Anda mengakses puluhan aplikasi premium seperti ChatGPT Pro, Netflix Premium, Spotify Premium, dan Adobe Creative Suite tanpa perlu login atau membeli akun terpisah. Cukup install ekstensi dan berlangganan paket yang sesuai.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah aman menggunakan ekstensi Satu Pintu?',
                'answer' => 'Ya, sangat aman. Ekstensi Satu Pintu menggunakan teknologi enkripsi tingkat enterprise dan tidak menyimpan data pribadi Anda. Semua akses ke aplikasi premium dilakukan melalui server kami yang telah tersertifikasi keamanannya. Kami juga mematuhi standar keamanan internasional.',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Berapa banyak aplikasi yang bisa diakses dengan Satu Pintu?',
                'answer' => 'Paket Elite memberikan akses ke 50+ aplikasi premium, sedangkan Paket Premium memberikan akses ke 100+ aplikasi premium. Kami terus menambahkan aplikasi baru setiap bulannya berdasarkan permintaan pengguna. Daftar lengkap aplikasi dapat dilihat di halaman fitur kami.',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana cara menginstall dan menggunakan ekstensi?',
                'answer' => 'Sangat mudah! Setelah berlangganan, Anda akan menerima link download ekstensi dan panduan instalasi lengkap. Cukup install ekstensi di browser Chrome/Edge, login dengan akun Satu Pintu Anda, dan semua aplikasi premium akan langsung dapat diakses tanpa perlu login tambahan.',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah bisa digunakan di semua browser dan perangkat?',
                'answer' => 'Saat ini ekstensi Satu Pintu mendukung browser Chrome dan Microsoft Edge di Windows, Mac, dan Linux. Kami sedang mengembangkan dukungan untuk Firefox dan Safari. Untuk perangkat mobile, Anda dapat menggunakan browser Chrome mobile dengan ekstensi yang sama.',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana jika saya tidak puas dengan layanan?',
                'answer' => 'Kami menawarkan garansi uang kembali 100% dalam 7 hari pertama jika Anda tidak puas dengan layanan kami. Tim customer service kami juga siap membantu 24/7 melalui WhatsApp untuk menyelesaikan masalah teknis atau pertanyaan lainnya.',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}
