<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualités-ONFP</title>
    <meta name="description"
        content="Toute l'actualité de l'Office National de Formation Professionnelle : événements, formations, études et partenariats.">
    <meta name="theme-color" content="#00853F">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ONFP-Office National de Formation Professionnelle">
    <meta property="og:title" content="Actualités-ONFP">
    <meta property="og:description"
        content="Toute l'actualité de l'Office National de Formation Professionnelle : événements, formations, études et partenariats.">
    <meta property="og:image" content="https://www.onfp.sn/assets/img/logo-onfp.png">
    <meta property="og:locale" content="fr_SN">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        a.chip-btn {
            text-decoration: none;
            display: inline-block;
        }

        a.chip-btn[aria-current="true"] {
            background: #00853F;
            border-color: #00853F;
            color: #fff;
        }

        .carte {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .carte .news-card {
            flex: 1;
        }

        .album-btn {
            font: inherit;
            font-weight: 700;
            min-height: 44px;
            border: 1px solid #00853F;
            border-radius: 8px;
            background: #fff;
            color: #05603a;
            cursor: pointer;
        }

        .album-btn:hover {
            background: #00853F;
            color: #fff;
        }

        #album {
            width: min(960px, 94vw);
            max-height: 94vh;
            border: 0;
            border-radius: 14px;
            padding: 14px;
            background: #10201a;
            color: #fff;
        }

        #album::backdrop {
            background: rgba(0, 0, 0, .8);
        }

        #album img {
            display: block;
            width: 100%;
            height: min(70vh, 640px);
            object-fit: contain;
        }

        #album .barre {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 8px 0;
        }

        #album button {
            font: inherit;
            min-width: 44px;
            min-height: 44px;
            border: 1px solid #ffffff66;
            border-radius: 8px;
            background: transparent;
            color: #fff;
            cursor: pointer;
        }

        .article-link {
            display: inline-block;
            margin-top: 10px;
            color: #00853F;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .article-view-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 16px;
            border: 1px solid #00853F;
            border-radius: 8px;
            background: #00853F;
            color: #fff;
            font-weight: 800;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }

        .article-view-btn:hover {
            background: #05603a;
            transform: translateY(-2px);
        }

        .article-view-btn:focus-visible {
            outline: 3px solid #F28500;
            outline-offset: 3px;
        }
    </style>
</head>

