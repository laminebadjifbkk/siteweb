<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Opérateurs de formation-ONFP</title>
    <meta name="description"
        content="Le réseau des opérateurs de formation de l'ONFP : procédure d'agrément et accès à la plateforme SIGOF.">
    <meta name="theme-color" content="#00853F">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ONFP-Office National de Formation Professionnelle">
    <meta property="og:title" content="Opérateurs de formation-ONFP">
    <meta property="og:description"
        content="Le réseau des opérateurs de formation de l'ONFP : procédure d'agrément et accès à la plateforme SIGOF.">
    <meta property="og:image" content="https://www.onfp.sn/assets/img/logo-onfp.png">
    <meta property="og:locale" content="fr_SN">
    <link rel="canonical" href="{{ url('operateurs') }}">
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
#devenir .agr-avis{margin-bottom:28px;padding:16px 20px;border-left:5px solid #FDB913;border-radius:10px;background:#FFF6DA;color:#1F2226}
#devenir .agr-etapes{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:16px;list-style:none;margin:0;padding:0;counter-reset:etape}
#devenir .agr-etapes li{counter-increment:etape;background:#fff;color:#1F2226;border:1px solid #E6E9EC;border-radius:16px;padding:20px}
#devenir .agr-etapes li::before{content:counter(etape);display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#00853F;color:#fff;font-weight:800;margin-bottom:12px}
#devenir .agr-etapes h3,#devenir .agr-pieces h4{margin:0 0 6px;font-size:16px}
#devenir .agr-etapes p,#devenir .agr-pieces p{margin:0;font-size:14px}
#devenir .agr-titre{margin:36px 0 14px}
#devenir .agr-pieces{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:12px;list-style:none;margin:0;padding:0}
#devenir .agr-pieces li{position:relative;background:#fff;color:#1F2226;border:1px solid #E6E9EC;border-radius:12px;padding:16px 16px 16px 52px}
#devenir .agr-pieces li::before{content:"✓";position:absolute;left:16px;top:15px;display:grid;place-items:center;width:24px;height:24px;border-radius:50%;background:#E3F2E9;color:#00853F;font-weight:800}
#devenir .agr-alerte{margin:20px 0 0;color:#B00020}
#devenir .agr-contact{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;margin-top:28px;padding:24px 28px;border-radius:18px;background:#00853F;color:#fff}
#devenir .agr-contact h3{margin:0 0 4px;color:#fff}
#devenir .agr-contact p{margin:0;color:#fff}
#devenir .agr-contact a{color:#fff;font-weight:800}
</style>
</head>

