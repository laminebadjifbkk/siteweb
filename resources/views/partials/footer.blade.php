<footer class="site">
    <div class="footer-flag" aria-hidden="true">
        <i style="background:#00853F"></i>
        <i style="background:#FDB913"></i>
        <i style="background:#E4032E"></i>
    </div>

    <div class="container footer-inner">

        {{-- IDENTITE ONFP --}}
        <div class="footer-brand">
            <img src="{{ asset('assets/img/ONFP_logo_header.svg') }}" alt="Logo ONFP" width="81" height="84">

            <p>
                Établissement public créé par la loi n°86-44 du 11 août 1986,
                l'Office National de Formation Professionnelle est la référence
                de la formation professionnelle au Sénégal.
            </p>

            <div class="socials">
                <a href="#" aria-label="Facebook" title="Facebook">
                    {{-- SVG Facebook existant --}}
                </a>
                <a href="#" aria-label="LinkedIn" title="LinkedIn">
                    {{-- SVG LinkedIn existant --}}
                </a>
                <a href="#" aria-label="X" title="X">
                    {{-- SVG X existant --}}
                </a>
                <a href="#" aria-label="YouTube" title="YouTube">
                    {{-- SVG YouTube existant --}}
                </a>
            </div>
        </div>

        {{-- ONFP --}}
        <div class="fcol">
            <h4>L'ONFP</h4>
            <a href="{{ url('/a-propos') }}">Présentation</a>
            <a href="{{ url('missions') }}">Nos missions</a>
            <a href="{{ url('poles-regionaux') }}">Pôles régionaux</a>
            <a href="{{ url('actualites') }}">Actualités</a>
            <a href="{{ url('marches-publics') }}">Marchés publics</a>
        </div>

        {{-- SERVICES --}}
        <div class="fcol">
            <h4>Services</h4>
            <a href="https://sigof.onfp.sn/login" rel="noopener noreferrer">
                Accès aux formations
            </a>
            <a href="https://sigof.onfp.sn" rel="noopener noreferrer">
                Catalogue des formations
            </a>
            <a href="https://sigof.onfp.sn" rel="noopener noreferrer">
                Plateforme SIGOF
            </a>
            <a href="{{ url('documentation') }}">Documentation</a>
        </div>

        {{-- CONTACT ET NEWSLETTER --}}
        <div class="fcol footer-contact">
            <h4>Contact</h4>

            <span>
                Sipres 1, lot 2 - 2 voies Liberté 6,
                extension VDN<br>
                Dakar, Sénégal
            </span>

            <a href="tel:+221338279251">+221 33 827 92 51</a>
            <a href="mailto:onfp@onfp.sn">onfp@onfp.sn</a>

            <div class="footer-newsletter">
                <h4>Lettre d'information</h4>

                <p>
                    Recevez les actualités et les informations
                    de l'ONFP directement par e-mail.
                </p>

                <form class="newsletter" action="#" method="POST">

                    @csrf

                    <label class="sr-only" for="nl-email">
                        Votre adresse e-mail
                    </label>

                    <input id="nl-email" type="email" name="email" placeholder="Votre adresse e-mail"
                        autocomplete="email" required>

                    <button class="btn btn-solid btn-sm" type="submit">
                        S'inscrire
                    </button>
                </form>

                <small>
                    Votre adresse sera utilisée uniquement
                    pour les communications de l'ONFP.
                </small>
            </div>
        </div>
    </div>

    {{-- PIED DE PAGE --}}
    <div class="foot-bottom">
        <div class="container">
            <span>
                © <span data-year>2026</span>
                Office National de Formation Professionnelle -
                Tous droits réservés
            </span>

            <span>
                <a href="{{ url('mentions-legales') }}">Mentions légales</a>
                <a href="{{ url('mentions-legales') }}#donnees">
                    Données personnelles
                </a>
                <a href="{{ url('plan-du-site') }}">Plan du site</a>
            </span>
        </div>
    </div>
</footer>

<button class="to-top" type="button" aria-label="Retour en haut de page">
    ↑
</button>

<div class="cookie" role="region" aria-label="Cookies">
    <p>
        Ce site utilise uniquement des cookies techniques nécessaires
        à son fonctionnement et des mesures d'audience anonymisées.
        <a href="{{ url('mentions-legales') }}#cookies">En savoir plus</a>
    </p>

    <button class="btn btn-solid btn-sm" type="button" data-cookie-ok>
        J'ai compris
    </button>
</div>

<script src="{{ asset('assets/js/main.js') }}" defer></script>
