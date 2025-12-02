<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $posts = Post::where('status', 'published')->get();
        $users = User::all();
        $admin = User::where('role', 'admin')->first();

        $comments = [
            'Harika bir yazı olmuş, teşekkürler!',
            'Bu konuyu daha detaylı anlatabilir misiniz?',
            'Çok faydalı bilgiler, emeğinize sağlık.',
            'Başka kaynak öneriniz var mı?',
            'Bu konu hakkında daha fazla yazı bekliyoruz.',
            'Örnekler çok açıklayıcı olmuş.',
            'Pratik yaparken sorun yaşadım, yardımcı olur musunuz?',
            'Bu bilgileri nereden öğrenebilirim?',
            'Gerçekten işime yaradı, sağ olun!',
            'Video anlatımı da olsa süper olurdu.',
        ];

        foreach ($posts as $post) {
            $commentCount = rand(3, 8);
            
            for ($i = 0; $i < $commentCount; $i++) {
                $user = $users->random();
                $status = $user->role === 'admin' ? 'approved' : (rand(1, 10) > 3 ? 'approved' : 'pending');
                
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'content' => $comments[array_rand($comments)],
                    'status' => $status,
                    'approved_at' => $status === 'approved' ? now() : null,
                    'approved_by' => $status === 'approved' ? $admin->id : null,
                ]);
            }
        }
    }
}
