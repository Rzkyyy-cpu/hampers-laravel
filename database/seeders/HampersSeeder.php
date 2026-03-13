<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HampersSeeder extends Seeder
{
    public function run(): void
    {
        $hampers = [
            [
                'name'        => 'Hampers Berkah Premium',
                'description' => 'Paket hampers mewah berisi kurma Medjool, cokelat premium, kue kering pilihan, dan minyak zaitun.',
                'price'       => 350000,
                'stock'       => 50,
                'category'    => 'Premium',
                'is_featured' => true,
                'image_url'   => 'https://images.unsplash.com/photo-1607344645866-009c320c5ab8?w=400',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Hampers Keluarga Bahagia',
                'description' => 'Paket lengkap untuk seluruh keluarga, berisi aneka kue kering, sirup, dan perlengkapan lebaran.',
                'price'       => 275000,
                'stock'       => 35,
                'category'    => 'Keluarga',
                'is_featured' => true,
                'image_url'   => 'https://images.unsplash.com/photo-1513885535751-8b9238bd345a?w=400',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Hampers Mini Spesial',
                'description' => 'Paket mini yang cocok untuk teman atau rekan kerja. Berisi kurma, cokelat, dan kartu ucapan.',
                'price'       => 95000,
                'stock'       => 100,
                'category'    => 'Mini',
                'is_featured' => false,
                'image_url'   => 'https://images.unsplash.com/photo-1549465220-1a8b9238bd345?w=400',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Hampers Korporat Eksklusif',
                'description' => 'Paket hampers untuk kebutuhan perusahaan dengan branding custom dan kemasan premium.',
                'price'       => 500000,
                'stock'       => 20,
                'category'    => 'Korporat',
                'is_featured' => true,
                'image_url'   => 'https://images.unsplash.com/photo-1607344645866-009c320c5ab8?w=400',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Hampers Anak Ceria',
                'description' => 'Paket hampers khusus anak-anak berisi permen, cokelat, mainan kecil, dan biskuit.',
                'price'       => 120000,
                'stock'       => 60,
                'category'    => 'Anak',
                'is_featured' => false,
                'image_url'   => 'https://images.unsplash.com/photo-1513885535751-8b9238bd345a?w=400',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        DB::table('hampers')->insert($hampers);
    }
}