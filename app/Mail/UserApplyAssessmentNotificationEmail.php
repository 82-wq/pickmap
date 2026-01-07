<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserApplyAssessmentNotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $full_name;
    public $assessment_deadline;
    public $link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($full_name, $assessment_deadline, $link)
    {
        $this->full_name = $full_name;
        $this->assessment_deadline = $assessment_deadline;
        $this->link = $link;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from:    new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: __("یادآوری ددلاین کامنت"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.apply_assessment_deadline',
            with: [
                      'full_name' => $this->full_name,
                      'assessment_deadline' => $this->assessment_deadline,
                      'link' => $this->link
                  ]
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
