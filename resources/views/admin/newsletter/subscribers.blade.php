@extends('layout.admin')

@section('title', 'Administration - Abonnés Newsletter')
@section('heading', 'Abonnés à la newsletter')
@section('subtitle')
    {{ $subscribers->total() }}
    {{ $subscribers->total() > 1 ? 'abonnés enregistrés' : 'abonné enregistré' }}
@endsection

@push('styles')
<style>
    .sub-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        margin-bottom:18px;
    }
    .sub-filter {
        display:flex;
        gap:8px;
        flex-wrap:wrap;
        align-items:center;
    }
    .sub-filter input,.sub-filter select {
        min-height:38px;
        padding:8px 11px;
        border:1px solid var(--line);
        border-radius:7px;
        background:var(--surface);
        color:var(--ink);
        font:inherit;
        font-size:13px;
    }
    .sub-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-height:36px;
        padding:7px 12px;
        border:1px solid var(--line);
        border-radius:7px;
        background:var(--surface);
        color:var(--ink);
        text-decoration:none;
        font:inherit;
        font-size:13px;
        cursor:pointer;
    }
    .sub-table-wrap {overflow-x:auto}
    .sub-table {
        width:100%;
        min-width:650px;
        border-collapse:collapse;
    }
    .sub-table th {
        padding:12px;
        text-align:left;
        color:var(--muted);
        font-size:12px;
        font-weight:600;
        border-bottom:1px solid var(--line);
    }
    .sub-table td {
        padding:14px 12px;
        border-bottom:1px solid var(--line);
        font-size:13px;
    }
    .sub-email {font-weight:650}
    .sub-muted {margin-top:4px;color:var(--muted);font-size:12px}
    .sub-status {
        display:inline-flex;
        padding:5px 9px;
        border-radius:20px;
        background:var(--surface);
        color:var(--muted);
        font-size:11px;
        font-weight:650;
        white-space:nowrap;
    }
    .sub-status.confirmed {background:var(--ok-bg);color:var(--ok)}
    .sub-status.pending {background:var(--warn-bg);color:var(--warn)}
    .sub-status.unsubscribed {background:var(--bad);color:#fff}
    .sub-empty {padding:40px 15px;text-align:center;color:var(--muted)}
    .sub-pagination {margin-top:18px}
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

    <div class="sub-toolbar">
        <form method="GET"
              action="{{ route('admin.newsletter.subscribers') }}"
              class="sub-filter">

            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Rechercher une adresse e-mail"
                aria-label="Rechercher une adresse e-mail"
            >

            <select name="status" aria-label="Filtrer par statut">
                <option value="">Tous les statuts</option>
                <option value="confirmed" @selected(request('status') === 'confirmed')>
                    Confirmés
                </option>
                <option value="pending" @selected(request('status') === 'pending')>
                    En attente
                </option>
                <option value="unsubscribed" @selected(request('status') === 'unsubscribed')>
                    Désinscrits
                </option>
            </select>

            <button class="sub-btn" type="submit">Filtrer</button>

            @if(request()->filled('q') || request()->filled('status'))
                <a class="sub-btn" href="{{ route('admin.newsletter.subscribers') }}">
                    Réinitialiser
                </a>
            @endif
        </form>

        <a class="sub-btn" href="{{ route('admin.newsletter.index') }}">
            ← Retour aux campagnes
        </a>
    </div>

    <div class="sub-table-wrap">
        <table class="sub-table">
            <thead>
                <tr>
                    <th>Adresse e-mail</th>
                    <th>Statut</th>
                    <th>Origine</th>
                    <th>Inscription</th>
                    <th>Confirmation</th>
                </tr>
            </thead>

            <tbody>
                @forelse($subscribers as $subscriber)
                    <tr>
                        <td>
                            <div class="sub-email">{{ $subscriber->email }}</div>
                            @if($subscriber->unsubscribed_at)
                                <div class="sub-muted">
                                    Désinscription :
                                    {{ $subscriber->unsubscribed_at->format('d/m/Y H:i') }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <span class="sub-status {{ $subscriber->status }}">
                                @switch($subscriber->status)
                                    @case('confirmed') Confirmé @break
                                    @case('pending') En attente @break
                                    @case('unsubscribed') Désinscrit @break
                                    @default {{ ucfirst($subscriber->status) }}
                                @endswitch
                            </span>
                        </td>

                        <td>{{ $subscriber->source ?: '—' }}</td>

                        <td>
                            {{ $subscriber->consent_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>

                        <td>
                            {{ $subscriber->confirmed_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="sub-empty">
                            Aucun abonné ne correspond à cette recherche.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($subscribers->hasPages())
        <div class="sub-pagination">
            {{ $subscribers->links() }}
        </div>
    @endif
</div>
@endsection
