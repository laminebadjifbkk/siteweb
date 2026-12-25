<?php

namespace Tests\Feature;

use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NewsletterRecoveryTest extends TestCase
{
    use RefreshDatabase;

    private function createCampaign(string $status = 'sending'): NewsletterCampaign
    {
        return NewsletterCampaign::create([
            'subject' => 'Actualités ONFP',
            'preheader' => 'Informations institutionnelles',
            'html_body' => '<h1>Actualités ONFP</h1>',
            'text_body' => 'Actualités ONFP',
            'status' => $status,
            'created_by' => User::factory()->create()->id,
            'started_at' => now(),
        ]);
    }

    private function createRecipient(
        NewsletterCampaign $campaign,
        string $email,
        string $status = 'sending'
    ): NewsletterRecipient {
        $subscriber = NewsletterSubscriber::create([
            'email' => $email,
            'status' => 'confirmed',
            'consent_at' => now(),
            'confirmed_at' => now(),
            'source' => 'site_web',
        ]);

        return NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber->id,
            'email' => $email,
            'status' => $status,
            'attempts' => 1,
        ]);
    }

    private function setUpdatedAt(
        NewsletterRecipient $recipient,
        int $minutes
    ): void {
        DB::table('newsletter_recipients')
            ->where('id', $recipient->id)
            ->update([
                'updated_at' => now()->subMinutes($minutes),
            ]);
    }

    public function test_stale_recipient_is_marked_as_uncertain(): void
    {
        $campaign = $this->createCampaign('draft');

        $recipient = $this->createRecipient(
            $campaign,
            'stale@example.com'
        );

        $this->setUpdatedAt($recipient, 15);

        $exitCode = Artisan::call('newsletter:recover-stale', [
            '--minutes' => 10,
        ]);

        $recipient->refresh();

        $this->assertSame(0, $exitCode);
        $this->assertSame('uncertain', $recipient->status);
        $this->assertStringContainsString(
            'résultat SMTP incertain',
            $recipient->error
        );
    }

    public function test_recent_sending_recipient_is_not_modified(): void
    {
        $campaign = $this->createCampaign();

        $recipient = $this->createRecipient(
            $campaign,
            'recent@example.com'
        );

        $this->setUpdatedAt($recipient, 2);

        Artisan::call('newsletter:recover-stale', [
            '--minutes' => 10,
        ]);

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame('sending', $recipient->status);
        $this->assertNull($recipient->error);
        $this->assertSame('sending', $campaign->status);
        $this->assertNull($campaign->completed_at);
    }

    public function test_campaign_is_failed_when_no_active_recipient_remains(): void
    {
        $campaign = $this->createCampaign();

        $recipient = $this->createRecipient(
            $campaign,
            'final@example.com'
        );

        $this->setUpdatedAt($recipient, 15);

        Artisan::call('newsletter:recover-stale', [
            '--minutes' => 10,
        ]);

        $recipient->refresh();
        $campaign->refresh();

        $this->assertSame('uncertain', $recipient->status);
        $this->assertNotNull($campaign->completed_at);

        $this->assertStringContainsString(
            'SMTP incertain',
            $campaign->last_error
        );
    }

    public function test_campaign_remains_sending_if_other_recipients_are_active(): void
    {
        $campaign = $this->createCampaign();

        $staleRecipient = $this->createRecipient(
            $campaign,
            'stale-active@example.com'
        );

        $pendingRecipient = $this->createRecipient(
            $campaign,
            'pending-active@example.com',
            'pending'
        );

        $this->setUpdatedAt($staleRecipient, 15);

        Artisan::call('newsletter:recover-stale', [
            '--minutes' => 10,
        ]);

        $staleRecipient->refresh();
        $pendingRecipient->refresh();
        $campaign->refresh();

        $this->assertSame('uncertain', $staleRecipient->status);
        $this->assertSame('pending', $pendingRecipient->status);

        $this->assertSame('sending', $campaign->status);
        $this->assertNull($campaign->completed_at);
    }
}
