<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserApplyInvatationStateNotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $full_name;
    public $state_comment_deadline;
    public $link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($full_name, $state_comment_deadline, $link)
    {
        $this->full_name = $full_name;
        $this->state_comment_deadline = $state_comment_deadline;
        $this->link = $link;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from:    new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: __("یادآوری ددلاین کامنت ایالت"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invitation_state_comment_deadline_date',
            with: [
                      'full_name' => $this->full_name,
                      'state_comment_deadline' => $this->state_comment_deadline,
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
