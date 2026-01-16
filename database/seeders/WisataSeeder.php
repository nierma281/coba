<?php

namespace Database\Seeders;

use App\Models\Wisata;
use Illuminate\Database\Seeder;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        $wisatas = [
            [
                'name' => 'Pantai Kuta',
                'location' => 'Bali',
                'category' => 'Pantai',
                'description' => 'Pantai terkenal di Bali dengan pasir putih dan ombak yang cocok untuk berselancar.',
                'price' => 0,
                'rating' => 4.5,
                'image_url' => 'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'opening_hours' => '06:00 - 18:00',
                'is_featured' => true
            ],
            [
                'name' => 'Candi Borobudur',
                'location' => 'Magelang, Jawa Tengah',
                'category' => 'Sejarah',
                'description' => 'Candi Buddha terbesar di dunia yang dibangun pada abad ke-9.',
                'price' => 50000,
                'rating' => 4.8,
                'image_url' => 'https://images.unsplash.com/photo-1565347876009-48b7d716b825?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'opening_hours' => '06:00 - 17:00',
                'is_featured' => true
            ],
            [
                'name' => 'Taman Mini Indonesia Indah',
                'location' => 'Jakarta',
                'category' => 'Taman',
                'description' => 'Taman rekreasi yang menampilkan budaya dari seluruh provinsi Indonesia.',
                'price' => 25000,
                'rating' => 4.3,
                'image_url' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'opening_hours' => '07:00 - 22:00',
                'is_featured' => true
            ],
            [
                'name' => 'Gunung Bromo',
                'location' => 'Probolinggo, Jawa Timur',
                'category' => 'Alam',
                'description' => 'Gunung berapi aktif dengan pemandangan sunrise yang spektakuler.',
                'price' => 35000,
                'rating' => 4.7,
                'image_url' => 'https://images.unsplash.com/photo-1621451537084-482c73073a0f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'opening_hours' => '24 jam',
                'is_featured' => true
            ],
            [
                'name' => 'Danau Toba',
                'location' => 'Sumatera Utara',
                'category' => 'Alam',
                'description' => 'Danau vulkanik terbesar di Indonesia dan terbesar di Asia Tenggara.',
                'price' => 0,
                'rating' => 4.6,
                'image_url' => 'https://images.unsplash.com/photo-1564574662336-88c9f5a6c8d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'opening_hours' => '24 jam',
                'is_featured' => false
            ],
            [
                'name' => 'Ubud',
                'location' => 'Bali',
                'category' => 'Budaya',
                'description' => 'Pusat seni dan budaya Bali dengan sawah terasering dan pura-pura kuno.',
                'price' => 0,
                'rating' => 4.4,
                'image_url' => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'opening_hours' => '24 jam',
                'is_featured' => false
            ]
        ];

        foreach ($wisatas as $wisata) {
            Wisata::create($wisata);
        }
    }
}