@extends('layout.admin')

@section('title', 'Pages institutionnelles')

@section('heading', 'Pages institutionnelles')

@section('subtitle', 'Gérez les pages de présentation et les contenus institutionnels de l’ONFP.')

@section('actions')
    <a href="{{ route('admin.pages.create') }}" class="btn p">
        + Nouvelle page
    </a>
@endsection

@section('content')
<style>
    .pages-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 20px;
    }

    .pages-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .pages-search {
        display: flex;
        gap: 8px;
        flex: 1;
        max-width: 620px;
        flex-wrap: wrap;
    }

    .pages-search input,
    .pages-search select {
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: var(--surface);
        color: inherit;
        font: inherit;
    }

    .pages-search input {
        flex: 1;
        min-width: 180px;
    }

    .pages-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 8px 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        color: inherit;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .pages-btn-primary {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
    }

    .pages-btn-danger {
        color: #dc2626;
        border-color: #fecaca;
    }

    .pages-btn-success {
        color: #15803d;
        border-color: #bbf7d0;
    }

    .pages-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .pages-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .pages-table th,
    .pages-table td {
        padding: 13px 12px;
        border-bottom: 1px solid var(--line);
        text-align: left;
        vertical-align: middle;
        font-size: 13px;
    }

    .pages-table th {
        color: var(--muted);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .pages-title {
        font-weight: 750;
        color: var(--ink);
    }

    .pages-slug {
        display: block;
        margin-top: 5px;
        color: var(--muted);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .pages-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 750;
    }

    .pages-status.published {
        background: var(--ok-bg);
        color: var(--ok);
    }

    .pages-status.draft {
        background: var(--bad-bg);
        color: var(--bad);
    }

    .pages-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .pages-inline-form {
        display: inline;
        margin: 0;
    }

    .pages-empty {
        padding: 40px 15px;
        text-align: center;
        color: var(--muted);
    }

    .pages-flash {
        margin-bottom: 16px;
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 13px;
    }

    .pages-flash.success {
        background: var(--ok-bg);
        color: var(--ok);
    }

    .pages-pagination {
        margin-top: 20px;
    }

    @media (max-width: 650px) {
        .pages-card {
            padding: 13px;
        }

        .pages-search {
            max-width: none;
        }

        .pages-search input,
        .pages-search select {
            width: 100%;
        }
    }
</style>

<div class="pages-card">

    @if (session('success'))
        <div class="pages-flash success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="pages-flash" style="background:var(--bad-bg);color:var(--bad)">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET"
          action="{{ route('admin.pages.index') }}"
          class="pages-toolbar">

        <div class="pages-search">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Rechercher par titre ou identifiant URL..."
                aria-label="Rechercher une page">

            <select name="status" aria-label="Filtrer par statut">
                <option value="">Tous les statuts</option>
                <option value="draft" @selected(request('status') === 'draft')>
                    Brouillons
                </option>
                <option value="published" @selected(request('status') === 'published')>
                    Publiées
                </option>
            </select>

            <button type="submit" class="pages-btn pages-btn-primary">
                Rechercher
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.pages.index') }}" class="pages-btn">
                    Réinitialiser
                </a>
            @endif
        </div>

        <span style="color:var(--muted);font-size:12px">
            {{ $pages->total() }} page(s)
        </span>
    </form>

    <div class="pages-table-wrap">
        <table class="pages-table">
            <thead>
                <tr>
                    <th>Page</th>
                    <th>Statut</th>
                    <th>Auteur</th>
                    <th>Dernière modification</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pages as $page)
                    <tr>
                        <td>
                            <div class="pages-title">
                                {{ $page->getTranslation('title', 'fr', false) ?: 'Sans titre' }}
                            </div>

                            <span class="pages-slug">
                                FR : {{ $page->getTranslation('slug', 'fr', false) }}
                            </span>

                            <span class="pages-slug">
                                EN : {{ $page->getTranslation('slug', 'en', false) }}
                            </span>
                        </td>

                        <td>
                            @if ($page->status === 'published')
                                <span class="pages-status published">Publiée</span>
                            @else
                                <span class="pages-status draft">Brouillon</span>
                            @endif
                        </td>

                        <td>
                            {{ $page->user?->name ?? 'Utilisateur supprimé' }}
                        </td>

                        <td>
                            {{ $page->updated_at?->format('d/m/Y à H:i') }}
                        </td>

                        <td>
                            <div class="pages-actions">
                                <a
                                    href="{{ route('admin.pages.edit', $page) }}"
                                    class="pages-btn">
                                    Modifier
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.pages.toggle', $page) }}"
                                    class="pages-inline-form">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="pages-btn {{ $page->status === 'published' ? '' : 'pages-btn-success' }}">
                                        {{ $page->status === 'published' ? 'Dépublier' : 'Publier' }}
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="{{ route('admin.pages.destroy', $page) }}"
                                    class="pages-inline-form"
                                    onsubmit="return confirm('Confirmer la suppression de cette page institutionnelle ?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="pages-btn pages-btn-danger">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="pages-empty">
                                Aucune page institutionnelle enregistrée.
                                <br>
                                Utilisez le bouton « Nouvelle page » pour commencer.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pages-pagination">
        {{ $pages->links() }}
    </div>
</div>
@endsection
