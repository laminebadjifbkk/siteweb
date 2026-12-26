@php
    // $active identifie le lien de menu courant : accueil | apropos | formations | operateurs | actualites | marches | contact
    $active = $active ?? null;
@endphp

{{-- <a class="skip-link" href="#contenu">Aller au contenu</a> --}}

@php
    $today = now()->locale('fr');
@endphp

<div class="topbar">
    <div class="container topbar__inner">

        {{-- Identité institutionnelle --}}
        <div class="topbar__brand">
            <img class="topbar__flag" src="{{ asset('assets/img/drapeau-senegal.jpg') }}" alt="Drapeau du Sénégal"
                width="30" height="20">
            <p class="topbar__title">
                <strong>République du Sénégal</strong>
                <span class="topbar__ministry">{{ $siteSettings['site_ministry'] ?? 'MEFPT' }}</span>
            </p>
        </div>

        <div class="topbar__aside">
            <time class="topbar__date" datetime="{{ $today->toDateString() }}">
                {{ \Illuminate\Support\Str::ucfirst($today->isoFormat('dddd Do MMMM YYYY')) }}
            </time>

            <nav class="topbar__nav" aria-label="Liens rapides">
                {{-- <a class="topbar__contact" href="mailto:onfp@onfp.sn">onfp@onfp.sn</a> --}}

                <a class="topbar__contact" href="mailto:{{ $siteSettings['site_email'] ?? '' }}">
                    {{ $siteSettings['site_email'] ?? '' }}
                </a>
                {{-- <a class="topbar__contact" href="tel:+221338279251">+221 33 827 92 51</a> --}}
                @if(!empty($siteSettings['site_phone']))
                    <a class="topbar__contact" href="tel:{{ preg_replace('/\s+/', '', $siteSettings['site_phone']) }}">
                        {{ $siteSettings['site_phone'] }}
                    </a>
                @endif
                <a href="https://sigof.onfp.sn">Espace formations</a>

                @auth
                    <a class="topbar__cta" href="{{ route('dashboard') }}">Mon espace</a>
                @else
                    <a class="topbar__cta" href="{{ route('login') }}">Connexion</a>
                @endauth

                <span class="topbar__lang">
                    <span class="is-active" lang="fr" aria-current="true">FR</span>
                    <span class="is-disabled" lang="en" title="Version anglaise bientôt disponible">EN</span>
                </span>
            </nav>
        </div>
    </div>
</div>

<style>
    .topbar {
        --tb-bg: #0b3d24;
        --tb-text: #fff;
        --tb-muted: #c5d8cd;
        --tb-accent: #FDB913;

        background: var(--tb-bg);
        color: var(--tb-text);
        font-size: .8125rem;
        line-height: 1.3;
    }

    .topbar__inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .5rem 1.5rem;
        padding-top: .5rem;
        padding-bottom: .5rem;
    }

    .topbar__brand,
    .topbar__nav,
    .topbar__lang {
        display: flex;
        align-items: center;
    }

    .topbar__brand {
        gap: .75rem;
        min-width: 0;
    }

    .topbar__flag {
        display: flex;
        flex-shrink: 0;
        width: 30px;
        height: 20px;
        overflow: hidden;
        border-radius: 3px;
    }

    .topbar__flag i {
        flex: 1;
    }

    .topbar__flag i:nth-child(1) {
        background: #00853F;
    }

    .topbar__flag i:nth-child(2) {
        background: #FDB913;
    }

    .topbar__flag i:nth-child(3) {
        background: #E4032E;
    }

    .topbar__title {
        margin: 0;
    }

    .topbar__title strong {
        display: block;
    }

    .topbar__ministry {
        display: block;
        color: var(--tb-muted);
        font-size: .75rem;
    }

    .topbar__aside {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: .25rem;
        margin-left: auto;
    }

    .topbar__date {
        color: var(--tb-muted);
        font-size: .75rem;
    }

    .topbar__nav {
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: .375rem 1rem;
    }

    .topbar__nav a {
        color: var(--tb-text);
        text-decoration: none;
    }

    .topbar__nav a:hover {
        color: var(--tb-accent);
        text-decoration: underline;
    }

    .topbar__nav a:focus-visible {
        outline: 2px solid var(--tb-accent);
        outline-offset: 2px;
    }

    .topbar__nav a.topbar__cta {
        padding: .2rem .75rem;
        border-radius: 999px;
        background: var(--tb-accent);
        color: #1a1a1a;
        font-weight: 600;
    }

    .topbar__nav a.topbar__cta:hover {
        filter: brightness(1.08);
        text-decoration: none;
    }

    .topbar__lang {
        gap: .5rem;
    }

    .topbar__lang .is-active {
        font-weight: 700;
        border-bottom: 2px solid var(--tb-accent);
    }

    .topbar__lang .is-disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    @media (max-width: 767.98px) {

        .topbar__date,
        .topbar__contact,
        .topbar__ministry {
            display: none;
        }
    }

    .topbar__flag {
        flex-shrink: 0;
        width: 30px;
        height: 20px;
        object-fit: cover;
        border-radius: 3px;
    }
</style>

