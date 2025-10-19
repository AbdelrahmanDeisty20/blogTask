<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
use Illuminate\Queue\SerializesModels;

class NewCommentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $comment;
    public $post;

    public function __construct($comment)
    {
        $this->comment = $comment;
        $this->post = $comment->post;
    }

    public function build()
    {
        return $this->subject('New Comment on Your Post: ' . $this->post->title)
                    ->markdown('emails.comments.new');
    }
    
}