<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pôles territoires-ONFP</title>
    <meta name="description"
        content="Les huit pôles régionaux de l'ONFP : Dakar, Nord, Nord-Est, Est, Sud, Centre, Thiès, Diourbel-Louga. Adresses et contacts.">
    <meta name="theme-color" content="#00853F">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ONFP-Office National de Formation Professionnelle">
    <meta property="og:title" content="Pôles territoires-ONFP">
    <meta property="og:description"
        content="Les huit pôles régionaux de l'ONFP : Dakar, Nord, Nord-Est, Est, Sud, Centre, Thiès, Diourbel-Louga. Adresses et contacts.">
    <meta property="og:image" content="https://www.onfp.sn/assets/img/logo-onfp.png">
    <meta property="og:locale" content="fr_SN">
    <link rel="canonical" href="{{ route('poles-regionaux') }}">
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
        #poles .poles-puces {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 28px
        }

        #poles .poles-puces a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border: 1px solid #DDE1E4;
            border-radius: 999px;
            background: #fff;
            color: #1F2226;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none
        }

        #poles .poles-puces a::before {
            content: "";
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--c)
        }

        #poles .poles-puces a:hover,
        #poles .poles-puces a.actif {
            border-color: var(--c);
            box-shadow: 0 0 0 1px var(--c)
        }

        #poles .poles-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr);
            gap: 32px;
            align-items: start
        }

        #poles .poles-carte {
            position: sticky;
            top: 100px;
            background: #fff;
            border: 1px solid #E6E9EC;
            border-radius: 18px;
            padding: 16px
        }

        #poles .poles-carte svg {
            display: block;
            width: 100%;
            height: auto
        }

        #poles .poles-carte text {
            font-size: 14px;
            font-weight: 700;
            fill: #1F2226;
            pointer-events: none;
            text-anchor: middle;
            paint-order: stroke;
            stroke: #fff;
            stroke-width: 3px;
            stroke-linejoin: round
        }

        #poles .poles-carte .note {
            font-size: 12px;
            font-weight: 600;
            fill: #5B5F66
        }

        #poles .poles-carte text.note:last-of-type {
            text-anchor: start
        }

        #poles .zone path {
            fill: var(--c);
            fill-opacity: .3;
            stroke: #fff;
            stroke-width: 1.5;
            stroke-linejoin: round;
            transition: fill-opacity .2s
        }

        #poles .zone:hover path,
        #poles .zone:focus path,
        #poles .zone.actif path {
            fill-opacity: .8
        }

        #poles .zone.dakar path {
            fill-opacity: .85
        }

        #poles .zone.dakar:hover path,
        #poles .zone.dakar.actif path {
            fill-opacity: 1
        }

        #poles .fiche-siege {
            margin: 0 0 10px;
            font-size: 13px;
            font-weight: 800
        }

        #poles .poles-fiches {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr));
            gap: 16px
        }

        #poles .fiche {
            background: #fff;
            color: #1F2226;
            border: 1px solid #E6E9EC;
            border-top: 5px solid var(--c);
            border-radius: 16px;
            padding: 20px;
            scroll-margin-top: 100px;
            transition: box-shadow .2s, transform .2s
        }

        #poles .fiche:hover,
        #poles .fiche.actif {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .1)
        }

        #poles .fiche.actif {
            border-color: var(--c)
        }

        #poles .fiche header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px
        }

        #poles .fiche h2 {
            margin: 0;
            font-size: 19px
        }

        #poles .fiche-num {
            display: grid;
            place-items: center;
            flex: 0 0 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--c);
            color: #fff;
            font-weight: 800
        }

        #poles .fiche-zones {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0
        }

        #poles .fiche-zones li {
            padding: 4px 10px;
            border-radius: 8px;
            background: #F1F3F5;
            font-size: 13px;
            font-weight: 700
        }

        #poles .fiche-confirmer {
            margin: 6px 0 0;
            font-size: 12px
        }

        #poles .fiche dl {
            margin: 14px 0 0;
            padding-top: 12px;
            border-top: 1px solid #E6E9EC;
            font-size: 14px
        }

        #poles .fiche dt {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #5B5F66
        }

        #poles .fiche dd {
            margin: 2px 0 10px;
            overflow-wrap: anywhere
        }

        #poles .poles-siege {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-top: 32px;
            padding: 24px 28px;
            border-radius: 18px;
            background: #00853F;
            color: #fff
        }

        #poles .poles-siege h2 {
            margin: 0 0 4px;
            font-size: 20px;
            color: #fff
        }

        #poles .poles-siege p {
            margin: 0;
            color: #fff
        }

        #poles .poles-siege a {
            color: #fff;
            font-weight: 800
        }

        @media (max-width:860px) {
            #poles .poles-layout {
                grid-template-columns: 1fr
            }

            #poles .poles-carte {
                position: static
            }
        }
    </style>
</head>

