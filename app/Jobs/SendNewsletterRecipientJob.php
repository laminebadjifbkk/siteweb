<?php

namespace App\Jobs;

use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendNewsletterRecipientJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 60;

    public bool $failOnTimeout = true;

    public function __construct(
        public int $recipientId
    ) {}

    public function handle(): void
    {
        /*
         * Réservation atomique du destinataire.
         * Un second job concurrent ne pourra pas réserver
         * un destinataire déjà passé à "sending".
         */
        $claim = DB::transaction(function () {
            $recipient = NewsletterRecipient::query()
                ->lockForUpdate()
                ->find($this->recipientId);

            if (! $recipient) {
                return 'missing';
            }

            if (! in_array($recipient->status, ['pending', 'queued'], true)) {
                return 'ignored';
            }

            $campaign = NewsletterCampaign::query()
                ->lockForUpdate()
                ->find($recipient->campaign_id);

            if (! $campaign || ! in_array($campaign->status, ['queued', 'sending'], true)) {
                return 'ignored';
            }

            $subscriber = NewsletterSubscriber::query()
                ->lockForUpdate()
                ->find($recipient->subscriber_id);

            if (! $subscriber || ! $subscriber->isConfirmed()) {
                $recipient->update([
                    'status' => 'skipped',
                    'error' => 'Abonné non confirmé ou désinscrit avant l’envoi.',
                ]);

                return 'skipped';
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

            return 'claimed';
        });

        if ($claim === 'missing' || $claim === 'ignored') {
            return;
        }

        $campaign = NewsletterCampaign::find(
            NewsletterRecipient::whereKey($this->recipientId)->value('campaign_id')
        );

        if (! $campaign) {
            return;
        }

        if ($claim === 'skipped') {
            $this->updateCampaignProgress($campaign);
            return;
        }

        $recipient = NewsletterRecipient::with('subscriber')
            ->find($this->recipientId);

        if (! $recipient || ! $recipient->subscriber) {
            return;
        }

        try {
            $unsubscribeUrl = route('newsletter.unsubscribe.form', [
                'token' => $recipient->subscriber->unsubscribeToken(),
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
     * Finalisation protégée contre les mises à jour concurrentes.
     */
    private function updateCampaignProgress(NewsletterCampaign $campaign): void
    {
        DB::transaction(function () use ($campaign) {
            $lockedCampaign = NewsletterCampaign::query()
                ->lockForUpdate()
                ->find($campaign->id);

            if (! $lockedCampaign) {
                return;
            }

            if (! in_array($lockedCampaign->status, ['queued', 'sending'], true)) {
                return;
            }

            $activeCount = $lockedCampaign->recipients()
                ->whereIn('status', ['pending', 'queued', 'sending'])
                ->count();

            if ($activeCount > 0) {
                return;
            }

            $failedCount = $lockedCampaign->recipients()
                ->where('status', 'failed')
                ->count();

            $uncertainCount = $lockedCampaign->recipients()
                ->where('status', 'uncertain')
                ->count();

            $problemCount = $failedCount + $uncertainCount;

            $lockedCampaign->update([
                'status' => $problemCount > 0 ? 'failed' : 'sent',
                'completed_at' => now(),
                'last_error' => $problemCount > 0
                    ? $failedCount . ' échec(s) confirmé(s), '
                        . $uncertainCount . ' résultat(s) SMTP incertain(s). '
                        . 'Les résultats incertains ne sont pas relançables automatiquement.'
                    : null,
            ]);
        });
    }

}
