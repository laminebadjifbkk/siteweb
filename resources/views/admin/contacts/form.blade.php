@extends('layout.admin')

@section('title', $contact->exists ? 'Administration - Modifier une fiche' : 'Administration - Nouvelle fiche')
@section('heading', $contact->exists ? 'Modifier une fiche' : 'Nouvelle fiche')
@section('subtitle', 'Gestion de l’équipe et des contacts institutionnels')

@section('actions')
    <a class="btn" href="{{ route('admin.contacts.index', ['type' => $contact->type]) }}">
        Retour à la liste
    </a>
    <button class="btn p" type="submit" form="contact-form">
        Enregistrer
    </button>
@endsection

@push('styles')
<style>
    .layout {
        display:grid;
        grid-template-columns:minmax(0,1fr) 300px;
        gap:18px;
        align-items:start
    }
    .col {display:grid;gap:16px;min-width:0}
    .card>h2 {font-size:15px;margin-bottom:14px}
    .f {display:grid;gap:6px;margin-bottom:14px}
    .f:last-child {margin-bottom:0}
    .grid-2 {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:12px
    }
    label,.lb {font-size:14px;font-weight:600}
    .hint {font-size:12px;color:var(--muted);font-weight:400}
    .field {
        width:100%;
        min-width:0;
        font:inherit;
        color:var(--ink);
        background:var(--bg);
        border:1px solid var(--line);
        border-radius:8px;
        padding:9px 12px
    }
    .field:focus {
        outline:2px solid var(--accent);
        outline-offset:-1px;
        border-color:transparent
    }
    textarea.field {resize:vertical;min-height:110px}
    .error {color:var(--bad);font-size:12px}
    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:14px;
        background:var(--bad-bg);
        color:var(--bad)
    }
    .check-row {
        display:flex;
        align-items:center;
        gap:9px;
        font-size:14px;
        font-weight:500;
        padding:10px 0
    }
    .check-row input {
        width:17px;
        height:17px;
        accent-color:var(--accent)
    }
    .help-card {
        font-size:13px;
        color:var(--muted);
        line-height:1.7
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
        text-decoration:none
    }
    .btn.p {
        background:var(--accent);
        border-color:var(--accent);
        color:#fff
    }
    .bottom-actions {
        display:flex;
        justify-content:flex-end;
        gap:8px;
        flex-wrap:wrap
    }
    .photo-preview {
        width:120px;
        height:120px;
        object-fit:cover;
        border-radius:10px;
        border:1px solid var(--line);
        display:block;
        margin-bottom:12px
    }
    @media(max-width:850px) {
        .layout {grid-template-columns:1fr}
    }
    @media(max-width:550px) {
        .grid-2 {grid-template-columns:1fr}
    }
</style>
@endpush

@section('content')
<form id="contact-form"
      method="POST"
      enctype="multipart/form-data"
      action="{{ $contact->exists
          ? route('admin.contacts.update', $contact)
          : route('admin.contacts.store') }}">

    @csrf

    @if($contact->exists)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="flash">
            Certains champs nécessitent une correction. Vérifie les informations signalées.
        </div>
    @endif

    <div class="layout">

        <div class="col">

            <div class="card">
                <h2>Informations générales</h2>

                <div class="f">
                    <label for="type">Catégorie *</label>
                    <select class="field" id="type" name="type" required>
                        <option value="equipe"
                            @selected(old('type', $contact->type) === 'equipe')>
                            Équipe
                        </option>
                        <option value="contact"
                            @selected(old('type', $contact->type) === 'contact')>
                            Contacts institutionnels
                        </option>
                    </select>
                    @error('type') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="f">
                    <label for="name" id="name-label">Nom complet *</label>
                    <input class="field"
                           type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $contact->name) }}"
                           maxlength="150"
                           required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div id="team-fields">
                    <div class="f">
                        <label for="position">Fonction / Poste</label>
                        <input class="field"
                               type="text"
                               id="position"
                               name="position"
                               value="{{ old('position', $contact->position) }}"
                               maxlength="150">
                        @error('position') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="f">
                        <label for="service">Direction / Service</label>
                        <input class="field"
                               type="text"
                               id="service"
                               name="service"
                               value="{{ old('service', $contact->service) }}"
                               maxlength="150">
                        @error('service') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="f">
                    <label for="email">Adresse e-mail</label>
                    <input class="field"
                           type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $contact->email) }}"
                           maxlength="255">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2">
                    <div class="f">
                        <label for="phone">Téléphone</label>
                        <input class="field"
                               type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $contact->phone) }}"
                               maxlength="50">
                        @error('phone') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="f">
                        <label for="address">Adresse</label>
                        <input class="field"
                               type="text"
                               id="address"
                               name="address"
                               value="{{ old('address', $contact->address) }}"
                               maxlength="255">
                        @error('address') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Présentation</h2>

                <div class="f">
                    <label for="description">Description / Présentation</label>
                    <textarea class="field"
                              id="description"
                              name="description"
                              rows="5"
                              maxlength="5000">{{ old('description', $contact->description) }}</textarea>
                    <span class="hint">Présentation facultative, 5 000 caractères maximum.</span>
                    @error('description') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

        </div>

        <div class="col">

            <div class="card">
                <h2>Photo</h2>

                @if($contact->photo)
                    <img class="photo-preview"
                         src="{{ asset('storage/' . $contact->photo) }}"
                         alt="Photo actuelle">

                    <label class="check-row" for="remove_photo">
                        <input type="checkbox"
                               id="remove_photo"
                               name="remove_photo"
                               value="1">
                        Supprimer la photo actuelle
                    </label>
                @endif

                <div class="f">
                    <label for="photo">
                        {{ $contact->photo ? 'Remplacer la photo' : 'Ajouter une photo' }}
                    </label>
                    <input class="field"
                           type="file"
                           id="photo"
                           name="photo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <span class="hint">JPG, PNG ou WebP. Taille maximale : 2 Mo.</span>
                    @error('photo') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="card">
                <h2>Affichage et publication</h2>

                <div class="f">
                    <label for="sort_order">Ordre d'affichage *</label>
                    <input class="field"
                           type="number"
                           id="sort_order"
                           name="sort_order"
                           min="0"
                           max="65535"
                           value="{{ old('sort_order', $contact->sort_order ?? 0) }}"
                           required>
                    @error('sort_order') <span class="error">{{ $message }}</span> @enderror
                </div>

                <label class="check-row" for="is_active">
                    <input type="checkbox"
                           id="is_active"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', $contact->is_active ?? true))>
                    Fiche active et visible sur le site public
                </label>

                @error('is_active') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="card help-card">
                Les fiches inactives restent disponibles dans l'administration,
                mais ne devront pas être affichées sur le site public.
            </div>

        </div>

    </div>

    <div class="bottom-actions" style="margin-top:16px">
        <a class="btn"
           href="{{ route('admin.contacts.index', ['type' => $contact->type]) }}">
            Annuler
        </a>
        <button class="btn p" type="submit">Enregistrer la fiche</button>
    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('type');
    const teamFields = document.getElementById('team-fields');
    const nameLabel = document.getElementById('name-label');

    function updateFields() {
        const isTeam = type.value === 'equipe';

        teamFields.hidden = !isTeam;
        nameLabel.textContent = isTeam
            ? 'Nom complet *'
            : 'Nom de l’organisme ou du contact *';
    }

    type.addEventListener('change', updateFields);
    updateFields();
});
</script>
@endsection
