<?php

namespace App\Mail;

use App\Models\NewsletterCampaign;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterCampaignMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public NewsletterCampaign $campaign,
        public string $unsubscribeUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->campaign->subject
        );
    }

    public function build(): static
    {
        $textBody = $this->campaign->text_body;

        if (! $textBody) {
            $textBody = trim(
                preg_replace(
                    '/\s+/',
                    ' ',
                    strip_tags($this->campaign->html_body)
                )
            );
        }

        return $this
            ->view('emails.newsletter-campaign')
            ->text('emails.newsletter-campaign-text')
            ->with([
                'campaign' => $this->campaign,
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'textBody' => $textBody,
            ]);
    }
}
