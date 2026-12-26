<!DOCTYPE html>
@php
    $siteName = $siteSettings['site_name'] ?? 'Office National de Formation Professionnelle';
    $siteAcronym = $siteSettings['site_acronym'] ?? 'ONFP';

    $siteDescription = trim((string) ($siteSettings['site_description'] ?? ''));
    $siteMission = trim((string) ($siteSettings['site_mission'] ?? ''));

    $siteObjectives = preg_split(
        '/\R+/',
        trim((string) ($siteSettings['site_objectives'] ?? '')),
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    $siteAttributions = preg_split(
        '/\R+/',
        trim((string) ($siteSettings['site_attributions'] ?? '')),
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    $siteInterventionAreas = preg_split(
        '/\R+/',
        trim((string) ($siteSettings['site_intervention_areas'] ?? '')),
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    $interventionDescriptions = [
        'Analyse de l’emploi, des métiers, des qualifications et des besoins en compétences pour orienter les politiques de formation.',
        'Développement des compétences et accompagnement des parcours de formation et de qualification professionnelle.',
        'Évaluation des acquis et reconnaissance des compétences professionnelles des bénéficiaires.',
        'Production, valorisation et diffusion de ressources documentaires et de supports pédagogiques.',
        'Accompagnement des projets de construction, d’aménagement et d’équipement des centres de formation professionnelle.',
    ];

    $siteLogo = !empty($siteSettings['site_logo'])
        ? asset('storage/' . ltrim($siteSettings['site_logo'], '/'))
        : asset('assets/img/logo-onfp.webp');

    $siteFavicon = !empty($siteSettings['site_favicon'])
        ? asset('storage/' . ltrim($siteSettings['site_favicon'], '/'))
        : asset('assets/img/favicon.ico');

    $siteOgImage = !empty($siteSettings['site_og_image'])
        ? asset('storage/' . ltrim($siteSettings['site_og_image'], '/'))
        : $siteLogo;

    $pageTitle = 'Présentation et gouvernance | ' . $siteAcronym;

    $pageDescription = \Illuminate\Support\Str::limit(
        strip_tags($siteDescription),
        160,
        ''
    );

    $canonicalUrl = url('/a-propos');
@endphp
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#F28500">

    <meta name="robots"
        content="{{ ($siteSettings['site_allow_indexing'] ?? '1') == '1' ? 'index, follow' : 'noindex, nofollow' }}">

    <link rel="canonical" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $siteOgImage }}">
    <meta property="og:locale" content="fr_SN">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $siteOgImage }}">

    <link rel="icon" href="{{ $siteFavicon }}">
    <link rel="apple-touch-icon" href="{{ $siteFavicon }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
      href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>

