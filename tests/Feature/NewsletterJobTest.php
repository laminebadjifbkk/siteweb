<?php

namespace Tests\Feature;

use App\Jobs\SendNewsletterRecipientJob;
use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class NewsletterJobTest extends TestCase
{
    use RefreshDatabase;

    private function createCampaignWithRecipient(
        string $subscriberStatus = 'confirmed'
    ): array {
        $user = User::factory()->create();

        $campaign = NewsletterCampaign::create([
            'subject' => 'Actualités ONFP',
            'preheader' => 'Les informations de l’ONFP',
            'html_body' => '<h1>Actualités ONFP</h1>',
            'text_body' => 'Actualités ONFP',
            'status' => 'queued',
            'created_by' => $user->id,
        ]);

        $subscriber = NewsletterSubscriber::create([
            'email' => 'danilobadji@gmail.com',
            'status' => $subscriberStatus,
            'consent_at' => now(),
            'confirmed_at' => $subscriberStatus === 'confirmed' ? now() : null,
            'unsubscribed_at' => $subscriberStatus === 'unsubscribed' ? now() : null,
            'unsubscribe_token_hash' => $subscriberStatus === 'confirmed'
                ? hash('sha256', hash_hmac(
                    'sha256',
                    'newsletter-unsubscribe:' . 1,
                    (string) config('app.key')
                ))
                : null,
            'source' => 'site_web',
        ]);

        $recipient = NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber->id,
            'email' => $subscriber->email,
            'status' => 'pending',
            'attempts' => 0,
        ]);

        return [$campaign, $subscriber, $recipient];
    }

    public function test_job_sends_email_and_completes_campaign(): void
    {
        Mail::fake();

        [$campaign, $subscriber, $recipient] =
            $this->createCampaignWithRecipient();

        $job = new SendNewsletterRecipientJob($recipient->id);

        $job->handle();

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame('sent', $recipient->status);
        $this->assertSame(1, $recipient->attempts);
        $this->assertNotNull($recipient->sent_at);
        $this->assertNull($recipient->error);

        $this->assertSame('sent', $campaign->status);
        $this->assertNotNull($campaign->started_at);
        $this->assertNotNull($campaign->completed_at);

        Mail::assertSent(
            NewsletterCampaignMail::class,
            function (NewsletterCampaignMail $mail) use ($campaign) {
                return $mail->campaign->id === $campaign->id
                    && str_contains(
                        $mail->unsubscribeUrl,
                        '/newsletter/desinscription/'
                    );
            }
        );
    }

    public function test_job_skips_subscriber_unsubscribed_before_sending(): void
    {
        Mail::fake();

        [$campaign, $subscriber, $recipient] =
            $this->createCampaignWithRecipient('unsubscribed');

        $job = new SendNewsletterRecipientJob($recipient->id);

        $job->handle();

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame('skipped', $recipient->status);
        $this->assertSame(0, $recipient->attempts);
        $this->assertNotNull($recipient->error);

        $this->assertSame('sent', $campaign->status);
        $this->assertNotNull($campaign->completed_at);

        Mail::assertNothingSent();
    }

    public function test_job_marks_recipient_and_campaign_failed_when_smtp_fails(): void
    {
        [$campaign, $subscriber, $recipient] =
            $this->createCampaignWithRecipient();

        Mail::shouldReceive('to')
            ->once()
            ->with($recipient->email)
            ->andReturn(new class {
                public function send($mail): void
                {
                    throw new RuntimeException('SMTP indisponible pour le test.');
                }
            });

        $job = new SendNewsletterRecipientJob($recipient->id);

        $job->handle();

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame('failed', $recipient->status);
        $this->assertSame(1, $recipient->attempts);
        $this->assertNull($recipient->sent_at);
        $this->assertStringContainsString(
            'SMTP indisponible',
            $recipient->error
        );

        $this->assertSame('failed', $campaign->status);
        $this->assertNotNull($campaign->completed_at);
        $this->assertStringContainsString(
            '1 échec(s) confirmé(s)',
            $campaign->last_error
        );
    }

    public function test_job_ignores_recipient_already_processed(): void
    {
        Mail::fake();

        [$campaign, $subscriber, $recipient] =
            $this->createCampaignWithRecipient();

        $recipient->update([
            'status' => 'sent',
            'attempts' => 1,
            'sent_at' => now(),
        ]);

        $job = new SendNewsletterRecipientJob($recipient->id);

        $job->handle();

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame('sent', $recipient->status);
        $this->assertSame(1, $recipient->attempts);

        // Le Job ne doit pas modifier la campagne déjà terminée.
        $this->assertSame('queued', $campaign->status);

        Mail::assertNothingSent();
    }
}