<body>

    @include('partials.navbar', ['active' => 'actualites'])

    <main id="contenu">
        <div class="page-hero">
            <div class="container">
                <nav class="breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li aria-current="page">Actualités</li>
                    </ol>
                </nav>
                <h1>Actualités</h1>
                <p>Événements, programmes, études et partenariats de l'Office.</p>
            </div>
        </div>
        <section class="section">
            <div class="container">
                <div
                    style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:center;margin-bottom:10px">
                    <nav class="chips" aria-label="Catégories" style="margin:0">
                        <a class="chip-btn"
                            href="{{ url()->current() . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '') }}"
                            @if (!request('domaine')) aria-current="true" @endif>Toutes</a>
                        @foreach ($domaines as $domaine)
                            <a class="chip-btn"
                                href="{{ url()->current() . '?' . http_build_query(array_filter(['domaine' => $domaine->id, 'q' => request('q')])) }}"
                                @if (request('domaine') == $domaine->id) aria-current="true" @endif>{{ $domaine->name }}</a>
                        @endforeach
                    </nav>
                    <form class="field" style="min-width:260px" action="{{ url()->current() }}" method="get"
                        role="search">
                        <label class="sr-only" for="a-q">Rechercher</label>
                        <input id="a-q" type="search" name="q" value="{{ request('q') }}"
                            placeholder="Rechercher puis Entrée…">
                        @if (request('domaine'))
                            <input type="hidden" name="domaine" value="{{ request('domaine') }}">
                        @endif
                    </form>
                </div>
                <p class="results-count" aria-live="polite">{{ $articles->total() }} actualité(s)</p>

                <div class="grid grid-3">
                    @foreach ($articles as $article)
                            @php
                                // Album : image à la une puis photos de la galerie
                                $album = $article->images->pluck('path')
                                    ->when($article->images->isNotEmpty(), fn($c) => $c->prepend($article->featured_image))
                                    ->filter()->map(fn($p) => asset('storage/' . $p))->values();
                            @endphp
                            <div class="carte">
                                <a class="news-card"
                                    href="{{ Route::has('articles.show') ? route('articles.show', $article->slug) : '#' }}">
                                    <div class="thumb {{ ['t-orange', 't-green', 't-grey', 't-red', 't-yellow'][$loop->index % 5] }}"
                                        @if ($article->featured_image)
                                            style="background-image:url('{{ asset('storage/' . $article->featured_image) }}');background-size:cover;background-position:center"
                                        role="img" aria-label="{{ $article->image_alt ?: $article->title }}" @endif>
                                        <span class="tag">{{ $article->domaine->name ?? 'Actualité' }}</span>
                                    </div>
                                    <div class="news-body">
                                        <time class="date" datetime="{{ $article->published_at->toDateString() }}">
                                            {{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                                        </time>

                                        <h3>{{ $article->title }}</h3>

                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->body), 150) }}
                                        </p>

                                </a>

                                @if ($album->isNotEmpty())
                                    {{-- <button type="button" class="album-btn" data-album="{{ $album->toJson() }}"
                                        data-titre="{{ $article->title }}">
                                        📷 Voir l\'album ({{ $album->count() }} photos)
                                    </button> --}}
                                    <a class="article-view-btn" href="{{ route('articles.show', $article->slug) }}">
                                        <span>Voir l'article</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            </div>
                            </a>
                            @if ($album->isNotEmpty())
                                <button type="button" class="album-btn" data-album="{{ $album->toJson() }}"
                                    data-titre="{{ $article->title }}">📷 Voir l'album ({{ $album->count() }} photos)</button>
                            @endif
                        </div>
                    @endforeach
            </div>

            @if ($articles->isEmpty())
                <p>Aucune actualité ne correspond à votre recherche.</p>
            @endif

            @if ($articles->hasPages())
                <nav aria-label="Pagination">
                    <ul class="pagination">
                        @if (!$articles->onFirstPage())
                            <li><a href="{{ $articles->previousPageUrl() }}" aria-label="Page précédente">←</a></li>
                        @endif
                        @foreach ($articles->getUrlRange(max(1, $articles->currentPage() - 2), min($articles->lastPage(), $articles->currentPage() + 2)) as $page => $lien)
                            <li><a href="{{ $lien }}" @if ($page === $articles->currentPage()) aria-current="page"
                            @endif>{{ $page }}</a></li>
                        @endforeach
                        @if ($articles->hasMorePages())
                            <li><a href="{{ $articles->nextPageUrl() }}" aria-label="Page suivante">→</a></li>
                        @endif
                    </ul>
                </nav>
            @endif
            </div>
        </section>
        <section class="section alt">
            <div class="container grid grid-2" style="align-items:center">
                <div><span class="eyebrow">Presse</span>
                    <h2>Espace presse</h2>
                    <p class="muted">Communiqués, dossiers de presse, logos officiels et contacts du service
                        communication.</p>
                </div>
                <div style="display:flex;gap:12px;flex-wrap:wrap"><a class="btn btn-green"
                        href="{{ url('documentation') }}">Communiqués & dossiers</a><a class="btn btn-outline"
                        href="{{ url('contact') }}?objet=presse">Contact presse</a></div>
            </div>
        </section>
    </main>

    <dialog id="album" aria-labelledby="album-titre">
        <div class="barre">
            <strong id="album-titre"></strong>
            <button type="button" data-fermer aria-label="Fermer l'album">✕</button>
        </div>
        <img id="album-img" src="" alt="">
        <div class="barre">
            <button type="button" data-pas="-1" aria-label="Photo précédente">←</button>
            <span id="album-num" aria-live="polite"></span>
            <button type="button" data-pas="1" aria-label="Photo suivante">→</button>
        </div>
    </dialog>

    <script>
        (function () {
            const boite = document.getElementById('album'),
                img = document.getElementById('album-img');
            let photos = [], n = 0, titre = '';

            function montrer(i) {
                n = (i + photos.length) % photos.length;
                img.src = photos[n];
                img.alt = titre + ', photo ' + (n + 1);
                document.getElementById('album-num').textContent = (n + 1) + ' / ' + photos.length;
            }
            document.querySelectorAll('[data-album]').forEach(b => b.addEventListener('click', () => {
                photos = JSON.parse(b.dataset.album);
                titre = b.dataset.titre;
                document.getElementById('album-titre').textContent = titre;
                montrer(0);
                boite.showModal();
            }));
            boite.addEventListener('click', e => {
                if (e.target === boite || e.target.closest('[data-fermer]')) return boite.close();
                const b = e.target.closest('[data-pas]');
                if (b) montrer(n + Number(b.dataset.pas));
            });
            boite.addEventListener('keydown', e => {
                if (e.key === 'ArrowLeft') montrer(n - 1);
                if (e.key === 'ArrowRight') montrer(n + 1);
            });
        })();
    </script>

    @include('partials.footer')

</body>

</html>
