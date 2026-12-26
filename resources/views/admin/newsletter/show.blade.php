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

        $statusClasses = [
            'draft' => 'neutral',
            'prepared' => 'info',
            'queued' => 'info',
            'sending' => 'warning',
            'sent' => 'success',
            'failed' => 'danger',
        ];

        $recipientStatusClasses = [
            'pending' => 'neutral',
            'queued' => 'info',
            'sending' => 'warning',
            'sent' => 'success',
            'failed' => 'danger',
            'skipped' => 'neutral',
            'uncertain' => 'warning',
        ];

        $campaignStatus = $campaign->status;

        $total = (int) ($counts['total'] ?? 0);
        $sent = (int) ($counts['sent'] ?? 0);
        $failed = (int) ($counts['failed'] ?? 0);

        $progress = $total > 0
            ? min(100, round(($sent / $total) * 100))
            : 0;
    @endphp

    <style>
        .nl-detail {
            display: grid;
            gap: 22px;
            color: var(--ink);
        }

        .nl-panel {
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
        }

        .nl-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 18px;
        }

        .nl-heading h3 {
            margin: 0 0 9px;
            color: var(--ink);
            font-size: 19px;
            font-weight: 750;
        }

        .nl-muted {
            color: var(--muted);
            line-height: 1.6;
        }

        .nl-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
            margin-top: 12px;
            font-size: 13px;
            color: var(--muted);
        }

        .nl-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .nl-actions form {
            margin: 0;
        }

        .nl-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 15px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
            color: var(--ink);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .nl-action:hover {
            transform: translateY(-1px);
            border-color: #F28500;
            color: #F28500;
        }

        .nl-action--primary {
            background: #F28500;
            border-color: #F28500;
            color: #ffffff;
        }

        .nl-action--primary:hover {
            background: #d97300;
            border-color: #d97300;
            color: #ffffff;
        }

        .nl-action--danger {
            background: #fff5f5;
            border-color: #fecaca;
            color: #b42318;
        }

        .nl-action--danger:hover {
            background: #fee2e2;
            border-color: #dc2626;
            color: #991b1b;
        }

        .nl-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        .nl-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .nl-status--neutral {
            background: #f1f3f5;
            color: #667085;
        }

        .nl-status--info {
            background: #eff6ff;
            color: #2563eb;
        }

        .nl-status--warning {
            background: #fff7e6;
            color: #b7791f;
        }

        .nl-status--success {
            background: #eaf8ef;
            color: #198754;
        }

        .nl-status--danger {
            background: #fff0f0;
            color: #dc3545;
        }

        .nl-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .nl-stat {
            position: relative;
            overflow: hidden;
            padding: 19px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .nl-stat::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: #F28500;
        }

        .nl-stat__label {
            display: block;
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .nl-stat strong {
            display: block;
            color: var(--ink);
            font-size: 27px;
            line-height: 1.2;
            font-weight: 800;
        }

        .nl-stat--success::after { background: #198754; }
        .nl-stat--warning::after { background: #d69e2e; }
        .nl-stat--danger::after { background: #dc3545; }
        .nl-stat--info::after { background: #2563eb; }

        .nl-progress {
            margin-top: 22px;
        }

        .nl-progress__header {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 650;
        }

        .nl-progress__track {
            height: 9px;
            overflow: hidden;
            background: var(--line);
            border-radius: 20px;
        }

        .nl-progress__bar {
            height: 100%;
            background: #198754;
            border-radius: 20px;
            transition: width .3s ease;
        }

        .nl-warning {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 18px;
            padding: 15px 17px;
            border: 1px solid #f3d58b;
            border-radius: 10px;
            background: var(--warn-bg);
            color: var(--warn);
            line-height: 1.65;
            font-size: 13px;
        }

        .nl-warning strong {
            display: block;
            margin-bottom: 3px;
        }

        .nl-warning__icon {
            flex-shrink: 0;
            font-size: 18px;
        }

        .nl-table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 10px;
        }

        .nl-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        .nl-table th,
        .nl-table td {
            padding: 14px 15px;
            text-align: left;
            border-bottom: 1px solid var(--line);
        }

        .nl-table th {
            background: var(--surface);
            color: var(--muted);
            font-size: 12px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .035em;
        }

        .nl-table td {
            color: var(--ink);
            font-size: 13px;
        }

        .nl-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .nl-table tbody tr:hover {
            background: rgba(242, 133, 0, .035);
        }

        .nl-email {
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .nl-error {
            display: inline-block;
            max-width: 300px;
            color: #dc3545;
            font-size: 12px;
            line-height: 1.5;
        }

        .nl-empty {
            padding: 35px 20px !important;
            text-align: center !important;
            color: var(--muted) !important;
        }

        .nl-pagination {
            margin-top: 20px;
        }

        .nl-section-description {
            margin: 0;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .nl-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .nl-panel {
                padding: 17px;
            }

            .nl-heading {
                display: block;
            }

            .nl-heading h3 {
                font-size: 17px;
            }

            .nl-actions {
                margin-top: 16px;
            }

            .nl-actions form,
            .nl-actions form button {
                width: 100%;
            }

            .nl-action {
                min-height: 43px;
            }

            .nl-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .nl-stat {
                padding: 15px;
            }

            .nl-stat strong {
                font-size: 23px;
            }

            .nl-stat__label {
                font-size: 12px;
            }

            .nl-warning {
                padding: 13px;
            }
        }

        @media (max-width: 380px) {
            .nl-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .nl-action,
            .nl-progress__bar {
                transition: none;
            }
        }
    </style>

    <div class="nl-detail">

        {{-- Informations générales --}}
        <section class="nl-panel">
            <div class="nl-heading">
                <div>
                    <h3>{{ $campaign->subject }}</h3>

                    @if ($campaign->preheader)
                        <p class="nl-muted">
                            {{ $campaign->preheader }}
                        </p>
                    @endif

                    <div class="nl-meta">
                        <span>
                            Créée le
                            {{ $campaign->created_at?->format('d/m/Y à H:i') }}
                        </span>

                        @if ($campaign->creator)
                            <span>
                                Par {{ $campaign->creator->name }}
                            </span>
                        @endif
                    </div>

                    <div style="margin-top: 15px;">
                        <span class="nl-status nl-status--{{ $statusClasses[$campaignStatus] ?? 'neutral' }}">
                            {{ $statusLabels[$campaignStatus] ?? ucfirst($campaignStatus) }}
                        </span>
                    </div>
                </div>

                <div class="nl-actions">
                    <a href="{{ route('admin.newsletter.index') }}" class="nl-action">
                        ← Retour
                    </a>

                    @if ($campaignStatus === 'draft')
                        <a href="{{ route('admin.newsletter.edit', $campaign) }}" class="nl-action">
                            Modifier
                        </a>
                    @endif

                    <a href="{{ route('admin.newsletter.preview', $campaign) }}"
                       class="nl-action">
                        Aperçu
                    </a>
                </div>
            </div>

            @if ($campaign->last_error)
                <div class="nl-warning">
                    <span class="nl-warning__icon">⚠</span>
                    <div>
                        <strong>Information sur le dernier traitement</strong>
                        {{ $campaign->last_error }}
                    </div>
                </div>
            @endif

            @if (($counts['uncertain'] ?? 0) > 0)
                <div class="nl-warning">
                    <span class="nl-warning__icon">⚠</span>
                    <div>
                        <strong>Vérification nécessaire</strong>
                        {{ $counts['uncertain'] }} destinataire(s) ont un résultat SMTP incertain.
                        Leur message a peut-être déjà été accepté par le serveur de messagerie.
                        Ils sont exclus de la relance automatique. Vérifiez les journaux du
                        serveur de messagerie avant toute décision.
                    </div>
                </div>
            @endif

            <div class="nl-actions" style="margin-top: 22px;">

                @if ($campaignStatus === 'draft')
                    <form method="POST"
                          action="{{ route('admin.newsletter.prepare', $campaign) }}"
                          onsubmit="return confirm('Préparer cette campagne pour les abonnés actuellement confirmés ?');">
                        @csrf

                        <button type="submit" class="nl-action nl-action--primary">
                            Préparer les destinataires
                        </button>
                    </form>
                @endif

                @if ($campaignStatus === 'prepared')
                    <form method="POST"
                          action="{{ route('admin.newsletter.launch', $campaign) }}"
                          onsubmit="return confirm('Confirmez-vous le lancement de cette campagne ? Des e-mails seront envoyés individuellement aux destinataires préparés.');">
                        @csrf

                        <button type="submit" class="nl-action nl-action--primary">
                            Lancer l'envoi
                        </button>
                    </form>
                @endif

                @if ($campaignStatus === 'failed' && ($counts['failed'] ?? 0) > 0)
                    <form method="POST"
                          action="{{ route('admin.newsletter.retry', $campaign) }}"
                          onsubmit="return confirm('Relancer uniquement les destinataires dont l’échec est confirmé ? Les livraisons incertaines ne seront pas relancées.');">
                        @csrf

                        <button type="submit" class="nl-action nl-action--danger">
                            Relancer les échecs confirmés
                        </button>
                    </form>
                @endif

            </div>

            @if ($campaignStatus === 'prepared')
                <div class="nl-warning">
                    <span class="nl-warning__icon">ℹ</span>
                    <div>
                        <strong>Campagne prête à être envoyée</strong>
                        Les destinataires sont préparés. Aucun e-mail ne sera envoyé
                        avant confirmation explicite avec le bouton « Lancer l'envoi ».
                    </div>
                </div>
            @endif
        </section>

        {{-- Statistiques --}}
        <section class="nl-stats">

            <div class="nl-stat">
                <span class="nl-stat__label">Total destinataires</span>
                <strong>{{ $total }}</strong>
            </div>

            <div class="nl-stat">
                <span class="nl-stat__label">En attente</span>
                <strong>{{ $counts['pending'] ?? 0 }}</strong>
            </div>

            <div class="nl-stat nl-stat--info">
                <span class="nl-stat__label">En file d'attente</span>
                <strong>{{ $counts['queued'] ?? 0 }}</strong>
            </div>

            <div class="nl-stat nl-stat--warning">
                <span class="nl-stat__label">En cours d'envoi</span>
                <strong>{{ $counts['sending'] ?? 0 }}</strong>
            </div>

            <div class="nl-stat nl-stat--success">
                <span class="nl-stat__label">Envoyés</span>
                <strong>{{ $sent }}</strong>
            </div>

            <div class="nl-stat nl-stat--danger">
                <span class="nl-stat__label">En échec</span>
                <strong>{{ $failed }}</strong>
            </div>

            <div class="nl-stat nl-stat--warning">
                <span class="nl-stat__label">Livraisons incertaines</span>
                <strong>{{ $counts['uncertain'] ?? 0 }}</strong>
            </div>

            <div class="nl-stat">
                <span class="nl-stat__label">Ignorés</span>
                <strong>{{ $counts['skipped'] ?? 0 }}</strong>
            </div>

        </section>

        {{-- Progression --}}
        @if ($total > 0)
            <section class="nl-panel">
                <div class="nl-progress">
                    <div class="nl-progress__header">
                        <span>Progression des envois</span>
                        <strong>{{ $progress }} %</strong>
                    </div>

                    <div class="nl-progress__track"
                         role="progressbar"
                         aria-valuenow="{{ $progress }}"
                         aria-valuemin="0"
                         aria-valuemax="100"
                         aria-label="Progression des e-mails envoyés">
                        <div class="nl-progress__bar"
                             style="width: {{ $progress }}%;">
                        </div>
                    </div>

                    <p class="nl-muted" style="font-size: 12px; margin: 10px 0 0;">
                        {{ $sent }} e-mail(s) envoyé(s) sur {{ $total }} destinataire(s).
                    </p>
                </div>
            </section>
        @endif

        {{-- Destinataires --}}
        <section class="nl-panel">

            <div class="nl-heading" style="margin-bottom: 18px;">
                <div>
                    <h3>Destinataires de la campagne</h3>
                    <p class="nl-muted nl-section-description">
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
                                <td>
                                    <span class="nl-email">
                                        {{ $recipient->email }}
                                    </span>
                                </td>

                                <td>
                                    <span class="nl-status nl-status--{{ $recipientStatusClasses[$recipient->status] ?? 'neutral' }}">
                                        {{ $recipientStatusLabels[$recipient->status] ?? ucfirst($recipient->status) }}
                                    </span>
                                </td>

                                <td>{{ $recipient->attempts }}</td>

                                <td>
                                    {{ $recipient->sent_at?->format('d/m/Y H:i') ?? '—' }}
                                </td>

                                <td>
                                    @if ($recipient->error)
                                        <span class="nl-error"
                                              title="{{ $recipient->error }}">
                                            {{ \Illuminate\Support\Str::limit($recipient->error, 100) }}
                                        </span>
                                    @else
                                        <span class="nl-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="nl-empty">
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
