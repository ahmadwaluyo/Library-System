<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Services\MailerSendService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationCreated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $reservation;

    /**
     * Create a new message instance.
     */
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Book Reservation Confirmed - ' . $this->reservation->book->title)
                    ->view('emails.reservations.created')
                    ->with(['reservation' => $this->reservation]);
    }
}
