@extends('layout.admin')

@section('title', 'Détail de la campagne - Newsletter')
@section('heading', 'Détail de la campagne')
@section('subtitle', 'Suivi de la préparation, des destinataires et des envois.')

@section('content')
    @php
        $statusLabels = [
            'draft' => 'Brouillon',
            'prepared' => 'Prête à être envoyée',
            'queued' => 'En attente',
            'sending' => 'En cours d’envoi',
            'sent' => 'Envoyée',
            'failed' => 'Échec',
        ];

        $recipientStatusLabels = [
            'pending' => 'En attente',
            'queued' => 'En file',
            'sending' => 'En cours',
            'sent' => 'Envoyé',
            'failed' => 'Échec',
            'skipped' => 'Ignoré',
            'uncertain' => 'Livraison incertaine',
        ];

        $campaignStatus = $campaign->status;
    @endphp

    <style>
        .nl-detail { display: grid; gap: 22px; }
        .nl-panel {
            padding: 22px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
        }
        .nl-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
        }
        .nl-heading h3 { margin: 0 0 8px; color: var(--ink); }
        .nl-muted { color: var(--muted); }
        .nl-actions { display: flex; flex-wrap: wrap; gap: 9px; }
        .nl-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
            gap: 12px;
        }
        .nl-stat {
            padding: 17px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--surface);
        }
        .nl-stat strong {
            display: block;
            font-size: 25px;
            color: var(--ink);
        }
        .nl-stat span { color: var(--muted); font-size: 13px; }
        .nl-table-wrap { overflow-x: auto; }
        .nl-table { width: 100%; border-collapse: collapse; min-width: 650px; }
        .nl-table th, .nl-table td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid var(--line);
        }
        .nl-table th { color: var(--muted); font-size: 13px; }
        .nl-table td { color: var(--ink); }
        .nl-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: var(--surface);
            border: 1px solid var(--line);
            font-size: 12px;
            font-weight: 700;
        }
        .nl-error { color: var(--bad); max-width: 320px; }
        .nl-pagination { margin-top: 18px; }
        .nl-warning {
            padding: 14px 16px;
            border-radius: 9px;
            background: var(--warn-bg);
            color: var(--warn);
            margin-top: 16px;
        }
        @media (max-width: 640px) {
            .nl-panel { padding: 15px; }
            .nl-heading { display: block; }
            .nl-actions { margin-top: 15px; }
        }
    </style>

    <div class="nl-detail">

        <section class="nl-panel">
            <div class="nl-heading">
                <div>
                    <h3>{{ $campaign->subject }}</h3>

                    @if ($campaign->preheader)
                        <p class="nl-muted">{{ $campaign->preheader }}</p>
                    @endif

                    <p class="nl-muted">
                        Créée le {{ $campaign->created_at?->format('d/m/Y à H:i') }}
                        @if ($campaign->creator)
                            · Par {{ $campaign->creator->name }}
                        @endif
                    </p>

                    <span class="nl-status">
                        {{ $statusLabels[$campaignStatus] ?? ucfirst($campaignStatus) }}
                    </span>
                </div>

                <div class="nl-actions">
                    <a href="{{ route('admin.newsletter.index') }}" class="btn sm">
                        Retour
                    </a>

                    @if ($campaignStatus === 'draft')
                        <a href="{{ route('admin.newsletter.edit', $campaign) }}" class="btn sm">
                            Modifier
                        </a>
                    @endif

                    <a href="{{ route('admin.newsletter.preview', $campaign) }}" class="btn sm">
                        Aperçu
                    </a>
                </div>
            </div>

            @if ($campaign->last_error)
                <div class="nl-warning">
                    <strong>Information sur le dernier traitement :</strong>
                    {{ $campaign->last_error }}
                </div>
            @endif

            @if (($counts['uncertain'] ?? 0) > 0)
                <div class="nl-warning">
                    <strong>Vérification nécessaire :</strong>
                    {{ $counts['uncertain'] }} destinataire(s) ont un résultat SMTP incertain.
                    Leur message a peut-être déjà été accepté par le serveur de messagerie.
                    Ils sont exclus de la relance automatique. Vérifiez les journaux du serveur
                    de messagerie avant toute décision.
                </div>
            @endif

            <div class="nl-actions" style="margin-top: 20px;">
                @if ($campaignStatus === 'draft')
                    <form method="POST"
                          action="{{ route('admin.newsletter.prepare', $campaign) }}"
                          onsubmit="return confirm('Préparer cette campagne pour les abonnés actuellement confirmés ?');">
                        @csrf
                        <button type="submit" class="btn">
                            Préparer les destinataires
                        </button>
                    </form>
                @endif

                @if ($campaignStatus === 'prepared')
                    <form method="POST"
                          action="{{ route('admin.newsletter.launch', $campaign) }}"
                          onsubmit="return confirm('Confirmez-vous le lancement de cette campagne ? Des e-mails seront envoyés individuellement aux destinataires préparés.');">
                        @csrf
                        <button type="submit" class="btn">
                            Lancer l'envoi
                        </button>
                    </form>
                @endif

                @if ($campaignStatus === 'failed' && ($counts['failed'] ?? 0) > 0)
                <form method="POST"
                    action="{{ route('admin.newsletter.retry', $campaign) }}"
                    onsubmit="return confirm('Relancer uniquement les destinataires dont l’échec est confirmé ? Les livraisons incertaines ne seront pas relancées.');">
                    @csrf
                    <button type="submit" class="btn">
                        Relancer les échecs confirmés
                    </button>
                </form>
            @endif
            </div>

            @if ($campaignStatus === 'prepared')
                <div class="nl-warning">
                    Les destinataires sont préparés. L'envoi ne commencera qu'après
                    confirmation explicite avec le bouton « Lancer l'envoi ».
                </div>
            @endif
        </section>

        <section class="nl-stats">
            <div class="nl-stat">
                <strong>{{ $counts['total'] ?? 0 }}</strong>
                <span>Destinataires</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['pending'] ?? 0 }}</strong>
                <span>En attente</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['queued'] ?? 0 }}</strong>
                <span>En file d'attente</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['sending'] ?? 0 }}</strong>
                <span>En cours</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['sent'] ?? 0 }}</strong>
                <span>Envoyés</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['failed'] ?? 0 }}</strong>
                <span>En échec</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['uncertain'] ?? 0 }}</strong>
                <span>Livraisons incertaines</span>
            </div>
            <div class="nl-stat">
                <strong>{{ $counts['skipped'] ?? 0 }}</strong>
                <span>Ignorés</span>
            </div>
        </section>

        <section class="nl-panel">
            <div class="nl-heading" style="margin-bottom: 16px;">
                <div>
                    <h3>Destinataires de la campagne</h3>
                    <p class="nl-muted">
                        Liste des adresses retenues et état individuel de traitement.
                    </p>
                </div>
            </div>

            <div class="nl-table-wrap">
                <table class="nl-table">
                    <thead>
                        <tr>
                            <th>Adresse e-mail</th>
                            <th>État</th>
                            <th>Tentatives</th>
                            <th>Date d'envoi</th>
                            <th>Erreur éventuelle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recipients as $recipient)
                            <tr>
                                <td>{{ $recipient->email }}</td>
                                <td>
                                    <span class="nl-status">
                                        {{ $recipientStatusLabels[$recipient->status] ?? ucfirst($recipient->status) }}
                                    </span>
                                </td>
                                <td>{{ $recipient->attempts }}</td>
                                <td>
                                    {{ $recipient->sent_at?->format('d/m/Y H:i') ?? '—' }}
                                </td>
                                <td>
                                    @if ($recipient->error)
                                        <span class="nl-error" title="{{ $recipient->error }}">
                                            {{ \Illuminate\Support\Str::limit($recipient->error, 100) }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="nl-muted">
                                    Aucun destinataire préparé pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($recipients->hasPages())
                <div class="nl-pagination">
                    {{ $recipients->links() }}
                </div>
            @endif
        </section>

    </div>
@endsection
