@php
    $campaign = $campaign ?? null;
@endphp

<form method="POST" action="{{ $action }}" class="newsletter-form">
    @csrf

    @if (($method ?? 'POST') === 'PUT')
        @method('PUT')
    @endif

    <div class="form-group">
        <label for="subject">Objet de la campagne *</label>
        <input
            type="text"
            id="subject"
            name="subject"
            maxlength="255"
            required
            value="{{ old('subject', $campaign?->subject) }}"
            placeholder="Ex. : Les actualités de l'ONFP"
        >
        @error('subject')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="preheader">Texte d'aperçu</label>
        <input
            type="text"
            id="preheader"
            name="preheader"
            maxlength="255"
            value="{{ old('preheader', $campaign?->preheader) }}"
            placeholder="Une courte introduction visible dans la boîte mail"
        >
        @error('preheader')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="html_body">Contenu HTML de l'e-mail *</label>
        <textarea
            id="html_body"
            name="html_body"
            rows="18"
            required
            placeholder="Rédigez ici le contenu HTML de votre campagne."
        >{{ old('html_body', $campaign?->html_body) }}</textarea>
        @error('html_body')
            <small class="field-error">{{ $message }}</small>
        @enderror
        <small class="form-help">
            Ce contenu sera intégré au modèle d'e-mail de la newsletter.
            Utilisez uniquement du HTML maîtrisé.
        </small>
    </div>

    <div class="form-group">
        <label for="text_body">Version texte (facultative)</label>
        <textarea
            id="text_body"
            name="text_body"
            rows="8"
            placeholder="Version texte destinée aux logiciels de messagerie qui n'affichent pas le HTML."
        >{{ old('text_body', $campaign?->text_body) }}</textarea>
        @error('text_body')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">
            {{ ($method ?? 'POST') === 'PUT' ? 'Enregistrer les modifications' : 'Créer le brouillon' }}
        </button>

        @if ($campaign)
            <a href="{{ route('admin.newsletter.show', $campaign) }}" class="btn sm">
                Annuler
            </a>
        @else
            <a href="{{ route('admin.newsletter.index') }}" class="btn sm">
                Annuler
            </a>
        @endif
    </div>
</form>

<style>
    .newsletter-form {
        max-width: 1050px;
    }

    .newsletter-form .form-group {
        margin-bottom: 22px;
    }

    .newsletter-form label {
        display: block;
        margin-bottom: 8px;
        color: var(--ink);
        font-weight: 700;
    }

    .newsletter-form input,
    .newsletter-form textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        color: var(--ink);
        font: inherit;
    }

    .newsletter-form textarea {
        resize: vertical;
        line-height: 1.6;
    }

    .newsletter-form input:focus,
    .newsletter-form textarea:focus {
        outline: 2px solid var(--accent);
        outline-offset: 2px;
    }

    .newsletter-form .form-help {
        display: block;
        margin-top: 7px;
        color: var(--muted);
    }

    .newsletter-form .field-error {
        display: block;
        margin-top: 6px;
        color: var(--bad);
    }

    .newsletter-form .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
</style>
