<!DOCTYPE html>
<html lang="fr">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $seoTitle = trim(strip_tags((string) ($article->meta_title ?: $article->title)));
        $seoTitle = $seoTitle . ' - ONFP';

        $seoDescription = $article->meta_description
            ?: Str::limit(strip_tags($article->excerpt ?: ''), 160);

        $seoDescription = trim(preg_replace('/\s+/', ' ', strip_tags($seoDescription)));

        // Photo principale de l'article.
        // Image institutionnelle en secours si aucune photo n'est renseignée.
        $seoImagePath = $article->featured_image
            ?: ($siteSettings['site_og_image'] ?? null);

        $seoImageUrl = $seoImagePath
            ? asset('storage/' . ltrim($seoImagePath, '/'))
            : null;

        $seoCanonical = url()->current();

        $seoImageAlt = $article->image_alt ?: $article->title;
        $seoIndexable = (bool) $article->seo_index;
    @endphp

    <title>{{ $seoTitle }}</title>

    <meta name="description" content="{{ $seoDescription }}">

    <meta name="robots" content="{{ $seoIndexable ? 'index, follow' : 'noindex, nofollow' }}">

    <link rel="canonical" href="{{ $seoCanonical }}">

    {{-- Open Graph : WhatsApp, Facebook, LinkedIn --}}
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Office National de Formation Professionnelle">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:locale" content="fr_SN">

    @if ($seoImageUrl)
        <meta property="og:image" content="{{ $seoImageUrl }}">
        <meta property="og:image:secure_url" content="{{ $seoImageUrl }}">
        <meta property="og:image:alt" content="{{ $seoImageAlt }}">
        <meta property="og:image:type" content="image/jpeg">
    @endif

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">

    @if ($seoImageUrl)
        <meta name="twitter:image" content="{{ $seoImageUrl }}">
        <meta name="twitter:image:alt" content="{{ $seoImageAlt }}">
    @endif

    @if (!empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $siteSettings['site_favicon']) }}">
    @endif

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
            width: min(1240px, calc(100% - 40px));
            margin: 28px auto 0;
            padding: 38px 42px;
            background: linear-gradient(120deg, #172D3C 0%, #25485A 100%);
            color: #fff;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(25, 40, 55, .10);
        }

        .art-hero::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            right: 5%;
            top: -180px;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow:
                0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .art-hero .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0;
        }

        .art-hero .breadcrumb {
            margin-bottom: 20px;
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
            max-width: 950px;
            margin: 0 0 20px;
            color: #fff;
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(28px, 3.5vw, 42px);
            line-height: 1.25;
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

        @media (max-width: 760px) {
            .art-hero {
                width: calc(100% - 28px);
                margin-top: 18px;
                padding: 28px 22px;
                border-radius: 12px;
            }

            .art-hero h1 {
                font-size: 29px;
            }

            .art-meta {
                gap: 10px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .art-hero {
                width: calc(100% - 20px);
                padding: 24px 17px;
            }

            .art-hero h1 {
                font-size: 25px;
            }
        }

        /* =========================================
   PARTAGE DE L'ARTICLE
========================================= */

        .article-share {
            position: relative;
            margin-top: 42px;
            padding: 28px;
            background: linear-gradient(135deg, #F8FAFC 0%, #FFF8EF 100%);
            border: 1px solid #E9EDF1;
            border-radius: 14px;
            overflow: hidden;
        }

        .article-share::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: #F28500;
        }

        .share-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }

        .share-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(242, 133, 0, .12);
            color: #E57C00;
            font-size: 20px;
        }

        .share-heading {
            min-width: 0;
        }

        .share-eyebrow {
            display: block;
            margin-bottom: 5px;
            color: #C66D00;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
        }

        .share-heading h2 {
            margin: 0 0 7px;
            color: #202B38;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.3;
        }

        .share-heading p {
            margin: 0;
            color: #77818D;
            font-size: 13px;
            line-height: 1.7;
        }

        .share-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .share-btn {
            min-height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 8px;
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease,
                background .2s ease;
        }

        .share-btn i {
            font-size: 16px;
        }

        .share-btn:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(25, 40, 55, .13);
        }

        .share-btn:focus-visible {
            outline: 3px solid rgba(242, 133, 0, .35);
            outline-offset: 3px;
        }

        .share-facebook {
            background: #1877F2;
        }

        .share-x {
            background: #171717;
        }

        .share-whatsapp {
            background: #20B96B;
        }

        .share-email {
            background: #526273;
        }

        .share-copy {
            background: #FFF;
            color: #C66D00;
            border-color: #F1C48F;
        }

        .share-copy:hover {
            background: #FFF3E4;
            color: #A95C00;
        }

        .copy-feedback {
            min-height: 18px;
            margin: 12px 0 0 !important;
            color: #218653 !important;
            font-size: 12px !important;
            font-weight: 700;
        }

        @media (max-width: 600px) {
            .article-share {
                padding: 22px 17px;
            }

            .share-header {
                gap: 12px;
            }

            .share-icon {
                width: 42px;
                height: 42px;
                font-size: 17px;
            }

            .share-heading h2 {
                font-size: 20px;
            }

            .share-buttons {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .share-btn {
                min-width: 0;
                padding: 11px 7px;
                font-size: 11px;
                gap: 7px;
            }
        }

        @media (max-width: 360px) {
            .share-buttons {
                grid-template-columns: 1fr;
            }
        }


        /* =========================================
   AUTEUR ET STATISTIQUES DE L'ARTICLE
========================================= */

        .article-author-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 23px 32px;
            border-top: 1px solid var(--article-border);
            background: #fff;
        }

        .article-author {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--article-muted);
            font-size: 14px;
            font-weight: 600;
        }

        .article-author-avatar {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #FFF3E4;
            color: var(--article-orange);
            font-size: 17px;
            font-weight: 800;
        }

        .article-statistics {
            display: flex;
            align-items: center;
            gap: 22px;
            color: var(--article-muted);
            font-size: 14px;
        }

        .article-statistics span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .article-statistics i {
            color: #89939E;
            font-size: 16px;
        }

        /* =========================================
   COMMENTAIRES
========================================= */

        .article-comments {
            margin-top: 30px;
            background: #fff;
            border: 1px solid var(--article-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .comments-heading {
            margin: 0;
            padding: 20px 25px;
            border-left: 5px solid #F28500;
            border-bottom: 1px solid var(--article-border);
            color: var(--article-dark);
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .comments-list {
            padding: 25px;
        }

        .comment-item {
            display: flex;
            gap: 15px;
            padding: 18px 0;
            border-bottom: 1px solid var(--article-border);
        }

        .comment-item:first-child {
            padding-top: 0;
        }

        .comment-avatar {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #EEF2F6;
            color: #435363;
            font-weight: 800;
        }

        .comment-content {
            min-width: 0;
        }

        .comment-name {
            margin: 0 0 4px;
            color: var(--article-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .comment-date {
            color: var(--article-muted);
            font-size: 11px;
        }

        .comment-text {
            margin: 10px 0 0;
            color: #4D5864;
            font-size: 14px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .comments-empty {
            padding: 30px 20px;
            color: var(--article-muted);
            text-align: center;
            font-size: 14px;
        }

        /* =========================================
   FORMULAIRE DE COMMENTAIRE
========================================= */

        .comment-form-section {
            margin-top: 22px;
            background: #fff;
            border: 1px solid var(--article-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .comment-form {
            padding: 28px;
        }

        .comment-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 15px;
        }

        .comment-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .comment-field.full {
            grid-column: 1 / -1;
        }

        .comment-field label {
            color: #77818D;
            font-size: 14px;
            font-weight: 600;
        }

        .comment-field input,
        .comment-field textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DDE2E7;
            border-radius: 5px;
            background: #fff;
            color: var(--article-dark);
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .comment-field input {
            min-height: 49px;
        }

        .comment-field textarea {
            min-height: 155px;
            resize: vertical;
        }

        .comment-field input:focus,
        .comment-field textarea:focus {
            border-color: var(--article-orange);
            box-shadow: 0 0 0 3px rgba(242, 133, 0, .10);
        }

        .comment-submit {
            margin-top: 22px;
            padding: 13px 23px;
            border: 0;
            border-radius: 6px;
            background: var(--article-orange);
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .comment-submit:hover {
            background: #D87500;
            transform: translateY(-2px);
        }

        .comment-notice {
            margin: 20px 28px 0;
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .comment-success {
            background: #EAF7EF;
            color: #207747;
        }

        .comment-error {
            background: #FFF0EF;
            color: #B42318;
        }

        .comment-moderation {
            margin: 15px 0 0;
            color: var(--article-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* Champ anti-robot invisible */
        .comment-honeypot {
            position: absolute !important;
            left: -10000px !important;
            width: 1px !important;
            height: 1px !important;
            overflow: hidden !important;
        }

        @media (max-width: 600px) {
            .article-author-bar {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .article-statistics {
                gap: 18px;
            }

            .comments-heading {
                padding: 17px 18px;
                font-size: 18px;
            }

            .comments-list,
            .comment-form {
                padding: 20px;
            }

            .comment-form-grid {
                grid-template-columns: 1fr;
            }

            .comment-field.full {
                grid-column: auto;
            }
        }


        /* =========================================
   ESPACE COMMENTAIRES
========================================= */

        .article-comments {
            margin-top: 42px;
        }

        .comments-heading {
            margin: 0 0 22px;
            padding: 17px 20px;
            background: #F7F8FA;
            border-left: 4px solid #F28500;
            border-radius: 5px;
            color: #202B38;
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
        }

        .comments-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 35px;
        }

        .comment-card {
            padding: 20px;
            background: #fff;
            border: 1px solid #E9EDF1;
            border-radius: 10px;
        }

        .comment-author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .comment-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #FFF3E4;
            color: #C66D00;
            font-weight: 800;
            font-size: 16px;
        }

        .comment-author strong {
            display: block;
            color: #202B38;
            font-size: 14px;
        }

        .comment-author time {
            display: block;
            margin-top: 3px;
            color: #929BA5;
            font-size: 11px;
        }

        .comment-content {
            margin: 0;
            color: #515D69;
            font-size: 14px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .comments-empty {
            margin-bottom: 30px;
            padding: 25px;
            text-align: center;
            background: #F7F8FA;
            border: 1px dashed #DCE2E8;
            border-radius: 10px;
            color: #77818D;
            font-size: 13px;
        }

        .comment-form-box {
            padding: 25px;
            background: #fff;
            border: 1px solid #E9EDF1;
            border-radius: 12px;
        }

        .comment-form-box h3 {
            margin: 0 0 8px;
            color: #202B38;
            font-size: 19px;
            font-weight: 800;
        }

        .comment-form-intro {
            margin: 0 0 22px;
            color: #77818D;
            font-size: 13px;
            line-height: 1.7;
        }

        .comment-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .comment-field {
            margin-bottom: 18px;
        }

        .comment-field label {
            display: block;
            margin-bottom: 8px;
            color: #46515D;
            font-size: 13px;
            font-weight: 700;
        }

        .comment-field input,
        .comment-field textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DDE2E7;
            border-radius: 7px;
            background: #fff;
            color: #202B38;
            font: inherit;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .comment-field input:focus,
        .comment-field textarea:focus {
            outline: none;
            border-color: #F28500;
            box-shadow: 0 0 0 3px rgba(242, 133, 0, .10);
        }

        .comment-field textarea {
            min-height: 150px;
            resize: vertical;
        }

        .comment-field .field-error {
            display: block;
            margin-top: 6px;
            color: #C0392B;
            font-size: 12px;
        }

        .comment-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 12px 22px;
            border: 0;
            border-radius: 7px;
            background: #F28500;
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .comment-submit:hover {
            background: #D87500;
            transform: translateY(-2px);
        }

        .comment-notice {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .comment-notice.success {
            background: #EAF7EF;
            color: #217346;
            border: 1px solid #C9EBD5;
        }

        .comment-notice.error {
            background: #FCEDEC;
            color: #B42318;
            border: 1px solid #F5CECA;
        }

        @media (max-width: 600px) {
            .comment-form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .comment-form-box {
                padding: 19px;
            }

            .article-statistics {
                gap: 14px;
                padding: 13px;
            }
        }

        .article-stats {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 22px;
            padding: 16px 0;
            margin-bottom: 22px;
            border-bottom: 1px solid var(--article-border);
            color: #929BA4;
        }

        .article-stat {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 600;
        }

        .article-stat svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: #929BA4;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* Tags de l'article */
        .article-tags {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 28px 0;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .article-tags-label {
            color: #555;
            font-size: 13px;
            font-weight: 700;
        }

        .article-tags-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .article-tag {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border-radius: 20px;
            background: rgba(0, 133, 63, 0.08);
            color: #00853F;
            font-size: 12px;
            font-weight: 600;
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
                            {{ $siteSettings['site_name'] ?? 'ONFP' }}
                        </span>

                    </div>

                    {{-- VIDEO --}}
                    @if ($article->youtubeId())
                        <section class="video-section">
                            {{-- <h2>Vidéo</h2> --}}

                            <iframe class="video" src="https://www.youtube-nocookie.com/embed/{{ $article->youtubeId() }}"
                                title="Vidéo : {{ $article->title }}" allow="encrypted-media; picture-in-picture"
                                allowfullscreen loading="lazy">
                            </iframe>
                        </section>

                        {{-- IMAGE --}}
                    @elseif ($article->featured_image)
                        <img class="article-cover" src="{{ asset('storage/' . $article->featured_image) }}"
                            alt="{{ $article->image_alt ?: $article->title }}" fetchpriority="high">
                    @endif

                    {{-- Contenu nettoyé dans le contrôleur --}}
                    <div class="article-body">
                        {!! $body !!}
                    </div>

                    {{-- TAGS DE L'ARTICLE --}}
                    @if ($article->tags->isNotEmpty())
                        <div class="article-tags">
                            {{-- <span class="article-tags-label">Thématiques :</span> --}}

                            <div class="article-tags-list">
                                @foreach ($article->tags as $tag)
                                    <span class="article-tag">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="article-stats">
                        <span class="article-stat" aria-label="{{ number_format($article->views, 0, ',', ' ') }} vues">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>

                            <span>{{ number_format($article->views, 0, ',', ' ') }}</span>
                        </span>

                        <span class="article-stat" aria-label="{{ $article->comments->count() }} commentaires">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" />
                            </svg>

                            <span>{{ $article->comments->count() }}</span>
                        </span>
                    </div>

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


                    {{-- =========================================
                    COMMENTAIRES
                    ========================================= --}}

                    <section class="article-comments" id="commentaires">

                        <h2 class="comments-heading">
                            {{ $article->comments->count() }}
                            commentaire(s)
                        </h2>

                        {{-- Messages de retour --}}
                        @if (session('success'))
                            <div class="comment-notice success" role="status">
                                <i class="fas fa-check-circle"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('commentaire'))
                            <div class="comment-success">
                                {{ session('commentaire') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="comment-notice error" role="alert">
                                <strong>Votre commentaire n'a pas pu être envoyé.</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Liste des commentaires approuvés --}}
                        @if ($article->comments->isNotEmpty())

                            <div class="comments-list">

                                @foreach ($article->comments as $comment)

                                    <article class="comment-card">

                                        <div class="comment-author">

                                            <div class="comment-avatar">
                                                {{ mb_strtoupper(mb_substr($comment->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <strong>{{ $comment->name }}</strong>

                                                <time datetime="{{ $comment->created_at->toIso8601String() }}">
                                                    {{ $comment->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                                                </time>
                                            </div>

                                        </div>

                                        <p class="comment-content">
                                            {{ $comment->content }}
                                        </p>

                                    </article>

                                @endforeach

                            </div>

                        @else

                            <div class="comments-empty">
                                <i class="far fa-comments"></i>
                                <p>Aucun commentaire pour le moment.</p>
                                <p>Soyez le premier à partager votre avis sur cette actualité.</p>
                            </div>

                        @endif

                        {{-- Formulaire --}}
                        @if ($article->comments_enabled)

                            <div class="comment-form-box">

                                <h3>Laissez un commentaire</h3>

                                <p class="comment-form-intro">
                                    Votre adresse e-mail ne sera pas publiée.
                                    Votre commentaire sera soumis à validation avant sa publication.
                                </p>

                                <form
                                    action="{{ route('articles.comment', $article->getTranslation('slug', app()->getLocale())) }}"
                                    method="POST">

                                    @csrf

                                    {{-- Protection anti-spam : honeypot --}}
                                    <div style="position:absolute;left:-10000px" aria-hidden="true">
                                        <label for="website">Site web</label>
                                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                                    </div>

                                    <div class="comment-form-grid">

                                        <div class="comment-field">
                                            <label for="comment-name">Nom *</label>
                                            <input type="text" id="comment-name" name="name" value="{{ old('name') }}"
                                                maxlength="80" required autocomplete="name" placeholder="Votre nom">

                                            @error('name')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="comment-field">
                                            <label for="comment-email">Adresse e-mail *</label>
                                            <input type="email" id="comment-email" name="email" value="{{ old('email') }}"
                                                maxlength="150" required autocomplete="email" placeholder="votre@email.com">

                                            @error('email')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="comment-field">
                                        <label for="comment-content">Votre commentaire *</label>
                                        <textarea id="comment-content" name="content" minlength="3" maxlength="2000"
                                            required placeholder="Partagez votre avis...">{{ old('content') }}</textarea>

                                        @error('content')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <button type="submit" class="comment-submit">
                                        <i class="far fa-paper-plane"></i>
                                        Envoyer mon commentaire
                                    </button>

                                </form>

                            </div>

                        @else

                            <div class="comments-empty">
                                Les commentaires sont actuellement fermés pour cette actualité.
                            </div>

                        @endif

                    </section>

                    {{-- PARTAGE DE L'ARTICLE --}}
                    <section class="article-share" aria-label="Partager cette actualité">

                        <div class="share-header">
                            <span class="share-icon">
                                <i class="fas fa-share-alt" aria-hidden="true"></i>
                            </span>

                            <div class="share-heading">
                                <span class="share-eyebrow">FAITES CIRCULER L'INFORMATION</span>
                                <h2>Partager cette actualité</h2>
                                <p>Vous souhaitez faire connaître cette information ? Partagez-la avec votre réseau.</p>
                            </div>
                        </div>

                        <div class="share-buttons">

                            <a class="share-btn share-facebook"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($seoCanonical) }}"
                                target="_blank" rel="noopener noreferrer" aria-label="Partager sur Facebook">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span>Facebook</span>
                            </a>

                            <a class="share-btn share-x"
                                href="https://twitter.com/intent/tweet?url={{ urlencode($seoCanonical) }}&text={{ urlencode($article->title) }}"
                                target="_blank" rel="noopener noreferrer" aria-label="Partager sur X">
                                <i class="fab fa-x-twitter" aria-hidden="true"></i>
                                <span>Partager sur X</span>
                            </a>

                            <a class="share-btn share-whatsapp"
                                href="https://wa.me/?text={{ urlencode($article->title . ' - ' . $seoCanonical) }}"
                                target="_blank" rel="noopener noreferrer" aria-label="Partager sur WhatsApp">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                <span>WhatsApp</span>
                            </a>

                            <a class="share-btn share-email"
                                href="mailto:?subject={{ rawurlencode($article->title) }}&body={{ rawurlencode($seoCanonical) }}"
                                aria-label="Partager par e-mail">
                                <i class="far fa-envelope" aria-hidden="true"></i>
                                <span>E-mail</span>
                            </a>

                            <button class="share-btn share-copy" type="button" id="copyArticleLink">
                                <i class="fas fa-copy" aria-hidden="true"></i>
                                <span>Copier le lien</span>
                            </button>

                        </div>

                        <p class="copy-feedback" id="copyFeedback" role="status" aria-live="polite"></p>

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
