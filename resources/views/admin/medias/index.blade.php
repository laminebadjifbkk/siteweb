@extends('layout.admin')

@section('title', 'Médias et documents')
@section('heading', 'Médias et documents')
@section('subtitle', 'Bibliothèque centralisée des fichiers utilisés sur le site institutionnel.')

@push('styles')
    <style>
        .medias-page {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Statistiques */
        .media-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .media-stat {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .media-stat-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--bg);
            font-size: 22px;
        }

        .media-stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .media-stat-value {
            margin-top: 3px;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 750;
        }

        /* Recherche */
        .media-filter {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 18px;
        }

        .media-filter-form {
            display: grid;
            grid-template-columns: minmax(200px, 1fr) 240px auto;
            align-items: end;
            gap: 14px;
        }

        .media-field label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .media-field input,
        .media-field select {
            width: 100%;
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--bg);
            color: var(--ink);
            font: inherit;
            font-size: 13px;
        }

        .media-filter-actions {
            display: flex;
            gap: 8px;
        }

        .media-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
        }

        .media-btn:hover {
            border-color: var(--muted);
        }

        .media-btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }

        /* Bibliothèque */
        .media-library {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        .media-library-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .media-library-title {
            font-size: 16px;
            font-weight: 750;
        }

        .media-library-count {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            padding: 20px;
        }

        .media-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 11px;
            background: var(--surface);
            transition: border-color .2s, transform .2s;
        }

        .media-card:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .media-preview {
            height: 190px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: var(--bg);
            border-bottom: 1px solid var(--line);
        }

        .media-preview img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-file-icon {
            text-align: center;
            font-size: 46px;
        }

        .media-file-icon span {
            display: block;
            margin-top: 8px;
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
        }

        .media-card-body {
            padding: 14px;
        }

        .media-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .media-name {
            min-width: 0;
            overflow-wrap: anywhere;
            font-size: 13px;
            font-weight: 750;
            line-height: 1.45;
        }

        .media-category {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .media-badge {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .media-badge-associated {
            background: var(--ok-bg);
            color: var(--ok);
        }

        .media-badge-unassociated {
            background: var(--warn-bg);
            color: var(--warn);
        }

        .media-article {
            margin-top: 12px;
            padding: 9px 10px;
            border-radius: 7px;
            background: var(--bg);
            font-size: 12px;
            line-height: 1.5;
        }

        .media-article-label {
            display: block;
            margin-bottom: 2px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .media-details {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
            color: var(--muted);
            font-size: 11px;
        }

        .media-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 13px;
            padding-top: 11px;
            border-top: 1px solid var(--line);
        }

        .media-date {
            color: var(--muted);
            font-size: 11px;
        }

        .media-open {
            color: var(--accent);
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
        }

        .media-open:hover {
            text-decoration: underline;
        }

        .media-empty {
            padding: 55px 20px;
            text-align: center;
            color: var(--muted);
        }

        .media-empty-icon {
            font-size: 38px;
            margin-bottom: 10px;
        }

        /* Pagination */
        .media-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px 20px;
            border-top: 1px solid var(--line);
        }

        .media-pagination-info {
            color: var(--muted);
            font-size: 12px;
        }

        .media-pagination-links {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .media-page-link {
            min-width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 9px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--surface);
            color: var(--ink);
            font-size: 12px;
            text-decoration: none;
        }

        .media-page-link.active {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
            font-weight: 700;
        }

        .media-page-link.disabled {
            opacity: .4;
            pointer-events: none;
        }

        @media (max-width: 1100px) {
            .media-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .media-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .media-filter-form {
                grid-template-columns: 1fr;
            }

            .media-filter-actions {
                width: 100%;
            }

            .media-filter-actions .media-btn {
                flex: 1;
            }

            .media-grid {
                grid-template-columns: 1fr;
                padding: 14px;
            }
        }

        @media (max-width: 420px) {
            .media-stats {
                grid-template-columns: 1fr;
            }

            .media-pagination {
                justify-content: center;
            }
        }

        /* Pagination - même présentation que le module Médias */
        .media-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px 20px;
            border-top: 1px solid var(--line);
        }

        .media-pagination-info {
            color: var(--muted);
            font-size: 12px;
        }

        .media-pagination-links {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .media-page-link {
            min-width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 9px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--surface);
            color: var(--ink);
            font-size: 12px;
            text-decoration: none;
            transition: all .2s ease;
        }

        .media-page-link:hover:not(.disabled):not(.active) {
            border-color: var(--accent);
            color: var(--accent);
        }

        .media-page-link.active {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
            font-weight: 700;
        }

        .media-page-link.disabled {
            opacity: .4;
            pointer-events: none;
        }

        @media (max-width: 420px) {
            .media-pagination {
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    <div class="medias-page">

        {{-- Statistiques --}}
        <div class="media-stats">
            @foreach ([
                    ['label' => 'Images principales', 'value' => $statistics['featured'], 'icon' => '🖼️'],
                    ['label' => 'Photos de galerie', 'value' => $statistics['gallery'], 'icon' => '📷'],
                    ['label' => 'Documents joints', 'value' => $statistics['documents'], 'icon' => '📄'],
                    ['label' => 'Fichiers non associés', 'value' => $statistics['unattached'], 'icon' => '📁'],
                ] as $stat)
                <div class="media-stat">
                    <div class="media-stat-icon">{{ $stat['icon'] }}</div>
                    <div>
                        <div class="media-stat-label">{{ $stat['label'] }}</div>
                        <div class="media-stat-value">
                            {{ number_format($stat['value'], 0, ',', ' ') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Recherche --}}
        <div class="media-filter">
            <form method="GET" action="{{ route('admin.medias.index') }}" class="media-filter-form">

                <div class="media-field">
                    <label for="search">Rechercher un média</label>
                    <input type="search" id="search" name="search" value="{{ $search }}"
                        placeholder="Nom du fichier ou titre de l'article...">
                </div>

                <div class="media-field">
                    <label for="type">Catégorie</label>
                    <select id="type" name="type">
                        <option value="all" @selected($type === 'all')>Tous les médias</option>
                        <option value="featured" @selected($type === 'featured')>Images principales</option>
                        <option value="gallery" @selected($type === 'gallery')>Photos de galerie</option>
                        <option value="document" @selected($type === 'document')>Documents</option>
                        <option value="unattached" @selected($type === 'unattached')>Fichiers non associés</option>
                    </select>
                </div>

                <div class="media-filter-actions">
                    <button type="submit" class="media-btn media-btn-primary">
                        Rechercher
                    </button>

                    <a href="{{ route('admin.medias.index') }}" class="media-btn">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        {{-- Bibliothèque --}}
        <div class="media-library">

            <div class="media-library-header">
                <div>
                    <h2 class="media-library-title">Bibliothèque des fichiers</h2>
                    <p class="media-library-count">
                        {{ $medias->total() }}
                        fichier(s) trouvé(s)
                    </p>
                </div>
            </div>

            @if ($medias->isEmpty())
                <div class="media-empty">
                    <div class="media-empty-icon">📂</div>
                    <strong>Aucun média trouvé</strong>
                    <p style="margin-top:5px;font-size:13px">
                        Aucun fichier ne correspond aux critères sélectionnés.
                    </p>
                </div>
            @else

                <div class="media-grid">
                    @foreach ($medias as $media)
                        <article class="media-card">

                            {{-- Aperçu --}}
                            <div class="media-preview">
                                @if (str_starts_with($media['mime_type'] ?? '', 'image/'))
                                    {{-- <img src="{{ $media['url'] }}" alt="{{ $media['name'] }}" loading="lazy"> --}}
                                    <img src="{{ $media['url'] }}" alt="Aperçu du média" loading="lazy">
                                @elseif (($media['mime_type'] ?? '') === 'application/pdf')
                                    <div class="media-file-icon">
                                        📕
                                        <span>Document PDF</span>
                                    </div>
                                @else
                                    <div class="media-file-icon">
                                        📄
                                        <span>Fichier</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Informations --}}
                            <div class="media-card-body">

                                <div class="media-card-top">
                                    <div style="min-width:0">
                                        <h3 class="media-name">{{ $media['name'] }}</h3>
                                        <p class="media-category">{{ $media['category_label'] }}</p>
                                    </div>

                                    @if ($media['associated'])
                                        <span class="media-badge media-badge-associated">
                                            Associé
                                        </span>
                                    @else
                                        <span class="media-badge media-badge-unassociated">
                                            Non associé
                                        </span>
                                    @endif
                                </div>

                                @if ($media['article_title'])
                                    <div class="media-article">
                                        <span class="media-article-label">Article associé</span>
                                        <strong>{{ $media['article_title'] }}</strong>
                                    </div>
                                @endif

                                <div class="media-details">
                                    <span>
                                        {{ number_format($media['size'], 0, ',', ' ') }} octets
                                    </span>
                                    <span>{{ $media['mime_type'] ?? 'Type inconnu' }}</span>
                                </div>

                                <div class="media-card-footer">
                                    <span class="media-date">
                                        {{ $media['created_at']?->format('d/m/Y') ?? 'Date inconnue' }}
                                    </span>

                                    <a href="{{ $media['url'] }}" target="_blank" rel="noopener noreferrer" class="media-open">
                                        Consulter ↗
                                    </a>
                                </div>

                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination personnalisée --}}
                @if ($medias->hasPages())
                    <div class="media-pagination">

                        <div class="media-pagination-info">
                            Affichage de
                            {{ $medias->firstItem() }}
                            à
                            {{ $medias->lastItem() }}
                            sur
                            {{ $medias->total() }}
                            fichiers
                        </div>

                        <div class="media-pagination-links">

                            <a href="{{ $medias->previousPageUrl() ?? '#' }}"
                                class="media-page-link {{ $medias->onFirstPage() ? 'disabled' : '' }}" aria-label="Page précédente">
                                ‹
                            </a>

                            @for (
                                    $pageNumber = max(1, $medias->currentPage() - 2);
                                    $pageNumber <= min($medias->lastPage(), $medias->currentPage() + 2);
                                    $pageNumber++
                                )
                                <a href="{{ $medias->url($pageNumber) }}"
                                    class="media-page-link {{ $pageNumber === $medias->currentPage() ? 'active' : '' }}">
                                    {{ $pageNumber }}
                                </a>
                            @endfor

                            <a href="{{ $medias->nextPageUrl() ?? '#' }}"
                                class="media-page-link {{ $medias->hasMorePages() ? '' : 'disabled' }}" aria-label="Page suivante">
                                ›
                            </a>

                        </div>
                    </div>
                @endif

            @endif
        </div>

    </div>
@endsection
