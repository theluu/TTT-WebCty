<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The CV is deliberately not attached: HR downloads it from the admin, where access is authorized and logged. */
class NewJobApplication extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    /** @var array<int, int> */
    public array $backoff = [60, 300, 900];

    public function __construct(public JobApplication $application) {}

    public function envelope(): Envelope
    {
        $role = $this->application->job?->getTranslation('title', 'en') ?? 'General application';

        return new Envelope(subject: 'New application: '.$this->application->full_name.' — '.$role);
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.new-job-application', with: [
            'role' => $this->application->job?->getTranslation('title', 'en') ?? 'General application',
            'url' => url('/admin/job-applications/'.$this->application->getKey().'/edit'),
        ]);
    }
}
