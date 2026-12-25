@extends('layout.admin')

@section('title', 'Mots-clés')
@section('heading', 'Mots-clés')
@section('subtitle', 'Gestion des mots-clés associés aux actualités et publications.')

@php
    $totalTags = $tags->total();
@endphp

@section('content')
<style>
    .tags-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .tags-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
    }

    .tags-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .tags-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .tags-table th,
    .tags-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--line);
        text-align: left;
        vertical-align: middle;
    }

    .tags-table th {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        background: var(--surface);
    }

    .tags-table td {
        font-size: 14px;
    }

    .tags-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .tag-name {
        font-weight: 700;
    }

    .tag-slug {
        color: var(--muted);
        font-family: monospace;
        font-size: 13px;
    }

    .tag-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        padding: 5px 9px;
        border-radius: 20px;
        background: var(--surface);
        border: 1px solid var(--line);
        font-weight: 700;
    }

    .tag-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 13px;
        border-radius: 9px;
        border: 1px solid var(--line);
        background: var(--surface);
        color: inherit;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--accent);
        border-color: var(--accent);
        color: white;
    }

    .btn-danger {
        color: #dc2626;
        border-color: #fecaca;
        background: transparent;
    }

    .flash {
        padding: 12px 15px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 14px;
    }

    .flash-success {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .flash-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .empty {
        padding: 35px 20px;
        text-align: center;
        color: var(--muted);
    }

    .tags-pagination {
        padding: 16px;
        border-top: 1px solid var(--line);
    }

    @media (max-width: 600px) {
        .tags-header {
            align-items: stretch;
        }

        .tags-header .btn {
            width: 100%;
        }
    }
</style>

<div class="tags-header">
    <div>
        <strong>{{ $totalTags }}</strong>
        {{ $totalTags > 1 ? 'mots-clés enregistrés' : 'mot-clé enregistré' }}
    </div>

    <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">
        + Nouveau mot-clé
    </a>
</div>

@if (session('success'))
    <div class="flash flash-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="flash flash-error">
        {{ session('error') }}
    </div>
@endif

<div class="tags-card">
    <div class="tags-table-wrap">
        <table class="tags-table">
            <thead>
                <tr>
                    <th>Mot-clé</th>
                    <th>Traduction anglaise</th>
                    <th>Identifiant URL</th>
                    <th>Articles associés</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tags as $tag)
                    @php
                        $translations = $tag->getTranslations('name');
                    @endphp

                    <tr>
                        <td>
                            <div class="tag-name">
                                {{ $translations['fr'] ?? 'Sans nom' }}
                            </div>
                        </td>

                        <td>
                            {{ $translations['en'] ?? '-' }}
                        </td>

                        <td>
                            <span class="tag-slug">
                                {{ $tag->slug }}
                            </span>
                        </td>

                        <td>
                            <span class="tag-count">
                                {{ $tag->articles_count }}
                            </span>
                        </td>

                        <td>
                            <div class="tag-actions">
                                <a href="{{ route('admin.tags.edit', $tag) }}"
                                   class="btn">
                                    Modifier
                                </a>

                                @if ($tag->articles_count === 0)
                                    <form method="POST"
                                          action="{{ route('admin.tags.destroy', $tag) }}"
                                          onsubmit="return confirm('Confirmer la suppression de ce mot-clé ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Aucun mot-clé enregistré.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($tags->hasPages())
        <div class="tags-pagination">
            {{ $tags->links() }}
        </div>
    @endif
</div>
@endsection
