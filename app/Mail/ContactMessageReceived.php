<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public ContactMessage $contactMessage;

    public function __construct(ContactMessage $contactMessage)
    {
        $this->contactMessage = $contactMessage;
    }

    public function build(): self
    {
        $subject = 'Pesan Kontak Baru';

        if (filled($this->contactMessage->subject)) {
            $subject .= ': ' . $this->contactMessage->subject;
        }

        return $this
            ->subject($subject)
            ->view('emails.contact-message-received');
    }
}
