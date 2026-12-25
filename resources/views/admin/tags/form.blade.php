@extends('layout.admin')

@section('title', $tag->exists ? 'Modifier un mot-clé' : 'Nouveau mot-clé')

@section('heading', $tag->exists ? 'Modifier un mot-clé' : 'Nouveau mot-clé')

@section('subtitle', 'Renseignez les informations du mot-clé en français et en anglais.')

@php
    $translations = $tag->getTranslations('name');
@endphp

@section('content')
<style>
    .tag-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 20px;
        align-items: start;
    }

    .tag-form-card,
    .tag-help-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 22px;
    }

    .tag-form-card h3,
    .tag-help-card h3 {
        margin: 0 0 18px;
        font-size: 16px;
    }

    .tag-field {
        margin-bottom: 20px;
    }

    .tag-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .tag-field input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: var(--surface);
        color: inherit;
        font: inherit;
    }

    .tag-field input:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }

    .tag-help {
        display: block;
        margin-top: 7px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .tag-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .tag-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .tag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: var(--surface);
        color: inherit;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .tag-btn-primary {
        background: var(--accent);
        border-color: var(--accent);
        color: white;
    }

    .tag-help-card {
        font-size: 13px;
        line-height: 1.7;
        color: var(--muted);
    }

    .tag-help-card strong {
        color: inherit;
    }

    @media (max-width: 850px) {
        .tag-form-layout {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="tag-form-layout">
    <div class="tag-form-card">
        <h3>Informations du mot-clé</h3>

        <form method="POST"
              action="{{ $tag->exists
                    ? route('admin.tags.update', $tag)
                    : route('admin.tags.store') }}">

            @csrf

            @if ($tag->exists)
                @method('PUT')
            @endif

            <div class="tag-field">
                <label for="name_fr">Nom en français *</label>

                <input type="text"
                       id="name_fr"
                       name="name_fr"
                       value="{{ old('name_fr', $translations['fr'] ?? '') }}"
                       maxlength="255"
                       required
                       placeholder="Ex. Formation professionnelle">

                @error('name_fr')
                    <div class="tag-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="tag-field">
                <label for="name_en">Nom en anglais</label>

                <input type="text"
                       id="name_en"
                       name="name_en"
                       value="{{ old('name_en', $translations['en'] ?? '') }}"
                       maxlength="255"
                       placeholder="Ex. Vocational training">

                <small class="tag-help">
                    Facultatif. Si ce champ reste vide, le nom français sera utilisé
                    comme valeur anglaise.
                </small>

                @error('name_en')
                    <div class="tag-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="tag-field">
                <label for="slug">Identifiant URL</label>

                <input type="text"
                       id="slug"
                       name="slug"
                       value="{{ old('slug', $tag->slug) }}"
                       maxlength="255"
                       pattern="[A-Za-z0-9_-]*"
                       placeholder="formation-professionnelle">

                <small class="tag-help">
                    Facultatif. Généré automatiquement à partir du nom français
                    si vous le laissez vide.
                </small>

                @error('slug')
                    <div class="tag-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="tag-form-actions">
                <a href="{{ route('admin.tags.index') }}" class="tag-btn">
                    Annuler
                </a>

                <button type="submit" class="tag-btn tag-btn-primary">
                    {{ $tag->exists ? 'Enregistrer les modifications' : 'Créer le mot-clé' }}
                </button>
            </div>
        </form>
    </div>

    <aside class="tag-help-card">
        <h3>À propos des mots-clés</h3>

        <p>
            Les mots-clés permettent de regrouper et de retrouver plus facilement
            les articles de l'ONFP.
        </p>

        <p>
            <strong>Association aux articles :</strong><br>
            Un mot-clé déjà utilisé dans un article ne peut pas être supprimé.
        </p>

        <p>
            <strong>Traductions :</strong><br>
            Les noms français et anglais sont enregistrés séparément.
        </p>

        <p>
            <strong>Identifiant URL :</strong><br>
            Il doit être unique et ne contenir que des lettres, des chiffres,
            des tirets ou des tirets bas.
        </p>
    </aside>
</div>
@endsection
