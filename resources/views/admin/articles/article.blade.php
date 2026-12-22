<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $article->meta_title ?: $article->title }} - ONFP</title>

    <meta name="description"
        content="{{ $article->meta_description ?: Str::limit(strip_tags($article->excerpt ?? ''), 160) }}">

    @unless ($article->seo_index)
        <meta name="robots" content="noindex">
    @endunless

    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" sizes="any">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        :root {
            --article-orange: #F28500;
            --article-dark: #202B38;
            --article-muted: #77818D;
            --article-border: #E9EDF1;
            --article-bg: #F7F8FA;
        }

        body {
            background: #fff;
            color: var(--article-dark);
        }

        /* STRUCTURE GENERALE */

        .article-page {
            background: var(--article-bg);
            padding: 42px 20px 70px;
        }

        .article-layout {
            max-width: 1240px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            align-items: start;
            gap: 38px;
        }

        /* ARTICLE PRINCIPAL */

        .article-main {
            min-width: 0;
            background: #fff;
            border: 1px solid var(--article-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(25, 40, 55, .035);
        }

        .article-content {
            padding: 34px 40px 45px;
            line-height: 1.85;
            overflow-wrap: anywhere;
        }

        .article-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            color: var(--article-muted);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: color .2s ease;
        }

        .article-back:hover {
            color: var(--article-orange);
        }

        .article-category {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 16px;
            background: #FFF3E4;
            color: #B96500;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .article-title {
            margin: 0 0 18px;
            color: var(--article-dark);
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.2;
            font-weight: 700;
            letter-spacing: -.7px;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            color: var(--article-muted);
            font-size: 13px;
        }

        .article-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .article-meta .meta-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #C6CDD4;
        }

        .article-cover {
            width: 100%;
            max-height: 490px;
            display: block;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 32px;
        }

        /* CONTENU REDACTIONNEL */

        .article-body {
            color: #424D59;
            font-size: 16px;
            line-height: 1.95;
        }

        .article-body p {
            margin: 0 0 22px;
        }

        .article-body h2 {
            margin: 38px 0 18px;
            color: var(--article-dark);
            font-family: 'Fraunces', Georgia, serif;
            font-size: 29px;
            line-height: 1.3;
        }

        .article-body h3 {
            margin: 30px 0 14px;
            color: var(--article-dark);
            font-size: 21px;
            line-height: 1.4;
        }

        .article-body a {
            color: #C66D00;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .article-body img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .article-body blockquote {
            margin: 28px 0;
            padding: 20px 24px;
            border-left: 4px solid var(--article-orange);
            background: #FFF8EF;
            border-radius: 0 10px 10px 0;
        }

        .article-body ul,
        .article-body ol {
            padding-left: 25px;
            margin-bottom: 22px;
        }

        .article-body li {
            margin-bottom: 8px;
        }

        /* VIDEO */

        .video-section {
            margin-top: 42px;
        }

        .video-section h2,
        .gallery-section h2 {
            margin-bottom: 18px;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 27px;
        }

        .video {
            width: 100%;
            aspect-ratio: 16 / 9;
            border: 0;
            border-radius: 12px;
            display: block;
        }

        /* GALERIE */

        .gallery-section {
            margin-top: 42px;
        }

        .galerie {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .galerie a {
            display: block;
            overflow: hidden;
            border-radius: 10px;
        }

        .galerie img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            display: block;
            transition: transform .35s ease;
        }

        .galerie a:hover img {
            transform: scale(1.045);
        }

        /* COLONNE LATERALE */

        .article-sidebar {
            position: sticky;
            top: 25px;
            min-width: 0;
        }

        .sidebar-heading {
            margin: 0 0 20px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--article-orange);
            color: var(--article-dark);
            font-family: 'Fraunces', Georgia, serif;
            font-size: 25px;
            line-height: 1.3;
        }

        .sidebar-heading span {
            display: block;
            margin-top: 5px;
            color: var(--article-muted);
            font-family: 'Manrope', sans-serif;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .related-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .related-card {
            display: block;
            padding: 11px;
            background: #fff;
            border: 1px solid var(--article-border);
            border-radius: 12px;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 5px 18px rgba(25, 40, 55, .035);
            transition: transform .25s ease, box-shadow .25s ease,
                border-color .25s ease;
        }

        .related-card:hover {
            transform: translateY(-3px);
            border-color: #F5C58E;
            box-shadow: 0 12px 25px rgba(25, 40, 55, .09);
        }

        .related-image {
            width: 100%;
            height: 155px;
            display: block;
            object-fit: cover;
            border-radius: 8px;
            background: #EEF1F4;
        }

        .related-date {
            display: block;
            margin: 13px 0 7px;
            color: var(--article-orange);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .related-title {
            margin: 0;
            color: var(--article-dark);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.5;
            transition: color .2s ease;
        }

        .related-card:hover .related-title {
            color: #D87500;
        }

        .related-excerpt {
            margin: 8px 0 0;
            color: var(--article-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .related-link {
            display: inline-block;
            margin-top: 12px;
            color: #C66D00;
            font-size: 12px;
            font-weight: 800;
        }

        .sidebar-empty {
            padding: 20px;
            background: #fff;
            border: 1px solid var(--article-border);
            border-radius: 12px;
            color: var(--article-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .article-layout {
                grid-template-columns: minmax(0, 1fr) 280px;
                gap: 22px;
            }

            .article-content {
                padding: 28px;
            }

            .related-image {
                height: 135px;
            }
        }

        @media (max-width: 760px) {
            .article-page {
                padding: 25px 14px 45px;
            }

            .article-layout {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .article-sidebar {
                position: static;
            }

            .related-list {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .related-image {
                height: 130px;
            }

            .article-content {
                padding: 24px 20px 32px;
            }

            .article-title {
                font-size: 31px;
            }
        }

        @media (max-width: 480px) {
            .related-list {
                grid-template-columns: 1fr;
            }

            .related-card {
                display: grid;
                grid-template-columns: 112px minmax(0, 1fr);
                align-items: center;
                gap: 12px;
            }

            .related-image {
                height: 105px;
                grid-row: span 2;
            }

            .related-info {
                min-width: 0;
            }

            .related-date {
                margin-top: 0;
                font-size: 10px;
            }

            .related-title {
                font-size: 13px;
            }

            .related-excerpt,
            .related-link {
                display: none;
            }

            .article-content {
                padding: 22px 17px 28px;
            }

            .article-title {
                font-size: 27px;
            }

            .article-body {
                font-size: 15px;
            }

            .galerie {
                grid-template-columns: 1fr;
            }
        }


        /* =========================================
   BANDEAU HERO DES ARTICLES
========================================= */

        .art-hero {
            position: relative;
            padding: 48px 20px 42px;
            background: linear-gradient(120deg, #172D3C 0%, #25485A 100%);
            color: #fff;
            overflow: hidden;
        }

        .art-hero::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            right: 5%;
            top: -190px;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .art-hero .container {
            position: relative;
            z-index: 1;
            max-width: 1240px;
            margin: 0 auto;
        }

        .art-hero .breadcrumb {
            margin-bottom: 24px;
        }

        .art-hero .breadcrumb ol {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            padding: 0;
            margin: 0;
            list-style: none;
            color: rgba(255, 255, 255, .65);
            font-size: 12px;
        }

        .art-hero .breadcrumb li:not(:last-child)::after {
            content: "/";
            margin-left: 9px;
            color: rgba(255, 255, 255, .4);
        }

        .art-hero .breadcrumb a {
            color: rgba(255, 255, 255, .8);
            text-decoration: none;
        }

        .art-hero .breadcrumb a:hover {
            color: #fff;
        }

        .art-hero h1 {
            max-width: 900px;
            margin: 0 0 24px;
            color: #fff;
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(30px, 4vw, 46px);
            line-height: 1.2;
        }

        .art-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
            color: rgba(255, 255, 255, .8);
            font-size: 13px;
        }

        .art-meta>span,
        .art-meta time {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .art-badge {
            padding: 6px 13px;
            border-radius: 30px;
            background: #F28500;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        @media (max-width: 600px) {
            .art-hero {
                padding: 32px 16px;
            }

            .art-hero h1 {
                font-size: 29px;
            }

            .art-meta {
                gap: 10px;
                font-size: 12px;
            }
        }

        /* =========================================
   PARTAGE ARTICLE
========================================= */

        .article-share {
            margin-top: 42px;
            padding: 25px;
            background: #F7F8FA;
            border: 1px solid #E9EDF1;
            border-radius: 12px;
        }

        .article-share h2 {
            margin: 0 0 7px;
            color: #263746;
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
        }

        .article-share>p {
            margin: 0 0 20px;
            color: #77818D;
            font-size: 13px;
        }

        .share-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .share-btn {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 17px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform .2s ease, opacity .2s ease;
        }

        .share-btn:hover {
            color: #fff;
            opacity: .9;
            transform: translateY(-2px);
        }

        .share-facebook {
            background: #4267A9;
        }

        .share-x {
            background: #171717;
        }

        .share-email {
            background: #7B8490;
        }

        .share-whatsapp {
            background: #20B96B;
        }

        .share-copy {
            background: #F28500;
        }

        .copy-feedback {
            min-height: 18px;
            margin: 10px 0 0 !important;
            color: #218653 !important;
            font-size: 12px !important;
        }

        @media (max-width: 600px) {
            .article-share {
                padding: 18px;
            }

            .share-buttons {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .share-btn {
                padding: 10px 8px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar', ['active' => 'actualites'])

    @php
        $date = $article->published_at
            ->locale('fr')
            ->isoFormat('D MMMM YYYY');

        $nombreMots = str_word_count(strip_tags($body));

        $lecture = max(1, (int) ceil($nombreMots / 200));
    @endphp

    <header class="page-hero art-hero">
        <div class="container">

            <nav class="breadcrumb" aria-label="Fil d'Ariane">
                <ol>
                    <li>
                        <a href="{{ route('home') }}">Accueil</a>
                    </li>

                    <li>
                        <a href="{{ route('actualites') }}">Actualités</a>
                    </li>

                    <li aria-current="page">
                        {{ \Illuminate\Support\Str::limit($article->title, 50) }}
                    </li>
                </ol>
            </nav>

            <h1>{{ $article->title }}</h1>

            <div class="art-meta">
                <span class="art-badge">Actualité</span>

                <time datetime="{{ $article->published_at->toDateString() }}">
                    {{ $date }}
                </time>

                <span>
                    <i class="far fa-clock" aria-hidden="true"></i>
                    {{ $lecture }} min de lecture
                </span>
            </div>

        </div>
    </header>

    <main id="contenu" class="article-page">

        <div class="article-layout">

            {{-- ARTICLE PRINCIPAL --}}
            <article class="article-main">

                <div class="article-content">

                    <a href="{{ route('actualites') }}" class="article-back">
                        ← Toutes les actualités
                    </a>

                    @if ($article->domaine)
                        <div>
                            <span class="article-category">
                                {{ $article->domaine->name }}
                            </span>
                        </div>
                    @endif

                    <h1 class="article-title">
                        {{ $article->title }}
                    </h1>

                    <div class="article-meta">

                        <span>
                            <i class="far fa-calendar-alt" aria-hidden="true"></i>
                            <time datetime="{{ $article->published_at->toDateString() }}">
                                {{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                            </time>
                        </span>

                        <span class="meta-dot"></span>

                        <span>
                            <i class="far fa-building" aria-hidden="true"></i>
                            Office National de Formation Professionnelle
                        </span>

                    </div>

                    @if ($article->featured_image)
                        <img class="article-cover" src="{{ asset('storage/' . $article->featured_image) }}"
                            alt="{{ $article->image_alt ?: $article->title }}" fetchpriority="high">
                    @endif

                    {{-- Contenu nettoyé dans le contrôleur --}}
                    <div class="article-body">
                        {!! $body !!}
                    </div>

                    {{-- VIDEO --}}
                    @if ($article->youtubeId())
                        <section class="video-section">
                            <h2>Vidéo</h2>

                            <iframe class="video" src="https://www.youtube-nocookie.com/embed/{{ $article->youtubeId() }}"
                                title="Vidéo : {{ $article->title }}" allow="encrypted-media; picture-in-picture"
                                allowfullscreen loading="lazy">
                            </iframe>
                        </section>
                    @endif

                    {{-- GALERIE PHOTOS --}}
                    @if ($article->images->isNotEmpty())
                        <section class="gallery-section">
                            <h2>Galerie photos</h2>

                            <div class="galerie">
                                @foreach ($article->images as $photo)
                                    <a href="{{ asset('storage/' . $photo->path) }}" target="_blank" rel="noopener noreferrer">

                                        <img src="{{ asset('storage/' . $photo->path) }}" loading="lazy"
                                            alt="{{ $article->title }}, photo {{ $loop->iteration }}">
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- PARTAGE DE L'ARTICLE --}}
                    <section class="article-share" aria-label="Partager cet article">

                        <h2>Vous avez aimé cet article ?</h2>

                        <p>Partagez cette actualité autour de vous.</p>

                        <div class="share-buttons">

                            <a class="share-btn share-facebook"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                Facebook
                            </a>

                            <a class="share-btn share-x"
                                href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-x-twitter" aria-hidden="true"></i>
                                Publier
                            </a>

                            <a class="share-btn share-email"
                                href="mailto:?subject={{ rawurlencode($article->title) }}&body={{ rawurlencode(url()->current()) }}">
                                <i class="far fa-envelope" aria-hidden="true"></i>
                                E-mail
                            </a>

                            <a class="share-btn share-whatsapp"
                                href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                WhatsApp
                            </a>

                            <button class="share-btn share-copy" type="button" id="copyArticleLink">
                                <i class="fas fa-link" aria-hidden="true"></i>
                                Copier le lien
                            </button>

                        </div>

                        <p class="copy-feedback" id="copyFeedback" aria-live="polite"></p>

                    </section>

                </div>
            </article>

            {{-- ARTICLES RECOMMANDES --}}
            <aside class="article-sidebar" aria-label="Autres actualités">

                <h2 class="sidebar-heading">
                    À lire également
                    <span>Les dernières actualités de l'ONFP</span>
                </h2>

                @if (isset($relatedArticles) && $relatedArticles->isNotEmpty())

                    <div class="related-list">

                        @foreach ($relatedArticles as $related)
                            <a class="related-card"
                                href="{{ route('articles.show', $related->getTranslation('slug', app()->getLocale())) }}">

                                <img class="related-image" src="{{ asset('storage/' . $related->featured_image) }}"
                                    alt="{{ $related->image_alt ?: $related->title }}" loading="lazy">

                                <div class="related-info">

                                    <span class="related-date">
                                        {{ $related->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                                    </span>

                                    <h3 class="related-title">
                                        {{ $related->title }}
                                    </h3>

                                    @if ($related->excerpt)
                                        <p class="related-excerpt">
                                            {{ Str::limit(strip_tags($related->excerpt), 100) }}
                                        </p>
                                    @endif

                                    <span class="related-link">
                                        Lire l'article →
                                    </span>

                                </div>
                            </a>
                        @endforeach

                    </div>

                @else

                    <div class="sidebar-empty">
                        Il n'y a pas encore d'autres actualités à afficher.
                    </div>

                @endif

            </aside>

        </div>

    </main>

    @include('partials.footer')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('copyArticleLink');
            const feedback = document.getElementById('copyFeedback');

            if (!button || !feedback) return;

            button.addEventListener('click', async function () {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    feedback.textContent = 'Lien copié avec succès.';
                } catch (error) {
                    feedback.textContent = 'Impossible de copier le lien automatiquement.';
                }
            });
        });

    </script>
</body>

</html>