<header class="site">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="ONFP-Accueil">
            {{-- <img src="{{ asset('assets/img/ONFP_logo_header.svg') }}"
                alt="Logo ONFP-Office National de Formation Professionnelle" width="64" height="67"> --}}
            @if(!empty($siteSettings['site_logo']))
                <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}"
                    alt="{{ $siteSettings['site_name'] ?? 'ONFP' }}" style="height: 40px; width: auto;">
            @endif
        </a>
        <nav class="main" aria-label="Navigation principale">
            <ul>
                <li><a href="{{ route('home') }}" @if ($active === 'accueil') aria-current="page" @endif>Accueil</a>
                </li>
                <li class="has-sub"><a href="#" @if ($active === 'apropos') aria-current="page" @endif>L'ONFP</a>
                    <ul class="submenu">
                        <li><a href="{{ url('/a-propos') }}">Présentation & gouvernance</a></li>
                        <li><a href="{{ url('/a-propos') }}#mot-dg">Mot de la Directrice générale</a></li>
                        <li><a href="{{ url('missions') }}">Nos missions</a></li>
                        <li><a href="{{ url('poles-regionaux') }}">Pôles territoires</a></li>
                        <li><a href="{{ url('documentation') }}">Documentation</a></li>
                    </ul>
                </li>
                <li class="has-sub">
                    <a href="#" @if ($active === 'formations') aria-current="page" @endif>
                        Formations
                    </a>
                    <ul class="submenu">
                        <li>
                            <a href="https://sigof.onfp.sn/login">
                                Catalogue des formations
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('certification') }}">Certification & VAE</a>
                        </li>
                        <li>
                            <a href="{{ url('entreprises') }}">Entreprises & employeurs</a>
                        </li>
                        {{-- <li>
                            <a href="{{ url('inscription') }}">Pré-inscription en ligne</a>
                        </li> --}}
                    </ul>
                </li>
                <li><a href="{{ url('operateurs') }}" @if ($active === 'operateurs') aria-current="page"
                @endif>Opérateurs</a>
                </li>
                <li><a href="{{ url('actualites') }}" @if ($active === 'actualites') aria-current="page"
                @endif>Actualités</a>
                </li>
                <li><a href="{{ url('marches-publics') }}" @if ($active === 'marches') aria-current="page" @endif>Marchés
                        publics</a></li>
                <li><a href="{{ url('contact') }}" @if ($active === 'contact') aria-current="page" @endif>Contact</a></li>
            </ul>
        </nav>
        <div class="nav-actions">
            <button class="icon-btn" type="button" data-open-search aria-label="Rechercher"><svg viewBox="0 0 24 24"
                    width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg></button>
            {{-- <a href="{{ url('/inscription') }}" class="nav-cta">S'inscrire à une formation</a> --}}
            <button class="icon-btn burger" type="button" aria-label="Ouvrir le menu" aria-controls="drawer"
                aria-expanded="false"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <img src="{{ asset('assets/img/logo-onfp-240.webp') }}" alt="ONFP" style="height:52px;width:auto">
            <button class="icon-btn" type="button" data-close-drawer aria-label="Fermer le menu"><svg
                    viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg></button>
        </div>
        <ul>
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li><a href="{{ url('/a-propos') }}">L'ONFP</a>
                <ul>
                    <li><a href="{{ url('/a-propos') }}#mot-dg">Mot de la Directrice générale</a></li>
                    <li><a href="{{ url('missions')}}">Nos missions</a></li>
                    <li><a href="{{ url('poles-regionaux') }}">Pôles territoires</a></li>
                    <li><a href="{{ url('documentation') }}">Documentation</a></li>
                </ul>
            </li>
            <li><a href="#">Formations</a>
                <ul>
                    <li><a href="https://sigof.onfp.sn/login">Formations</a></li>
                    <li><a href="{{ url('certification') }}">Certification & VAE</a></li>
                    <li><a href="{{ url('entreprises') }}">Entreprises & employeurs</a></li>
                    {{-- <li><a href="{{ url('inscription') }}">Pré-inscription en ligne</a></li> --}}
                </ul>
            </li>
            <li><a href="{{ url('operateurs') }}">Opérateurs</a></li>
            <li><a href="{{ url('actualites') }}">Actualités</a></li>
            <li><a href="{{ url('marches-publics') }}">Marchés publics</a></li>
            <li><a href="{{ url('contact') }}">Contact</a></li>
        </ul>
        <a href="{{ url('/inscription') }}" class="btn btn-orange" style="width:100%;justify-content:center">S'inscrire
            à une formation</a>
    </div>
</div>

{{-- <div class="search-overlay" id="search-overlay" role="dialog" aria-label="Recherche">
    <button class="close" type="button" aria-label="Fermer la recherche">×</button>
    <form action="recherche.html" method="get" role="search">
        <label class="sr-only" for="q-global">Rechercher sur le site</label>
        <input id="q-global" type="search" name="q" placeholder="Rechercher une formation, un document, une actualité…">
        <button class="btn btn-solid" type="submit">Rechercher</button>
    </form>
</div> --}}

{{-- <div class="search-overlay" id="search-overlay" role="dialog" aria-label="Recherche">
    <button class="close" type="button" aria-label="Fermer la recherche">×</button>

    <form action="{{ url()->current() }}" method="get" role="search">
        <label class="sr-only" for="q-global">Rechercher sur le site</label>

        <input id="q-global" type="search" name="q" value="{{ request('q') }}"
            placeholder="Rechercher une formation, un document, une actualité…">

        @if (request('domaine'))
        <input type="hidden" name="domaine" value="{{ request('domaine') }}">
        @endif

        <button class="btn btn-solid" type="submit">Rechercher</button>
    </form>
</div> --}}

<div class="search-overlay" id="search-overlay" role="dialog" aria-label="Recherche">
    <button class="close" type="button" aria-label="Fermer la recherche">×</button>

    <form action="{{ route('recherche') }}" method="get" role="search">
        <label class="sr-only" for="q-global">Rechercher sur le site</label>

        <input id="q-global" type="search" name="q" value="{{ request('q') }}"
            placeholder="Rechercher une formation, un document, une actualité…" required minlength="2">

        <button class="btn btn-solid" type="submit">Rechercher</button>
    </form>
</div>
