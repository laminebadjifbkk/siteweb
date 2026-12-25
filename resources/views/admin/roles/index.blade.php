@extends('layout.admin')

@section('title', 'Administration - Rôles et permissions')
@section('heading', 'Rôles et permissions')

@section('subtitle')
    {{ $roles->total() }}
    {{ $roles->total() > 1 ? 'rôles configurés' : 'rôle configuré' }}
@endsection

@section('actions')
    <a class="btn p" href="{{ route('admin.roles.create') }}">
        Nouveau rôle
    </a>
@endsection

@push('styles')
    <style>
        .roles-tools {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .roles-tools input {
            flex: 1;
            min-width: 220px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--bg);
            color: var(--ink);
            font: inherit;
        }

        .table-wrap {
            overflow-x: auto
        }

        .roles-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        .roles-table th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            white-space: nowrap;
            border-bottom: 1px solid var(--line);
        }

        .roles-table td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            font-size: 14px;
        }

        .role-name {
            font-weight: 600
        }

        .muted {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }

        .count {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: var(--bg);
            color: var(--ink);
            font-size: 12px;
            font-weight: 600;
        }

        .role-badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: var(--info-bg);
            color: var(--info);
            font-size: 12px;
            font-weight: 600;
        }

        .role-badge.protected {
            background: var(--ok-bg);
            color: var(--ok);
        }

        .permissions {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            flex-wrap: wrap;
            max-width: 430px;
            line-height: 1.6;
        }

        .permission {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink);
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
            transition: background .2s, border-color .2s;
        }

        .permission:hover {
            background: var(--bg);
            border-color: var(--muted);
        }

        .permissions-count {
            display: block;
            margin-top: 8px;
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
        }

        .actions {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0
        }

        .sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 5px 10px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-size: 12px;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
        }

        .sm:hover {
            border-color: var(--muted)
        }

        .sm.danger {
            color: var(--bad)
        }

        .flash {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .flash.success {
            background: var(--ok-bg);
            color: var(--ok)
        }

        .flash.error {
            background: var(--bad-bg);
            color: var(--bad)
        }

        .empty {
            text-align: center;
            padding: 34px;
            color: var(--muted);
        }

        .pagination {
            margin-top: 18px
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination nav div {
            display: flex;
            gap: 5px;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 6px 10px;
            border: 1px solid var(--line);
            border-radius: 6px;
            font-size: 13px;
        }

        .pagination [aria-current=page] span {
            background: var(--ink);
            color: var(--bg);
            border-color: var(--ink);
        }

        .pagination [aria-disabled=true] span {
            opacity: .4
        }

        @media(max-width:700px) {
            .roles-tools input {
                min-width: 100%
            }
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

        <form method="GET" action="{{ route('admin.roles.index') }}" class="roles-tools">

            <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un rôle..."
                aria-label="Rechercher un rôle">

            <button class="btn" type="submit">Rechercher</button>

            @if(request()->filled('q'))
                <a class="sm" href="{{ route('admin.roles.index') }}">
                    Réinitialiser
                </a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="roles-table">
                <thead>
                    <tr>
                        <th>Rôle</th>
                        <th>Utilisateurs</th>
                        <th>Permissions</th>
                        <th>Protection</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>
                                <div class="role-name">
                                    {{ $role->name }}
                                </div>
                                <div class="muted">
                                    Guard : {{ $role->guard_name }}
                                </div>
                            </td>

                            <td>
                                <span class="count">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            <td>
                                <div class="permissions">
                                    @forelse($role->permissions as $permission)
                                        <span class="permission">
                                            {{ $permission->name }}
                                        </span>
                                    @empty
                                        <span class="muted">
                                            Aucune permission
                                        </span>
                                    @endforelse
                                </div>
                                <div class="permissions-count">
                                    {{ $role->permissions->count() }}
                                    permission(s) attribuée(s)
                                </div>
                            </td>

                            <td>
                                @if($role->name === 'super-admin')
                                    <span class="role-badge protected">
                                        Protégé
                                    </span>
                                @else
                                    <span class="role-badge">
                                        Standard
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">
                                    @if($role->name === 'super-admin')
                                        <span class="muted">
                                            Non modifiable
                                        </span>
                                    @else
                                        <a class="sm" href="{{ route('admin.roles.edit', $role) }}">
                                            Modifier
                                        </a>

                                        @if($role->users_count === 0)
                                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                                onsubmit="return confirm('Confirmer la suppression de ce rôle ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="sm danger" type="submit">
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
                                Aucun rôle trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $roles->links() }}
        </div>

    </div>
@endsection
