<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public User $officer, public Collection $visitorsDueToday) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Visits & Follow-ups Due Today',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.daily-reminder',
        );
    }
}
