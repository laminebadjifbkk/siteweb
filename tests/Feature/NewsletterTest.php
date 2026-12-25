<?php

namespace Tests\Feature;

use App\Mail\NewsletterConfirmationMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Une inscription nécessite un consentement explicite.
     */
    public function test_subscription_requires_consent(): void
    {
        Mail::fake();

        $response = $this->post(route('newsletter.subscribe'), [
            'email' => 'abonne@example.com',
        ]);

        $response->assertSessionHasErrors('consent');

        $this->assertDatabaseCount('newsletter_subscribers', 0);

        Mail::assertNothingSent();
    }

    /**
     * Une inscription valide crée un abonné en attente
     * et envoie un e-mail de confirmation.
     */
    public function test_subscription_creates_pending_subscriber_and_sends_confirmation(): void
    {
        Mail::fake();

        $response = $this->post(route('newsletter.subscribe'), [
            'email' => 'Abonne@Example.com',
            'consent' => '1',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'abonne@example.com',
            'status' => 'pending',
            'source' => 'site_web',
        ]);

        $subscriber = NewsletterSubscriber::where(
            'email',
            'abonne@example.com'
        )->firstOrFail();

        $this->assertNotNull($subscriber->consent_at);
        $this->assertNull($subscriber->confirmed_at);
        $this->assertNotNull($subscriber->confirmation_token_hash);

        Mail::assertSent(
            NewsletterConfirmationMail::class,
            function (NewsletterConfirmationMail $mail) {
                return str_contains(
                    $mail->confirmationUrl,
                    '/newsletter/confirmer/'
                );
            }
        );
    }

    /**
     * L'ouverture du lien GET ne confirme pas automatiquement
     * l'inscription.
     */
    public function test_confirmation_get_does_not_confirm_subscription(): void
    {
        $token = str()->random(64);

        $subscriber = NewsletterSubscriber::create([
            'email' => 'abonne@example.com',
            'status' => 'pending',
            'consent_at' => now(),
            'confirmation_token_hash' => hash('sha256', $token),
            'source' => 'site_web',
        ]);

        $url = URL::temporarySignedRoute(
            'newsletter.confirm',
            now()->addHours(24),
            ['token' => $token]
        );

        $response = $this->get($url);

        $response->assertOk();

        $response->assertViewHas('confirmationRequired', true);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'id' => $subscriber->id,
            'status' => 'pending',
            'confirmed_at' => null,
        ]);
    }

    /**
     * Le POST signé confirme effectivement l'inscription.
     */
    public function test_confirmation_post_confirms_subscription(): void
    {
        $token = str()->random(64);

        $subscriber = NewsletterSubscriber::create([
            'email' => 'abonne@example.com',
            'status' => 'pending',
            'consent_at' => now(),
            'confirmation_token_hash' => hash('sha256', $token),
            'source' => 'site_web',
        ]);

        $url = URL::temporarySignedRoute(
            'newsletter.confirm',
            now()->addHours(24),
            ['token' => $token]
        );

        $response = $this->post($url);

        $response->assertOk();

        $response->assertViewHas('success', true);

        $subscriber->refresh();

        $this->assertTrue($subscriber->isConfirmed());
        $this->assertNotNull($subscriber->confirmed_at);
        $this->assertNull($subscriber->confirmation_token_hash);
        $this->assertNotNull($subscriber->unsubscribe_token_hash);

        $this->assertSame(
            hash('sha256', $subscriber->unsubscribeToken()),
            $subscriber->unsubscribe_token_hash
        );
    }

    /**
     * Un lien de confirmation déjà utilisé ne peut pas
     * confirmer une seconde fois l'inscription.
     */
    public function test_confirmation_link_cannot_be_reused(): void
    {
        $token = str()->random(64);

        $subscriber = NewsletterSubscriber::create([
            'email' => 'abonne@example.com',
            'status' => 'pending',
            'consent_at' => now(),
            'confirmation_token_hash' => hash('sha256', $token),
            'source' => 'site_web',
        ]);

        $url = URL::temporarySignedRoute(
            'newsletter.confirm',
            now()->addHours(24),
            ['token' => $token]
        );

        $this->post($url)->assertOk()->assertViewHas('success', true);

        $this->post($url)->assertOk()->assertViewHas('success', false);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'id' => $subscriber->id,
            'status' => 'confirmed',
            'confirmation_token_hash' => null,
        ]);
    }

    /**
     * La page GET de désinscription ne désabonne pas
     * automatiquement l'utilisateur.
     */
    public function test_unsubscribe_get_does_not_unsubscribe_subscriber(): void
    {
        $subscriber = NewsletterSubscriber::create([
            'email' => 'abonne@example.com',
            'status' => 'confirmed',
            'consent_at' => now(),
            'confirmed_at' => now(),
            'source' => 'site_web',
        ]);

        $token = $subscriber->unsubscribeToken();

        $subscriber->unsubscribe_token_hash = hash(
            'sha256',
            $token
        );

        $subscriber->save();

        $response = $this->get(
            route('newsletter.unsubscribe.form', ['token' => $token])
        );

        $response->assertOk();

        $this->assertDatabaseHas('newsletter_subscribers', [
            'id' => $subscriber->id,
            'status' => 'confirmed',
            'unsubscribed_at' => null,
        ]);
    }

    /**
     * Le POST de désinscription désactive bien l'abonnement.
     */
    public function test_unsubscribe_post_unsubscribes_subscriber(): void
    {
        $subscriber = NewsletterSubscriber::create([
            'email' => 'abonne@example.com',
            'status' => 'confirmed',
            'consent_at' => now(),
            'confirmed_at' => now(),
            'source' => 'site_web',
        ]);

        $token = $subscriber->unsubscribeToken();

        $subscriber->unsubscribe_token_hash = hash(
            'sha256',
            $token
        );

        $subscriber->save();

        $response = $this->post(
            route('newsletter.unsubscribe', ['token' => $token])
        );

        $response->assertOk();

        $subscriber->refresh();

        $this->assertSame('unsubscribed', $subscriber->status);
        $this->assertNotNull($subscriber->unsubscribed_at);
        $this->assertFalse($subscriber->isConfirmed());
    }

    /**
     * La préparation d'une campagne ne retient que les abonnés
     * confirmés et non désinscrits.
     */
    public function test_campaign_preparation_selects_only_confirmed_subscribers(): void
    {
        $user = User::factory()->create();

        $permission = Permission::findOrCreate(
            'newsletter.manage',
            'web'
        );

        $user->givePermissionTo($permission);

        $confirmed = NewsletterSubscriber::create([
            'email' => 'confirme@example.com',
            'status' => 'confirmed',
            'consent_at' => now(),
            'confirmed_at' => now(),
            'source' => 'site_web',
        ]);

        NewsletterSubscriber::create([
            'email' => 'attente@example.com',
            'status' => 'pending',
            'consent_at' => now(),
            'source' => 'site_web',
        ]);

        NewsletterSubscriber::create([
            'email' => 'desinscrit@example.com',
            'status' => 'unsubscribed',
            'consent_at' => now(),
            'confirmed_at' => now(),
            'unsubscribed_at' => now(),
            'source' => 'site_web',
        ]);

        $campaign = NewsletterCampaign::create([
            'subject' => 'Actualités ONFP',
            'preheader' => 'Les nouvelles de l’ONFP',
            'html_body' => '<h1>Actualités</h1>',
            'text_body' => 'Actualités ONFP',
            'status' => 'draft',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(
            route('admin.newsletter.prepare', $campaign)
        );

        $response->assertRedirect(
            route('admin.newsletter.show', $campaign)
        );

        $campaign->refresh();

        $this->assertSame('prepared', $campaign->status);

        $this->assertDatabaseCount('newsletter_recipients', 1);

        $this->assertDatabaseHas('newsletter_recipients', [
            'campaign_id' => $campaign->id,
            'subscriber_id' => $confirmed->id,
            'email' => 'confirme@example.com',
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('newsletter_recipients', [
            'campaign_id' => $campaign->id,
            'email' => 'attente@example.com',
        ]);

        $this->assertDatabaseMissing('newsletter_recipients', [
            'campaign_id' => $campaign->id,
            'email' => 'desinscrit@example.com',
        ]);
    }
}
