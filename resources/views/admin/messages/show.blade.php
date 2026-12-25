@extends('layout.admin')

@section('title', 'Administration - Détail du message')
@section('heading', 'Détail du message')
@section('subtitle', 'Consultation et suivi des échanges avec le correspondant.')

@section('actions')
    <a href="{{ route('admin.messages.index') }}" class="btn sm">
        ← Retour aux messages
    </a>
@endsection

@push('styles')
<style>
    .message-view {
        display: grid;
        gap: 22px;
        max-width: 1100px;
    }

    .message-panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
    }

    .message-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 20px 24px;
        border-bottom: 1px solid var(--line);
    }

    .message-panel-header h3 {
        margin: 0;
        color: var(--ink);
        font-size: 17px;
        font-weight: 700;
    }

    .message-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .message-status.new {
        color: var(--warn);
        background: var(--warn-bg);
    }

    .message-status.read,
    .message-status.sent {
        color: var(--ok);
        background: var(--ok-bg);
    }

    .message-status.pending {
        color: var(--warn);
        background: var(--warn-bg);
    }

    .message-status.failed {
        color: var(--bad);
        background: var(--bad-bg);
    }

    .message-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        padding: 24px;
    }

    .message-info-item {
        min-width: 0;
        padding: 15px 16px;
        border: 1px solid var(--line);
        border-radius: 10px;
    }

    .message-info-label {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .message-info-value {
        display: block;
        color: var(--ink);
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .message-info-value a {
        color: var(--accent);
        text-decoration: none;
    }

    .message-content-section {
        padding: 0 24px 24px;
    }

    .message-section-title {
        margin: 0 0 14px;
        color: var(--ink);
        font-size: 15px;
        font-weight: 700;
    }

    .message-content {
        padding: 20px;
        border: 1px solid var(--line);
        border-radius: 10px;
        color: var(--ink);
        font-size: 14px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .message-consent {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .message-consent .yes {
        color: var(--ok);
    }

    .message-consent .no {
        color: var(--bad);
    }

    .message-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 20px 24px;
        border-top: 1px solid var(--line);
    }

    .message-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 14px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        color: var(--ink);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .message-btn:hover {
        border-color: var(--accent);
        color: var(--accent);
    }

    .message-btn.primary {
        border-color: var(--accent);
        background: var(--accent);
        color: #fff;
    }

    .message-btn.danger {
        color: var(--bad);
        border-color: var(--bad);
    }

    .message-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .message-actions form {
        margin: 0;
    }

    .message-actions .spacer {
        flex: 1;
    }

    .reply-form {
        padding: 24px;
    }

    .reply-field {
        display: grid;
        gap: 8px;
        margin-bottom: 18px;
    }

    .reply-field label {
        color: var(--ink);
        font-size: 13px;
        font-weight: 700;
    }

    .reply-field input,
    .reply-field textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        color: var(--ink);
        font: inherit;
        font-size: 14px;
    }

    .reply-field textarea {
        min-height: 190px;
        resize: vertical;
        line-height: 1.7;
    }

    .reply-field input:focus,
    .reply-field textarea:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
    }

    .reply-help {
        color: var(--muted);
        font-size: 12px;
    }

    .reply-error {
        color: var(--bad);
        font-size: 12px;
    }

    .reply-history {
        display: grid;
        gap: 16px;
        padding: 24px;
    }

    .reply-item {
        border: 1px solid var(--line);
        border-radius: 10px;
        overflow: hidden;
    }

    .reply-item-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px 18px;
        background: var(--surface);
        border-bottom: 1px solid var(--line);
    }

    .reply-item-header strong {
        color: var(--ink);
        font-size: 13px;
    }

    .reply-meta {
        color: var(--muted);
        font-size: 12px;
    }

    .reply-item-body {
        padding: 18px;
    }

    .reply-item-body p {
        margin: 0 0 12px;
        color: var(--ink);
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .reply-error-detail {
        margin-top: 12px;
        padding: 12px;
        border-radius: 8px;
        background: var(--bad-bg);
        color: var(--bad);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .reply-empty {
        padding: 25px;
        border: 1px dashed var(--line);
        border-radius: 10px;
        color: var(--muted);
        text-align: center;
        font-size: 13px;
    }

    .reply-retry {
        margin-top: 14px;
    }

    .flash {
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .flash.success {
        background: var(--ok-bg);
        color: var(--ok);
    }

    .flash.error {
        background: var(--bad-bg);
        color: var(--bad);
    }

    @media (max-width: 700px) {
        .message-info-grid {
            grid-template-columns: 1fr;
            padding: 16px;
            gap: 12px;
        }

        .message-panel-header,
        .message-actions,
        .reply-form,
        .reply-history {
            padding: 16px;
        }

        .message-content-section {
            padding: 0 16px 16px;
        }

        .message-actions .spacer {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="message-view">

    @if (session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="flash error">
            <ul style="margin:0;padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informations du message reçu --}}
    <section class="message-panel">
        <div class="message-panel-header">
            <h3>Informations du message</h3>

            @if ($message->status === 'repondu')
                <span class="message-status sent">✓ Répondu</span>
            @elseif ($message->read_at)
                <span class="message-status read">✓ Message lu</span>
            @else
                <span class="message-status new">● Nouveau message</span>
            @endif
        </div>

        <div class="message-info-grid">
            <div class="message-info-item">
                <span class="message-info-label">Expéditeur</span>
                <span class="message-info-value">{{ $message->name }}</span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Adresse e-mail</span>
                <span class="message-info-value">
                    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                </span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Téléphone</span>
                <span class="message-info-value">
                    @if ($message->phone)
                        <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                    @else
                        Non renseigné
                    @endif
                </span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Objet</span>
                <span class="message-info-value">{{ ucfirst($message->subject) }}</span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Date de réception</span>
                <span class="message-info-value">
                    {{ $message->created_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                </span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Consentement</span>
                <span class="message-info-value message-consent">
                    @if ($message->consent)
                        <span class="yes">✓ Accord donné</span>
                    @else
                        <span class="no">✕ Non renseigné</span>
                    @endif
                </span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Pris en charge par</span>
                <span class="message-info-value">
                    {{ $message->reader?->name ?? 'Non encore consulté' }}
                </span>
            </div>

            <div class="message-info-item">
                <span class="message-info-label">Date de lecture</span>
                <span class="message-info-value">
                    {{ $message->read_at?->format('d/m/Y à H:i') ?? 'Non encore consulté' }}
                </span>
            </div>
        </div>

        <div class="message-content-section">
            <h4 class="message-section-title">Contenu du message reçu</h4>
            <div class="message-content">{!! nl2br(e($message->message)) !!}</div>
        </div>

        <div class="message-actions">
            <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">
                @csrf
                @method('PATCH')

                <button type="submit" class="message-btn">
                    @if ($message->read_at)
                        ↩ Marquer comme non lu
                    @else
                        ✓ Marquer comme lu
                    @endif
                </button>
            </form>

            <span class="spacer"></span>

            <form method="POST"
                  action="{{ route('admin.messages.destroy', $message) }}"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer définitivement ce message et son historique de réponses ?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="message-btn danger">
                    🗑 Supprimer
                </button>
            </form>
        </div>
    </section>

    {{-- Formulaire de réponse --}}
    <section class="message-panel">
        <div class="message-panel-header">
            <h3>Rédiger une réponse</h3>
            <span class="reply-meta">Destinataire : {{ $message->email }}</span>
        </div>

        <form method="POST"
              action="{{ route('admin.messages.replies.store', $message) }}"
              class="reply-form">
            @csrf

            <div class="reply-field">
                <label for="reply-recipient">Destinataire</label>
                <input id="reply-recipient"
                       type="email"
                       value="{{ $message->email }}"
                       disabled>
                <span class="reply-help">
                    La réponse sera envoyée à l'adresse utilisée lors de l'envoi du message.
                </span>
            </div>

            <div class="reply-field">
                <label for="reply-subject">Objet de la réponse</label>
                <input id="reply-subject"
                       type="text"
                       name="subject"
                       maxlength="255"
                       required
                       value="{{ old('subject', 'Re: ' . $message->subject) }}">
                @error('subject')
                    <span class="reply-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="reply-field">
                <label for="reply-body">Votre réponse</label>
                <textarea id="reply-body"
                          name="body"
                          maxlength="30000"
                          required
                          placeholder="Rédigez votre réponse au correspondant...">{{ old('body') }}</textarea>
                @error('body')
                    <span class="reply-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="message-btn primary"
                    onclick="return confirm('Confirmer l’envoi de cette réponse par e-mail ?')">
                ✉ Envoyer la réponse
            </button>
        </form>
    </section>

    {{-- Historique des réponses --}}
    <section class="message-panel">
        <div class="message-panel-header">
            <h3>Historique des échanges</h3>
            <span class="reply-meta">
                {{ $message->replies->count() }}
                réponse(s) enregistrée(s)
            </span>
        </div>

        <div class="reply-history">
            @forelse ($message->replies->sortByDesc('created_at') as $reply)
                <article class="reply-item">
                    <div class="reply-item-header">
                        <div>
                            <strong>
                                {{ $reply->user?->name ?? 'Utilisateur supprimé' }}
                            </strong>
                            <div class="reply-meta">
                                {{ $reply->created_at?->format('d/m/Y à H:i') }}
                            </div>
                        </div>

                        @if ($reply->status === 'envoye')
                            <span class="message-status sent">✓ Envoyé</span>
                        @elseif ($reply->status === 'echec')
                            <span class="message-status failed">✕ Échec</span>
                        @else
                            <span class="message-status pending">◷ En attente</span>
                        @endif
                    </div>

                    <div class="reply-item-body">
                        <p><strong>Destinataire :</strong> {{ $reply->recipient_email }}</p>
                        <p><strong>Objet :</strong> {{ $reply->subject }}</p>
                        <p><strong>Contenu :</strong></p>
                        <p>{!! nl2br(e($reply->body)) !!}</p>

                        @if ($reply->sent_at)
                            <p class="reply-meta">
                                Envoyé le {{ $reply->sent_at->format('d/m/Y à H:i:s') }}
                            </p>
                        @endif

                        @if ($reply->status === 'echec')
                            <div class="reply-error-detail">
                                L'envoi a échoué. Le contenu de cette réponse est conservé.
                            </div>

                            <form class="reply-retry"
                                  method="POST"
                                  action="{{ route('admin.messages.replies.retry', [$message, $reply]) }}"
                                  onsubmit="return confirm('Voulez-vous réessayer l’envoi de cette réponse ?')">
                                @csrf
                                <button type="submit" class="message-btn">
                                    ↻ Réessayer l'envoi
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="reply-empty">
                    Aucune réponse n'a encore été enregistrée pour ce message.
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
