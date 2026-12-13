<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('New Contact Form Submission')
                    ->html('
                        <h3>New Contact Form Submission</h3>
                        <p><strong>Name:</strong> ' . htmlspecialchars($this->data['name'] ?? '') . '</p>
                        <p><strong>Email:</strong> ' . htmlspecialchars($this->data['email'] ?? '') . '</p>
                        <p><strong>Phone:</strong> ' . htmlspecialchars($this->data['phone'] ?? '') . '</p>
                        <p><strong>Subject:</strong> ' . htmlspecialchars($this->data['subject'] ?? '') . '</p>
                        <p><strong>Message:</strong><br>' . nl2br(htmlspecialchars($this->data['message'] ?? '')) . '</p>
                    ');
    }
}
