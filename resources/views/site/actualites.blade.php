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
        a.chip-btn { text-decoration: none; display: inline-block; }
        a.chip-btn[aria-current="true"] { background: #00853F; border-color: #00853F; color: #fff; }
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
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:center;margin-bottom:10px">
                    <nav class="chips" aria-label="Catégories" style="margin:0">
                        <a class="chip-btn" href="{{ url()->current() . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '') }}"
                            @if (! request('domaine')) aria-current="true" @endif>Toutes</a>
                        @foreach ($domaines as $domaine)
                            <a class="chip-btn" href="{{ url()->current() . '?' . http_build_query(array_filter(['domaine' => $domaine->id, 'q' => request('q')])) }}"
                                @if (request('domaine') == $domaine->id) aria-current="true" @endif>{{ $domaine->name }}</a>
                        @endforeach
                    </nav>
                    <form class="field" style="min-width:260px" action="{{ url()->current() }}" method="get" role="search">
                        <label class="sr-only" for="a-q">Rechercher</label>
                        <input id="a-q" type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher puis Entrée…">
                        @if (request('domaine'))
                            <input type="hidden" name="domaine" value="{{ request('domaine') }}">
                        @endif
                    </form>
                </div>
                <p class="results-count" aria-live="polite">{{ $articles->total() }} actualité(s)</p>

                <div class="grid grid-3">
                    @foreach ($articles as $article)
                        <a class="news-card"
                            href="{{ Route::has('articles.show') ? route('articles.show', $article->slug) : '#' }}">
                            <div class="thumb {{ ['t-orange', 't-green', 't-grey', 't-red', 't-yellow'][$loop->index % 5] }}"
                                @if ($article->featured_image)
                                    style="background-image:url('{{ asset('storage/' . $article->featured_image) }}');background-size:cover;background-position:center"
                                    role="img" aria-label="{{ $article->image_alt ?: $article->title }}"
                                @endif>
                                <span class="tag">{{ $article->domaine->name ?? 'Actualité' }}</span>
                            </div>
                            <div class="news-body">
                                <time class="date" datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time>
                                <h3>{{ $article->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->body), 150) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($articles->isEmpty())
                    <p>Aucune actualité ne correspond à votre recherche.</p>
                @endif

                @if ($articles->hasPages())
                    <nav aria-label="Pagination">
                        <ul class="pagination">
                            @if (! $articles->onFirstPage())
                                <li><a href="{{ $articles->previousPageUrl() }}" aria-label="Page précédente">←</a></li>
                            @endif
                            @foreach ($articles->getUrlRange(max(1, $articles->currentPage() - 2), min($articles->lastPage(), $articles->currentPage() + 2)) as $page => $lien)
                                <li><a href="{{ $lien }}" @if ($page === $articles->currentPage()) aria-current="page" @endif>{{ $page }}</a></li>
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

    @include('partials.footer')

</body>

</html>
