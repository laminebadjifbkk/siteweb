@extends('layout.admin')

@section('title', 'Administration - Détail de la fiche')
@section('heading', $contact->name)
@section('subtitle')
    {{ $contact->type === 'equipe' ? 'Fiche détaillée du membre de l’équipe' : 'Fiche détaillée du contact institutionnel' }}
@endsection

@section('actions')
    <a class="btn" href="{{ route('admin.contacts.index', ['type' => $contact->type]) }}">
        ← Retour à la liste
    </a>

    <a class="btn p" href="{{ route('admin.contacts.edit', $contact) }}">
        Modifier la fiche
    </a>
@endsection

@push('styles')
<style>
    .detail-layout {
        display:grid;
        grid-template-columns:minmax(0, 1.6fr) minmax(260px, .8fr);
        gap:20px;
        align-items:start;
    }

    .detail-card {
        background:var(--surface);
        border:1px solid var(--line);
        border-radius:12px;
        padding:22px;
    }

    .profile {
        display:flex;
        align-items:center;
        gap:20px;
        padding-bottom:22px;
        border-bottom:1px solid var(--line);
        margin-bottom:20px;
    }

    .profile-photo {
        width:112px;
        height:112px;
        object-fit:cover;
        border-radius:14px;
        border:1px solid var(--line);
        flex-shrink:0;
    }

    .profile-initial {
        width:112px;
        height:112px;
        border-radius:14px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:var(--surface);
        border:1px solid var(--line);
        color:var(--accent);
        font-size:38px;
        font-weight:700;
        flex-shrink:0;
    }

    .profile h2 {
        margin:0 0 7px;
        font-size:22px;
        color:var(--ink);
    }

    .profile-position {
        color:var(--muted);
        font-size:14px;
        line-height:1.6;
    }

    .section-title {
        font-size:15px;
        font-weight:700;
        color:var(--ink);
        margin:0 0 16px;
    }

    .info-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:18px;
    }

    .info-item {
        min-width:0;
    }

    .info-label {
        display:block;
        color:var(--muted);
        font-size:12px;
        margin-bottom:6px;
    }

    .info-value {
        color:var(--ink);
        font-size:14px;
        font-weight:500;
        overflow-wrap:anywhere;
        line-height:1.6;
    }

    .description {
        color:var(--ink);
        font-size:14px;
        line-height:1.8;
        white-space:pre-line;
        overflow-wrap:anywhere;
    }

    .status {
        display:inline-block;
        padding:5px 11px;
        border-radius:20px;
        font-size:12px;
        font-weight:700;
    }

    .status.active {
        background:var(--ok-bg);
        color:var(--ok);
    }

    .status.inactive {
        background:var(--warn-bg);
        color:var(--warn);
    }

    .side-list {
        display:grid;
        gap:16px;
    }

    .side-item {
        padding-bottom:13px;
        border-bottom:1px solid var(--line);
    }

    .side-item:last-child {
        border-bottom:0;
        padding-bottom:0;
    }

    .side-label {
        display:block;
        color:var(--muted);
        font-size:12px;
        margin-bottom:5px;
    }

    .side-value {
        color:var(--ink);
        font-size:14px;
        font-weight:600;
        overflow-wrap:anywhere;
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
        text-decoration:none;
        cursor:pointer;
    }

    .btn.p {
        background:var(--accent);
        border-color:var(--accent);
        color:#fff;
    }

    .btn:hover {
        border-color:var(--muted);
    }

    @media(max-width:800px) {
        .detail-layout {
            grid-template-columns:1fr;
        }
    }

    @media(max-width:520px) {
        .profile {
            align-items:flex-start;
            flex-direction:column;
        }

        .info-grid {
            grid-template-columns:1fr;
        }

        .detail-card {
            padding:16px;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-layout">

    <div class="detail-card">

        <div class="profile">
            @if($contact->photo)
                <img
                    class="profile-photo"
                    src="{{ asset('storage/' . $contact->photo) }}"
                    alt="Photo de {{ $contact->name }}"
                >
            @else
                <div class="profile-initial">
                    {{ mb_strtoupper(mb_substr($contact->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2>{{ $contact->name }}</h2>

                @if($contact->position)
                    <div class="profile-position">
                        {{ $contact->position }}
                    </div>
                @endif

                @if($contact->service)
                    <div class="profile-position">
                        {{ $contact->service }}
                    </div>
                @endif

                <div style="margin-top:10px">
                    <span class="status {{ $contact->is_active ? 'active' : 'inactive' }}">
                        {{ $contact->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
            </div>
        </div>

        <h3 class="section-title">Informations générales</h3>

        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Type de fiche</span>
                <div class="info-value">
                    {{ $contact->type === 'equipe' ? 'Membre de l’équipe' : 'Contact institutionnel' }}
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Fonction</span>
                <div class="info-value">{{ $contact->position ?: 'Non renseignée' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Service</span>
                <div class="info-value">{{ $contact->service ?: 'Non renseigné' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Ordre d’affichage</span>
                <div class="info-value">{{ $contact->sort_order }}</div>
            </div>
        </div>

        @if($contact->description)
            <div style="margin-top:28px">
                <h3 class="section-title">Présentation et description</h3>

                <div class="description">{{ $contact->description }}</div>
            </div>
        @endif
    </div>

    <div class="detail-card">
        <h3 class="section-title">Coordonnées</h3>

        <div class="side-list">
            <div class="side-item">
                <span class="side-label">Adresse e-mail</span>
                <div class="side-value">
                    @if($contact->email)
                        <a href="mailto:{{ $contact->email }}" style="color:var(--accent)">
                            {{ $contact->email }}
                        </a>
                    @else
                        Non renseignée
                    @endif
                </div>
            </div>

            <div class="side-item">
                <span class="side-label">Téléphone</span>
                <div class="side-value">
                    @if($contact->phone)
                        <a href="tel:{{ $contact->phone }}" style="color:var(--accent)">
                            {{ $contact->phone }}
                        </a>
                    @else
                        Non renseigné
                    @endif
                </div>
            </div>

            <div class="side-item">
                <span class="side-label">Adresse</span>
                <div class="side-value">
                    {{ $contact->address ?: 'Non renseignée' }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
