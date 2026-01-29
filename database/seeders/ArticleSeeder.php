<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Tips Sukses Bekerja di Jepang: Persiapan Matang adalah Kunci',
                'slug' => Str::slug('Tips Sukses Bekerja di Jepang Persiapan Matang adalah Kunci'),
                'excerpt' => 'Bekerja di Jepang menawarkan pengalaman budaya yang kaya dan peluang karir menarik. Namun, kesuksesan Anda bergantung pada persiapan yang baik.',
                'content' => 'Konten lengkap tentang tips bekerja di Jepang...',
                'category' => 'Tips Karir',
                'published_at' => now(),
            ],
            [
                'title' => 'Panduan Lengkap Visa Kerja ke Taiwan: Proses dan Persyaratan',
                'slug' => Str::slug('Panduan Lengkap Visa Kerja ke Taiwan Proses dan Persyaratan'),
                'excerpt' => 'Taiwan menjadi salah satu tujuan favorit tenaga kerja Indonesia. Artikel ini mengupas tuntas proses pengajuan visa kerja ke Taiwan.',
                'content' => 'Konten lengkap panduan visa Taiwan...',
                'category' => 'Informasi',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Mengenal Budaya Kerja di Korea Selatan untuk Pemula',
                'slug' => Str::slug('Mengenal Budaya Kerja di Korea Selatan untuk Pemula'),
                'excerpt' => 'Budaya kerja di Korea Selatan sangat unik dan memiliki etika yang ketat. Memahaminya adalah langkah pertama untuk beradaptasi.',
                'content' => 'Konten lengkap budaya kerja Korea Selatan...',
                'category' => 'Budaya',
                'published_at' => now()->subDays(5),
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}