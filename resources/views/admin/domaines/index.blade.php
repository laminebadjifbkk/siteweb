@extends('layout.admin')

@section('title', 'Administration - Rubriques')
@section('heading', 'Rubriques')
@section('subtitle')
    {{ $domaines->total() }}
    {{ $domaines->total() > 1 ? 'rubriques enregistrées' : 'rubrique enregistrée' }}
@endsection

@section('actions')
    <a class="btn p" href="{{ route('admin.domaines.create') }}">
        Nouvelle rubrique
    </a>
@endsection

@push('styles')
<style>
    .btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:9px 13px;
        border:1px solid var(--line);
        border-radius:8px;
        background:var(--surface);
        color:var(--ink);
        font:inherit;
        font-size:13px;
        cursor:pointer;
        text-decoration:none;
    }
    .btn:hover {border-color:var(--muted)}
    .btn.p {
        background:var(--accent);
        border-color:var(--accent);
        color:#fff;
    }
    .table-wrap {overflow-x:auto}
    .domaines-table {
        width:100%;
        min-width:650px;
        border-collapse:collapse;
    }
    .domaines-table th {
        padding:12px;
        text-align:left;
        font-size:12px;
        color:var(--muted);
        font-weight:600;
        white-space:nowrap;
        border-bottom:1px solid var(--line);
    }
    .domaines-table td {
        padding:13px 12px;
        border-bottom:1px solid var(--line);
        vertical-align:middle;
        font-size:14px;
    }
    .domaine-name {font-weight:600}
    .muted {
        font-size:12px;
        color:var(--muted);
        margin-top:3px;
    }
    .count {
        display:inline-block;
        padding:4px 9px;
        border-radius:20px;
        background:var(--bg);
        color:var(--ink);
        font-size:12px;
        font-weight:600;
    }
    .actions {
        display:flex;
        gap:6px;
        justify-content:flex-end;
        flex-wrap:wrap;
    }
    .actions form {margin:0}
    .sm {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-height:32px;
        padding:5px 10px;
        border:1px solid var(--line);
        border-radius:6px;
        background:var(--surface);
        color:var(--ink);
        font:inherit;
        font-size:12px;
        cursor:pointer;
        white-space:nowrap;
        text-decoration:none;
    }
    .sm:hover {border-color:var(--muted)}
    .sm.danger {color:var(--bad)}
    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:14px;
    }
    .flash.success {background:var(--ok-bg);color:var(--ok)}
    .flash.error {background:var(--bad-bg);color:var(--bad)}
    .empty {
        text-align:center;
        padding:34px;
        color:var(--muted);
    }
    .pagination {margin-top:18px}
</style>
@endpush

@section('content')
<div class="card">

    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif

    <div class="table-wrap">
        <table class="domaines-table">
            <thead>
                <tr>
                    <th>Rubrique</th>
                    <th>Traduction anglaise</th>
                    <th>Identifiant URL</th>
                    <th>Articles associés</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($domaines as $domaine)
                    @php
                        $translations = $domaine->getTranslations('name');
                    @endphp

                    <tr>
                        <td>
                            <div class="domaine-name">
                                {{ $translations['fr'] ?? 'Sans nom' }}
                            </div>
                        </td>

                        <td>
                            {{ $translations['en'] ?? '—' }}
                        </td>

                        <td>
                            <span class="muted">{{ $domaine->slug }}</span>
                        </td>

                        <td>
                            <span class="count">
                                {{ $domaine->articles_count }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a class="sm"
                                   href="{{ route('admin.domaines.edit', $domaine) }}">
                                    Modifier
                                </a>

                                @if($domaine->articles_count === 0)
                                    <form method="POST"
                                          action="{{ route('admin.domaines.destroy', $domaine) }}"
                                          onsubmit="return confirm('Confirmer la suppression de cette rubrique ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="sm danger" type="submit">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Aucune rubrique enregistrée.

                            <div style="margin-top:12px">
                                <a class="btn p"
                                   href="{{ route('admin.domaines.create') }}">
                                    Ajouter la première rubrique
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $domaines->links() }}
    </div>
</div>
@endsection
