<?php

namespace Database\Seeders;

use App\Models\SubscriptionBenefit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionBenefitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $benefits = [
            [
                'title' => 'Akses Instan ke Ribuan Akun',
                'description' => 'Dapatkan akses cepat ke berbagai platform premium tanpa perlu mengingat password.',
                'icon_class' => 'heroicon-o-key',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Keamanan Data Terjamin',
                'description' => 'Teknologi enkripsi mutakhir melindungi semua informasi dan kredensial Anda.',
                'icon_class' => 'heroicon-o-shield-check',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Login Otomatis Tanpa Repot',
                'description' => 'Tingkatkan produktivitas dengan fitur login satu klik ke semua aplikasi.',
                'icon_class' => 'heroicon-o-arrow-path',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Sinkronisasi Multi-Device',
                'description' => 'Gunakan akun premium Anda di berbagai perangkat dengan sinkronisasi real-time.',
                'icon_class' => 'heroicon-o-device-phone-mobile',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Dukungan Prioritas 24/7',
                'description' => 'Tim support kami siap membantu Anda kapan saja, di mana saja.',
                'icon_class' => 'heroicon-o-lifebuoy',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Gratis Update & Fitur Baru',
                'description' => 'Nikmati semua pembaruan dan fitur terbaru tanpa biaya tambahan.',
                'icon_class' => 'heroicon-o-sparkles',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($benefits as $benefitData) {
            SubscriptionBenefit::updateOrCreate(
                // Kriteria unik untuk mencegah duplikasi
                // Misalnya, kombinasi judul dan deskripsi
                ['title' => $benefitData['title']],
                $benefitData
            );
        }
    }
}
