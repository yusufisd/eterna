<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::where('role', 'author')->get();
        $categories = Category::all();

        $posts = [
            ['title' => 'Laravel 12 ile Modern Web Geliştirme', 'content' => 'Laravel 12, PHP dünyasının en popüler framework\'lerinden biri olmaya devam ediyor. Bu yazıda Laravel 12\'nin yeni özelliklerini inceleyeceğiz.', 'status' => 'published'],
            ['title' => 'Vue 3 Composition API Rehberi', 'content' => 'Vue 3 ile gelen Composition API, component mantığını daha modüler hale getiriyor. Bu rehberde tüm detayları bulabilirsiniz.', 'status' => 'published'],
            ['title' => 'Tailwind CSS ile Hızlı UI Geliştirme', 'content' => 'Tailwind CSS, utility-first yaklaşımı ile hızlı ve responsive tasarımlar yapmanızı sağlıyor.', 'status' => 'published'],
            ['title' => 'RESTful API Tasarım İlkeleri', 'content' => 'İyi bir API tasarımı, projenizin başarısı için kritik öneme sahiptir. Bu yazıda RESTful API tasarım ilkelerini öğreneceksiniz.', 'status' => 'published'],
            ['title' => 'Docker ile Geliştirme Ortamı Kurulumu', 'content' => 'Docker, geliştirme ortamlarını kolayca yönetmenizi sağlar. Bu rehberde Docker kurulumu ve kullanımını göreceğiz.', 'status' => 'published'],
            ['title' => 'MySQL Performans Optimizasyonu', 'content' => 'Veritabanı performansı, uygulama hızı için en önemli faktörlerden biridir. MySQL optimizasyon teknikleri bu yazıda.', 'status' => 'published'],
            ['title' => 'JWT ile API Authentication', 'content' => 'JSON Web Token (JWT), API güvenliği için yaygın kullanılan bir yöntemdir. Nasıl çalıştığını öğrenin.', 'status' => 'published'],
            ['title' => 'WebSocket ile Real-time Uygulamalar', 'content' => 'Real-time özellikler modern uygulamaların olmazsa olmazı. WebSocket teknolojisini keşfedin.', 'status' => 'published'],
            ['title' => 'Git Workflow Best Practices', 'content' => 'Takım çalışmasında Git kullanımı için en iyi pratikler ve stratejiler.', 'status' => 'draft'],
            ['title' => 'CI/CD Pipeline Oluşturma', 'content' => 'Continuous Integration ve Continuous Deployment süreçlerini otomatikleştirin.', 'status' => 'draft'],
        ];

        foreach ($posts as $postData) {
            $author = $authors->random();
            
            $post = Post::create([
                'user_id' => $author->id,
                'title' => $postData['title'],
                'content' => $postData['content'],
                'excerpt' => Str::limit($postData['content'], 100),
                'status' => $postData['status'],
                'published_at' => $postData['status'] === 'published' ? now()->subDays(rand(1, 30)) : null,
            ]);

            $post->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')->toArray()
            );
        }
    }
}
