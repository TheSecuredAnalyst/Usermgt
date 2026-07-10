<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlySummaryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $pdfPath,
        public string $xlsxPath,
        public array $kpis,
        public string $periodLabel,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Monthly Visitation Summary — {$this->periodLabel}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.summary',
            with: ['title' => 'Monthly Summary', 'kpis' => $this->kpis, 'periodLabel' => $this->periodLabel],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromStorage($this->pdfPath)->as('monthly-summary.pdf'),
            Attachment::fromStorage($this->xlsxPath)->as('monthly-summary.xlsx'),
        ];
    }
}
