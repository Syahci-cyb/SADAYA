<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Comment $comment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $post = $this->comment->post;

        return (new MailMessage)
            ->subject('Komentar Baru di Berita: ' . $post->title)
            ->greeting('Halo Admin MPS Indonesia,')
            ->line($this->comment->user->name . ' menambahkan komentar pada berita "' . $post->title . '".')
            ->line('" ' . $this->comment->body . ' "')
            ->action('Lihat Berita', route('frontend.posts.show', $post->slug))
            ->line('Terima kasih telah memoderasi konten MPS Indonesia.');
    }
}