<?php

namespace App\Mail;

use App\Models\ContactLead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewContactLead extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    /** @var array<int, int> seconds between retries */
    public array $backoff = [60, 300, 900];

    public function __construct(public ContactLead $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New enquiry: '.$this->lead->full_name.($this->lead->company ? ' ('.$this->lead->company.')' : ''),
            replyTo: [new Address($this->lead->email, $this->lead->full_name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.new-contact-lead', with: [
            'url' => url('/admin/contact-leads/'.$this->lead->getKey().'/edit'),
        ]);
    }
}
