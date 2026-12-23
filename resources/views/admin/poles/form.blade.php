@extends('layout.admin')

@section('title', $pole->exists ? 'Administration-Modifier un pôle' : 'Administration-Nouveau pôle')
@section('heading', $pole->exists ? 'Modifier le pôle régional' : 'Nouveau pôle régional')
@section('subtitle', 'Gestion des informations et de la couverture territoriale')

@section('actions')
    <a class="btn" href="{{ route('admin.poles.index') }}">Retour à la liste</a>
    <button class="btn p" type="submit" form="pole-form">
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
    .card>h2 {
        font-size:15px;
        margin-bottom:14px
    }
    .f {
        display:grid;
        gap:6px;
        margin-bottom:14px
    }
    .f:last-child {margin-bottom:0}
    .grid-2 {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:12px
    }
    label,.lb {
        font-size:14px;
        font-weight:600
    }
    .hint {
        font-size:12px;
        color:var(--muted);
        font-weight:400
    }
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
    textarea.field {
        resize:vertical;
        min-height:100px
    }
    input[type=color].field {
        height:43px;
        padding:4px;
        cursor:pointer
    }
    .error {
        color:var(--bad);
        font-size:12px
    }
    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:14px;
        background:var(--bad-bg);
        color:var(--bad)
    }
    .slug-preview {
        font-size:12px;
        color:var(--muted);
        margin-top:3px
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
    .bottom-actions {
        display:flex;
        justify-content:flex-end;
        gap:8px;
        flex-wrap:wrap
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
    @media(max-width:850px) {
        .layout {grid-template-columns:1fr}
    }
    @media(max-width:550px) {
        .grid-2 {grid-template-columns:1fr}
    }
</style>
@endpush

@section('content')
<form id="pole-form"
      method="POST"
      action="{{ $pole->exists
          ? route('admin.poles.update', $pole)
          : route('admin.poles.store') }}">

    @csrf

    @if($pole->exists)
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
                    <label for="name">Nom du pôle *</label>
                    <input class="field"
                           type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $pole->name) }}"
                           maxlength="120"
                           required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="f">
                    <label for="slug">Identifiant URL *</label>
                    <input class="field"
                           type="text"
                           id="slug"
                           name="slug"
                           value="{{ old('slug', $pole->slug) }}"
                           maxlength="120"
                           pattern="[A-Za-z0-9_-]+"
                           required>
                    <div class="slug-preview">
                        Identifiant utilisé pour les liens et la carte. Exemple : dakar, nord-est.
                    </div>
                    @error('slug') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="f">
                    <label for="city">Ville d'implantation *</label>
                    <input class="field"
                           type="text"
                           id="city"
                           name="city"
                           value="{{ old('city', $pole->city) }}"
                           maxlength="100"
                           required>
                    @error('city') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="f">
                    <label for="regions_text">Régions couvertes *</label>
                    <textarea class="field"
                              id="regions_text"
                              name="regions_text"
                              rows="5"
                              required
                              placeholder="Une région par ligne">{{ old('regions_text', implode("\n", $pole->regions ?? [])) }}</textarea>
                    <span class="hint">Saisir une région par ligne. Les lignes vides seront ignorées.</span>
                    @error('regions') <span class="error">{{ $message }}</span> @enderror
                    @error('regions_text') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="card">
                <h2>Coordonnées et responsable</h2>

                <div class="f">
                    <label for="address">Adresse</label>
                    <input class="field"
                           type="text"
                           id="address"
                           name="address"
                           value="{{ old('address', $pole->address) }}"
                           maxlength="255">
                    @error('address') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2">
                    <div class="f">
                        <label for="phone">Téléphone</label>
                        <input class="field"
                               type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $pole->phone) }}"
                               maxlength="30">
                        @error('phone') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="f">
                        <label for="email">Adresse e-mail</label>
                        <input class="field"
                               type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $pole->email) }}"
                               maxlength="255">
                        @error('email') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="f">
                    <label for="manager">Responsable du pôle</label>
                    <input class="field"
                           type="text"
                           id="manager"
                           name="manager"
                           value="{{ old('manager', $pole->manager) }}"
                           maxlength="120">
                    @error('manager') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

        </div>

        <div class="col">

            <div class="card">
                <h2>Présentation et affichage</h2>

                <div class="f">
                    <label for="color">Couleur du pôle *</label>
                    <input class="field"
                           type="color"
                           id="color"
                           name="color"
                           value="{{ old('color', $pole->color ?: '#00853F') }}"
                           required>
                    <span class="hint">Format hexadécimal.</span>
                    @error('color') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="f">
                    <label for="sort_order">Ordre d'affichage *</label>
                    <input class="field"
                           type="number"
                           id="sort_order"
                           name="sort_order"
                           min="0"
                           max="65535"
                           value="{{ old('sort_order', $pole->sort_order ?? 0) }}"
                           required>
                    @error('sort_order') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="card">
                <h2>Position sur la carte</h2>

                <div class="f">
                    <label for="map_x">Position horizontale (X)</label>
                    <input class="field"
                           type="number"
                           step="0.01"
                           min="0"
                           max="720"
                           id="map_x"
                           name="map_x"
                           value="{{ old('map_x', $pole->map_x) }}">
                    @error('map_x') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="f">
                    <label for="map_y">Position verticale (Y)</label>
                    <input class="field"
                           type="number"
                           step="0.01"
                           min="0"
                           max="564"
                           id="map_y"
                           name="map_y"
                           value="{{ old('map_y', $pole->map_y) }}">
                    @error('map_y') <span class="error">{{ $message }}</span> @enderror
                </div>

                <p class="help-card">
                    Ces coordonnées correspondent au repère SVG de la carte actuelle.
                    Elles ne modifient pas automatiquement les tracés géographiques.
                </p>
            </div>

            <div class="card">
                <h2>Publication</h2>

                <label class="check-row" for="is_active">
                    <input type="checkbox"
                           id="is_active"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', $pole->is_active ?? true))>
                    Pôle actif et visible sur le site public
                </label>

                @error('is_active') <span class="error">{{ $message }}</span> @enderror
            </div>

        </div>

    </div>

    <div class="bottom-actions" style="margin-top:16px">
        <a class="btn" href="{{ route('admin.poles.index') }}">Annuler</a>
        <button class="btn p" type="submit">Enregistrer le pôle</button>
    </div>

</form>
@endsection
