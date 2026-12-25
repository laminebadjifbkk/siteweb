@extends('layout.admin')

@section('title', $page->exists ? 'Modifier une page institutionnelle' : 'Nouvelle page institutionnelle')

@section('heading', $page->exists ? 'Modifier une page institutionnelle' : 'Nouvelle page institutionnelle')

@section('subtitle', 'Rédigez et gérez les contenus institutionnels en français et en anglais.')

@php
    $fields = [
        'title' => $page->getTranslations('title'),
        'slug' => $page->getTranslations('slug'),
        'excerpt' => $page->getTranslations('excerpt'),
        'content' => $page->getTranslations('content'),
        'meta_title' => $page->getTranslations('meta_title'),
        'meta_description' => $page->getTranslations('meta_description'),
    ];

    $locales = ['fr' => 'Français', 'en' => 'Anglais'];
@endphp

@section('content')
<style>
    .page-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 280px;
        gap: 20px;
        align-items: start;
    }

    .page-form-card,
    .page-help-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 22px;
    }

    .page-form-card h3,
    .page-help-card h3 {
        margin: 0 0 18px;
        font-size: 16px;
    }

    .page-language {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--line);
    }

    .page-language:last-of-type {
        border-bottom: 0;
    }

    .page-language h4 {
        margin: 0 0 18px;
        font-size: 14px;
        color: var(--accent);
    }

    .page-field {
        margin-bottom: 18px;
    }

    .page-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .page-field input,
    .page-field textarea,
    .page-field select {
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

    .page-field textarea {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .page-field textarea.page-content {
        min-height: 300px;
    }

    .page-field input:focus,
    .page-field textarea:focus,
    .page-field select:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }

    .page-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .page-help {
        display: block;
        margin-top: 7px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .page-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .page-btn {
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

    .page-btn-primary {
        background: var(--accent);
        border-color: var(--accent);
        color: white;
    }

    .page-help-card {
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .page-help-card strong {
        color: inherit;
    }

    @media (max-width: 850px) {
        .page-form-layout {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-form-layout">
    <div class="page-form-card">
        <h3>Contenu de la page</h3>

        <form method="POST"
              action="{{ $page->exists
                    ? route('admin.pages.update', $page)
                    : route('admin.pages.store') }}">

            @csrf

            @if ($page->exists)
                @method('PUT')
            @endif

            @foreach ($locales as $locale => $language)
                <section class="page-language">
                    <h4>{{ $language }}</h4>

                    <div class="page-field">
                        <label for="title_{{ $locale }}">Titre {{ $locale === 'fr' ? '*' : '' }}</label>

                        <input
                            type="text"
                            id="title_{{ $locale }}"
                            name="title_{{ $locale }}"
                            value="{{ old('title_'.$locale, $fields['title'][$locale] ?? '') }}"
                            maxlength="255"
                            {{ $locale === 'fr' ? 'required' : '' }}
                            placeholder="Titre de la page">

                        @error('title_'.$locale)
                            <div class="page-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="page-field">
                        <label for="slug_{{ $locale }}">Identifiant URL</label>

                        <input
                            type="text"
                            id="slug_{{ $locale }}"
                            name="slug_{{ $locale }}"
                            value="{{ old('slug_'.$locale, $fields['slug'][$locale] ?? '') }}"
                            maxlength="255"
                            placeholder="exemple-de-page">

                        <small class="page-help">
                            Facultatif. Généré automatiquement à partir du titre.
                        </small>

                        @error('slug_'.$locale)
                            <div class="page-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="page-field">
                        <label for="excerpt_{{ $locale }}">Résumé</label>

                        <textarea
                            id="excerpt_{{ $locale }}"
                            name="excerpt_{{ $locale }}"
                            rows="3"
                            placeholder="Résumé de présentation de la page">{{ old('excerpt_'.$locale, $fields['excerpt'][$locale] ?? '') }}</textarea>

                        @error('excerpt_'.$locale)
                            <div class="page-error">{{ $message }}</div>
                        @enderror
                    </div>

                                        <div class="page-field">
                        @include('admin.components.rich-editor', [
                            'id' => 'page_content_' . $locale,
                            'name' => 'content_' . $locale,
                            'inputId' => 'page_content_' . $locale . '_input',
                            'value' => \App\Support\HtmlContentSanitizer::clean(
                                old('content_' . $locale, $fields['content'][$locale] ?? '')
                            ),
                            'label' => 'Contenu ' . $language . ($locale === 'fr' ? ' *' : ''),
                            'placeholder' => 'Rédigez le contenu de la page...',
                            'required' => $locale === 'fr',
                            'stats' => false,
                        ])

                        @error('content_'.$locale)
                            <div class="page-error">{{ $message }}</div>
                        @enderror
                    </div>
                </section>
            @endforeach

            <h3>Référencement naturel (SEO)</h3>

            @foreach ($locales as $locale => $language)
                <section class="page-language">
                    <h4>{{ $language }}</h4>

                    <div class="page-field">
                        <label for="meta_title_{{ $locale }}">Titre SEO</label>

                        <input
                            type="text"
                            id="meta_title_{{ $locale }}"
                            name="meta_title_{{ $locale }}"
                            maxlength="255"
                            value="{{ old('meta_title_'.$locale, $fields['meta_title'][$locale] ?? '') }}">

                        @error('meta_title_'.$locale)
                            <div class="page-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="page-field">
                        <label for="meta_description_{{ $locale }}">Description SEO</label>

                        <textarea
                            id="meta_description_{{ $locale }}"
                            name="meta_description_{{ $locale }}"
                            rows="3"
                            maxlength="500">{{ old('meta_description_'.$locale, $fields['meta_description'][$locale] ?? '') }}</textarea>

                        @error('meta_description_'.$locale)
                            <div class="page-error">{{ $message }}</div>
                        @enderror
                    </div>
                </section>
            @endforeach

            <div class="page-field">
                <label for="status">Statut de publication *</label>

                <select id="status" name="status" required>
                    <option value="draft"
                        @selected(old('status', $page->status ?: 'draft') === 'draft')>
                        Brouillon
                    </option>

                    <option value="published"
                        @selected(old('status', $page->status ?: 'draft') === 'published')>
                        Publié
                    </option>
                </select>

                @error('status')
                    <div class="page-error">{{ $message }}</div>
                @enderror

                <small class="page-help">
                    Une page publiée est enregistrée avec sa date de publication.
                </small>
            </div>

            <div class="page-form-actions">
                <a href="{{ route('admin.pages.index') }}" class="page-btn">
                    Annuler
                </a>

                <button type="submit" class="page-btn page-btn-primary">
                    {{ $page->exists ? 'Enregistrer les modifications' : 'Créer la page' }}
                </button>
            </div>
        </form>
    </div>

    <aside class="page-help-card">
        <h3>À propos des pages</h3>

        <p>
            Ce module permet de gérer les contenus institutionnels de l'ONFP
            indépendamment des articles d'actualité.
        </p>

        <p>
            <strong>Langues :</strong><br>
            Les contenus français et anglais sont enregistrés séparément.
        </p>

        <p>
            <strong>Identifiant URL :</strong><br>
            Chaque langue possède son propre identifiant.
        </p>

        <p>
            <strong>Publication :</strong><br>
            Un brouillon reste non publié. Une page publiée est enregistrée
            avec sa date de publication.
        </p>

        <p>
            <strong>SEO :</strong><br>
            Les titres et descriptions SEO peuvent être renseignés pour
            chaque langue.
        </p>

        <p>
            <strong>Contenu :</strong><br>
            Cette première version utilise des zones de texte simples.
            L'éditeur riche sera intégré séparément après validation.
        </p>
    </aside>
</div>
@endsection
