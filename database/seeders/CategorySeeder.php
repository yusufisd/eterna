<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Teknoloji', 'description' => 'Teknoloji ile ilgili yazılar'],
            ['name' => 'Yazılım', 'description' => 'Yazılım geliştirme ve programlama'],
            ['name' => 'Web Tasarım', 'description' => 'Web tasarım ve UI/UX'],
            ['name' => 'Mobil', 'description' => 'Mobil uygulama geliştirme'],
            ['name' => 'Veritabanı', 'description' => 'Veritabanı yönetimi ve SQL'],
            ['name' => 'DevOps', 'description' => 'DevOps ve sistem yönetimi'],
            ['name' => 'Güvenlik', 'description' => 'Siber güvenlik ve etik hacking'],
            ['name' => 'Yapay Zeka', 'description' => 'AI ve makine öğrenmesi'],
            ['name' => 'Blockchain', 'description' => 'Blockchain ve kripto teknolojileri'],
            ['name' => 'IoT', 'description' => 'Internet of Things ve akıllı cihazlar'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
