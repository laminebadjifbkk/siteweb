@extends('layout.admin')

@section('title', $permission->exists ? 'Modifier une permission' : 'Nouvelle permission')
@section('heading', $permission->exists ? 'Modifier une permission' : 'Créer une permission')
@section('subtitle', 'Configuration des autorisations du système')

@push('styles')
<style>
    .permission-form {max-width:850px}

    .form-section {
        padding:20px;
        border:1px solid var(--line);
        border-radius:10px;
        margin-bottom:18px;
        background:var(--surface);
    }

    .section-title {
        font-size:15px;
        font-weight:650;
        margin:0 0 6px;
    }

    .section-description {
        color:var(--muted);
        font-size:13px;
        margin:0 0 18px;
    }

    .form-field {margin-bottom:18px}
    .form-field:last-child {margin-bottom:0}

    .field-label {
        display:block;
        font-size:13px;
        font-weight:600;
        margin-bottom:7px;
    }

    .permission-input,
    .permission-textarea {
        display:block;
        width:100%;
        padding:11px 12px;
        border:1px solid var(--line);
        border-radius:8px;
        background:var(--bg);
        color:var(--ink);
        font:inherit;
        font-size:13px;
    }

    .permission-input {min-height:42px}

    .permission-textarea {
        min-height:110px;
        resize:vertical;
    }

    .permission-input:focus,
    .permission-textarea:focus {
        outline:none;
        border-color:var(--accent);
    }

    .permission-input[readonly] {
        opacity:.75;
        cursor:not-allowed;
    }

    .field-help {
        color:var(--muted);
        font-size:12px;
        margin-top:6px;
        line-height:1.5;
    }

    .field-error {
        color:var(--bad);
        font-size:12px;
        margin-top:6px;
    }

    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:13px;
    }

    .flash.error {
        background:var(--bad-bg);
        color:var(--bad);
    }

    .field-actions {
        display:flex;
        gap:9px;
        flex-wrap:wrap;
        align-items:center;
    }

    .permission-example {
        padding:12px;
        border:1px dashed var(--line);
        border-radius:8px;
        background:var(--bg);
        color:var(--muted);
        font-size:12px;
        line-height:1.6;
    }

    .permission-example code {
        color:var(--ink);
        font-weight:600;
    }

    @media(max-width:650px) {
        .form-section {padding:14px}
    }
</style>
@endpush

@section('content')
<div class="permission-form">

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

    <form method="POST"
          action="{{ $permission->exists
              ? route('admin.permissions.update', $permission)
              : route('admin.permissions.store') }}">

        @csrf

        @if($permission->exists)
            @method('PUT')
        @endif

        <div class="form-section">
            <h2 class="section-title">Identification</h2>

            <p class="section-description">
                Définissez l'identifiant technique et le libellé de cette autorisation.
            </p>

            <div class="form-field">
                <label class="field-label" for="name">
                    Nom technique
                </label>

                <input class="permission-input"
                       type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $permission->name) }}"
                       placeholder="Exemple : formations.manage"
                       maxlength="125"
                       @readonly($permission->exists)
                       @required(!$permission->exists)>

                <div class="field-help">
                    Format obligatoire à la création : module.action.
                    Utilisez des lettres minuscules, chiffres, tirets et underscores.
                    Ce nom ne peut pas être modifié après création.
                </div>

                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-field">
                <label class="field-label" for="label">
                    Libellé
                </label>

                <input class="permission-input"
                       type="text"
                       id="label"
                       name="label"
                       value="{{ old('label', $permission->detail?->label) }}"
                       placeholder="Exemple : Gérer les formations"
                       maxlength="150"
                       required>

                @error('label')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-section">
            <h2 class="section-title">Classification</h2>

            <p class="section-description">
                Associez cette autorisation à un module fonctionnel.
            </p>

            <div class="form-field">
                <label class="field-label" for="module">
                    Module
                </label>

                <input class="permission-input"
                       type="text"
                       id="module"
                       name="module"
                       value="{{ old('module', $permission->detail?->module) }}"
                       placeholder="Exemple : Formations"
                       maxlength="100"
                       required>

                <div class="field-help">
                    Le module sert au regroupement des permissions dans les interfaces de gestion des rôles.
                </div>

                @error('module')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-field">
                <label class="field-label" for="description">
                    Description
                </label>

                <textarea class="permission-textarea"
                          id="description"
                          name="description"
                          maxlength="2000"
                          placeholder="Décrivez précisément les actions autorisées...">{{ old('description', $permission->detail?->description) }}</textarea>

                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @if(!$permission->exists)
            <div class="permission-example">
                <strong>Exemple :</strong><br>
                Nom technique : <code>formations.manage</code><br>
                Libellé : Gérer les formations<br>
                Module : Formations<br>
                Description : Créer, modifier et supprimer les formations.
            </div>
        @endif

        <div class="field-actions" style="margin-top:18px">
            <button type="submit" class="btn p">
                {{ $permission->exists ? 'Enregistrer les modifications' : 'Créer la permission' }}
            </button>

            <a href="{{ route('admin.permissions.index') }}" class="btn">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
