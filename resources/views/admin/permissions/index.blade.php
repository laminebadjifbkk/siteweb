@extends('layout.admin')

@section('title', 'Administration - Permissions')
@section('heading', 'Gestion des permissions')

@section('subtitle')
    {{ $permissions->total() }}
    {{ $permissions->total() > 1 ? 'permissions configurées' : 'permission configurée' }}
@endsection

@section('actions')
    <a class="btn p" href="{{ route('admin.permissions.create') }}">
        Nouvelle permission
    </a>
@endsection

@push('styles')
<style>
    .permissions-tools {
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        margin-bottom:18px;
    }

    .permissions-tools input,
    .permissions-tools select {
        min-height:39px;
        padding:0 12px;
        border:1px solid var(--line);
        border-radius:8px;
        background:var(--bg);
        color:var(--ink);
        font:inherit;
    }

    .permissions-tools input {
        flex:1;
        min-width:220px;
    }

    .table-wrap {overflow-x:auto}

    .permissions-table {
        width:100%;
        min-width:850px;
        border-collapse:collapse;
    }

    .permissions-table th {
        padding:12px;
        text-align:left;
        font-size:12px;
        color:var(--muted);
        font-weight:600;
        white-space:nowrap;
        border-bottom:1px solid var(--line);
    }

    .permissions-table td {
        padding:14px 12px;
        border-bottom:1px solid var(--line);
        vertical-align:middle;
        font-size:13px;
    }

    .permission-label {
        font-weight:650;
        color:var(--ink);
    }

    .permission-name {
        display:block;
        margin-top:4px;
        color:var(--muted);
        font-size:11px;
        font-family:monospace;
    }

    .permission-description {
        max-width:360px;
        color:var(--muted);
        line-height:1.5;
    }

    .module-badge {
        display:inline-block;
        padding:5px 9px;
        border:1px solid var(--line);
        border-radius:6px;
        background:var(--bg);
        color:var(--ink);
        font-size:11px;
        font-weight:600;
    }

    .count {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-width:28px;
        padding:4px 8px;
        border-radius:20px;
        background:var(--bg);
        font-size:12px;
        font-weight:650;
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
        text-decoration:none;
        white-space:nowrap;
    }

    .sm:hover {border-color:var(--muted)}
    .sm.danger {color:var(--bad)}

    .protected {
        display:inline-block;
        padding:4px 8px;
        border-radius:6px;
        background:var(--ok-bg);
        color:var(--ok);
        font-size:11px;
        font-weight:600;
    }

    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:13px;
    }

    .flash.success {background:var(--ok-bg);color:var(--ok)}
    .flash.error {background:var(--bad-bg);color:var(--bad)}

    .empty {
        text-align:center;
        padding:35px;
        color:var(--muted);
    }

    /* Pagination — présentation identique au module Médias */
.media-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 18px;
    padding: 15px 20px;
    border-top: 1px solid var(--line);
}

.media-pagination-info {
    color: var(--muted);
    font-size: 12px;
}

.media-pagination-links {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: wrap;
}

.media-page-link {
    min-width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 9px;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--surface);
    color: var(--ink);
    font-size: 12px;
    text-decoration: none;
    transition: all .2s ease;
}

.media-page-link:hover:not(.disabled):not(.active) {
    border-color: var(--accent);
    color: var(--accent);
}

.media-page-link.active {
    background: var(--accent);
    border-color: var(--accent);
    color: white;
    font-weight: 700;
}

.media-page-link.disabled {
    opacity: .4;
    pointer-events: none;
}

@media (max-width: 700px) {
    .media-pagination {
        justify-content: center;
    }
}

    @media(max-width:700px) {
        .permissions-tools input,
        .permissions-tools select {min-width:100%}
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

    <form method="GET"
          action="{{ route('admin.permissions.index') }}"
          class="permissions-tools">

        <input type="search"
               name="q"
               value="{{ request('q') }}"
               placeholder="Rechercher une permission..."
               aria-label="Rechercher une permission">

        <select name="module" aria-label="Filtrer par module">
            <option value="">Tous les modules</option>

            @foreach($modules as $module)
                <option value="{{ $module }}"
                    @selected(request('module') === $module)>
                    {{ $module }}
                </option>
            @endforeach
        </select>

        <button class="btn" type="submit">Filtrer</button>

        @if(request()->filled('q') || request()->filled('module'))
            <a class="sm" href="{{ route('admin.permissions.index') }}">
                Réinitialiser
            </a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="permissions-table">
            <thead>
                <tr>
                    <th>Permission</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>Rôles associés</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($permissions as $permission)
                    <tr>
                        <td>
                            <span class="permission-label">
                                {{ $permission->detail?->label ?? $permission->name }}
                            </span>

                            <span class="permission-name">
                                {{ $permission->name }}
                            </span>
                        </td>

                        <td>
                            <span class="module-badge">
                                {{ $permission->detail?->module ?? 'Non classé' }}
                            </span>
                        </td>

                        <td>
                            <div class="permission-description">
                                {{ $permission->detail?->description ?? 'Aucune description renseignée.' }}
                            </div>
                        </td>

                        <td>
                            <span class="count">
                                {{ $permission->roles->count() }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                @if($permission->name === 'roles.manage')
                                    <span class="protected">Protégée</span>
                                @else
                                    <a class="sm"
                                       href="{{ route('admin.permissions.edit', $permission) }}">
                                        Modifier
                                    </a>

                                    @if($permission->roles->isEmpty())
                                        <form method="POST"
                                              action="{{ route('admin.permissions.destroy', $permission) }}"
                                              onsubmit="return confirm('Confirmer la suppression de cette permission ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="sm danger">
                                                Supprimer
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Aucune permission trouvée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

   {{-- Pagination personnalisée --}}
@if ($permissions->hasPages())
    <div class="media-pagination">

        <div class="media-pagination-info">
            Affichage de
            {{ $permissions->firstItem() }}
            à
            {{ $permissions->lastItem() }}
            sur
            {{ $permissions->total() }}
            permissions
        </div>

        <div class="media-pagination-links">

            {{-- Précédent --}}
            <a href="{{ $permissions->previousPageUrl() ?? '#' }}"
               class="media-page-link {{ $permissions->onFirstPage() ? 'disabled' : '' }}"
               aria-label="Page précédente">
                ‹
            </a>

            {{-- Numéros de pages --}}
            @for (
                $pageNumber = max(1, $permissions->currentPage() - 2);
                $pageNumber <= min($permissions->lastPage(), $permissions->currentPage() + 2);
                $pageNumber++
            )
                <a href="{{ $permissions->url($pageNumber) }}"
                   class="media-page-link {{ $pageNumber === $permissions->currentPage() ? 'active' : '' }}"
                   @if ($pageNumber === $permissions->currentPage()) aria-current="page" @endif>
                    {{ $pageNumber }}
                </a>
            @endfor

            {{-- Suivant --}}
            <a href="{{ $permissions->nextPageUrl() ?? '#' }}"
               class="media-page-link {{ $permissions->hasMorePages() ? '' : 'disabled' }}"
               aria-label="Page suivante">
                ›
            </a>

        </div>
    </div>
@endif

</div>
@endsection
