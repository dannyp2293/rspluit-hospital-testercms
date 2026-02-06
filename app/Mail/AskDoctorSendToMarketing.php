<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AskDoctorSendToMarketing extends Mailable
{
    use Queueable, SerializesModels;

    public $patientQuestion;

    /**
     * Create a new message instance.
     */
    public function __construct($patientQuestion)
    {
        $this->patientQuestion = $patientQuestion;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pertanyaan Baru - ASK DOCTOR - '.ucfirst($this->patientQuestion->patient_name),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.ask-doctor.send-to-marketing',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
