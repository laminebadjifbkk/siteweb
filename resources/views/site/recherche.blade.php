<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Recherche - ONFP</title>

    <meta name="description" content="Recherchez les actualités et les informations institutionnelles de l'ONFP.">

    <meta name="theme-color" content="#00853F">

    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}">
    <link rel="stylesheet"
      href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>

<body>

    @include('partials.navbar', ['active' => 'recherche'])

    <main id="contenu">

        <div class="page-hero">
            <div class="container">

                <nav class="breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li aria-current="page">Recherche</li>
                    </ol>
                </nav>

                <h1>Recherche sur le site</h1>

                <p>Retrouvez les actualités et les informations de l'ONFP.</p>

            </div>
        </div>

        <section class="section">

            <div class="container" style="max-width:820px">

                <form role="search" action="{{ route('recherche') }}" method="get"
                    style="display:flex;gap:10px;margin-bottom:28px">

                    <label class="sr-only" for="rq">Rechercher</label>

                    <input id="rq" name="q" type="search" value="{{ $q }}" placeholder="Rechercher sur le site…"
                        minlength="2" maxlength="100" required>

                    <button class="btn btn-green" type="submit">
                        Rechercher
                    </button>

                </form>

                @if ($q === '')

                    <p class="results-count" aria-live="polite">
                        Saisissez un terme pour lancer votre recherche.
                    </p>

                @else

                    <p class="results-count" aria-live="polite">
                        {{ $total }} résultat(s) pour « {{ $q }} »
                    </p>

                    @if ($total === 0)

                        <div class="empty-state">
                            <h3>Aucun résultat trouvé</h3>
                            <p>
                                Essayez avec d'autres mots-clés ou une expression différente.
                            </p>
                        </div>

                    @endif

                    @if ($pagesTrouvees->isNotEmpty())

                        <h2 style="margin:28px 0 16px">
                            Pages institutionnelles
                        </h2>

                        <div class="doc-list">

                            @foreach ($pagesTrouvees as $page)

                                <a class="doc" href="{{ $page['url'] }}">

                                    <div>
                                        <h3>{{ $page['title'] }}</h3>
                                        <small>{{ $page['description'] }}</small>
                                    </div>

                                    <span class="dl">Consulter →</span>

                                </a>

                            @endforeach

                        </div>

                    @endif

                    @if ($articles->total() > 0)

                        <h2 style="margin:32px 0 16px">
                            Actualités
                        </h2>

                        <div class="doc-list">

                            @foreach ($articles as $article)

                                        <a class="doc"
                                            href="{{ route('articles.show', $article->getTranslation('slug', app()->getLocale())) }}">

                                            <div>

                                                <h3>
                                                    {{ $article->getTranslation('title', app()->getLocale()) }}
                                                </h3>

                                                <small>
                                                    {{ optional($article->published_at)->format('d/m/Y') }}

                                                    @if ($article->domaine)
                                                        · {{ $article->domaine->name }}
                                                    @endif
                                                </small>

                                                <p>
                                                    {{ \Illuminate\Support\Str::limit(
                                    strip_tags($article->getTranslation('excerpt', app()->getLocale()) ?: ''),
                                    220
                                ) }}
                                                </p>

                                            </div>

                                            <span class="dl">Lire →</span>

                                        </a>

                            @endforeach

                        </div>

                        <div style="margin-top:24px">
                            {{ $articles->links() }}
                        </div>

                    @endif

                @endif

            </div>

        </section>

    </main>

    @include('partials.footer')

</body>

</html>
