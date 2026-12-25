@extends('layout.admin')

@section('title', 'Administration - Newsletter')
@section('heading', 'Newsletter')
@section('subtitle', 'Gestion des abonnés et des campagnes de communication.')

@push('styles')
<style>
    .nl-stats {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:14px;
        margin-bottom:20px;
    }
    .nl-stat {
        padding:18px;
        border:1px solid var(--line);
        border-radius:10px;
        background:var(--surface);
    }
    .nl-stat-label {font-size:12px;color:var(--muted)}
    .nl-stat-value {
        display:block;
        margin-top:8px;
        font-size:27px;
        font-weight:750;
        color:var(--ink);
    }
    .nl-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        margin-bottom:18px;
    }
    .nl-actions {display:flex;gap:8px;flex-wrap:wrap}
    .nl-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-height:36px;
        padding:8px 13px;
        border:1px solid var(--line);
        border-radius:7px;
        background:var(--surface);
        color:var(--ink);
        text-decoration:none;
        font:inherit;
        font-size:13px;
        font-weight:600;
        cursor:pointer;
    }
    .nl-btn.primary {
        background:var(--accent);
        border-color:var(--accent);
        color:#fff;
    }
    .nl-btn:hover {filter:brightness(.97)}
    .nl-table-wrap {overflow-x:auto}
    .nl-table {
        width:100%;
        min-width:720px;
        border-collapse:collapse;
    }
    .nl-table th {
        padding:12px;
        text-align:left;
        color:var(--muted);
        font-size:12px;
        font-weight:600;
        border-bottom:1px solid var(--line);
        white-space:nowrap;
    }
    .nl-table td {
        padding:14px 12px;
        border-bottom:1px solid var(--line);
        font-size:13px;
        vertical-align:middle;
    }
    .nl-title {font-weight:650;color:var(--ink)}
    .nl-muted {font-size:12px;color:var(--muted);margin-top:4px}
    .nl-status {
        display:inline-flex;
        align-items:center;
        padding:5px 9px;
        border-radius:20px;
        font-size:11px;
        font-weight:650;
        white-space:nowrap;
        background:var(--surface);
        color:var(--muted);
    }
    .nl-status.sent {background:var(--ok-bg);color:var(--ok)}
    .nl-status.failed {background:var(--bad);color:#fff}
    .nl-status.queued,.nl-status.sending {background:var(--warn-bg);color:var(--warn)}
    .nl-empty {padding:38px 15px;text-align:center;color:var(--muted)}
    .nl-empty strong {display:block;color:var(--ink);margin-bottom:6px}
    .nl-pagination {margin-top:18px}
    @media(max-width:850px) {
        .nl-stats {grid-template-columns:repeat(2,minmax(0,1fr))}
    }
    @media(max-width:520px) {
        .nl-stats {grid-template-columns:1fr}
    }
</style>
@endpush

@section('content')
<div class="card">

    @if(session('success'))
        <div class="flash success" role="status">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="flash error" role="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="flash error" role="alert">
            <strong>Une erreur est survenue :</strong>
            <ul style="margin:8px 0 0 18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="nl-stats">
        <div class="nl-stat">
            <div class="nl-stat-label">Abonnés enregistrés</div>
            <strong class="nl-stat-value">{{ number_format($stats['subscribers'], 0, ',', ' ') }}</strong>
        </div>
        <div class="nl-stat">
            <div class="nl-stat-label">Abonnés confirmés</div>
            <strong class="nl-stat-value">{{ number_format($stats['confirmed'], 0, ',', ' ') }}</strong>
        </div>
        <div class="nl-stat">
            <div class="nl-stat-label">En attente de confirmation</div>
            <strong class="nl-stat-value">{{ number_format($stats['pending'], 0, ',', ' ') }}</strong>
        </div>
        <div class="nl-stat">
            <div class="nl-stat-label">Désinscrits</div>
            <strong class="nl-stat-value">{{ number_format($stats['unsubscribed'], 0, ',', ' ') }}</strong>
        </div>
        <div class="nl-stat">
            <div class="nl-stat-label">Campagnes créées</div>
            <strong class="nl-stat-value">{{ number_format($stats['campaigns'], 0, ',', ' ') }}</strong>
        </div>
        <div class="nl-stat">
            <div class="nl-stat-label">Campagnes terminées</div>
            <strong class="nl-stat-value">{{ number_format($stats['sent'], 0, ',', ' ') }}</strong>
        </div>
    </div>

    <div class="nl-toolbar">
        <div>
            <h3 style="margin:0;font-size:17px">Campagnes</h3>
            <div class="nl-muted">Historique et suivi des campagnes de communication.</div>
        </div>

        <div class="nl-actions">
            <a class="nl-btn" href="{{ route('admin.newsletter.subscribers') }}">
                Gérer les abonnés
            </a>
            <a class="nl-btn primary" href="{{ route('admin.newsletter.create') }}">
                + Nouvelle campagne
            </a>
        </div>
    </div>

    <div class="nl-table-wrap">
        <table class="nl-table">
            <thead>
                <tr>
                    <th>Campagne</th>
                    <th>Créée par</th>
                    <th>Destinataires</th>
                    <th>Statut</th>
                    <th>Date de création</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $campaign)
                    <tr>
                        <td>
                            <div class="nl-title">{{ $campaign->subject }}</div>
                            @if($campaign->preheader)
                                <div class="nl-muted">{{ $campaign->preheader }}</div>
                            @endif
                        </td>
                        <td>{{ $campaign->creator?->name ?? 'Utilisateur supprimé' }}</td>
                        <td>{{ number_format($campaign->recipients_count, 0, ',', ' ') }}</td>
                        <td>
                            <span class="nl-status {{ $campaign->status }}">
                                @switch($campaign->status)
                                    @case('draft') Brouillon @break
                                    @case('prepared') Préparée @break
                                    @case('queued') En attente @break
                                    @case('sending') En cours @break
                                    @case('sent') Envoyée @break
                                    @case('failed') Échec @break
                                    @default {{ ucfirst($campaign->status) }}
                                @endswitch
                            </span>
                        </td>
                        <td>{{ $campaign->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <a class="nl-btn" href="{{ route('admin.newsletter.show', $campaign) }}">
                                Consulter
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="nl-empty">
                            <strong>Aucune campagne pour le moment</strong>
                            Crée ta première campagne pour commencer à préparer les communications de l'ONFP.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($campaigns->hasPages())
        <div class="nl-pagination">{{ $campaigns->links() }}</div>
    @endif
</div>
@endsection
