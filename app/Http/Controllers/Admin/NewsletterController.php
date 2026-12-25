<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNewsletterRecipientJob;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterRecipient;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NewsletterController extends Controller
{
    /**
     * Tableau de bord Newsletter et liste des campagnes.
     */
    public function index()
    {
        $campaigns = NewsletterCampaign::with('creator')
            ->withCount('recipients')
            ->latest()
            ->paginate(15);

        $stats = [
            'subscribers' => NewsletterSubscriber::count(),
            'confirmed' => NewsletterSubscriber::where('status', 'confirmed')
                ->whereNotNull('confirmed_at')
                ->whereNull('unsubscribed_at')
                ->count(),
            'pending' => NewsletterSubscriber::where('status', 'pending')->count(),
            'unsubscribed' => NewsletterSubscriber::where('status', 'unsubscribed')->count(),
            'campaigns' => NewsletterCampaign::count(),
            'sent' => NewsletterCampaign::where('status', 'sent')->count(),
        ];

        return view('admin.newsletter.index', compact(
            'campaigns',
            'stats'
        ));
    }

    /**
     * Liste et recherche des abonnés.
     */
    public function subscribers(Request $request)
    {
        $query = NewsletterSubscriber::query();

        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $query->where('email', 'like', '%' . $search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $subscribers = $query
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.newsletter.subscribers', compact('subscribers'));
    }

    /**
     * Formulaire de création d'une campagne.
     */
    public function create()
    {
        return view('admin.newsletter.create');
    }

    /**
     * Enregistrement d'une nouvelle campagne en brouillon.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'preheader' => ['nullable', 'string', 'max:255'],
            'html_body' => ['required', 'string'],
            'text_body' => ['nullable', 'string'],
        ]);

        $campaign = NewsletterCampaign::create([
            ...$validated,
            'status' => 'draft',
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.newsletter.show', $campaign)
            ->with('success', 'La campagne a été enregistrée en brouillon.');
    }

    /**
     * Affichage du détail et du suivi d'une campagne.
     */
    public function show(NewsletterCampaign $campaign)
    {
        $campaign->load('creator');

        $recipients = $campaign->recipients()
            ->with('subscriber')
            ->latest()
            ->paginate(25);

        $counts = [
            'total' => $campaign->recipients()->count(),
            'pending' => $campaign->recipients()->where('status', 'pending')->count(),
            'queued' => $campaign->recipients()->where('status', 'queued')->count(),
            'sending' => $campaign->recipients()->where('status', 'sending')->count(),
            'sent' => $campaign->recipients()->where('status', 'sent')->count(),
            'failed' => $campaign->recipients()->where('status', 'failed')->count(),
            'skipped' => $campaign->recipients()->where('status', 'skipped')->count(),
        ];

        return view('admin.newsletter.show', compact(
            'campaign',
            'recipients',
            'counts'
        ));
    }

    /**
     * Formulaire de modification.
     * Seules les campagnes en brouillon sont modifiables.
     */
    public function edit(NewsletterCampaign $campaign)
    {
        abort_unless($campaign->status === 'draft', 403);

        return view('admin.newsletter.edit', compact('campaign'));
    }

    /**
     * Mise à jour d'un brouillon.
     */
    public function update(Request $request, NewsletterCampaign $campaign)
    {
        abort_unless($campaign->status === 'draft', 403);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'preheader' => ['nullable', 'string', 'max:255'],
            'html_body' => ['required', 'string'],
            'text_body' => ['nullable', 'string'],
        ]);

        $campaign->update($validated);

        return redirect()
            ->route('admin.newsletter.show', $campaign)
            ->with('success', 'La campagne a été mise à jour.');
    }

    /**
     * Prévisualisation du contenu.
     * Cette action ne prépare aucun destinataire et n'envoie aucun e-mail.
     */
    public function preview(NewsletterCampaign $campaign)
    {
        return view('admin.newsletter.preview', compact('campaign'));
    }

    /**
     * Préparation des destinataires confirmés.
     * Aucun job n'est envoyé à la file à cette étape.
     */
    public function prepare(NewsletterCampaign $campaign)
    {
        $recipientCount = DB::transaction(function () use ($campaign) {
            $lockedCampaign = NewsletterCampaign::query()
                ->lockForUpdate()
                ->findOrFail($campaign->id);

            if ($lockedCampaign->status !== 'draft') {
                throw ValidationException::withMessages([
                    'campaign' => 'Seule une campagne en brouillon peut être préparée.',
                ]);
            }

            if ($lockedCampaign->recipients()->exists()) {
                throw ValidationException::withMessages([
                    'campaign' => 'Des destinataires existent déjà pour cette campagne.',
                ]);
            }

            $count = 0;

            NewsletterSubscriber::query()
                ->where('status', 'confirmed')
                ->whereNotNull('confirmed_at')
                ->whereNull('unsubscribed_at')
                ->select(['id', 'email'])
                ->chunkById(500, function ($subscribers) use ($lockedCampaign, &$count) {
                    foreach ($subscribers as $subscriber) {
                        NewsletterRecipient::create([
                            'campaign_id' => $lockedCampaign->id,
                            'subscriber_id' => $subscriber->id,
                            'email' => $subscriber->email,
                            'status' => 'pending',
                            'attempts' => 0,
                        ]);

                        $count++;
                    }
                });

            if ($count === 0) {
                throw ValidationException::withMessages([
                    'campaign' => 'Aucun abonné confirmé disponible pour cette campagne.',
                ]);
            }

            $lockedCampaign->update([
                'status' => 'prepared',
                'last_error' => null,
            ]);

            return $count;
        });

        return redirect()
            ->route('admin.newsletter.show', $campaign)
            ->with(
                'success',
                $recipientCount . ' destinataire(s) préparé(s). Aucun e-mail n’a encore été envoyé.'
            );
    }

    /**
     * Lancement explicite d'une campagne préparée.
     */
    public function launch(NewsletterCampaign $campaign)
    {
        DB::transaction(function () use ($campaign) {
            $lockedCampaign = NewsletterCampaign::query()
                ->lockForUpdate()
                ->findOrFail($campaign->id);

            if ($lockedCampaign->status !== 'prepared') {
                throw ValidationException::withMessages([
                    'campaign' => 'Cette campagne n’est pas prête à être lancée.',
                ]);
            }

            if (! $lockedCampaign->recipients()->exists()) {
                throw ValidationException::withMessages([
                    'campaign' => 'Cette campagne ne contient aucun destinataire.',
                ]);
            }

            $lockedCampaign->update([
                'status' => 'queued',
                'started_at' => null,
                'completed_at' => null,
                'last_error' => null,
            ]);

            $lockedCampaign->recipients()
                ->where('status', 'pending')
                ->select('id')
                ->chunkById(500, function ($recipients) {
                    foreach ($recipients as $recipient) {
                        SendNewsletterRecipientJob::dispatch($recipient->id)
                            ->afterCommit();
                    }
                });
        });

        return redirect()
            ->route('admin.newsletter.show', $campaign)
            ->with('success', 'La campagne a été placée dans la file d’attente.');
    }

    /**
     * Relance uniquement les destinataires en échec.
     * Les destinataires déjà envoyés ne sont jamais relancés.
     */
    public function retry(NewsletterCampaign $campaign)
    {
        $retryCount = DB::transaction(function () use ($campaign) {
            $lockedCampaign = NewsletterCampaign::query()
                ->lockForUpdate()
                ->findOrFail($campaign->id);

            if ($lockedCampaign->status !== 'failed') {
                throw ValidationException::withMessages([
                    'campaign' => 'Seule une campagne en échec peut être relancée.',
                ]);
            }

            $failedCount = $lockedCampaign->recipients()
                ->where('status', 'failed')
                ->count();

            if ($failedCount === 0) {
                throw ValidationException::withMessages([
                    'campaign' => 'Aucun destinataire en échec à relancer.',
                ]);
            }

            $lockedCampaign->recipients()
                ->where('status', 'failed')
                ->update([
                    'status' => 'queued',
                    'error' => null,
                    'updated_at' => now(),
                ]);

            $lockedCampaign->update([
                'status' => 'queued',
                'completed_at' => null,
                'last_error' => null,
            ]);

            $lockedCampaign->recipients()
                ->where('status', 'queued')
                ->select('id')
                ->chunkById(500, function ($recipients) {
                    foreach ($recipients as $recipient) {
                        SendNewsletterRecipientJob::dispatch($recipient->id)
                            ->afterCommit();
                    }
                });

            return $failedCount;
        });

        return redirect()
            ->route('admin.newsletter.show', $campaign)
            ->with(
                'success',
                $retryCount . ' destinataire(s) replacé(s) dans la file d’attente.'
            );
    }
}
