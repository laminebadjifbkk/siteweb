@extends('layout.admin')

@section('title', 'Administration - Commentaires')
@section('heading', 'Modération des commentaires')

@section('content')

    <style>
        .comments-page {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .comments-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .comments-stat {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 18px;
        }

        .comments-stat-label {
            color: var(--muted, #777);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .comments-stat-value {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
        }

        .comments-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .comments-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .comments-filters a {
            padding: 8px 13px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: inherit;
            text-decoration: none;
            font-size: 13px;
        }

        .comments-filters a.active {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .comments-search {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .comments-search input {
            min-width: 220px;
            padding: 9px 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
            color: inherit;
        }

        .comment-item {
            padding: 18px 0;
            border-bottom: 1px solid var(--line);
        }

        .comment-item:last-child {
            border-bottom: 0;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
        }

        .comment-author {
            font-weight: 700;
            font-size: 15px;
        }

        .comment-meta {
            color: var(--muted, #777);
            font-size: 12px;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .comment-article {
            font-size: 13px;
            margin-top: 12px;
        }

        .comment-content {
            margin: 12px 0;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .comment-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .comment-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .comment-status.pending {
            background: #fff3df;
            color: #9a5b00;
        }

        .comment-status.approved {
            background: #e4f5eb;
            color: #16733e;
        }

        .comments-empty {
            padding: 35px 15px;
            text-align: center;
            color: var(--muted, #777);
        }

        @media (max-width: 700px) {
            .comments-stats {
                grid-template-columns: 1fr;
            }

            .comments-toolbar {
                align-items: stretch;
            }

            .comments-search,
            .comments-search input {
                width: 100%;
            }
        }
    </style>

    <div class="comments-page">

        {{-- Messages de confirmation --}}
        @if (session('success'))
            <div class="card" role="status">
                <span style="color:#16834b;font-weight:600">
                    {{ session('success') }}
                </span>
            </div>
        @endif

        {{-- Indicateurs --}}
        <div class="comments-stats">

            <div class="comments-stat">
                <div class="comments-stat-label">Total des commentaires</div>
                <div class="comments-stat-value">
                    {{ $statistiques['total'] }}
                </div>
            </div>

            <div class="comments-stat">
                <div class="comments-stat-label">En attente de validation</div>
                <div class="comments-stat-value" style="color:#c17a13">
                    {{ $statistiques['attente'] }}
                </div>
            </div>

            <div class="comments-stat">
                <div class="comments-stat-label">Commentaires publiés</div>
                <div class="comments-stat-value" style="color:#16834b">
                    {{ $statistiques['publies'] }}
                </div>
            </div>

        </div>

        {{-- Liste et filtres --}}
        <div class="card">

            <div class="comments-toolbar">

                <div class="comments-filters">
                    <a href="{{ route('admin.comments.index') }}" class="{{ $statut === 'all' ? 'active' : '' }}">
                        Tous
                    </a>

                    <a href="{{ route('admin.comments.index', ['statut' => 'pending']) }}"
                        class="{{ $statut === 'pending' ? 'active' : '' }}">
                        En attente
                    </a>

                    <a href="{{ route('admin.comments.index', ['statut' => 'approved']) }}"
                        class="{{ $statut === 'approved' ? 'active' : '' }}">
                        Publiés
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.comments.index') }}" class="comments-search">

                    <input type="hidden" name="statut" value="{{ $statut }}">

                    <input type="search" name="q" value="{{ $recherche }}" placeholder="Rechercher un commentaire..."
                        aria-label="Rechercher un commentaire">

                    <button type="submit" class="btn">
                        Rechercher
                    </button>

                    @if ($recherche !== '')
                        <a href="{{ route('admin.comments.index', ['statut' => $statut]) }}" class="btn">
                            Effacer
                        </a>
                    @endif

                </form>

            </div>

            {{-- Résultats --}}
            @forelse ($comments as $comment)

                <article class="comment-item">

                    <div class="comment-header">

                        <div>
                            <div class="comment-author">
                                {{ $comment->name }}
                            </div>

                            <div class="comment-meta">
                                {{ $comment->email }}
                                ·
                                {{ $comment->created_at?->format('d/m/Y à H:i') }}
                            </div>
                        </div>

                        @if ($comment->approved)
                            <span class="comment-status approved">
                                Publié
                            </span>
                        @else
                            <span class="comment-status pending">
                                En attente
                            </span>
                        @endif

                    </div>

                    <div class="comment-article">
                        <strong>Article :</strong>
                        {{ $comment->article->title ?? 'Article supprimé' }}
                    </div>

                    <p class="comment-content">{{ $comment->content }}</p>

                    <div class="comment-actions">

                        @if (!$comment->approved)
                            <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn">
                                    Approuver et publier
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn">
                                Supprimer
                            </button>
                        </form>

                    </div>

                </article>

            @empty

                <div class="comments-empty">
                    <p><strong>Aucun commentaire trouvé.</strong></p>
                    <p>Essayez de modifier vos critères de recherche ou de filtrage.</p>
                </div>

            @endforelse

            <div style="margin-top:18px">
                {{ $comments->links('pagination::simple-default') }}
            </div>

        </div>

    </div>

@endsection