<body>
    {{-- <a class="skip-link" href="#contenu">Aller au contenu</a>

<div class="badge-bar">
  <div class="container">
    <div class="flagdots"><i style="background:#00853F"></i><i style="background:#FDB913"></i><i style="background:#E4032E"></i>
      <span style="margin-left:6px">République du Sénégal<span class="ministry">-Ministère de l'Emploi et de la Formation professionnelle et technique</span></span></div>
    <div class="links">
      <a class="hide-sm" href="mailto:onfp@onfp.sn">onfp@onfp.sn</a>
      <a class="hide-sm" href="tel:+221338279251">+221 33 827 92 51</a>
      <a href="https://sigof.onfp.sn" rel="noopener">Espace SIGOF</a>
      <span class="lang"><a href="#" aria-current="true" lang="fr">FR</a> <a href="#" lang="en" title="Version anglaise-à développer">EN</a></span>
    </div>
  </div>
</div>

<header class="site">
  <div class="container nav-wrap">
    <a class="brand" href="index.html" aria-label="ONFP-Accueil">
      <img src="assets/img/logo-onfp-240.webp" alt="Logo ONFP-Office National de Formation Professionnelle" width="64" height="67">
    </a>
    <nav class="main" aria-label="Navigation principale"><ul><li><a href="index.html">Accueil</a></li><li class="has-sub"><a href="{{ url('/a-propos') }}">L'ONFP</a><ul class="submenu"><li><a href="{{ url('/a-propos') }}">Présentation & gouvernance</a></li><li><a href="{{ url('/a-propos') }}#mot-dg">Mot de la Directrice générale</a></li><li><a href="{{ url('missions') }}">Nos missions</a></li><li><a href="{{ route('poles-regionaux') }}">Pôles territoires</a></li><li><a href="{{ url('documentation') }}">Documentation</a></li></ul></li><li class="has-sub"><a href="https://sigof.onfp.sn/login">Formations</a><ul class="submenu"><li><a href="https://sigof.onfp.sn/login">Formations</a></li><li><a href="{{ url('certification') }}">Certification & VAE</a></li><li><a href="{{ url('entreprises') }}">Entreprises & employeurs</a></li><li><a href="{{ url('inscription') }}">Pré-inscription en ligne</a></li></ul></li><li><a href="operateurs.html" aria-current="page">Opérateurs</a></li><li><a href="actualites.html">Actualités</a></li><li><a href="{{ url('marches-publics') }}">Marchés publics</a></li><li><a href="{{ url('contact') }}">Contact</a></li></ul></nav>
    <div class="nav-actions">
      <button class="icon-btn" type="button" data-open-search aria-label="Rechercher"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
      <a href="{{ url('inscription') }}" class="nav-cta">S'inscrire à une formation</a>
      <button class="icon-btn burger" type="button" aria-label="Ouvrir le menu" aria-controls="drawer" aria-expanded="false"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    </div>
  </div>
</header>
<div class="flag-strip" aria-hidden="true"><i></i><i></i><i></i></div>

<div class="drawer" id="drawer" aria-hidden="true">
  <div class="backdrop" data-close-drawer></div>
  <div class="panel" role="dialog" aria-label="Menu">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <img src="assets/img/logo-onfp-240.webp" alt="ONFP" style="height:52px;width:auto">
      <button class="icon-btn" type="button" data-close-drawer aria-label="Fermer le menu"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <ul><li><a href="index.html">Accueil</a></li><li><a href="{{ url('/a-propos') }}">L'ONFP</a><ul><li><a href="{{ url('/a-propos') }}#mot-dg">Mot de la Directrice générale</a></li><li><a href="{{ url('missions') }}">Nos missions</a></li><li><a href="{{ route('poles-regionaux') }}">Pôles territoires</a></li><li><a href="{{ url('documentation') }}">Documentation</a></li></ul></li><li><a href="https://sigof.onfp.sn/login">Formations</a><ul><li><a href="{{ url('certification') }}">Certification & VAE</a></li><li><a href="{{ url('entreprises') }}">Entreprises & employeurs</a></li><li><a href="{{ url('inscription') }}">Pré-inscription en ligne</a></li></ul></li><li><a href="operateurs.html">Opérateurs</a></li><li><a href="actualites.html">Actualités</a></li><li><a href="{{ url('marches-publics') }}">Marchés publics</a></li><li><a href="{{ url('contact') }}">Contact</a></li></ul>
    <a href="{{ url('inscription') }}" class="btn btn-orange" style="width:100%;justify-content:center">S'inscrire à une formation</a>
  </div>
</div>

<div class="search-overlay" id="search-overlay" role="dialog" aria-label="Recherche">
  <button class="close" type="button" aria-label="Fermer la recherche">×</button>
  <form action="recherche.html" method="get" role="search">
    <label class="sr-only" for="q-global">Rechercher sur le site</label>
    <input id="q-global" type="search" name="q" placeholder="Rechercher une formation, un document, une actualité…">
    <button class="btn btn-solid" type="submit">Rechercher</button>
  </form>
</div> --}}

    @include('partials.navbar', ['active' => 'operateurs'])

    <main id="contenu">
        <div class="page-hero">
            <div class="container">
                <nav class="breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li><a href="{{ url('/') }}">Accueil</a></li>
                        <li aria-current="page">Opérateurs</li>
                    </ol>
                </nav>
                <h1>Opérateurs de formation</h1>
                <p>Centres, établissements et entreprises qui mettent en œuvre, avec l'ONFP, les formations sur le
                    terrain.</p>
            </div>
        </div>
        <section class="section">
            <div class="container">
                <div class="prose" style="max-width:820px"><span class="eyebrow">Réseau</span>
                    <h2 style="margin-top:0">Les opérateurs, bras armé de la formation</h2>
                    <p>L'ONFP s'appuie sur un réseau d'opérateurs publics et privés (centres de formation,
                        établissements, ateliers et entreprises) pour dispenser les formations qu'il conçoit et
                        finance sur l'ensemble du territoire.</p>
                    <p>Leur gestion (agrément, suivi des sessions, des apprenants et des évaluations) est entièrement dématérialisée.</p>
                    <p><a class="btn btn-green" href="https://sigof.onfp.sn" rel="noopener">Cliquez ici pour déposer votre demande d'agrément</a> <a
                            class="btn btn-outline" href="#devenir">Procédure et pièces à fournir</a></p>
                </div>
            </div>
        </section>

        <section class="section alt anchor" id="devenir">
            <div class="container">
                <div class="section-head">
                    <div><span class="eyebrow">Agrément</span>
                        <h2>Devenir opérateur de l'ONFP</h2>
                        <p>Procédure ouverte aux structures et organismes de formation professionnelle.</p>
                    </div>
                </div>

                <div class="agr-avis" role="note">
                    <strong>Campagne 2026 close.</strong> Les demandes étaient reçues du lundi 23 mars au jeudi
                    23 avril 2026.
                </div>

                <ol class="agr-etapes">
                    <li><h3>Réunir les pièces</h3><p>Préparez l'ensemble des documents listés ci-dessous.</p></li>
                    <li><h3>Remplir le formulaire</h3><p>La demande d'agrément se renseigne directement en ligne.</p></li>
                    <li><h3>Déposer votre demande d'agrément</h3><p>Transmettez un dossier complet, uniquement en ligne. <a href="https://sigof.onfp.sn" rel="noopener">Cliquez ici pour déposer votre demande</a>.</p></li>
                </ol>

                <h3 class="agr-titre">Pièces requises</h3>
                <ul class="agr-pieces">
                    <li><h4>Formulaire de demande d'agrément</h4><p>À renseigner sur la plateforme.</p></li>
                    <li><h4>Documents administratifs</h4><p>Preuve de l'existence légale et juridique : NINEA ou registre de commerce, arrêté de création ou autorisation du ministère de tutelle, carte professionnelle d'artisan, etc.</p></li>
                    <li><h4>Diplômes et CV des formateurs</h4><p>Dûment signés et datés.</p></li>
                    <li><h4>Quitus fiscal</h4><p>Délivré au cours des douze derniers mois.</p></li>
                    <li><h4>Attestation de non-inscription à la fonction publique</h4><p>Pour les responsables des organismes de formation privés.</p></li>
                    <li><h4>Justificatif des locaux</h4><p>Contrat de location à usage professionnel, bail, titre de propriété ou convention de partenariat, pour les organismes de formation privés.</p></li>
                </ul>

                <p class="agr-alerte"><strong>Attention :</strong> toute demande incomplète sera classée sans suite.</p>

                <div class="agr-contact">
                    <div>
                        <h3>Une question sur l'agrément ?</h3>
                        <p>Contactez l'ONFP, notamment pour connaître la prochaine période de dépôt.</p>
                    </div>
                    <p><a href="tel:+221772913397">77 291 33 97</a><br><a href="mailto:onfp@onfp.sn">onfp@onfp.sn</a></p>
                </div>
            </div>
        </section>
        {{-- <section class="section" data-filter-scope>
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Annuaire des opérateurs</h2>
                        <p>Liste à alimenter automatiquement depuis SIGOF.</p>
                    </div>
                </div>
                <div class="filters">
                    <div class="field"><label for="o-q">Rechercher</label><input id="o-q" type="search"
                            data-filter="q" placeholder="Nom, domaine…"></div>
                    <div class="field"><label for="o-pole">Pôle</label><select id="o-pole" data-filter="pole">
                            <option value="">Tous les pôles</option>
                            <option value="nord">Pôle Nord</option>
                            <option value="nord-est">Pôle Nord-Est</option>
                            <option value="est">Pôle Est</option>
                            <option value="sud">Pôle Sud</option>
                            <option value="centre">Pôle Centre</option>
                            <option value="thies">Pôle Thiès</option>
                            <option value="diourbel-louga">Pôle Diourbel-Louga</option>
                        </select></div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Opérateur</th>
                                <th>Domaines</th>
                                <th>Pôle</th>
                                <th>Convention</th>
                            </tr>
                        </thead>
                        <tbody data-filter-list>
                            <tr data-item data-pole="nord">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Nord</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                            <tr data-item data-pole="nord-est">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Nord-Est</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                            <tr data-item data-pole="est">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Est</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                            <tr data-item data-pole="sud">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Sud</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                            <tr data-item data-pole="centre">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Centre</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                            <tr data-item data-pole="thies">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Thiès</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                            <tr data-item data-pole="diourbel-louga">
                                <td><em class="todo">[Nom de l’opérateur]</em></td>
                                <td><em class="todo">[Domaines]</em></td>
                                <td>Pôle Diourbel-Louga</td>
                                <td><em class="todo">[N° agrément]</em></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="empty-state" style="margin-top:12px">Aucun opérateur trouvé.</div>
            </div>
        </section> --}}
    </main>

    {{-- <footer class="site">
        <div class="footer-flag" aria-hidden="true"><i style="background:#00853F"></i><i
                style="background:#FDB913"></i><i style="background:#E4032E"></i></div>
        <div class="container footer-inner">
            <div class="footer-brand">
                <img src="assets/img/logo-onfp-240.webp" alt="Logo ONFP" width="81" height="84">
                <p>Établissement public créé par la loi n°86-44 du 11 août 1986, l'Office National de Formation
                    Professionnelle est la référence de la formation professionnelle au Sénégal.</p>
                <div class="socials"><a href="#" aria-label="Facebook"
                        title="Facebook-lien à renseigner"><svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 8h3V4h-3c-2.8 0-4 1.8-4 4.5V11H7v4h3v9h4v-9h3l1-4h-4V8.8c0-.5.3-.8 1-.8Z" />
                        </svg></a><a href="#" aria-label="LinkedIn" title="LinkedIn-lien à renseigner"><svg
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M4 9h4v12H4zM6 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Zm4 6h3.8v1.7c.6-1 1.9-2 3.9-2 4 0 4.3 2.6 4.3 6V21h-4v-5.6c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21h-4Z" />
                        </svg></a><a href="#" aria-label="X" title="X-lien à renseigner"><svg
                            viewBox="0 0 24 24" aria-hidden="true">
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
                        href="{{ url('mentions-legales') }}#donnees">Données personnelles</a><a href="{{ url('plan-du-site') }}">Plan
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
</body>

</html>
