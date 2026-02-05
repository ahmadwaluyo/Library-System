<?php

namespace App\Mail;

use App\Models\Book;
use App\Models\User;
use App\Services\MailerSendService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookAvailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $book;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct(Book $book, User $user)
    {
        $this->book = $book;
        $this->user = $user;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Book Now Available - ' . $this->book->title)
                    ->view('emails.books.available')
                    ->with([
                        'book' => $this->book,
                        'user' => $this->user
                    ]);
    }
}
