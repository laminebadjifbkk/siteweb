@extends('layout.admin')

@section('title', $role->exists ? 'Modifier un rôle' : 'Nouveau rôle')
@section('heading', $role->exists ? 'Modifier un rôle' : 'Créer un rôle')
@section('subtitle', 'Configuration des rôles et des autorisations')

@push('styles')
    <style>
        .role-form {
            max-width: 1050px
        }

        .form-section {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 10px;
            margin-bottom: 18px;
            background: var(--surface);
        }

        .section-title {
            font-size: 15px;
            font-weight: 650;
            margin: 0 0 6px;
        }

        .section-description {
            color: var(--muted);
            font-size: 13px;
            margin: 0 0 16px;
        }

        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .role-input {
            width: 100%;
            max-width: 480px;
            height: 42px;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--bg);
            color: var(--ink);
            font: inherit;
        }

        .field-help {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .field-error {
            color: var(--bad);
            font-size: 12px;
            margin-top: 6px;
        }

        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .permission-group {
            border: 1px solid var(--line);
            border-radius: 9px;
            overflow: hidden;
        }

        .permission-group-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: var(--bg);
            border-bottom: 1px solid var(--line);
        }

        .permission-group-title {
            font-size: 13px;
            font-weight: 650;
        }

        .permission-group-body {
            padding: 12px;
            display: grid;
            gap: 11px;
        }

        .permission-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 13px;
            cursor: pointer;
        }

        .permission-item input {
            margin-top: 3px;
            accent-color: var(--accent);
        }

        .permission-name {
            font-weight: 600
        }

        .permission-description {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 2px;
        }

        .permission-reserved {
            padding: 10px;
            border-radius: 7px;
            background: var(--warn-bg);
            color: var(--warn);
            font-size: 12px;
            margin-top: 4px;
        }

        .permission-toolbar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 31px;
            padding: 5px 10px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-size: 12px;
            cursor: pointer;
        }

        .sm:hover {
            border-color: var(--muted)
        }

        .flash {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .flash.error {
            background: var(--bad-bg);
            color: var(--bad)
        }

        .field-actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
            align-items: center;
        }

        @media(max-width:720px) {
            .permissions-grid {
                grid-template-columns: 1fr
            }

            .form-section {
                padding: 13px
            }
        }
    </style>
@endpush

@section('content')
    @php
        $selectedPermissions = old(
            'permissions',
            $selectedPermissions ?? []
        );
    @endphp

    <div class="role-form">

        @if($errors->any())
            <div class="flash error">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul style="margin:7px 0 0 18px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $role->exists
        ? route('admin.roles.update', $role)
        : route('admin.roles.store') }}">

            @csrf

            @if($role->exists)
                @method('PUT')
            @endif

            <div class="form-section">
                <h2 class="section-title">Informations du rôle</h2>
                <p class="section-description">
                    Définissez un identifiant unique pour ce rôle.
                </p>

                <label class="field-label" for="name">
                    Identifiant du rôle
                </label>

                <input class="role-input" type="text" id="name" name="name" value="{{ old('name', $role->name) }}"
                    placeholder="Exemple : responsable-communication" maxlength="100" required>

                <div class="field-help">
                    Lettres minuscules, chiffres, tirets et underscores uniquement.
                </div>

                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-section">
                <h2 class="section-title">Attribution des permissions</h2>

                <p class="section-description">
                    Sélectionnez les autorisations que les utilisateurs possédant
                    ce rôle pourront exercer.
                </p>

                <div class="permission-toolbar">
                    <button type="button" class="sm" id="select-all">
                        Tout sélectionner
                    </button>

                    <button type="button" class="sm" id="deselect-all">
                        Tout désélectionner
                    </button>
                </div>

                <div class="permissions-grid">

                    @foreach($permissions as $group => $groupPermissions)
                        <section class="permission-group">
                            <div class="permission-group-header">
                                <span class="permission-group-title">
                                    {{ $group }}
                                </span>

                                <span class="field-help">
                                    {{ count($groupPermissions) }} permission(s)
                                </span>
                            </div>

                            <div class="permission-group-body">

                                @foreach($groupPermissions as $permission)

                                    @php
                                        $permissionLabel = $permission->detail?->label
                                            ?? $permission->name;

                                        $permissionDescription = $permission->detail?->description
                                            ?? 'Aucune description renseignée.';
                                    @endphp

                                    @if($permission->name === 'roles.manage')

                                        <div>
                                            <label class="permission-item">
                                                <input type="checkbox" disabled>

                                                <span>
                                                    <span class="permission-name">
                                                        {{ $permissionLabel }}
                                                    </span>

                                                    <span class="permission-description">
                                                        {{ $permissionDescription }}
                                                    </span>

                                                    <span class="permission-description">
                                                        {{ $permission->name }}
                                                    </span>
                                                </span>
                                            </label>

                                            <div class="permission-reserved">
                                                Permission réservée au super-administrateur.
                                                Elle ne peut pas être attribuée à ce rôle.
                                            </div>
                                        </div>

                                    @else

                                        <label class="permission-item">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                                class="permission-checkbox" @checked(in_array($permission->name, $selectedPermissions, true))>

                                            <span>
                                                <span class="permission-name">
                                                    {{ $permissionLabel }}
                                                </span>

                                                <span class="permission-description">
                                                    {{ $permissionDescription }}
                                                </span>

                                                <span class="permission-description">
                                                    {{ $permission->name }}
                                                </span>
                                            </span>
                                        </label>

                                    @endif

                                @endforeach

                            </div>
                        </section>
                    @endforeach

                </div>
            </div>

            <div class="field-actions">
                <button type="submit" class="btn p">
                    {{ $role->exists ? 'Enregistrer les modifications' : 'Créer le rôle' }}
                </button>

                <a href="{{ route('admin.roles.index') }}" class="btn">
                    Annuler
                </a>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkboxes = document.querySelectorAll('.permission-checkbox');

            document.getElementById('select-all')?.addEventListener('click', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = true;
                });
            });

            document.getElementById('deselect-all')?.addEventListener('click', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = false;
                });
            });
        });
    </script>
@endpush
