<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Comment $comment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Yazınıza Yeni Yorum Yapıldı')
            ->greeting('Merhaba ' . $notifiable->first_name . '!')
            ->line($this->comment->user->first_name . ' ' . $this->comment->user->last_name . ' yazınıza yorum yaptı.')
            ->line('Yorum: ' . $this->comment->content)
            ->action('Yorumu Görüntüle', url('/posts/' . $this->comment->post->slug))
            ->line('Eterna Blog');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
            'post_title' => $this->comment->post->title,
            'post_slug' => $this->comment->post->slug,
            'commenter_name' => $this->comment->user->first_name . ' ' . $this->comment->user->last_name,
            'comment_content' => $this->comment->content,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
            'post_title' => $this->comment->post->title,
            'commenter_name' => $this->comment->user->first_name . ' ' . $this->comment->user->last_name,
            'comment_content' => $this->comment->content,
        ]);
    }
}
