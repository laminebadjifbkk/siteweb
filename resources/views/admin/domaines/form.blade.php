@extends('layout.admin')

@section('title', $domaine->exists ? 'Administration - Modifier une rubrique' : 'Administration - Nouvelle rubrique')
@section('heading', $domaine->exists ? 'Modifier la rubrique' : 'Nouvelle rubrique')
@section('subtitle', 'Gestion des rubriques du site institutionnel')

@section('actions')
    <a class="btn" href="{{ route('admin.domaines.index') }}">
        Retour à la liste
    </a>
    <button class="btn p" type="submit" form="domaine-form">
        Enregistrer
    </button>
@endsection

@push('styles')
<style>
    .layout {
        display:grid;
        grid-template-columns:minmax(0,1fr) 280px;
        gap:18px;
        align-items:start;
    }
    .col {display:grid;gap:16px;min-width:0}
    .card>h2 {
        font-size:15px;
        margin-bottom:14px;
    }
    .f {
        display:grid;
        gap:6px;
        margin-bottom:14px;
    }
    .f:last-child {margin-bottom:0}
    label {
        font-size:14px;
        font-weight:600;
    }
    .hint {
        font-size:12px;
        color:var(--muted);
        font-weight:400;
        line-height:1.5;
    }
    .field {
        width:100%;
        min-width:0;
        font:inherit;
        color:var(--ink);
        background:var(--bg);
        border:1px solid var(--line);
        border-radius:8px;
        padding:9px 12px;
    }
    .field:focus {
        outline:2px solid var(--accent);
        outline-offset:-1px;
        border-color:transparent;
    }
    .error {
        color:var(--bad);
        font-size:12px;
    }
    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:14px;
        background:var(--bad-bg);
        color:var(--bad);
    }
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
    .btn.p {
        background:var(--accent);
        border-color:var(--accent);
        color:#fff;
    }
    .help-card {
        font-size:13px;
        color:var(--muted);
        line-height:1.7;
    }
    .bottom-actions {
        display:flex;
        justify-content:flex-end;
        gap:8px;
        flex-wrap:wrap;
    }
    @media(max-width:750px) {
        .layout {grid-template-columns:1fr}
    }
</style>
@endpush

@section('content')
@php
    $translations = $domaine->getTranslations('name');
@endphp

<form id="domaine-form"
      method="POST"
      action="{{ $domaine->exists
          ? route('admin.domaines.update', $domaine)
          : route('admin.domaines.store') }}">

    @csrf

    @if($domaine->exists)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="flash">
            Certains champs nécessitent une correction.
            Vérifie les informations signalées.
        </div>
    @endif

    <div class="layout">

        <div class="col">

            <div class="card">
                <h2>Informations générales</h2>

                <div class="f">
                    <label for="name_fr">Nom de la rubrique en français *</label>
                    <input class="field"
                           type="text"
                           id="name_fr"
                           name="name_fr"
                           value="{{ old('name_fr', $translations['fr'] ?? '') }}"
                           maxlength="255"
                           required>
                    @error('name_fr')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="f">
                    <label for="name_en">Nom de la rubrique en anglais</label>
                    <input class="field"
                           type="text"
                           id="name_en"
                           name="name_en"
                           value="{{ old('name_en', $translations['en'] ?? '') }}"
                           maxlength="255">
                    <span class="hint">
                        Facultatif. Si ce champ reste vide, le nom français sera utilisé.
                    </span>
                    @error('name_en')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="f">
                    <label for="slug">Identifiant URL</label>
                    <input class="field"
                           type="text"
                           id="slug"
                           name="slug"
                           value="{{ old('slug', $domaine->slug) }}"
                           maxlength="255"
                           pattern="[A-Za-z0-9_-]*">
                    <span class="hint">
                        Facultatif. Exemple : actualites, communiques,
                        rapports-et-publications.
                        Généré automatiquement si laissé vide.
                    </span>
                    @error('slug')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="bottom-actions">
                <a class="btn" href="{{ route('admin.domaines.index') }}">
                    Annuler
                </a>
                <button class="btn p" type="submit">
                    Enregistrer la rubrique
                </button>
            </div>

        </div>

        <div class="col">
            <div class="card help-card">
                <h2>À propos des rubriques</h2>

                <p>
                    Les rubriques permettent de classer les actualités
                    et les publications de l'ONFP.
                </p>

                <p>
                    Une rubrique déjà associée à un ou plusieurs articles
                    ne peut pas être supprimée.
                </p>

                <p>
                    Le changement de nom ne modifie pas automatiquement
                    l'identifiant URL existant.
                </p>
            </div>
        </div>

    </div>
</form>
@endsection
