<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class DeleteUncommentedPosts extends Command
{
    protected $signature = 'posts:delete-uncommented';

    protected $description = 'Bir hafta boyunca yorum almayan yayınlanmış yazıları siler';

    public function handle()
    {
        $oneWeekAgo = now()->subWeek();

        $posts = Post::published()
            ->where('published_at', '<', $oneWeekAgo)
            ->whereDoesntHave('comments', function ($query) use ($oneWeekAgo) {
                $query->where('created_at', '>=', $oneWeekAgo);
            })
            ->get();

        $count = $posts->count();

        foreach ($posts as $post) {
            $post->delete();
        }

        $this->info("$count adet yorum almayan yazı silindi.");

        return Command::SUCCESS;
    }
}
