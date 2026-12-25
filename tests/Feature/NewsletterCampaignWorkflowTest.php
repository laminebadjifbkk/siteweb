<?php

namespace Tests\Feature;

use App\Jobs\SendNewsletterRecipientJob;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Queue;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class NewsletterCampaignWorkflowTest extends TestCase
{
    use DatabaseMigrations;

    private function createAuthorizedUser(): User
    {
        $user = User::factory()->create();

        $permission = Permission::findOrCreate(
            'newsletter.manage',
            'web'
        );

        $user->givePermissionTo($permission);

        return $user;
    }

    private function createSubscriber(string $email): NewsletterSubscriber
    {
        return NewsletterSubscriber::create([
            'email' => $email,
            'status' => 'confirmed',
            'consent_at' => now(),
            'confirmed_at' => now(),
            'source' => 'site_web',
        ]);
    }

    private function createCampaign(
        User $user,
        string $status
    ): NewsletterCampaign {
        return NewsletterCampaign::create([
            'subject' => 'Actualités ONFP',
            'preheader' => 'Informations institutionnelles',
            'html_body' => '<h1>Actualités ONFP</h1>',
            'text_body' => 'Actualités ONFP',
            'status' => $status,
            'created_by' => $user->id,
        ]);
    }

    public function test_launch_queues_all_pending_recipients(): void
    {
        Queue::fake();

        $user = $this->createAuthorizedUser();
        $campaign = $this->createCampaign($user, 'prepared');

        $subscriber1 = $this->createSubscriber('premier@example.com');
        $subscriber2 = $this->createSubscriber('deuxieme@example.com');

        $recipient1 = NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber1->id,
            'email' => $subscriber1->email,
            'status' => 'pending',
            'attempts' => 0,
        ]);

        $recipient2 = NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber2->id,
            'email' => $subscriber2->email,
            'status' => 'pending',
            'attempts' => 0,
        ]);

        $response = $this->actingAs($user)->post(
            route('admin.newsletter.launch', $campaign)
        );

        $response->assertRedirect(
            route('admin.newsletter.show', $campaign)
        );

        $campaign->refresh();

        $this->assertSame('queued', $campaign->status);

        $this->assertDatabaseHas('newsletter_recipients', [
            'id' => $recipient1->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('newsletter_recipients', [
            'id' => $recipient2->id,
            'status' => 'pending',
        ]);

        Queue::assertPushed(
            SendNewsletterRecipientJob::class,
            2
        );

        Queue::assertPushed(
            SendNewsletterRecipientJob::class,
            fn (SendNewsletterRecipientJob $job) =>
                in_array($job->recipientId, [
                    $recipient1->id,
                    $recipient2->id,
                ], true)
        );
    }

    public function test_retry_queues_only_failed_recipients(): void
    {
        Queue::fake();

        $user = $this->createAuthorizedUser();
        $campaign = $this->createCampaign($user, 'failed');

        $subscriberFailed = $this->createSubscriber('echec@example.com');
        $subscriberSent = $this->createSubscriber('envoye@example.com');
        $subscriberUncertain = $this->createSubscriber('incertain@example.com');

        $failedRecipient = NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriberFailed->id,
            'email' => $subscriberFailed->email,
            'status' => 'failed',
            'attempts' => 1,
            'error' => 'Erreur SMTP précédente.',
        ]);

        $sentRecipient = NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriberSent->id,
            'email' => $subscriberSent->email,
            'status' => 'sent',
            'attempts' => 1,
            'sent_at' => now(),
        ]);

        $uncertainRecipient = NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriberUncertain->id,
            'email' => $subscriberUncertain->email,
            'status' => 'uncertain',
            'attempts' => 1,
            'error' => 'Résultat SMTP incertain.',
        ]);

        $response = $this->actingAs($user)->post(
            route('admin.newsletter.retry', $campaign)
        );

        $response->assertRedirect(
            route('admin.newsletter.show', $campaign)
        );

        $campaign->refresh();
        $failedRecipient->refresh();
        $sentRecipient->refresh();
        $uncertainRecipient->refresh();

        $this->assertSame('queued', $campaign->status);
        $this->assertNull($campaign->completed_at);
        $this->assertNull($campaign->last_error);

        // Seuls les échecs confirmés sont relancés.
        $this->assertSame('queued', $failedRecipient->status);
        $this->assertNull($failedRecipient->error);
        $this->assertSame(1, $failedRecipient->attempts);

        // Les messages déjà envoyés restent inchangés.
        $this->assertSame('sent', $sentRecipient->status);
        $this->assertNotNull($sentRecipient->sent_at);

        // Les résultats SMTP incertains ne sont jamais relancés.
        $this->assertSame('uncertain', $uncertainRecipient->status);
        $this->assertSame(
            'Résultat SMTP incertain.',
            $uncertainRecipient->error
        );

        Queue::assertPushed(
            SendNewsletterRecipientJob::class,
            1
        );

        Queue::assertPushed(
            SendNewsletterRecipientJob::class,
            fn (SendNewsletterRecipientJob $job) =>
                $job->recipientId === $failedRecipient->id
        );

        Queue::assertNotPushed(
            SendNewsletterRecipientJob::class,
            fn (SendNewsletterRecipientJob $job) =>
                in_array($job->recipientId, [
                    $sentRecipient->id,
                    $uncertainRecipient->id,
                ], true)
        );
    }

    public function test_campaign_cannot_be_launched_twice(): void
    {
        Queue::fake();

        $user = $this->createAuthorizedUser();
        $campaign = $this->createCampaign($user, 'queued');

        $subscriber = $this->createSubscriber('abonne@example.com');

        NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber->id,
            'email' => $subscriber->email,
            'status' => 'pending',
            'attempts' => 0,
        ]);

        $response = $this->actingAs($user)->post(
            route('admin.newsletter.launch', $campaign)
        );

        $response->assertSessionHasErrors('campaign');

        $campaign->refresh();

        $this->assertSame('queued', $campaign->status);

        Queue::assertNothingPushed();
    }

    public function test_campaign_without_failures_cannot_be_retried(): void
    {
        Queue::fake();

        $user = $this->createAuthorizedUser();
        $campaign = $this->createCampaign($user, 'sent');

        $subscriber = $this->createSubscriber('abonne@example.com');

        NewsletterRecipient::create([
            'campaign_id' => $campaign->id,
            'subscriber_id' => $subscriber->id,
            'email' => $subscriber->email,
            'status' => 'sent',
            'attempts' => 1,
            'sent_at' => now(),
        ]);

        $response = $this->actingAs($user)->post(
            route('admin.newsletter.retry', $campaign)
        );

        $response->assertSessionHasErrors('campaign');

        $campaign->refresh();

        $this->assertSame('sent', $campaign->status);

        Queue::assertNothingPushed();
    }
}
