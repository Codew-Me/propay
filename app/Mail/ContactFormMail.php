<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $message;

    /**
     * Create a new message instance.
     */
    public function __construct(ContactMessage $message)
    {
        $this->message = $message;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Contact Form Submission - ProPay')
                    ->view('emails.contact-form')
                    ->with([
                        'name' => $this->message->name,
                        'email' => $this->message->email,
                        'company' => $this->message->company,
                        'message' => $this->message->message,
                    ]);
    }
}

