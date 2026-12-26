@php
    $settings = $siteSettings ?? [];

    $canonicalBase = rtrim(
        $settings['site_canonical_base'] ?? 'https://www.onfp.sn',
        '/'
    );

    // Le chemin est conservé, mais les paramètres de recherche sont exclus.
    $path = trim(request()->getPathInfo(), '/');

    $canonical = $seoCanonical
        ?? ($canonicalBase . ($path !== '' ? '/' . $path : '/'));

    $defaultTitle = $settings['site_meta_title']
        ?? 'ONFP | Office National de Formation Professionnelle';

    $defaultDescription = $settings['site_meta_description']
        ?? 'L’Office National de Formation Professionnelle accompagne le développement des compétences et de la formation professionnelle au Sénégal.';

    $title = $seoTitle ?? $defaultTitle;
    $description = $seoDescription ?? $defaultDescription;

    $ogTitle = $seoOgTitle
        ?? $settings['site_og_title']
        ?? $title;

    $ogDescription = $seoOgDescription
        ?? $settings['site_og_description']
        ?? $description;

    $imagePath = $seoImage
        ?? $settings['site_og_image']
        ?? null;

    if ($imagePath && preg_match('/^https?:\/\//i', $imagePath)) {
        $ogImage = $imagePath;
    } elseif ($imagePath) {
        $ogImage = $canonicalBase . '/storage/' . ltrim($imagePath, '/');
    } else {
        $ogImage = $canonicalBase . '/assets/img/logo-onfp.png';
    }

    $allowIndexing = filter_var(
        $settings['site_allow_indexing'] ?? true,
        FILTER_VALIDATE_BOOLEAN
    );

    $robots = $seoRobots
        ?? ($allowIndexing ? 'index, follow' : 'noindex, nofollow');

    $siteName = $settings['site_name']
        ?? 'Office National de Formation Professionnelle';

    $verificationGoogle = trim(
        $settings['site_google_verification'] ?? ''
    );

    $verificationBing = trim(
        $settings['site_bing_verification'] ?? ''
    );
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots }}">
<meta name="theme-color" content="#F28500">

<link rel="canonical" href="{{ $canonical }}">

@if(!empty($settings['site_favicon']))
    <link rel="icon" href="{{ asset('storage/' . $settings['site_favicon']) }}">
@else
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-32.png') }}">
@endif

<link rel="apple-touch-icon" href="{{ asset('assets/img/apple-touch-icon.png') }}">

<meta property="og:type" content="{{ $seoType ?? 'website' }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:alt" content="{{ $seoImageAlt ?? $siteName }}">
<meta property="og:locale" content="fr_SN">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">

@if($verificationGoogle !== '')
    <meta name="google-site-verification" content="{{ $verificationGoogle }}">
@endif

@if($verificationBing !== '')
    <meta name="msvalidate.01" content="{{ $verificationBing }}">
@endif
