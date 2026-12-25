@extends('layout.admin')

@section('title', 'Administration-Pôles territoires')
@section('heading', 'Pôles territoires')
@section('subtitle')
    {{ $poles->count() }} {{ $poles->count() > 1 ? 'pôles enregistrés' : 'pôle enregistré' }}
@endsection

@section('actions')
    <a class="btn p" href="{{ route('admin.poles.create') }}">Nouveau pôle</a>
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
        text-decoration:none
    }
    .btn:hover {border-color:var(--muted)}
    .btn.p {
        background:var(--accent);
        border-color:var(--accent);
        color:#fff
    }
    .table-wrap {overflow-x:auto}
    .poles-table {
        width:100%;
        min-width:760px;
        border-collapse:collapse
    }
    .poles-table th {
        padding:12px;
        text-align:left;
        font-size:12px;
        color:var(--muted);
        font-weight:600;
        white-space:nowrap;
        border-bottom:1px solid var(--line)
    }
    .poles-table td {
        padding:13px 12px;
        border-bottom:1px solid var(--line);
        vertical-align:middle;
        font-size:14px
    }
    .pole-name {font-weight:600}
    .muted {font-size:12px;color:var(--muted);margin-top:3px}
    .color-preview {
        display:inline-block;
        width:13px;
        height:13px;
        border-radius:50%;
        vertical-align:middle;
        margin-right:6px;
        border:1px solid #0002
    }
    .status {
        display:inline-block;
        padding:4px 9px;
        border-radius:20px;
        font-size:12px;
        font-weight:600;
        white-space:nowrap
    }
    .active {background:var(--ok-bg);color:var(--ok)}
    .inactive {background:var(--warn-bg);color:var(--warn)}
    .actions {
        display:flex;
        gap:6px;
        justify-content:flex-end;
        flex-wrap:wrap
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
        white-space:nowrap
    }
    .sm:hover {border-color:var(--muted)}
    .sm.danger {color:var(--bad)}
    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:14px
    }
    .flash.success {background:var(--ok-bg);color:var(--ok)}
    .flash.error {background:var(--bad-bg);color:var(--bad)}
    .empty {
        text-align:center;
        padding:34px;
        color:var(--muted)
    }
    .regions {
        max-width:260px;
        line-height:1.6
    }
    @media(max-width:700px) {
        .poles-table {min-width:700px}
    }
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
        <table class="poles-table">
            <thead>
                <tr>
                    <th>Pôle régional</th>
                    <th>Régions couvertes</th>
                    <th>Contact</th>
                    <th>Ordre</th>
                    <th>Statut</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($poles as $pole)
                    <tr>
                        <td>
                            <div class="pole-name">
                                <span class="color-preview"
                                      style="background:{{ $pole->color }}"></span>
                                {{ $pole->name }}
                            </div>
                            <div class="muted">
                                {{ $pole->city }} · {{ $pole->slug }}
                            </div>
                        </td>

                        <td>
                            <div class="regions">
                                {{ implode(', ', $pole->regions ?? []) }}
                            </div>
                        </td>

                        <td>
                            <div>{{ $pole->phone ?: '—' }}</div>
                            <div class="muted">{{ $pole->email ?: 'Aucun e-mail' }}</div>
                        </td>

                        <td>{{ $pole->sort_order }}</td>

                        <td>
                            @if($pole->is_active)
                                <span class="status active">Actif</span>
                            @else
                                <span class="status inactive">Inactif</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a class="sm"
                                   href="{{ route('admin.poles.edit', $pole) }}">
                                    Modifier
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.poles.toggle', $pole) }}"
                                      onsubmit="return confirm('Confirmer {{ $pole->is_active ? 'la désactivation' : 'l’activation' }} du pôle {{ addslashes($pole->name) }} ?')">
                                    @csrf
                                    @method('PATCH')

                                    <button class="sm {{ $pole->is_active ? 'danger' : '' }}"
                                            type="submit">
                                        {{ $pole->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Aucun pôle régional enregistré.
                            <div style="margin-top:12px">
                                <a class="btn p" href="{{ route('admin.poles.create') }}">
                                    Ajouter le premier pôle
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