<body>

    @include('partials.navbar', ['active' => 'a-propos'])

    <main id="contenu">
        <div class="page-hero">
            <div class="container">

                <nav class="breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li>
                            <a href="{{ route('home') }}">Accueil</a>
                        </li>
                        <li aria-current="page">L'ONFP</li>
                    </ol>
                </nav>

                <h1>{{ $siteName }}</h1>

                @if ($siteDescription)
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($siteDescription), 280) }}</p>
                @endif

            </div>
        </div>

        <section class="section">
            <div class="container layout-side">
                <nav class="side-nav" aria-label="Dans cette page">
                    <a href="#presentation">Présentation</a><a href="#mot-dg">Mot de la Directrice générale</a><a
                        href="#vision">Vision & valeurs</a>
                    <a href="#statut">Statut & tutelle</a><a href="#gouvernance">Gouvernance</a><a
                        href="#organigramme">Organigramme</a><a href="#historique">Historique</a><a
                        href="#identite">Identité visuelle</a>
                </nav>
                <div>
                    <div class="prose anchor" id="presentation">

                        <h2 style="margin-top:0">Présentation</h2>

                        @if ($siteDescription)
                            @foreach (preg_split('/\R{2,}/', $siteDescription, -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
                                <p>{{ trim($paragraph) }}</p>
                            @endforeach
                        @endif

                        @if ($siteMission)
                            <h2>Mission institutionnelle</h2>

                            @foreach (preg_split('/\R{2,}/', $siteMission, -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
                                <p>{{ trim($paragraph) }}</p>
                            @endforeach
                        @endif

                        @if (count($siteObjectives))
                            <h2>Objectifs institutionnels</h2>

                            <ul>
                                @foreach ($siteObjectives as $objective)
                                    <li>{{ trim($objective) }}</li>
                                @endforeach
                            </ul>
                        @endif


                        @if (count($siteInterventionAreas))
                            <section class="intervention-section" aria-labelledby="intervention-title">
                                <div class="intervention-heading">
                                    <span class="intervention-eyebrow">NOS DOMAINES D'ACTION</span>
                                    <h2 id="intervention-title">Domaines d'intervention</h2>
                                    <p>
                                        L'ONFP déploie ses interventions autour de cinq domaines
                                        complémentaires au service du développement des compétences
                                        et de la formation professionnelle au Sénégal.
                                    </p>
                                </div>

                                <div class="intervention-grid">
                                    @foreach ($siteInterventionAreas as $area)
                                        <article class="intervention-card">
                                            <span class="intervention-number">
                                                {{ sprintf('%02d', $loop->iteration) }}
                                            </span>

                                            <h3>{{ trim($area) }}</h3>

                                            <p>
                                                {{ $interventionDescriptions[$loop->index] ?? '' }}
                                            </p>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endif


                        @if (count($siteAttributions))
                            <h2>Attributions</h2>

                            <ul>
                                @foreach ($siteAttributions as $attribution)
                                    <li>{{ trim($attribution) }}</li>
                                @endforeach
                            </ul>
                        @endif

                    </div>

                    <div class="anchor" id="mot-dg" style="margin-top:56px">
                        <h2>Mot de la Directrice générale</h2>
                        <div class="dg-block" style="margin-top:20px">
                            <div class="portrait"><em class="todo">[Photo officielle de la DG-800×1000 px]</em>
                            </div>
                            <div class="prose">
                                <blockquote>« Faire de chaque compétence acquise une porte ouverte vers l'emploi. »
                                </blockquote>
                                <p><em class="todo">[Texte du mot de la Directrice générale-à rédiger et valider par
                                        le Cabinet de la DG (≈ 250 à 350 mots)]</em></p>
                                <p class="signature">Dr Mame Awa Ndoye<span>Directrice générale de l'ONFP</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="anchor" id="vision" style="margin-top:56px">
                        <h2>Vision & valeurs</h2>
                        <p class="muted" style="max-width:680px">Être la référence de la formation professionnelle au
                            Sénégal, au service de l'emploi, de la compétitivité des entreprises et de l'équité
                            territoriale.</p>
                        <div class="grid grid-4" style="margin-top:22px">
                            <div class="card accent-green">
                                <h3>Excellence</h3>
                                <p>Des formations exigeantes, fondées sur des référentiels métiers à jour.</p>
                            </div>
                            <div class="card accent-yellow">
                                <h3>Équité</h3>
                                <p>Un accès à la qualification pour tous, sur l'ensemble du territoire.</p>
                            </div>
                            <div class="card accent-red">
                                <h3>Engagement</h3>
                                <p>Des équipes mobilisées pour l'insertion durable des bénéficiaires.</p>
                            </div>
                            <div class="card accent-orange">
                                <h3>Transparence</h3>
                                <p>Une gestion rigoureuse et redevable des ressources publiques.</p>
                            </div>
                        </div>
                    </div>

                    <div class="prose anchor" id="statut" style="margin-top:56px">
                        <h2>Statut & tutelle</h2>
                        <p>L'ONFP est un établissement public doté de la personnalité juridique et de l'autonomie
                            financière. <em class="todo">[Préciser la catégorie juridique exacte selon les textes en
                                vigueur]</em></p>
                        <ul>
                            <li>
                                <strong>Tutelle technique :</strong>
                                {{ $siteSettings['site_ministry'] ?? 'Ministère de tutelle' }}
                            </li>
                            </li>
                            <li><strong>Tutelle financière :</strong> Ministère des Finances et du Budget</li>
                            <li><strong>Texte fondateur :</strong> loi n°86-44 du 11 août 1986-<a
                                    href="{{ url('documentation') }}">consulter les textes</a></li>
                        </ul>
                    </div>

                    <div class="anchor" id="gouvernance" style="margin-top:56px">
                        <h2>Gouvernance</h2>
                        <div class="grid grid-2" style="margin-top:18px">
                            <div class="card"><span class="ico"><svg viewBox="0 0 24 24" width="22" height="22"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="9" cy="8" r="3.5" />
                                        <path d="M2.5 20c.8-3.5 3.4-5 6.5-5s5.7 1.5 6.5 5" />
                                        <circle cx="17" cy="9" r="2.5" />
                                        <path d="M17 14c2.3 0 4 1.3 4.5 4" />
                                    </svg></span>
                                <h3>Conseil d'administration</h3>
                                <p>Organe délibérant : il arrête les orientations, adopte le budget et approuve les
                                    comptes de l'Office. <em class="todo">[Composition, président du CA]</em></p>
                            </div>
                            <div class="card"><span class="ico"><svg viewBox="0 0 24 24" width="22" height="22"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="7" width="18" height="13" rx="2" />
                                        <path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18" />
                                    </svg></span>
                                <h3>Direction générale</h3>
                                <p>Assure la gestion de l'Office, met en œuvre les décisions du Conseil et coordonne les
                                    directions et les pôles régionaux.</p>
                            </div>
                        </div>
                    </div>

                    <div class="anchor" id="organigramme" style="margin-top:56px">
                        <h2>Organigramme</h2>
                        <p class="muted">Schéma indicatif-les intitulés des directions sont à confirmer à partir de
                            l'organigramme officiel en vigueur.</p>
                        <div class="org" style="margin-top:24px">
                            <div class="node top">Conseil d'administration</div>
                            <div class="connector"></div>
                            <div class="node mid">Direction générale</div>
                            <div class="connector"></div>
                            <div class="row">
                                <div class="node">Direction <em class="todo">[1]</em></div>
                                <div class="node">Direction <em class="todo">[2]</em></div>
                                <div class="node">Direction <em class="todo">[3]</em></div>
                                <div class="node">Direction <em class="todo">[4]</em></div>
                                <div class="node">Direction <em class="todo">[5]</em></div>
                                <div class="node">Direction <em class="todo">[6]</em></div>
                                <div class="node">Direction <em class="todo">[7]</em></div>
                            </div>
                            <div class="connector"></div>
                            <div class="row">
                                <div class="node" style="background:var(--paper-dim)">Pôle Nord</div>
                                <div class="node" style="background:var(--paper-dim)">Pôle Nord-Est</div>
                                <div class="node" style="background:var(--paper-dim)">Pôle Est</div>
                                <div class="node" style="background:var(--paper-dim)">Pôle Sud</div>
                                <div class="node" style="background:var(--paper-dim)">Pôle Centre</div>
                                <div class="node" style="background:var(--paper-dim)">Pôle Thiès</div>
                                <div class="node" style="background:var(--paper-dim)">Pôle Diourbel-Louga</div>
                            </div>
                        </div>
                    </div>

                    <div class="anchor" id="historique" style="margin-top:56px">
                        <h2>Historique</h2>
                        <ol class="timeline" style="margin-top:22px">
                            <li><span class="year">1986</span>
                                <div>
                                    <h3>Création de l'Office</h3>
                                    <p>La loi n°86-44 du 11 août 1986 institue l'Office National de Formation
                                        Professionnelle.</p>
                                </div>
                            </li>
                            <li><span class="year"><em class="todo">[année]</em></span>
                                <div>
                                    <h3><em class="todo">[Étape clé]</em></h3>
                                    <p><em class="todo">[Réformes, extension du réseau régional, grands programmes -
                                            à compléter]</em></p>
                                </div>
                            </li>
                            <li><span class="year"><em class="todo">[année]</em></span>
                                <div>
                                    <h3>Mise en place des pôles régionaux</h3>
                                    <p>Déploiement de sept pôles pour rapprocher l'offre de formation des territoires.
                                        <em class="todo">[date à confirmer]</em>
                                    </p>
                                </div>
                            </li>
                            <li><span class="year">2025</span>
                                <div>
                                    <h3>Étude prospective nationale</h3>
                                    <p>Restitution de l'étude sur les métiers, compétences et emplois durables pour les
                                        jeunes et les femmes à l'horizon 2035.</p>
                                </div>
                            </li>
                            <li><span class="year">2026</span>
                                <div>
                                    <h3>Nouvelle identité visuelle</h3>
                                    <p>Adoption à l'unanimité du nouveau logo par le Conseil d'administration le 22
                                        septembre 2026 et refonte des plateformes numériques.</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    <div class="anchor" id="identite" style="margin-top:56px">
                        <h2>Identité visuelle</h2>
                        <div class="grid grid-2" style="margin-top:18px;align-items:center">
                            <div class="card" style="align-items:center">
                                <img src="{{ $siteLogo }}" alt="Logo officiel de {{ $siteName }}" width="240"
                                    height="250" style="width:240px; height:auto; object-fit:contain">
                            </div>
                            <div class="prose">
                                <p>Le logo de l'ONFP reprend les couleurs du drapeau national-vert, jaune et rouge -
                                    associées à l'orange historique de l'Office et au gris métallique. Il symbolise
                                    l'élan d'une jeunesse qualifiée et la transmission du savoir.</p>
                                <p><a class="btn btn-outline btn-sm" href="{{ url('documentation') }}">Télécharger la
                                        charte
                                        graphique</a></p>
                                <div style="display:flex;gap:8px;flex-wrap:wrap">
                                    <span title="#00853F"
                                        style="width:38px;height:38px;border-radius:6px;background:#00853F;border:1px solid var(--line)"></span><span
                                        title="#FDB913"
                                        style="width:38px;height:38px;border-radius:6px;background:#FDB913;border:1px solid var(--line)"></span><span
                                        title="#E4032E"
                                        style="width:38px;height:38px;border-radius:6px;background:#E4032E;border:1px solid var(--line)"></span><span
                                        title="#F26522"
                                        style="width:38px;height:38px;border-radius:6px;background:#F26522;border:1px solid var(--line)"></span><span
                                        title="#3B3F45"
                                        style="width:38px;height:38px;border-radius:6px;background:#3B3F45;border:1px solid var(--line)"></span><span
                                        title="#1F2226"
                                        style="width:38px;height:38px;border-radius:6px;background:#1F2226;border:1px solid var(--line)"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>

</html>
