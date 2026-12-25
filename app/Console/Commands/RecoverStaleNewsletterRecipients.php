<?php

namespace App\Console\Commands;

use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecoverStaleNewsletterRecipients extends Command
{
    protected $signature = 'newsletter:recover-stale
                            {--minutes=10 : Ancienneté minimale en minutes}';

    protected $description = 'Identifie les destinataires Newsletter bloqués avec un résultat SMTP incertain';

    public function handle(): int
    {
        $minutes = max(5, (int) $this->option('minutes'));
        $cutoff = now()->subMinutes($minutes);
        $recovered = 0;

        NewsletterRecipient::query()
            ->where('status', 'sending')
            ->where('updated_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($recipients) use ($cutoff, &$recovered) {
                foreach ($recipients as $recipient) {
                    $wasRecovered = DB::transaction(function () use (
                        $recipient,
                        $cutoff
                    ) {
                        $lockedRecipient = NewsletterRecipient::query()
                            ->lockForUpdate()
                            ->find($recipient->id);

                        if (! $lockedRecipient) {
                            return false;
                        }

                        if (
                            $lockedRecipient->status !== 'sending'
                            || $lockedRecipient->updated_at->gt($cutoff)
                        ) {
                            return false;
                        }

                        // Ne pas classer cet envoi comme un échec certain :
                        // le serveur SMTP a peut-être déjà accepté le message.
                        $lockedRecipient->update([
                            'status' => 'uncertain',
                            'error' => 'Traitement interrompu ou résultat SMTP incertain. Vérification administrative requise. Ne pas relancer sans vérification.',
                        ]);

                        $campaign = NewsletterCampaign::query()
                            ->lockForUpdate()
                            ->find($lockedRecipient->campaign_id);

                        if (! $campaign) {
                            return true;
                        }

                        if (! in_array(
                            $campaign->status,
                            ['queued', 'sending'],
                            true
                        )) {
                            return true;
                        }

                        $activeCount = $campaign->recipients()
                            ->whereIn('status', [
                                'pending',
                                'queued',
                                'sending',
                            ])
                            ->count();

                        if ($activeCount > 0) {
                            return true;
                        }

                        $failedCount = $campaign->recipients()
                            ->where('status', 'failed')
                            ->count();

                        $uncertainCount = $campaign->recipients()
                            ->where('status', 'uncertain')
                            ->count();

                        $problemCount = $failedCount + $uncertainCount;

                        $campaign->update([
                            'status' => $problemCount > 0 ? 'failed' : 'sent',
                            'completed_at' => now(),
                            'last_error' => $problemCount > 0
                                ? $failedCount . ' échec(s) confirmé(s), '
                                    . $uncertainCount . ' résultat(s) SMTP incertain(s). '
                                    . 'Vérification administrative requise avant toute relance.'
                                : null,
                        ]);

                        return true;
                    });

                    if ($wasRecovered) {
                        $recovered++;
                    }
                }
            });

        $this->info(
            $recovered . ' destinataire(s) bloqué(s) placé(s) en état incertain. Aucun e-mail n’a été renvoyé.'
        );

        return self::SUCCESS;
    }
}
