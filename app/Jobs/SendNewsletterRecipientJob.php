<?php

namespace App\Jobs;

use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendNewsletterRecipientJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Une tentative par job : les erreurs sont enregistrées
     * pour permettre une relance contrôlée depuis l'administration.
     */
    public int $tries = 1;

    public function __construct(
        public int $recipientId
    ) {}

    public function handle(): void
    {
        $recipient = NewsletterRecipient::with([
            'campaign',
            'subscriber',
        ])->find($this->recipientId);

        if (! $recipient || ! $recipient->campaign || ! $recipient->subscriber) {
            return;
        }

        // Ne jamais renvoyer un message déjà distribué.
        if (in_array($recipient->status, ['sent', 'skipped'], true)) {
            return;
        }

        $campaign = $recipient->campaign;
        $subscriber = $recipient->subscriber;

        // Une campagne doit avoir été explicitement mise en file.
        if (! in_array($campaign->status, ['queued', 'sending'], true)) {
            return;
        }

        // Vérification au dernier moment du consentement.
        if (! $subscriber->isConfirmed()) {
            $recipient->update([
                'status' => 'skipped',
                'error' => 'Abonné non confirmé ou désinscrit avant l’envoi.',
            ]);

            $this->updateCampaignProgress($campaign);

            return;
        }

        $recipient->update([
            'status' => 'sending',
            'attempts' => $recipient->attempts + 1,
            'error' => null,
        ]);

        $campaign->update([
            'status' => 'sending',
            'started_at' => $campaign->started_at ?? now(),
            'completed_at' => null,
        ]);

        try {
            $unsubscribeUrl = route('newsletter.unsubscribe.form', [
                'token' => $subscriber->unsubscribeToken(),
            ]);

            Mail::to($recipient->email)->send(
                new NewsletterCampaignMail(
                    $campaign,
                    $unsubscribeUrl
                )
            );

            $recipient->update([
                'status' => 'sent',
                'sent_at' => now(),
                'error' => null,
            ]);
        } catch (Throwable $exception) {
            $recipient->update([
                'status' => 'failed',
                'error' => mb_substr($exception->getMessage(), 0, 60000),
            ]);

            report($exception);
        }

        $this->updateCampaignProgress($campaign);
    }

    /**
     * Met à jour l'état global lorsque tous les destinataires
     * ont terminé leur traitement.
     */
    private function updateCampaignProgress(NewsletterCampaign $campaign): void
    {
        $activeCount = $campaign->recipients()
            ->whereIn('status', ['pending', 'queued', 'sending'])
            ->count();

        if ($activeCount > 0) {
            return;
        }

        $failedCount = $campaign->recipients()
            ->where('status', 'failed')
            ->count();

        $campaign->update([
            'status' => $failedCount > 0 ? 'failed' : 'sent',
            'completed_at' => now(),
            'last_error' => $failedCount > 0
                ? $failedCount . ' destinataire(s) en échec. Une relance est possible.'
                : null,
        ]);
    }
}
