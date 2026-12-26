<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualités| ONFP Sénégal</title>

    <meta name="description"
        content="Toute l'actualité de l'Office National de Formation Professionnelle : événements, formations, études et partenariats.">

    <meta name="theme-color" content="#00853F">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ONFP - Office National de Formation Professionnelle">
    <meta property="og:title" content="Actualités | ONFP">
    <meta property="og:description"
        content="Découvrez les actualités, événements, programmes et partenariats de l'ONFP.">
    <meta property="og:image" content="https://www.onfp.sn/assets/img/logo-onfp.png">
    <meta property="og:locale" content="fr_SN">

    <link rel="canonical" href="{{ url()->current() }}">

    @if(!empty($siteSettings['site_favicon']))
    <link rel="icon" href="{{ asset('storage/' . $siteSettings['site_favicon']) }}">
@endif
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
      href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">

    <style>
        :root {
            --news-green: #00853F;
            --news-green-dark: #05603a;
            --news-orange: #F28500;
            --news-text: #18251f;
            --news-muted: #748078;
            --news-border: #e8eee9;
            --news-bg: #f7f9f7;
        }

        /* BASE */

        .actualites-page {
            background: #fff;
            color: var(--news-text);
        }

        .actualites-page,
        .actualites-page * {
            box-sizing: border-box;
        }

        .actualites-page a {
            text-decoration: none;
        }

        /* HERO */

        .actualites-hero {
            position: relative;
            overflow: hidden;
            padding: 58px 0 65px;
            background:
                radial-gradient(circle at 90% 20%, rgba(242, 133, 0, .10), transparent 25%),
                radial-gradient(circle at 5% 100%, rgba(0, 133, 63, .10), transparent 30%),
                #f5f8f5;
            border-bottom: 1px solid var(--news-border);
        }

        .actualites-hero::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            right: -90px;
            bottom: -170px;
            border: 45px solid rgba(0, 133, 63, .045);
            border-radius: 50%;
            pointer-events: none;
        }

        .actualites-hero .container {
            position: relative;
            z-index: 1;
        }

        .actualites-breadcrumb {
            margin-bottom: 25px;
        }

        .actualites-breadcrumb ol {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0;
            margin: 0;
            list-style: none;
            font-size: 13px;
            color: var(--news-muted);
        }

        .actualites-breadcrumb li + li::before {
            content: "/";
            margin-right: 10px;
            color: #b5c0b8;
        }

        .actualites-breadcrumb a {
            color: var(--news-green);
            font-weight: 700;
        }

        .actualites-breadcrumb a:hover {
            color: var(--news-green-dark);
        }

        .actualites-hero h1 {
            margin: 0 0 12px;
            font-family: "Fraunces", Georgia, serif;
            font-size: clamp(36px, 5vw, 54px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -1.5px;
            color: #17271e;
        }

        .actualites-hero h1 span {
            color: var(--news-green);
        }

        .actualites-hero p {
            max-width: 620px;
            margin: 0;
            color: #65736a;
            font-size: 15px;
            line-height: 1.8;
        }

        .hero-accent {
            width: 55px;
            height: 4px;
            margin-bottom: 20px;
            background: var(--news-orange);
            border-radius: 10px;
        }

        /* CONTENU */

        .actualites-section {
            padding: 55px 0 75px;
        }

        /* BARRE DE RECHERCHE ET FILTRES */

        .actualites-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .actualites-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .actualites-filters a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 40px;
            padding: 9px 17px;
            border: 1px solid #e5ebe6;
            border-radius: 30px;
            background: #fff;
            color: #59675e;
            font-size: 12px;
            font-weight: 800;
            transition: all .2s ease;
        }

        .actualites-filters a:hover {
            color: var(--news-green);
            border-color: var(--news-green);
            background: #f4faf6;
        }

        .actualites-filters a[aria-current="true"] {
            color: #fff;
            border-color: var(--news-green);
            background: var(--news-green);
            box-shadow: 0 4px 12px rgba(0, 133, 63, .16);
        }

        .actualites-search {
            display: flex;
            align-items: center;
            gap: 8px;
            width: min(100%, 320px);
            padding: 5px 6px 5px 14px;
            border: 1px solid var(--news-border);
            border-radius: 30px;
            background: #fff;
            transition: border .2s, box-shadow .2s;
        }

        .actualites-search:focus-within {
            border-color: var(--news-green);
            box-shadow: 0 0 0 3px rgba(0, 133, 63, .08);
        }

        .actualites-search input {
            width: 100%;
            min-width: 0;
            height: 36px;
            padding: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--news-text);
            font: inherit;
            font-size: 12px;
        }

        .actualites-search button {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: var(--news-green);
            color: #fff;
            cursor: pointer;
            transition: background .2s;
        }

        .actualites-search button:hover {
            background: var(--news-green-dark);
        }

        /* COMPTEUR */

        .actualites-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .actualites-heading h2 {
            margin: 0;
            font-family: "Fraunces", Georgia, serif;
            font-size: 23px;
            color: #17271e;
        }

        .actualites-count {
            padding: 7px 13px;
            border-radius: 20px;
            background: #eff7f1;
            color: var(--news-green);
            font-size: 11px;
            font-weight: 800;
        }

        /* GRILLE */

        .actualites-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
        }

        /* CARTE */

        .actualite-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            border: 1px solid #edf0ed;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 5px 20px rgba(25, 50, 35, .045);
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        }

        .actualite-card:hover {
            transform: translateY(-6px);
            border-color: #dce9df;
            box-shadow: 0 15px 35px rgba(25, 50, 35, .11);
        }

        .actualite-image {
            position: relative;
            display: block;
            overflow: hidden;
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, #e6f0e8, #dce9df);
        }

        .actualite-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .actualite-card:hover .actualite-image img {
            transform: scale(1.06);
        }

        .actualite-image::after {
            content: "";
            position: absolute;
            inset: 45% 0 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, .28));
            pointer-events: none;
        }

        .actualite-category {
            position: absolute;
            z-index: 1;
            top: 15px;
            left: 15px;
            max-width: calc(100% - 30px);
            padding: 7px 12px;
            overflow: hidden;
            border-radius: 5px;
            background: var(--news-green);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .actualite-placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            color: var(--news-green);
            font-size: 40px;
        }

        .actualite-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 21px 21px 19px;
        }

        .actualite-date {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 12px;
            color: #89958c;
            font-size: 11px;
            font-weight: 700;
        }

        .actualite-date svg {
            flex-shrink: 0;
            color: var(--news-green);
        }

        .actualite-title {
            margin: 0 0 11px;
            font-family: "Manrope", sans-serif;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.55;
            color: #203127;
            transition: color .2s;
        }

        .actualite-title a {
            color: inherit;
        }

        .actualite-title a:hover {
            color: var(--news-green);
        }

        .actualite-excerpt {
            display: -webkit-box;
            overflow: hidden;
            margin: 0 0 20px;
            color: #77837a;
            font-size: 12px;
            line-height: 1.85;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        .actualite-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #f0f2f0;
        }

        .actualite-read {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 9px 14px;
            border-radius: 6px;
            background: var(--news-green);
            color: #fff !important;
            font-size: 11px;
            font-weight: 800;
            transition: background .2s, transform .2s;
        }

        .actualite-read:hover {
            transform: translateY(-2px);
            background: var(--news-green-dark);
        }

        .actualite-album {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 38px;
            padding: 8px 10px;
            border: 1px solid #e4ebe5;
            border-radius: 6px;
            background: #fff;
            color: #56645a;
            font: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s;
        }

        .actualite-album:hover {
            border-color: var(--news-green);
            color: var(--news-green);
            background: #f4faf6;
        }

        /* ÉTAT VIDE */

        .actualites-empty {
            padding: 65px 20px;
            border: 1px dashed #dce7de;
            border-radius: 14px;
            background: #fafcfa;
            text-align: center;
        }

        .actualites-empty-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #edf6ef;
            color: var(--news-green);
            font-size: 26px;
        }

        .actualites-empty h3 {
            margin: 0 0 9px;
            font-family: "Fraunces", Georgia, serif;
            font-size: 23px;
        }

        .actualites-empty p {
            margin: 0;
            color: var(--news-muted);
            font-size: 13px;
        }

        /* PAGINATION */

        .actualites-pagination {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 45px;
        }

        .actualites-pagination a,
        .actualites-pagination span {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #e6ece7;
            border-radius: 7px;
            background: #fff;
            color: #58665d;
            font-size: 12px;
            font-weight: 800;
            transition: all .2s;
        }

        .actualites-pagination a:hover {
            border-color: var(--news-green);
            color: var(--news-green);
        }

        .actualites-pagination [aria-current="page"] {
            border-color: var(--news-green);
            background: var(--news-green);
            color: #fff;
        }

        /* ESPACE PRESSE */

        .presse-section {
            position: relative;
            overflow: hidden;
            padding: 60px 0;
            background: #f3f7f3;
        }

        .presse-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 35px;
            padding: 35px 40px;
            border: 1px solid #e6eee7;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(25, 50, 35, .04);
        }

        .presse-content {
            max-width: 570px;
        }

        .presse-eyebrow {
            display: inline-block;
            margin-bottom: 12px;
            color: var(--news-green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .presse-content h2 {
            margin: 0 0 12px;
            font-family: "Fraunces", Georgia, serif;
            font-size: 30px;
            color: #17271e;
        }

        .presse-content p {
            margin: 0;
            color: #758178;
            font-size: 13px;
            line-height: 1.8;
        }

        .presse-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .presse-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 44px;
            padding: 12px 19px;
            border: 1px solid var(--news-green);
            border-radius: 6px;
            color: var(--news-green);
            font-size: 11px;
            font-weight: 800;
            transition: all .2s;
        }

        .presse-btn.primary {
            background: var(--news-green);
            color: #fff;
        }

        .presse-btn:hover {
            transform: translateY(-2px);
            background: var(--news-green-dark);
            border-color: var(--news-green-dark);
            color: #fff;
        }

        /* ALBUM MODAL */

        #album {
            width: min(1000px, 94vw);
            max-width: 1000px;
            max-height: 94vh;
            padding: 0;
            overflow: hidden;
            border: 0;
            border-radius: 14px;
            background: #101a14;
            color: #fff;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .4);
        }

        #album::backdrop {
            background: rgba(5, 15, 9, .86);
            backdrop-filter: blur(5px);
        }

        .album-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .album-header strong {
            overflow: hidden;
            font-size: 13px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .album-close {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            width: 38px;
            height: 38px;
            border: 1px solid #ffffff35;
            border-radius: 50%;
            background: transparent;
            color: #fff;
            font-size: 19px;
            cursor: pointer;
        }

        .album-close:hover {
            background: #fff;
            color: #17271e;
        }

        #album-img {
            display: block;
            width: 100%;
            height: min(68vh, 650px);
            object-fit: contain;
            background: #0b100d;
        }

        .album-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
        }

        .album-footer button {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 42px;
            height: 42px;
            border: 1px solid #ffffff40;
            border-radius: 50%;
            background: transparent;
            color: #fff;
            font-size: 19px;
            cursor: pointer;
        }

        .album-footer button:hover {
            background: var(--news-green);
            border-color: var(--news-green);
        }

        #album-num {
            color: #d0d8d1;
            font-size: 12px;
            font-weight: 800;
        }

        /* ACCESSIBILITÉ */

        .actualites-page a:focus-visible,
        .actualites-page button:focus-visible {
            outline: 3px solid var(--news-orange);
            outline-offset: 3px;
        }

        /* RESPONSIVE */

        @media (max-width: 992px) {
            .actualites-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .presse-box {
                padding: 30px;
            }
        }

        @media (max-width: 650px) {
            .actualites-hero {
                padding: 40px 0 45px;
            }

            .actualites-section {
                padding: 35px 0 50px;
            }

            .actualites-toolbar {
                align-items: stretch;
                gap: 18px;
            }

            .actualites-filters {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding: 3px 2px 10px;
                scrollbar-width: thin;
            }

            .actualites-filters a {
                flex-shrink: 0;
            }

            .actualites-search {
                width: 100%;
            }

            .actualites-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .actualite-image {
                aspect-ratio: 16 / 9;
            }

            .actualite-content {
                padding: 18px;
            }

            .actualite-title {
                font-size: 15px;
            }

            .presse-section {
                padding: 35px 0;
            }

            .presse-box {
                align-items: flex-start;
                flex-direction: column;
                padding: 25px 20px;
                gap: 22px;
            }

            .presse-content h2 {
                font-size: 25px;
            }

            .presse-actions {
                width: 100%;
            }

            .presse-btn {
                flex: 1;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .actualites-page *,
            #album * {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar', ['active' => 'actualites'])

    <main id="contenu" class="actualites-page">

        {{-- EN-TÊTE --}}
        <section class="actualites-hero">
            <div class="container">

                <nav class="actualites-breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li>
                            <a href="{{ route('home') }}">Accueil</a>
                        </li>
                        <li aria-current="page">Actualités</li>
                    </ol>
                </nav>

                <div class="hero-accent"></div>

                <h1>Nos <span>actualités</span></h1>

                <p>
                    Retrouvez toute l'actualité de l'Office National de Formation
                    Professionnelle : événements, programmes, initiatives et
                    partenariats au service du développement des compétences.
                </p>

            </div>
        </section>

        {{-- LISTE DES ACTUALITÉS --}}
        <section class="actualites-section">
            <div class="container">

                {{-- RECHERCHE ET FILTRES --}}
                <div class="actualites-toolbar">

                    <nav class="actualites-filters" aria-label="Filtrer par domaine">

                        <a href="{{ url()->current() . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '') }}"
                            @if (!request('domaine')) aria-current="true" @endif>
                            Toutes
                        </a>

                        @foreach ($domaines as $domaine)
                                                    <a href="{{ url()->current() . '?' . http_build_query(array_filter([
                                'domaine' => $domaine->id,
                                'q' => request('q'),
                            ], fn($value) => $value !== null && $value !== '')) }}"
                                                        @if (request('domaine') == $domaine->id) aria-current="true" @endif>
                                                        {{ $domaine->name }}
                                                    </a>
                        @endforeach

                    </nav>

                    <form class="actualites-search"
                        action="{{ url()->current() }}"
                        method="GET"
                        role="search">

                        <input type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Rechercher une actualité..."
                            aria-label="Rechercher une actualité">

                        @if (request('domaine'))
                            <input type="hidden"
                                name="domaine"
                                value="{{ request('domaine') }}">
                        @endif

                        <button type="submit" aria-label="Lancer la recherche">
                            <svg width="17" height="17" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                        </button>

                    </form>

                </div>

                {{-- TITRE ET COMPTEUR --}}
                <div class="actualites-heading">

                    <h2>À la une</h2>

                    <span class="actualites-count" aria-live="polite">
                        {{ $articles->total() }} actualité(s)
                    </span>

                </div>

                {{-- GRILLE DES ARTICLES --}}
                @if ($articles->isNotEmpty())

                    <div class="actualites-grid">

                        @foreach ($articles as $article)

                                                @php
                                                    $album = collect([$article->featured_image])
                                                        ->merge($article->images->pluck('path'))
                                                        ->filter()
                                                        ->unique()
                                                        ->values()
                                                        ->map(fn($path) => asset('storage/' . $path));
                                                @endphp

                                                <article class="actualite-card">

                                                    {{-- IMAGE --}}
                                                    <a class="actualite-image"
                                                        href="{{ route('articles.show', $article->slug) }}"
                                                        aria-label="Lire : {{ $article->title }}">

                                                        @if ($article->featured_image)

                                                            <img
                                                                src="{{ asset('storage/' . $article->featured_image) }}"
                                                                alt="{{ $article->image_alt ?: $article->title }}"
                                                                loading="lazy"
                                                                decoding="async"
                                                                onerror="this.style.display='none'">

                                                        @else

                                                            <div class="actualite-placeholder" aria-hidden="true">
                                                                <svg width="48" height="48"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="1.3">
                                                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                                    <path d="m21 15-5-5L5 21"></path>
                                                                </svg>
                                                            </div>

                                                        @endif

                                                        <span class="actualite-category">
                                                            {{ $article->domaine->name ?? 'Actualité' }}
                                                        </span>

                                                    </a>

                                                    {{-- CONTENU --}}
                                                    <div class="actualite-content">

                                                        <div class="actualite-date">

                                                            <svg width="14" height="14"
                                                                viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor"
                                                                stroke-width="2">
                                                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                                                            </svg>

                                                            @if ($article->published_at)
                                                                <time datetime="{{ $article->published_at->toDateString() }}">
                                                                    {{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                                                                </time>
                                                            @else
                                                                <span>Date non disponible</span>
                                                            @endif

                                                        </div>

                                                        <h3 class="actualite-title">
                                                            <a href="{{ route('articles.show', $article->slug) }}">
                                                                {{ $article->title }}
                                                            </a>
                                                        </h3>

                                                        <p class="actualite-excerpt">
                                                            {{ \Illuminate\Support\Str::limit(
                                strip_tags($article->excerpt ?: $article->body),
                                155
                            ) }}
                                                        </p>

                                                        {{-- ACTIONS --}}
                                                        <div class="actualite-actions">

                                                            <a class="actualite-read"
                                                                href="{{ route('articles.show', $article->slug) }}">

                                                                Lire l'article

                                                                <svg width="15" height="15"
                                                                    viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor"
                                                                    stroke-width="2">
                                                                    <path d="M5 12h14M12 5l7 7-7 7"></path>
                                                                </svg>

                                                            </a>

                                                            @if ($album->isNotEmpty())

                                                                <button type="button"
                                                                    class="actualite-album"
                                                                    data-album="{{ $album->toJson() }}"
                                                                    data-titre="{{ $article->title }}">

                                                                    <svg width="15" height="15"
                                                                        viewBox="0 0 24 24"
                                                                        fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                                        <path d="m21 15-5-5L5 21"></path>
                                                                    </svg>

                                                                    Album ({{ $album->count() }})

                                                                </button>

                                                            @endif

                                                        </div>

                                                    </div>

                                                </article>

                        @endforeach

                    </div>

                @else

                    {{-- AUCUN RÉSULTAT --}}
                    <div class="actualites-empty">

                        <div class="actualites-empty-icon">
                            <svg width="30" height="30"
                                viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.6">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </div>

                        <h3>Aucune actualité trouvée</h3>

                        <p>
                            Aucune actualité ne correspond à votre recherche.
                            Essayez avec d'autres mots-clés ou une autre catégorie.
                        </p>

                    </div>

                @endif

                {{-- PAGINATION --}}
                @if ($articles->hasPages())

                    <nav class="actualites-pagination" aria-label="Pagination">

                        @if ($articles->onFirstPage())
                            <span aria-disabled="true">←</span>
                        @else
                            <a href="{{ $articles->appends(request()->query())->previousPageUrl() }}"
                                aria-label="Page précédente">←</a>
                        @endif

                        @foreach ($articles->getUrlRange(
                                max(1, $articles->currentPage() - 2),
                                min($articles->lastPage(), $articles->currentPage() + 2)
                            ) as $page => $lien)

                                <a href="{{ $lien }}"
                                    @if ($page === $articles->currentPage()) aria-current="page" @endif>
                                    {{ $page }}
                                </a>

                        @endforeach

                        @if ($articles->hasMorePages())
                            <a href="{{ $articles->appends(request()->query())->nextPageUrl() }}"
                                aria-label="Page suivante">→</a>
                        @else
                            <span aria-disabled="true">→</span>
                        @endif

                    </nav>

                @endif

            </div>
        </section>

        {{-- ESPACE PRESSE --}}
        <section class="presse-section">

            <div class="container">

                <div class="presse-box">

                    <div class="presse-content">

                        <span class="presse-eyebrow">
                            Communication institutionnelle
                        </span>

                        <h2>Espace presse</h2>

                        <p>
                            Retrouvez les communiqués officiels, les dossiers
                            de presse et les ressources institutionnelles de
                            l'Office National de Formation Professionnelle.
                            Notre équipe reste à votre disposition pour toute
                            demande d'information.
                        </p>

                    </div>

                    <div class="presse-actions">

                        <a class="presse-btn primary"
                            href="{{ url('documentation') }}">
                            Communiqués & dossiers
                        </a>

                        <a class="presse-btn"
                            href="{{ url('contact') }}?objet=presse">
                            Contact presse
                        </a>

                    </div>

                </div>

            </div>

        </section>

    </main>

    {{-- FENÊTRE ALBUM PHOTO --}}
    <dialog id="album" aria-labelledby="album-titre">

        <div class="album-header">

            <strong id="album-titre">Galerie photos</strong>

            <button type="button"
                class="album-close"
                data-fermer
                aria-label="Fermer l'album">
                &times;
            </button>

        </div>

        <img id="album-img" src="" alt="">

        <div class="album-footer">

            <button type="button"
                data-pas="-1"
                aria-label="Photo précédente">
                ←
            </button>

            <span id="album-num" aria-live="polite"></span>

            <button type="button"
                data-pas="1"
                aria-label="Photo suivante">
                →
            </button>

        </div>

    </dialog>

    {{-- JAVASCRIPT ALBUM --}}
    <script>
        (function () {

            const boite = document.getElementById('album');
            const img = document.getElementById('album-img');

            if (!boite || !img) return;

            let photos = [];
            let n = 0;
            let titre = '';

            function montrer(i) {

                if (!photos.length) return;

                n = (i + photos.length) % photos.length;

                img.src = photos[n];
                img.alt = titre + ', photo ' + (n + 1);

                document.getElementById('album-num').textContent =
                    (n + 1) + ' / ' + photos.length;
            }

            document.querySelectorAll('[data-album]').forEach(function (bouton) {

                bouton.addEventListener('click', function () {

                    try {

                        photos = JSON.parse(bouton.dataset.album);
                        titre = bouton.dataset.titre || 'Galerie photos';

                        if (!photos.length) return;

                        document.getElementById('album-titre').textContent = titre;

                        montrer(0);

                        boite.showModal();

                    } catch (error) {

                        console.error('Impossible de charger cet album.', error);

                    }

                });

            });

            boite.addEventListener('click', function (e) {

                if (e.target === boite || e.target.closest('[data-fermer]')) {
                    boite.close();
                    return;
                }

                const bouton = e.target.closest('[data-pas]');

                if (bouton) {
                    montrer(n + Number(bouton.dataset.pas));
                }

            });

            boite.addEventListener('keydown', function (e) {

                if (e.key === 'ArrowLeft') {
                    montrer(n - 1);
                }

                if (e.key === 'ArrowRight') {
                    montrer(n + 1);
                }

            });

            boite.addEventListener('close', function () {
                img.removeAttribute('src');
            });

        })();
    </script>

    @include('partials.footer')

</body>
</html>
