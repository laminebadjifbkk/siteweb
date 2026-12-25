@extends('layout.admin')

@section('title', 'Administration - Équipe et contacts')
@section('heading', 'Équipe et contacts')
@section('subtitle')
    {{ $contacts->total() }}
    {{ $contacts->total() > 1 ? 'fiches enregistrées' : 'fiche enregistrée' }}
@endsection

@section('actions')
    <a class="btn p" href="{{ route('admin.contacts.create', ['type' => $type]) }}">
        Nouvelle fiche
    </a>
@endsection

@push('styles')
    <style>
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none
        }

        .btn:hover {
            border-color: var(--muted)
        }

        .btn.p {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--line);
            flex-wrap: wrap
        }

        .tab {
            display: inline-block;
            padding: 11px 15px;
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 2px solid transparent
        }

        .tab:hover {
            color: var(--ink)
        }

        .tab.active {
            color: var(--accent);
            border-bottom-color: var(--accent)
        }

        .table-wrap {
            overflow-x: auto
        }

        .contacts-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse
        }

        .contacts-table th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            white-space: nowrap;
            border-bottom: 1px solid var(--line)
        }

        .contacts-table td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            font-size: 14px
        }

        .person {
            display: flex;
            align-items: center;
            gap: 11px
        }

        .person-photo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid var(--line)
        }

        .person-initial {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--muted);
            font-weight: 700
        }

        .person-name {
            font-weight: 600
        }

        .muted {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px
        }

        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap
        }

        .active {
            background: var(--ok-bg);
            color: var(--ok)
        }

        .inactive {
            background: var(--warn-bg);
            color: var(--warn)
        }

        .actions {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
            flex-wrap: wrap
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
            white-space: nowrap
        }

        .sm:hover {
            border-color: var(--muted)
        }

        .sm.danger {
            color: var(--bad)
        }

        .empty {
            text-align: center;
            padding: 34px;
            color: var(--muted)
        }

        .contact-info {
            line-height: 1.5
        }

        .pagination {
            margin-top: 18px
        }

        @media(max-width:700px) {
            .contacts-table {
                min-width: 760px
            }
        }
    </style>
@endpush

@section('content')
    <div class="card">

        @if(session('success'))
            <div class="flash success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash error">
                {{ session('error') }}
            </div>
        @endif

        <div class="tabs">
            <a href="{{ route('admin.contacts.index', ['type' => 'equipe']) }}"
                class="tab {{ $type === 'equipe' ? 'active' : '' }}" @if($type === 'equipe') aria-current="page" @endif>
                Équipe
            </a>

            <a href="{{ route('admin.contacts.index', ['type' => 'contact']) }}"
                class="tab {{ $type === 'contact' ? 'active' : '' }}" @if($type === 'contact') aria-current="page" @endif>
                Contacts institutionnels
            </a>
        </div>

        <div class="table-wrap">
            <table class="contacts-table">
                <thead>
                    <tr>
                        <th>{{ $type === 'equipe' ? 'Membre de l’équipe' : 'Organisme / Contact' }}</th>
                        @if($type === 'equipe')
                            <th>Fonction / Service</th>
                        @else
                            <th>Coordonnées</th>
                        @endif
                        <th>Ordre</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>
                                <div class="person">
                                    @if($contact->photo)
                                        <img class="person-photo" src="{{ asset('storage/' . $contact->photo) }}" alt=""
                                            loading="lazy">
                                    @else
                                        <div class="person-initial">
                                            {{ mb_strtoupper(mb_substr($contact->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div class="person-name">
                                            {{ $contact->name }}
                                        </div>

                                        @if($contact->description)
                                            <div class="muted">
                                                {{ \Illuminate\Support\Str::limit($contact->description, 75) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            @if($type === 'equipe')
                                <td>
                                    <div>{{ $contact->position ?: '-' }}</div>
                                    <div class="muted">
                                        {{ $contact->service ?: 'Aucun service renseigné' }}
                                    </div>
                                </td>
                            @else
                                <td class="contact-info">
                                    <div>{{ $contact->phone ?: 'Aucun téléphone' }}</div>
                                    <div class="muted">
                                        {{ $contact->email ?: 'Aucun e-mail' }}
                                    </div>
                                    @if($contact->address)
                                        <div class="muted">{{ $contact->address }}</div>
                                    @endif
                                </td>
                            @endif

                            <td>{{ $contact->sort_order }}</td>

                            <td>
                                @if($contact->is_active)
                                    <span class="status active">Actif</span>
                                @else
                                    <span class="status inactive">Inactif</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">
                                    <a class="sm" href="{{ route('admin.contacts.show', $contact) }}">
                                        Consulter
                                    </a>
                                    <a class="sm" href="{{ route('admin.contacts.edit', $contact) }}">
                                        Modifier
                                    </a>

                                    <form method="POST" action="{{ route('admin.contacts.toggle', $contact) }}"
                                        onsubmit="return confirm('Confirmer cette opération ?')">
                                        @csrf
                                        @method('PATCH')

                                        <button class="sm {{ $contact->is_active ? 'danger' : '' }}" type="submit">
                                            {{ $contact->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
                                        onsubmit="return confirm('Confirmer la suppression définitive de cette fiche ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="sm danger" type="submit">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        {{ $type === 'equipe'
                        ? 'Aucun membre de l’équipe enregistré.'
                        : 'Aucun contact institutionnel enregistré.' }}

                                        <div style="margin-top:12px">
                                            <a class="btn p" href="{{ route('admin.contacts.create', ['type' => $type]) }}">
                                                Ajouter la première fiche
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contacts->hasPages())
            <div class="pagination">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
@endsection