<body>
    {{-- <a class="skip-link" href="#contenu">Aller au contenu</a>

    <div class="badge-bar">
        <div class="container">
            <div class="flagdots"><i style="background:#00853F"></i><i style="background:#FDB913"></i><i
                    style="background:#E4032E"></i>
                <span style="margin-left:6px">République du Sénégal<span class="ministry">-Ministère de l'Emploi et de
                        la Formation professionnelle et technique</span></span>
            </div>
            <div class="links">
                <a class="hide-sm" href="mailto:onfp@onfp.sn">onfp@onfp.sn</a>
                <a class="hide-sm" href="tel:+221338279251">+221 33 827 92 51</a>
                <a href="https://sigof.onfp.sn" rel="noopener">Espace SIGOF</a>
                <span class="lang"><a href="#" aria-current="true" lang="fr">FR</a> <a href="#" lang="en"
                        title="Version anglaise-à développer">EN</a></span>
            </div>
        </div>
    </div>

    <header class="site">
        <div class="container nav-wrap">
            <a class="brand" href="index.html" aria-label="ONFP-Accueil">
                <img src="assets/img/logo-onfp-240.webp" alt="Logo ONFP-Office National de Formation Professionnelle"
                    width="64" height="67">
            </a>
            <nav class="main" aria-label="Navigation principale">
                <ul>
                    <li><a href="index.html">Accueil</a></li>
                    <li class="has-sub"><a href="{{ url('/a-propos') }}" aria-current="page">L'ONFP</a>
                        <ul class="submenu">
                            <li><a href="{{ url('/a-propos') }}">Présentation & gouvernance</a></li>
                            <li><a href="{{ url('/a-propos') }}#mot-dg">Mot de la Directrice générale</a></li>
                            <li><a href="{{ url('missions') }}">Nos missions</a></li>
                            <li><a href="{{ route('poles-regionaux') }}">Pôles territoires</a></li>
                            <li><a href="{{ url('documentation') }}">Documentation</a></li>
                        </ul>
                    </li>
                    <li class="has-sub"><a href="https://sigof.onfp.sn/login">Formations</a>
                        <ul class="submenu">
                            <li><a href="https://sigof.onfp.sn/login">Formations</a></li>
                            <li><a href="{{ url('certification') }}">Certification & VAE</a></li>
                            <li><a href="{{ url('entreprises') }}">Entreprises & employeurs</a></li>
                            <li><a href="{{ url('inscription') }}">Pré-inscription en ligne</a></li>
                        </ul>
                    </li>
                    <li><a href="operateurs.html">Opérateurs</a></li>
                    <li><a href="actualites.html">Actualités</a></li>
                    <li><a href="{{ url('marches-publics') }}">Marchés publics</a></li>
                    <li><a href="{{ url('contact') }}">Contact</a></li>
                </ul>
            </nav>
            <div class="nav-actions">
                <button class="icon-btn" type="button" data-open-search aria-label="Rechercher"><svg viewBox="0 0 24 24"
                        width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg></button>
                <a href="{{ url('inscription') }}" class="nav-cta">S'inscrire à une formation</a>
                <button class="icon-btn burger" type="button" aria-label="Ouvrir le menu" aria-controls="drawer"
                    aria-expanded="false"><svg viewBox="0 0 24 24" width="18" height="18" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg></button>
            </div>
        </div>
    </header>
    <div class="flag-strip" aria-hidden="true"><i></i><i></i><i></i></div>

    <div class="drawer" id="drawer" aria-hidden="true">
        <div class="backdrop" data-close-drawer></div>
        <div class="panel" role="dialog" aria-label="Menu">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <img src="assets/img/logo-onfp-240.webp" alt="ONFP" style="height:52px;width:auto">
                <button class="icon-btn" type="button" data-close-drawer aria-label="Fermer le menu"><svg
                        viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg></button>
            </div>
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="{{ url('/a-propos') }}">L'ONFP</a>
                    <ul>
                        <li><a href="{{ url('/a-propos') }}#mot-dg">Mot de la Directrice générale</a></li>
                        <li><a href="{{ url('missions') }}">Nos missions</a></li>
                        <li><a href="{{ route('poles-regionaux') }}">Pôles territoires</a></li>
                        <li><a href="{{ url('documentation') }}">Documentation</a></li>
                    </ul>
                </li>
                <li><a href="https://sigof.onfp.sn/login">Formations</a>
                    <ul>
                        <li><a href="{{ url('certification') }}">Certification & VAE</a></li>
                        <li><a href="{{ url('entreprises') }}">Entreprises & employeurs</a></li>
                        <li><a href="{{ url('inscription') }}">Pré-inscription en ligne</a></li>
                    </ul>
                </li>
                <li><a href="operateurs.html">Opérateurs</a></li>
                <li><a href="actualites.html">Actualités</a></li>
                <li><a href="{{ url('marches-publics') }}">Marchés publics</a></li>
                <li><a href="{{ url('contact') }}">Contact</a></li>
            </ul>
            <a href="{{ url('inscription') }}" class="btn btn-orange"
                style="width:100%;justify-content:center">S'inscrire à une formation</a>
        </div>
    </div>

    <div class="search-overlay" id="search-overlay" role="dialog" aria-label="Recherche">
        <button class="close" type="button" aria-label="Fermer la recherche">×</button>
        <form action="recherche.html" method="get" role="search">
            <label class="sr-only" for="q-global">Rechercher sur le site</label>
            <input id="q-global" type="search" name="q"
                placeholder="Rechercher une formation, un document, une actualité…">
            <button class="btn btn-solid" type="submit">Rechercher</button>
        </form>
    </div> --}}

    @include('partials.navbar', ['active' => 'poles-regionaux'])

    <main id="contenu">
        <div class="page-hero">
            <div class="container">
                <nav class="breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li><a href="{{ url('/') }}">Accueil</a></li>
                        <li><a href="{{ url('/a-propos') }}">L'ONFP</a></li>
                        <li aria-current="page">Pôles territoires</li>
                    </ol>
                </nav>
                <h1>Nos pôles régionaux</h1>
                <p>Huit pôles pour rapprocher l'offre de formation des populations, des collectivités et des entreprises
                    de chaque territoire.</p>
            </div>
        </div>
        <section class="section" id="poles">
            <div class="container">
                <nav class="poles-puces" aria-label="Choisir un pôle">
                    @foreach ($poles as $pole)
                        <a href="#{{ $pole->slug }}" data-cible="{{ $pole->slug }}" style="--c:{{ $pole->color }}">
                            {{ $pole->name }}
                        </a>
                    @endforeach
                </nav>

                <div class="poles-layout">
                    <div class="poles-carte">
                        <svg viewBox="0 0 720 564"
                            aria-label="Carte du Sénégal : les 14 régions et les huit pôles de l'ONFP">
                            <a href="#nord" class="zone" data-cible="nord" aria-label="Pôle Nord" style="--c:#00853F">
                                <path
                                    d="M306.3 26.3 L308.3 29.4 L310.3 29.7 L313.6 28.9 L332.2 30.3 L338.3 29.1 L343.5 31.1 L349.3 29.7 L356.1 30.6 L358.4 30.2 L363.3 27.6 L365.5 27.4 L372.4 30.2 L373.7 31.6 L373.3 35.8 L374.3 36.3 L378.5 35.9 L379.5 36.4 L380.6 40.2 L386.5 41.6 L388.3 44.1 L391.7 46.6 L395.4 50.9 L401.9 56.8 L405.5 58.9 L408.2 61.8 L412.3 63.8 L413.0 65.4 L412.1 68.1 L413.9 71.2 L413.4 74.2 L413.8 76.0 L419.9 78.3 L422.5 80.1 L423.8 81.8 L425.2 85.9 L426.8 87.7 L428.7 88.6 L430.4 88.2 L434.0 85.8 L437.5 81.4 L439.4 80.6 L441.4 80.6 L440.1 85.5 L440.5 86.6 L435.9 96.1 L424.8 100.6 L423.2 104.7 L411.0 115.8 L377.3 142.7 L372.9 139.5 L355.5 130.5 L345.2 115.8 L333.0 107.2 L327.2 107.6 L316.6 102.2 L254.2 102.1 L253.4 109.6 L236.2 110.8 L235.0 110.1 L212.6 84.4 L209.0 81.4 L206.1 84.0 L203.5 85.4 L201.6 88.9 L200.1 90.3 L179.0 102.2 L175.2 105.4 L173.3 108.9 L166.9 112.7 L164.8 117.8 L163.5 119.5 L158.4 120.1 L154.5 122.4 L150.4 123.4 L132.6 123.8 L134.9 119.2 L136.0 113.0 L136.2 100.8 L140.3 89.9 L140.8 82.3 L141.6 80.0 L143.1 78.7 L147.2 77.7 L148.9 76.6 L149.6 75.4 L154.5 55.1 L155.1 50.6 L157.4 46.3 L161.7 43.0 L164.2 42.5 L167.8 43.1 L170.3 43.0 L174.6 40.2 L177.2 39.4 L179.6 40.3 L183.5 45.0 L185.7 46.1 L190.8 46.0 L193.2 44.9 L196.2 45.7 L202.9 43.5 L206.7 44.4 L212.0 44.0 L217.0 45.6 L220.5 45.8 L225.7 47.8 L227.4 47.7 L230.5 46.2 L234.2 43.2 L235.9 42.9 L240.6 43.9 L243.5 43.1 L247.2 38.3 L250.1 36.4 L251.8 36.5 L254.2 39.6 L255.5 40.2 L258.6 39.7 L264.9 37.5 L275.4 38.1 L287.1 36.2 L289.4 35.4 L290.6 34.3 L290.2 32.7 L288.5 31.0 L287.8 29.5 L288.1 28.0 L289.0 26.9 L290.6 26.5 L292.1 27.0 L294.0 29.4 L295.9 30.7 L298.2 29.8 L299.3 26.8 L301.1 25.0 L303.5 24.0 L306.3 26.3Z" />
                            </a>
                            <a href="#nord-est" class="zone" data-cible="nord-est" aria-label="Pôle Nord-Est"
                                style="--c:#B7791F">
                                <path
                                    d="M440.5 86.6 L446.0 90.0 L449.7 88.2 L452.7 88.0 L456.9 86.4 L464.7 84.3 L466.1 84.5 L466.3 86.0 L464.4 89.5 L464.2 91.2 L465.3 92.0 L469.3 90.4 L471.0 90.4 L472.9 93.2 L476.6 96.1 L477.1 99.8 L478.6 103.6 L480.2 105.8 L484.5 109.8 L484.5 115.3 L486.9 118.2 L488.4 121.9 L487.8 127.9 L491.6 130.9 L494.1 134.5 L494.0 136.1 L492.4 138.7 L491.8 140.6 L493.0 144.4 L499.5 143.8 L502.3 145.6 L507.0 147.4 L509.0 149.8 L508.6 156.6 L509.8 159.1 L513.2 160.0 L514.7 159.8 L519.4 156.7 L521.1 156.4 L522.9 157.3 L523.9 159.1 L524.3 162.2 L526.3 165.2 L526.5 169.9 L527.8 173.5 L535.6 179.3 L537.0 180.8 L537.7 182.6 L537.2 184.2 L531.6 184.1 L530.5 185.0 L531.2 186.4 L534.6 189.6 L536.6 190.0 L540.1 189.5 L542.2 190.5 L543.0 192.1 L542.5 195.9 L543.0 198.1 L545.8 199.0 L549.9 203.0 L552.9 204.2 L564.6 220.3 L565.9 224.8 L565.6 226.6 L557.3 247.7 L548.4 261.4 L545.7 263.6 L529.3 265.7 L524.6 265.8 L495.1 260.3 L493.1 261.2 L463.2 282.4 L433.3 282.9 L428.0 282.1 L380.5 263.9 L376.7 261.4 L375.7 259.3 L370.9 254.8 L364.8 257.1 L359.6 262.7 L354.3 266.5 L340.8 269.8 L340.8 265.3 L340.1 264.6 L320.6 258.6 L317.7 257.2 L315.7 255.5 L319.9 252.3 L321.5 243.3 L326.2 240.1 L330.2 231.9 L325.4 221.3 L322.3 210.2 L329.8 207.4 L342.1 205.7 L350.7 203.1 L346.0 200.8 L348.0 188.5 L351.6 173.0 L342.5 174.2 L324.2 164.8 L328.2 158.7 L329.0 138.2 L337.7 135.0 L342.1 132.1 L350.8 123.9 L355.5 130.5 L372.9 139.5 L377.3 142.7 L411.0 115.8 L423.2 104.7 L424.8 100.6 L435.9 96.1 L440.5 86.6Z" />
                            </a>
                            <a href="#est" class="zone" data-cible="est" aria-label="Pôle Est" style="--c:#C2410C">
                                <path
                                    d="M599.3 240.0 L600.1 243.3 L602.3 245.2 L603.8 248.1 L608.4 249.3 L607.1 252.2 L607.4 253.4 L610.1 255.0 L610.0 256.9 L606.5 261.1 L605.8 264.9 L603.0 266.9 L602.3 268.8 L604.1 278.4 L603.9 283.3 L615.5 287.3 L616.2 288.8 L615.8 290.2 L614.2 290.8 L615.1 292.3 L617.4 294.9 L623.3 297.5 L628.4 308.6 L628.6 311.1 L627.8 315.7 L625.3 324.3 L625.3 329.0 L626.4 331.9 L632.1 337.6 L632.8 339.7 L632.1 346.6 L630.4 351.6 L626.8 355.4 L617.4 360.7 L620.4 364.2 L624.0 372.6 L626.4 376.4 L628.5 378.7 L634.8 383.4 L637.0 386.6 L640.1 387.6 L640.8 388.9 L639.0 397.0 L628.8 399.2 L625.9 402.5 L623.1 404.5 L620.8 404.5 L619.5 399.5 L612.8 397.5 L606.4 393.9 L600.3 389.6 L597.8 390.6 L597.8 393.2 L596.2 394.9 L596.8 396.9 L600.0 400.8 L600.6 403.5 L599.0 405.5 L592.6 404.8 L591.3 405.5 L589.1 411.4 L587.8 411.7 L584.9 408.8 L582.4 408.1 L579.5 408.8 L577.9 410.1 L577.3 411.7 L575.0 412.1 L573.7 413.7 L573.4 416.0 L572.1 418.4 L570.2 419.7 L566.7 420.7 L564.1 420.3 L560.9 418.4 L557.7 420.3 L553.2 420.7 L551.6 422.0 L552.3 427.3 L550.7 429.3 L548.1 430.9 L547.2 432.9 L547.2 434.9 L545.5 435.2 L541.7 434.2 L540.7 435.2 L540.4 437.2 L538.8 437.9 L536.9 437.9 L535.9 438.9 L535.9 440.2 L535.0 441.8 L532.7 441.2 L529.9 439.2 L527.3 436.5 L525.7 436.5 L523.8 434.6 L521.5 433.6 L515.4 433.6 L511.0 435.9 L508.7 435.9 L506.8 438.5 L504.9 438.5 L503.0 436.9 L500.1 435.9 L496.9 435.6 L495.3 435.6 L487.4 438.2 L485.2 437.6 L483.1 435.1 L482.4 426.1 L480.2 425.1 L480.2 424.4 L484.6 422.8 L483.2 421.5 L483.9 418.5 L482.8 415.9 L483.1 414.3 L481.2 413.0 L480.5 411.9 L479.0 412.0 L477.9 408.9 L477.8 407.2 L480.2 403.4 L479.2 401.6 L478.2 401.5 L475.7 402.7 L471.5 401.9 L467.0 401.9 L466.0 402.5 L465.1 405.2 L463.7 405.8 L464.4 403.3 L463.0 402.9 L459.2 404.3 L458.1 406.3 L457.0 406.5 L455.7 406.1 L455.1 405.3 L455.4 403.4 L453.6 404.7 L453.5 410.8 L451.0 412.0 L451.0 413.0 L449.0 412.9 L448.2 412.3 L447.2 409.2 L443.6 406.9 L443.9 403.4 L442.1 401.6 L443.4 399.2 L443.1 398.1 L437.0 398.5 L434.9 397.8 L434.8 396.8 L436.1 395.0 L436.4 391.8 L439.5 387.8 L435.6 386.2 L432.3 387.3 L430.9 386.6 L430.6 385.3 L431.6 383.5 L431.9 379.9 L428.5 379.7 L426.9 382.0 L422.7 383.3 L420.6 379.0 L418.8 377.5 L416.2 376.2 L411.1 374.8 L409.7 375.0 L406.1 376.9 L399.7 377.5 L394.7 380.2 L388.4 381.6 L380.3 386.3 L373.9 388.6 L372.0 389.1 L370.0 388.8 L367.3 387.6 L358.5 381.2 L356.7 378.5 L354.2 371.4 L352.8 369.5 L350.6 367.8 L346.0 365.6 L341.5 365.3 L337.1 366.5 L329.0 370.7 L323.0 367.4 L322.2 366.5 L319.1 357.1 L316.0 353.8 L318.4 348.9 L321.2 345.4 L331.8 342.8 L341.2 334.2 L342.4 327.5 L345.0 326.2 L345.9 324.7 L346.8 318.2 L345.6 310.9 L345.2 302.4 L343.2 298.3 L340.7 291.0 L340.8 269.8 L354.3 266.5 L359.6 262.7 L362.8 258.8 L366.4 256.2 L370.9 254.8 L375.7 259.3 L376.7 261.4 L380.5 263.9 L428.0 282.1 L433.3 282.9 L463.2 282.4 L493.1 261.2 L495.1 260.3 L524.6 265.8 L529.3 265.7 L545.7 263.6 L548.4 261.4 L557.3 247.7 L565.6 226.6 L565.9 224.8 L564.6 220.3 L552.9 204.2 L559.1 202.8 L560.1 203.1 L562.4 205.8 L570.3 210.8 L575.2 212.7 L576.7 214.9 L579.3 225.1 L580.8 226.0 L586.4 232.0 L593.2 235.2 L599.3 240.0Z" />
                                <path
                                    d="M639.0 397.0 L639.3 398.2 L644.0 400.6 L645.6 404.3 L647.5 405.5 L652.6 401.4 L653.6 396.9 L654.7 395.0 L656.3 394.1 L657.9 394.3 L660.4 397.2 L666.3 396.8 L666.8 397.3 L667.0 400.0 L670.3 399.4 L670.3 401.8 L671.1 404.0 L676.7 411.1 L674.8 415.6 L675.1 417.6 L678.5 421.7 L678.5 425.6 L679.1 427.5 L681.0 427.9 L685.2 430.7 L688.1 431.6 L687.1 433.9 L689.7 438.2 L691.1 439.0 L689.9 440.4 L689.4 444.7 L691.1 445.0 L692.3 444.5 L693.1 443.2 L693.4 441.2 L694.3 442.2 L695.3 447.6 L693.3 449.5 L691.3 448.9 L690.6 449.2 L690.5 449.9 L691.9 451.7 L690.5 455.2 L690.8 457.0 L690.0 458.6 L690.1 459.3 L691.8 460.3 L692.7 462.1 L693.0 464.6 L692.0 467.1 L693.3 470.3 L692.4 471.8 L689.5 472.5 L688.3 475.5 L686.8 476.9 L686.9 478.6 L689.0 479.8 L689.6 480.9 L689.0 485.7 L689.5 488.4 L689.2 489.7 L686.2 491.5 L688.2 492.5 L690.3 495.5 L690.9 493.4 L691.7 493.1 L693.5 498.7 L694.6 496.7 L696.0 498.6 L694.8 507.3 L691.8 507.1 L684.7 504.5 L681.0 504.1 L667.0 505.7 L658.7 508.9 L654.5 509.6 L645.6 509.2 L643.4 508.7 L636.4 505.6 L628.4 509.2 L626.0 509.0 L619.5 506.8 L616.8 506.9 L614.8 507.8 L611.2 511.2 L607.1 513.5 L588.7 518.3 L586.9 517.4 L583.9 512.6 L581.9 511.2 L577.2 509.4 L573.0 508.8 L569.0 510.0 L565.8 511.8 L563.3 512.0 L562.3 509.7 L557.4 504.8 L553.0 503.6 L543.7 503.7 L542.6 501.7 L540.9 500.9 L536.6 500.2 L535.4 499.1 L535.4 497.0 L532.7 494.6 L528.5 492.3 L524.5 492.4 L522.3 499.0 L521.0 500.1 L519.3 500.3 L517.3 499.5 L513.3 499.5 L511.7 498.7 L510.4 496.8 L510.0 494.7 L512.0 489.0 L512.5 484.8 L512.0 482.6 L510.6 481.1 L505.1 481.2 L503.1 480.2 L502.1 481.4 L500.5 480.8 L496.9 481.4 L494.8 479.7 L491.2 480.4 L488.0 479.1 L482.0 480.7 L479.7 479.5 L480.1 477.8 L479.2 475.6 L477.7 474.9 L474.6 475.9 L472.1 475.9 L468.1 474.5 L466.3 472.2 L467.2 470.1 L467.4 465.9 L465.6 461.2 L466.9 458.7 L466.0 456.8 L467.6 456.7 L468.2 455.8 L467.4 452.3 L465.4 450.8 L464.0 448.7 L462.9 445.5 L463.6 444.0 L463.1 440.5 L460.8 438.9 L461.2 436.8 L458.5 433.7 L456.7 432.6 L456.6 429.9 L453.5 427.0 L452.7 425.4 L451.9 420.9 L452.1 414.6 L451.0 413.0 L451.0 412.0 L453.5 410.8 L453.6 404.7 L455.4 403.4 L455.1 405.3 L455.7 406.1 L457.0 406.5 L458.1 406.3 L459.2 404.3 L463.0 402.9 L464.4 403.3 L463.7 405.8 L465.1 405.2 L466.0 402.5 L467.0 401.9 L471.5 401.9 L475.7 402.7 L478.2 401.5 L479.2 401.6 L480.2 403.4 L477.8 407.2 L477.9 408.9 L479.0 412.0 L480.5 411.9 L481.2 413.0 L483.1 414.3 L482.8 415.9 L483.9 418.5 L483.2 421.5 L484.6 422.8 L480.2 424.4 L480.2 425.1 L482.4 426.1 L483.1 435.1 L485.2 437.6 L487.4 438.2 L495.3 435.6 L496.9 435.6 L500.1 435.9 L503.0 436.9 L504.9 438.5 L506.8 438.5 L508.7 435.9 L511.0 435.9 L515.4 433.6 L521.5 433.6 L523.8 434.6 L525.7 436.5 L527.3 436.5 L529.9 439.2 L532.7 441.2 L535.0 441.8 L535.9 440.2 L535.9 438.9 L536.9 437.9 L538.8 437.9 L540.4 437.2 L540.7 435.2 L541.7 434.2 L545.5 435.2 L547.2 434.9 L547.2 432.9 L548.1 430.9 L550.7 429.3 L552.3 427.3 L551.6 422.0 L553.2 420.7 L557.7 420.3 L560.9 418.4 L564.1 420.3 L566.7 420.7 L570.2 419.7 L572.1 418.4 L573.4 416.0 L573.7 413.7 L575.0 412.1 L577.3 411.7 L577.9 410.1 L579.5 408.8 L582.4 408.1 L584.9 408.8 L587.8 411.7 L589.1 411.4 L591.3 405.5 L592.6 404.8 L599.0 405.5 L600.6 403.5 L600.0 400.8 L596.8 396.9 L596.2 394.9 L597.8 393.2 L597.8 390.6 L600.3 389.6 L606.4 393.9 L612.8 397.5 L619.5 399.5 L620.8 404.5 L623.1 404.5 L625.9 402.5 L628.8 399.2 L639.0 397.0Z" />
                            </a>
                            <a href="#sud" class="zone" data-cible="sud" aria-label="Pôle Sud" style="--c:#0F766E">
                                <path
                                    d="M194.5 503.5 L185.6 500.8 L181.7 500.4 L173.5 501.9 L171.8 502.8 L167.3 501.5 L146.6 512.0 L141.1 512.1 L133.4 513.6 L118.6 512.6 L114.6 513.5 L112.1 515.3 L110.4 510.1 L104.5 504.2 L104.0 502.8 L104.0 498.1 L106.4 493.8 L111.8 490.5 L117.5 490.8 L122.4 487.5 L124.2 484.5 L128.4 481.5 L130.4 483.8 L131.9 488.1 L133.4 489.1 L133.5 487.3 L134.6 485.9 L136.5 485.4 L138.7 485.9 L142.3 488.0 L149.2 490.6 L151.1 490.8 L153.3 489.7 L155.9 486.4 L157.8 485.4 L164.7 486.5 L168.5 484.4 L170.6 487.7 L179.1 484.5 L185.3 483.3 L188.4 481.4 L190.8 481.5 L195.6 484.9 L195.8 488.5 L197.4 491.9 L204.3 502.9 L194.5 503.5ZM118.1 421.5 L202.8 422.3 L199.4 427.6 L199.5 428.5 L201.7 429.5 L202.4 431.1 L198.0 440.4 L193.1 448.3 L193.6 452.7 L193.1 456.2 L190.6 460.1 L189.2 470.6 L188.5 470.6 L188.4 471.9 L186.7 474.9 L186.3 478.8 L183.2 480.8 L178.8 481.5 L174.7 483.8 L170.9 483.0 L166.8 483.0 L162.3 484.5 L156.3 484.1 L153.8 485.4 L152.1 488.4 L151.1 489.1 L146.7 487.7 L143.0 485.6 L141.3 484.1 L140.6 482.6 L138.2 481.6 L137.7 480.8 L137.8 479.6 L139.5 477.9 L140.6 477.7 L140.6 476.8 L139.0 476.8 L137.9 475.9 L136.9 473.0 L136.2 482.3 L135.3 482.3 L133.9 480.3 L129.9 476.8 L129.4 474.6 L126.3 477.9 L124.5 478.4 L122.4 477.3 L122.0 474.6 L127.2 466.9 L126.5 462.9 L125.7 466.8 L122.0 470.7 L120.6 473.3 L121.0 481.5 L117.7 482.9 L112.9 487.0 L109.3 488.3 L107.3 487.1 L106.4 484.2 L106.2 480.3 L106.8 476.4 L108.5 472.4 L111.4 470.2 L115.2 471.4 L115.3 469.8 L113.8 468.5 L111.5 468.1 L109.6 468.8 L106.1 472.5 L104.7 472.1 L105.6 470.3 L104.7 468.4 L107.1 465.0 L107.6 463.4 L107.0 461.4 L106.2 461.4 L105.0 463.2 L104.3 462.7 L104.0 461.0 L104.9 458.2 L108.8 452.4 L109.2 450.9 L108.5 445.6 L109.8 438.5 L110.0 435.5 L109.4 432.7 L109.9 428.9 L112.4 426.2 L114.3 422.4 L118.1 421.5Z" />
                                <path
                                    d="M284.8 476.2 L276.3 476.7 L273.5 478.0 L267.1 482.6 L260.5 485.7 L254.4 490.2 L226.9 503.3 L223.1 504.1 L204.3 502.9 L197.4 491.9 L195.8 488.5 L195.6 484.9 L198.2 487.3 L206.5 487.7 L209.1 490.0 L212.8 489.1 L216.8 486.0 L219.1 487.0 L221.1 486.1 L222.6 487.2 L224.4 487.0 L226.6 490.8 L229.1 492.2 L231.6 492.0 L236.6 489.9 L242.0 483.4 L245.1 481.1 L245.4 479.6 L242.9 477.7 L243.9 476.8 L241.8 470.8 L241.4 467.3 L242.4 464.5 L243.6 463.7 L248.3 463.7 L249.8 463.0 L250.9 462.2 L252.1 459.8 L254.3 462.0 L256.3 462.6 L257.7 461.4 L258.0 458.3 L256.3 460.1 L251.3 459.1 L247.0 461.8 L242.3 462.5 L240.8 463.2 L240.1 464.9 L240.1 471.4 L241.4 475.7 L241.5 479.6 L237.7 483.7 L230.8 489.7 L229.5 489.8 L227.4 488.4 L228.0 485.1 L224.7 483.6 L217.0 482.3 L211.7 485.7 L209.8 486.1 L208.1 484.2 L206.8 483.8 L202.3 485.4 L196.7 482.3 L196.8 480.2 L196.4 479.9 L193.7 479.2 L191.5 475.3 L190.2 474.3 L189.0 469.6 L190.6 460.1 L193.1 456.2 L193.6 452.7 L193.1 448.3 L198.0 440.4 L202.4 431.1 L201.7 429.5 L199.5 428.5 L199.9 426.2 L202.8 422.3 L209.8 422.4 L210.5 421.8 L211.0 404.1 L211.4 402.5 L212.7 401.8 L220.3 401.0 L225.2 399.4 L235.7 400.0 L244.0 396.5 L247.5 396.6 L259.4 399.2 L263.4 399.2 L263.1 404.1 L260.8 412.7 L261.5 416.7 L265.3 419.3 L270.4 420.3 L272.0 423.0 L274.3 428.9 L274.9 435.2 L282.3 440.2 L282.3 447.1 L286.5 453.1 L286.5 462.3 L283.9 469.3 L284.8 476.2Z" />
                                <path
                                    d="M479.7 479.5 L474.8 478.2 L439.5 476.9 L284.8 476.2 L283.9 469.3 L286.5 462.3 L286.5 453.1 L282.3 447.1 L282.3 440.2 L274.9 435.2 L274.3 428.9 L272.0 423.0 L270.4 420.3 L265.3 419.3 L261.5 416.7 L260.8 412.7 L263.1 404.1 L263.4 399.2 L270.5 397.2 L273.6 395.1 L275.9 392.1 L277.0 382.1 L278.5 379.5 L283.2 374.6 L285.7 373.6 L299.1 384.2 L306.2 387.9 L315.7 389.7 L319.4 391.9 L323.6 393.0 L330.0 399.6 L333.7 401.2 L337.7 401.6 L345.2 400.3 L346.5 400.7 L352.1 405.4 L358.5 406.4 L362.8 410.6 L366.8 412.7 L369.6 413.5 L378.8 413.2 L384.7 414.3 L387.9 414.2 L397.1 408.3 L399.0 408.3 L403.7 406.6 L408.1 406.5 L412.5 405.3 L420.7 404.6 L426.1 402.2 L429.2 397.4 L429.6 391.7 L427.0 386.3 L422.7 383.3 L426.9 382.0 L428.5 379.7 L431.4 379.7 L432.2 380.3 L431.6 383.5 L430.6 385.3 L430.9 386.6 L432.3 387.3 L435.6 386.2 L439.5 387.8 L436.4 391.8 L436.1 395.0 L434.8 396.8 L434.9 397.8 L437.0 398.5 L442.5 397.9 L443.5 398.5 L442.1 401.6 L443.9 403.4 L443.6 406.9 L447.2 409.2 L448.2 412.3 L449.0 412.9 L451.0 413.0 L451.9 413.8 L452.0 421.6 L452.7 425.4 L453.5 427.0 L456.6 429.9 L456.7 432.6 L458.5 433.7 L461.2 436.8 L461.1 439.3 L463.1 440.5 L463.6 444.0 L463.1 446.2 L464.4 449.6 L467.4 452.3 L468.2 455.8 L467.6 456.7 L466.0 456.8 L466.9 458.0 L465.7 461.9 L467.4 465.9 L466.5 472.9 L468.1 474.5 L470.7 475.6 L474.6 475.9 L477.7 474.9 L479.2 475.6 L480.1 477.8 L479.7 479.5Z" />
                            </a>
                            <a href="#centre" class="zone" data-cible="centre" aria-label="Pôle Centre"
                                style="--c:#C8102E">
                                <path
                                    d="M246.4 367.8 L245.9 373.8 L244.2 374.3 L182.3 374.1 L181.3 371.1 L174.8 363.7 L173.5 356.9 L166.8 351.4 L165.3 349.3 L165.7 345.2 L169.1 341.4 L170.1 338.9 L168.8 330.3 L164.5 325.0 L164.5 324.1 L166.3 320.7 L165.9 315.6 L164.5 313.5 L158.6 309.3 L151.0 309.0 L151.8 308.4 L150.1 308.4 L151.7 306.2 L152.8 302.4 L161.2 290.7 L163.6 289.1 L179.3 286.8 L180.2 286.9 L180.8 288.0 L190.1 289.6 L192.4 288.8 L194.4 286.7 L196.7 285.7 L210.1 286.2 L213.5 284.0 L213.4 294.9 L208.6 305.9 L207.5 310.0 L207.5 323.1 L212.2 323.9 L213.8 326.0 L214.2 328.8 L215.4 331.3 L219.3 335.4 L224.1 338.2 L224.5 341.1 L223.3 344.0 L223.3 346.8 L224.9 350.1 L228.0 353.4 L230.8 354.6 L232.8 353.8 L237.1 346.8 L244.7 350.1 L252.2 350.5 L257.7 353.1 L253.1 356.5 L249.7 360.2 L247.4 364.5 L246.4 367.8Z" />
                                <path
                                    d="M182.3 374.1 L130.4 373.9 L128.7 371.1 L128.8 367.9 L136.2 362.5 L133.9 361.1 L136.3 358.0 L136.1 356.6 L133.9 356.4 L134.2 358.2 L133.6 360.3 L132.5 361.9 L130.9 361.8 L130.1 364.1 L128.4 365.7 L126.3 366.3 L124.2 365.7 L122.3 363.6 L121.8 361.6 L122.9 354.3 L123.2 353.2 L128.1 347.1 L128.7 345.5 L131.7 347.1 L130.9 344.7 L134.7 344.1 L135.6 348.4 L136.9 349.7 L138.5 349.4 L137.0 341.7 L135.3 340.9 L138.5 327.1 L135.1 332.8 L134.2 337.4 L133.1 340.2 L131.7 342.1 L129.4 341.7 L128.3 343.2 L122.0 344.7 L120.8 345.7 L119.7 348.7 L117.1 350.6 L115.2 353.4 L114.1 352.9 L113.6 349.2 L111.2 347.7 L110.6 345.4 L110.7 343.1 L111.5 341.7 L110.4 338.4 L110.0 334.7 L110.5 331.7 L113.7 329.0 L115.0 328.5 L121.1 329.3 L122.1 330.2 L122.0 331.7 L124.7 328.6 L126.3 327.7 L128.7 328.6 L128.7 326.1 L132.4 323.1 L129.6 323.9 L128.2 323.7 L127.2 322.4 L132.1 319.3 L138.2 312.9 L141.7 311.9 L143.4 309.7 L144.8 309.2 L147.5 311.0 L151.0 309.0 L158.0 309.2 L159.2 309.7 L164.5 313.5 L165.9 315.6 L166.3 320.7 L164.5 324.1 L164.5 325.0 L168.8 330.3 L170.1 338.0 L169.6 340.6 L165.7 345.2 L165.3 349.3 L166.8 351.4 L173.5 356.9 L174.8 363.7 L181.3 371.1 L182.3 374.1ZM150.1 308.4 L144.9 308.2 L142.0 307.0 L142.2 304.6 L140.5 305.5 L139.8 307.1 L140.2 308.8 L141.4 310.0 L140.0 310.7 L136.5 310.0 L135.6 310.3 L134.7 313.1 L130.9 319.3 L126.1 321.2 L122.7 326.2 L120.2 327.0 L112.9 325.5 L115.6 320.1 L117.4 319.5 L120.4 316.1 L119.0 316.6 L117.6 318.8 L112.2 320.1 L113.5 321.6 L113.4 322.6 L111.5 324.7 L110.9 327.2 L107.7 331.7 L107.2 334.8 L107.7 345.5 L107.0 345.5 L106.4 323.9 L105.8 320.6 L103.1 313.3 L104.0 312.3 L107.5 310.8 L106.7 307.8 L110.3 304.0 L110.3 303.3 L108.8 301.6 L110.3 295.2 L115.8 279.3 L120.9 278.5 L124.2 275.5 L126.8 274.3 L132.1 267.6 L133.6 261.9 L135.0 259.8 L141.2 258.9 L150.5 259.4 L155.2 261.9 L162.9 260.6 L166.5 261.1 L170.1 262.3 L173.7 265.0 L176.4 265.9 L188.3 268.0 L198.9 267.0 L205.3 264.8 L211.7 258.6 L212.6 256.3 L213.1 246.7 L213.9 245.1 L216.3 243.7 L221.8 247.7 L227.1 246.4 L229.1 246.7 L231.6 249.3 L249.6 256.6 L252.2 258.7 L253.7 262.6 L235.9 266.0 L228.6 272.0 L226.1 273.4 L223.3 273.6 L216.4 281.7 L210.1 286.2 L196.7 285.7 L194.4 286.7 L192.4 288.8 L190.1 289.6 L180.8 288.0 L180.2 286.9 L179.3 286.8 L163.6 289.1 L161.2 290.7 L158.3 294.2 L152.8 302.4 L151.7 306.2 L150.1 308.4Z" />
                                <path
                                    d="M316.0 353.8 L313.9 352.1 L309.9 350.7 L298.9 350.2 L292.4 347.8 L290.1 347.6 L282.1 350.6 L273.9 355.9 L271.6 356.5 L267.5 351.9 L262.8 351.2 L257.7 353.1 L252.2 350.5 L244.7 350.1 L237.1 346.8 L232.8 353.8 L230.8 354.6 L228.0 353.4 L224.9 350.1 L223.3 346.8 L223.3 344.0 L224.5 341.1 L224.1 338.2 L219.3 335.4 L215.4 331.3 L214.2 328.8 L213.8 326.0 L212.2 323.9 L207.5 323.1 L207.5 310.0 L208.6 305.9 L213.4 294.9 L213.5 284.0 L216.4 281.7 L223.3 273.6 L226.1 273.4 L228.6 272.0 L235.9 266.0 L253.7 262.6 L257.0 259.0 L259.3 248.6 L268.0 253.9 L273.5 256.0 L293.9 259.7 L298.5 258.3 L308.2 252.3 L311.9 251.0 L317.7 257.2 L320.6 258.6 L340.1 264.6 L340.8 265.3 L341.0 266.8 L340.7 291.0 L343.2 298.3 L345.2 302.4 L345.6 310.9 L346.8 318.2 L345.9 324.7 L345.0 326.2 L342.4 327.5 L341.2 334.2 L331.8 342.8 L321.2 345.4 L318.4 348.9 L316.0 353.8Z" />
                            </a>
                            <a href="#thies" class="zone" data-cible="thies" aria-label="Pôle Thiès"
                                style="--c:#1D4ED8">
                                <path
                                    d="M62.6 226.2 L67.4 222.8 L84.7 202.0 L88.2 196.8 L95.8 188.4 L111.4 160.8 L115.2 163.8 L116.3 166.5 L115.7 169.5 L113.0 176.0 L112.5 180.7 L112.8 182.9 L113.4 184.1 L116.2 185.4 L119.3 190.0 L123.8 193.1 L124.3 194.3 L123.5 196.5 L123.6 198.3 L124.6 199.9 L125.7 200.3 L126.7 199.9 L134.0 191.7 L136.0 186.8 L142.4 178.5 L144.4 178.0 L149.5 179.3 L154.1 178.8 L155.4 180.0 L156.9 188.1 L157.9 188.3 L159.3 187.3 L160.4 187.3 L162.4 191.1 L163.1 193.7 L162.7 198.1 L163.1 200.1 L164.7 203.9 L168.5 208.7 L169.9 213.5 L171.8 215.7 L177.2 218.1 L176.7 219.5 L170.6 222.9 L166.9 223.3 L165.2 222.4 L163.9 219.0 L161.0 217.6 L157.3 214.7 L152.1 215.3 L148.0 213.3 L121.7 220.9 L119.7 222.0 L118.0 225.4 L117.6 228.4 L121.2 230.9 L121.5 238.8 L124.7 241.7 L124.1 245.8 L127.0 248.2 L127.5 250.1 L126.7 252.1 L123.8 255.7 L123.9 257.0 L125.9 258.7 L133.6 261.9 L132.1 267.6 L126.8 274.3 L124.2 275.5 L120.9 278.5 L115.8 279.3 L110.3 295.2 L108.8 301.6 L110.3 303.3 L110.3 304.0 L106.7 307.8 L107.5 310.8 L104.0 312.3 L103.1 313.3 L101.1 310.0 L96.8 308.7 L95.7 307.7 L93.5 298.1 L90.6 294.5 L88.4 293.4 L89.1 287.2 L87.2 283.4 L83.8 279.9 L76.0 276.2 L70.3 267.6 L67.5 259.8 L66.3 258.2 L68.2 241.7 L65.8 236.8 L65.7 233.5 L62.6 226.2Z" />
                            </a>
                            <a href="#diourbel-louga" class="zone" data-cible="diourbel-louga"
                                aria-label="Pôle Diourbel-Louga" style="--c:#7E22CE">
                                <path
                                    d="M232.9 230.7 L236.0 231.0 L238.4 232.5 L241.0 233.2 L248.3 232.6 L251.0 233.3 L252.5 243.1 L255.4 246.3 L259.3 248.6 L257.0 259.0 L253.7 262.6 L252.2 258.7 L249.6 256.6 L231.6 249.3 L229.1 246.7 L227.1 246.4 L221.8 247.7 L216.3 243.7 L213.9 245.1 L213.1 246.7 L212.6 256.3 L212.0 258.2 L205.8 264.5 L202.6 266.1 L198.9 267.0 L188.3 268.0 L174.8 265.4 L171.1 262.8 L166.5 261.1 L161.7 260.7 L155.2 261.9 L151.6 259.6 L141.2 258.9 L135.0 259.8 L133.6 261.9 L125.9 258.7 L124.2 257.5 L123.8 255.7 L126.7 252.1 L127.4 249.4 L126.6 247.8 L124.3 246.3 L124.4 241.2 L121.5 238.8 L121.2 230.9 L118.4 229.4 L117.5 227.9 L118.7 223.7 L119.7 222.0 L121.7 220.9 L148.0 213.3 L152.1 215.3 L157.3 214.7 L161.0 217.6 L163.9 219.0 L165.2 222.4 L167.9 223.4 L170.6 222.9 L175.8 220.2 L176.7 219.5 L177.2 218.1 L180.7 215.1 L183.2 214.4 L210.0 214.3 L211.6 214.6 L212.0 218.3 L214.4 220.0 L215.6 222.5 L221.1 225.7 L222.4 230.2 L224.4 231.8 L227.2 230.9 L232.9 230.7Z" />
                                <path
                                    d="M111.4 160.8 L118.5 151.3 L132.8 127.4 L133.3 126.2 L132.6 123.8 L150.4 123.4 L154.5 122.4 L158.4 120.1 L163.5 119.5 L164.8 117.8 L166.9 112.7 L173.3 108.9 L175.2 105.4 L179.0 102.2 L200.1 90.3 L201.6 88.9 L203.5 85.4 L206.1 84.0 L209.0 81.4 L212.6 84.4 L235.0 110.1 L236.2 110.8 L253.4 109.6 L254.2 102.1 L316.6 102.2 L327.2 107.6 L333.0 107.2 L345.2 115.8 L350.8 123.9 L342.1 132.1 L337.7 135.0 L329.0 138.2 L328.2 158.7 L324.2 164.8 L342.5 174.2 L351.6 173.0 L348.0 188.5 L346.0 200.8 L350.7 203.1 L342.1 205.7 L329.8 207.4 L322.3 210.2 L325.4 221.3 L330.2 231.9 L326.2 240.1 L321.5 243.3 L319.9 252.3 L315.7 255.5 L311.9 251.0 L310.1 251.4 L298.5 258.3 L293.9 259.7 L290.2 259.4 L273.5 256.0 L268.0 253.9 L255.4 246.3 L252.5 243.1 L251.9 240.7 L251.3 233.9 L250.6 232.9 L248.3 232.6 L241.0 233.2 L238.4 232.5 L236.0 231.0 L232.9 230.7 L227.2 230.9 L224.4 231.8 L222.4 230.2 L221.1 225.7 L216.0 222.9 L214.4 220.0 L212.3 218.8 L211.6 214.6 L183.2 214.4 L180.7 215.1 L177.2 218.1 L171.8 215.7 L169.9 213.5 L168.5 208.7 L164.1 202.9 L162.8 199.0 L163.1 193.7 L162.4 191.1 L160.4 187.3 L159.3 187.3 L157.9 188.3 L156.9 188.1 L155.4 180.0 L154.1 178.8 L149.5 179.3 L144.4 178.0 L142.4 178.5 L136.0 186.8 L134.0 191.7 L127.1 199.6 L126.2 200.2 L125.1 200.2 L123.6 198.3 L123.5 196.5 L124.3 194.3 L123.8 193.1 L119.3 190.0 L116.2 185.4 L113.4 184.1 L112.8 182.9 L112.5 180.7 L113.0 176.0 L115.7 169.5 L116.3 166.5 L115.2 163.8 L111.4 160.8Z" />
                            </a>
                            <a href="#dakar" class="zone dakar" data-cible="dakar" aria-label="Pôle de Dakar"
                                style="--c:#1F2226">
                                <path
                                    d="M66.3 258.2 L63.0 253.7 L59.9 250.8 L55.9 248.5 L51.8 247.6 L46.4 244.4 L36.9 244.2 L34.5 246.0 L35.4 247.0 L36.7 247.4 L35.9 249.1 L34.5 249.8 L35.9 251.3 L34.5 253.7 L33.1 252.7 L24.0 242.0 L42.0 237.1 L47.3 232.8 L62.6 226.2 L65.0 231.5 L65.8 236.8 L67.9 240.7 L68.4 242.8 L66.3 258.2Z" />
                            </a>
                            <text class="nom" x="292" y="77">Saint-Louis</text>
                            <text class="nom" x="438" y="197">Matam</text>
                            <text class="nom" x="494" y="335">Tambacounda</text>
                            <text class="nom" x="589" y="457">Kédougou</text>
                            <text class="nom" x="151" y="452">Ziguinchor</text>
                            <text class="nom" x="236" y="451">Sédhiou</text>
                            <text class="nom" x="364" y="437">Kolda</text>
                            <text class="nom" x="201" y="348">Kaolack</text>
                            <text class="nom" x="157" y="290">Fatick</text>
                            <text class="nom" x="279" y="305">Kaffrine</text>
                            <text class="nom" x="108" y="227">Thiès</text>
                            <text class="nom" x="183" y="240">Diourbel</text>
                            <text class="nom" x="243" y="168">Louga</text>
                            <text class="nom" x="48" y="275">Dakar</text>
                            <text x="241" y="391" class="note">GAMBIE</text>
                            <text x="16" y="556" class="note">Limites des régions : Natural Earth</text></svg>
                    </div>

                    <div class="poles-fiches">
                        @foreach ($poles as $pole)
                            <article class="fiche anchor" id="{{ $pole->slug }}" style="--c:{{ $pole->color }}">
                                <header>
                                    <span class="fiche-num" aria-hidden="true">{{ $loop->iteration }}</span>
                                    <h2>{{ $pole->name }}</h2>
                                </header>

                                @if ($pole->slug === 'dakar')
                                    <p class="fiche-siege">Siège de la Direction générale</p>
                                @endif

                                {{-- <ul class="fiche-zones" aria-label="Zone couverte">
                                    @foreach ($pole->regions as $zone)
                                    <li>{{ $zone }}</li>
                                    @endforeach
                                </ul>

                                <p class="fiche-confirmer">
                                    <em class="todo">[Zone couverte à confirmer]</em>
                                </p> --}}
                                <ul class="fiche-zones" aria-label="Zone couverte">
                                    @forelse ($pole->regions ?? [] as $zone)
                                        <li>{{ $zone }}</li>
                                    @empty
                                        <li><em class="todo">[Zone couverte à confirmer]</em></li>
                                    @endforelse
                                </ul>
                                <dl>
                                    <dt>Adresse</dt>
                                    <dd>
                                        @if ($pole->address)
                                            {{ $pole->address }}
                                        @else
                                            <em class="todo">[À renseigner]</em>
                                        @endif
                                    </dd>

                                    <dt>Téléphone</dt>
                                    <dd>
                                        @if ($pole->phone)
                                            <a href="tel:{{ preg_replace('/\s+/', '', $pole->phone) }}">{{ $pole->phone }}</a>
                                        @else
                                            <em class="todo">[À renseigner]</em>
                                        @endif
                                    </dd>

                                    <dt>E-mail</dt>
                                    <dd>
                                        @if ($pole->email)
                                            <a href="mailto:{{ $pole->email }}">{{ $pole->email }}</a>
                                        @else
                                            <em class="todo">[À renseigner]</em>
                                        @endif
                                    </dd>

                                    <dt>Chef de pôle</dt>
                                    <dd>
                                        @if ($pole->manager)
                                            {{ $pole->manager }}
                                        @else
                                            <em class="todo">[À renseigner]</em>
                                        @endif
                                    </dd>
                                </dl>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="poles-siege">
                    <div>
                        <h2>Direction générale, Dakar</h2>
                        <p>Sipres 1, lot 2, 2 voies Liberté 6, extension VDN. Vous ne savez pas quel pôle contacter ? Le
                            siège vous oriente.</p>
                    </div>
                    <p><a href="tel:+221338279251">+221 33 827 92 51</a><br><a
                            href="mailto:onfp@onfp.sn">onfp@onfp.sn</a></p>
                </div>
            </div>
        </section>
    </main>

    {{-- <footer class="site">
        <div class="footer-flag" aria-hidden="true"><i style="background:#00853F"></i><i
                style="background:#FDB913"></i><i style="background:#E4032E"></i></div>
        <div class="container footer-inner">
            <div class="footer-brand">
                <img src="assets/img/logo-onfp-240.webp" alt="Logo ONFP" width="81" height="84">
                <p>Établissement public créé par la loi n°86-44 du 11 août 1986, l'Office National de Formation
                    Professionnelle est la référence de la formation professionnelle au Sénégal.</p>
                <div class="socials"><a href="#" aria-label="Facebook" title="Facebook-lien à renseigner"><svg
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 8h3V4h-3c-2.8 0-4 1.8-4 4.5V11H7v4h3v9h4v-9h3l1-4h-4V8.8c0-.5.3-.8 1-.8Z" />
                        </svg></a><a href="#" aria-label="LinkedIn" title="LinkedIn-lien à renseigner"><svg
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M4 9h4v12H4zM6 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Zm4 6h3.8v1.7c.6-1 1.9-2 3.9-2 4 0 4.3 2.6 4.3 6V21h-4v-5.6c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21h-4Z" />
                        </svg></a><a href="#" aria-label="X" title="X-lien à renseigner"><svg viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path
                                d="M17.5 3h3.3l-7.2 8.3L22 21h-6.6l-5.2-6.8L4.3 21H1l7.7-8.8L.8 3h6.8l4.7 6.2Zm-1.2 16h1.8L6.8 4.9H4.9Z" />
                        </svg></a><a href="#" aria-label="YouTube" title="YouTube-lien à renseigner"><svg
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12 31 31 0 0 0 1 16.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.8 15.1V8.9l5.8 3.1Z" />
                        </svg></a></div>
            </div>
            <div class="fcol">
                <h4>L'ONFP</h4>
                <a href="{{ url('/a-propos') }}">Présentation</a>
                <a href="{{ url('missions') }}">Nos missions</a>
                <a href="{{ route('poles-regionaux') }}">Pôles territoires</a>
                <a href="actualites.html">Actualités</a>
                <a href="{{ url('marches-publics') }}">Marchés publics</a>
            </div>
            <div class="fcol">
                <h4>Services</h4>
                <a href="https://sigof.onfp.sn/login">Formations</a>
                <a href="{{ url('inscription') }}">Pré-inscription</a>
                <a href="{{ url('certification') }}">Certification & VAE</a>
                <a href="operateurs.html">Opérateurs de formation</a>
                <a href="https://sigof.onfp.sn" rel="noopener">Plateforme SIGOF</a>
                <a href="{{ url('documentation') }}">Documentation</a>
            </div>
            <div class="fcol">
                <h4>Contact</h4>
                <span><em class="todo">Sipres 1, lot 2 - 2 voies Liberté 6, extension VDN</em><br>Dakar, Sénégal</span>
                <a href="tel:+221338279251">+221 33 827 92 51</a>
                <a href="mailto:onfp@onfp.sn">onfp@onfp.sn</a>
                <h4 style="margin-top:22px">Lettre d'information</h4>
                <form class="newsletter" action="#" method="post"
                    onsubmit="event.preventDefault();this.innerHTML='<span>Merci, inscription enregistrée.</span>'">
                    <label class="sr-only" for="nl-email">Adresse e-mail</label>
                    <input id="nl-email" type="email" required placeholder="Votre e-mail">
                    <button class="btn btn-solid btn-sm" type="submit">OK</button>
                </form>
            </div>
        </div>
        <div class="foot-bottom">
            <div class="container">
                <span>© <span data-year>2026</span> Office National de Formation Professionnelle-Tous droits
                    réservés</span>
                <span><a href="{{ url('mentions-legales') }}">Mentions légales</a><a
                        href="{{ url('mentions-legales') }}#donnees">Données personnelles</a><a
                        href="{{ url('plan-du-site') }}">Plan
                        du site</a></span>
            </div>
        </div>
    </footer>

    <button class="to-top" type="button" aria-label="Retour en haut de page">↑</button>
    <div class="cookie" role="region" aria-label="Cookies">
        <p>Ce site utilise uniquement des cookies techniques nécessaires à son fonctionnement et des mesures d'audience
            anonymisées. <a href="{{ url('mentions-legales') }}#cookies">En savoir plus</a></p>
        <button class="btn btn-solid btn-sm" type="button" data-cookie-ok>J'ai compris</button>
    </div>
    <script src="assets/js/main.js" defer></script> --}}

    @include('partials.footer')

    <script>
        document.querySelectorAll('#poles [data-cible]').forEach(function (lien) {
            lien.addEventListener('click', function () {
                var id = lien.getAttribute('data-cible');
                document.querySelectorAll('#poles .actif').forEach(function (e) { e.classList.remove('actif'); });
                document.getElementById(id).classList.add('actif');
                document.querySelectorAll('#poles [data-cible="' + id + '"]').forEach(function (e) { e.classList.add('actif'); });
            });
        });
    </script>
</body>

</html>
