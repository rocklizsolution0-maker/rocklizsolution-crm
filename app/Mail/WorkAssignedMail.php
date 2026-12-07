<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WorkAssignedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $recipientName;
    public string $heading;
    public string $badgeText;
    public string $itemTitle;
    public array $details;
    public string $actionUrl;
    public string $actionLabel;

    public function __construct(
        string $recipientName,
        string $heading,
        string $badgeText,
        string $itemTitle,
        array $details,
        string $actionUrl,
        string $actionLabel = 'Open Full Details in CRM'
    ) {
        $this->recipientName = $recipientName;
        $this->heading = $heading;
        $this->badgeText = $badgeText;
        $this->itemTitle = $itemTitle;
        $this->details = $details;
        $this->actionUrl = $actionUrl;
        $this->actionLabel = $actionLabel;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Rockliz CRM] {$this->heading}: {$this->itemTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.work_assigned',
        );
    }
}