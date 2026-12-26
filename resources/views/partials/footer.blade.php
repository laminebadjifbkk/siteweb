<footer class="site">
    <div class="footer-flag" aria-hidden="true">
        <i style="background:#00853F"></i>
        <i style="background:#FDB913"></i>
        <i style="background:#E4032E"></i>
    </div>

    <div class="container footer-inner">

        {{-- IDENTITE ONFP --}}
        <div class="footer-brand">

            @if(!empty($siteSettings['site_logo']))
                <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}"
                    alt="{{ $siteSettings['site_name'] ?? 'ONFP' }}">
            @endif

            <p>
                Établissement public créé par la loi n°86-44 du 11 août 1986,
                l'Office National de Formation Professionnelle est la référence
                de la formation professionnelle au Sénégal.
            </p>


            <div class="socials">

                @if(!empty($siteSettings['site_facebook']))
                    <a href="{{ $siteSettings['site_facebook'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="Facebook" title="Facebook">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor"
                                d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.5v3.1h2.8v8h3.2z" />
                        </svg>
                    </a>
                @endif

                @if(!empty($siteSettings['site_linkedin']))
                    <a href="{{ $siteSettings['site_linkedin'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="LinkedIn" title="LinkedIn">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor"
                                d="M5.2 3.5a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6zM3.7 8.5h3v11.8h-3zM9 8.5h2.9v1.6h.1c.4-.8 1.4-1.9 3.3-1.9 3.5 0 4.1 2.3 4.1 5.2v6.9h-3v-6.1c0-1.5 0-3.4-2.1-3.4s-2.4 1.6-2.4 3.3v6.2H9z" />
                        </svg>
                    </a>
                @endif

                @if(!empty($siteSettings['site_x']))
                    <a href="{{ $siteSettings['site_x'] }}" target="_blank" rel="noopener noreferrer" aria-label="X"
                        title="X">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor"
                                d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-5-7.2L5.7 22H2.5l7.3-8.4L1.9 2h6.4l4.5 6.7L18.9 2zm-1.1 18h1.7L7.3 3.9H5.5L17.8 20z" />
                        </svg>
                    </a>
                @endif

                @if(!empty($siteSettings['site_youtube']))
                    <a href="{{ $siteSettings['site_youtube'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="YouTube" title="YouTube">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor"
                                d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.7V8.3l6.3 3.7z" />
                        </svg>
                    </a>
                @endif

                @if(!empty($siteSettings['site_instagram']))
                    <a href="{{ $siteSettings['site_instagram'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor"
                                stroke-width="2" />
                            <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2" />
                            <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" />
                        </svg>
                    </a>
                @endif

                @if(!empty($siteSettings['site_whatsapp']))
                    <a href="{{ $siteSettings['site_whatsapp'] }}" target="_blank" rel="noopener noreferrer"
                        aria-label="WhatsApp" title="WhatsApp">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor"
                                d="M20.5 3.5A11.8 11.8 0 0 0 12.1 0C5.6 0 .3 5.3.3 11.8c0 2.1.6 4.1 1.6 5.9L0 24l6.5-1.7a11.8 11.8 0 0 0 5.6 1.4h.1c6.5 0 11.8-5.3 11.8-11.8 0-3.2-1.2-6.2-3.5-8.4zM12.1 21.7a9.9 9.9 0 0 1-5.1-1.4l-.4-.2-3.8 1 1-3.7-.3-.4a9.8 9.8 0 1 1 8.6 4.7zm5.4-7.4c-.3-.1-1.6-.8-1.9-.9-.3-.1-.5-.1-.7.2-.2.3-.7.9-.9 1.1-.2.3-.3.2-.6.1-1.6-.8-2.7-1.5-3.8-3.3-.3-.5.3-.5.8-1.6.1-.2 0-.4 0-.5l-.9-2.1c-.2-.5-.5-.4-.7-.4h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.3s1 2.6 1.2 2.8c.1.2 2 3.1 4.8 4.3 1.8.8 2.5.9 3.4.8.5-.1 1.6-.7 1.8-1.3.2-.6.2-1.1.2-1.3-.1-.2-.3-.3-.5-.4z" />
                        </svg>
                    </a>
                @endif

            </div>
        </div>

        {{-- ONFP --}}
        <div class="fcol">
            <h4>L'ONFP</h4>
            <a href="{{ url('/a-propos') }}">Présentation</a>
            <a href="{{ url('missions') }}">Nos missions</a>
            <a href="{{ url('poles-regionaux') }}">Pôles territoires</a>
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

        {{-- CONTACT ET NEWSLETTER --}}
        <div class="fcol footer-contact">

            <h4>CONTACT</h4>

            {{-- ADRESSE --}}
            @if(
                    !empty($siteSettings['site_address']) ||
                    !empty($siteSettings['site_city']) ||
                    !empty($siteSettings['site_region'])
                )
                <address class="site-address">
                    @if(!empty($siteSettings['site_address']))
                        <span>{{ $siteSettings['site_address'] }}</span>
                    @endif

                    @if(!empty($siteSettings['site_postal_code']) || !empty($siteSettings['site_city']))
                        <span>
                            {{ $siteSettings['site_postal_code'] ?? '' }}
                            {{ $siteSettings['site_city'] ?? '' }}
                        </span>
                    @endif

                    {{-- @if(!empty($siteSettings['site_region']))
                    <span>{{ $siteSettings['site_region'] }}</span>
                    @endif --}}
                </address>
            @endif

            {{-- TELEPHONES --}}
            @if(!empty($siteSettings['site_phone']) || !empty($siteSettings['site_phone_secondary']))
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>

                    <div class="footer-contact-values">
                        @if(!empty($siteSettings['site_phone']))
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $siteSettings['site_phone']) }}">
                                {{ $siteSettings['site_phone'] }}
                            </a>
                        @endif

                        @if(!empty($siteSettings['site_phone_secondary']))
                            @if(!empty($siteSettings['site_phone']))
                                <span>/</span>
                            @endif

                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $siteSettings['site_phone_secondary']) }}">
                                {{ $siteSettings['site_phone_secondary'] }}
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- EMAILS --}}
            @if(!empty($siteSettings['site_email']) || !empty($siteSettings['site_email_secondary']))
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>

                    <div class="footer-contact-values">
                        @if(!empty($siteSettings['site_email']))
                            <a href="mailto:{{ $siteSettings['site_email'] }}">
                                {{ $siteSettings['site_email'] }}
                            </a>
                        @endif

                        @if(!empty($siteSettings['site_email_secondary']))
                            <a href="mailto:{{ $siteSettings['site_email_secondary'] }}">
                                {{ $siteSettings['site_email_secondary'] }}
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- HORAIRES --}}
            @if(!empty($siteSettings['site_opening_hours']))
                <div class="footer-contact-item">
                    <i class="fas fa-clock"></i>

                    <div>
                        <strong>Horaires d'ouverture</strong>

                        <div class="site-opening-hours">
                            {!! nl2br(e($siteSettings['site_opening_hours'])) !!}
                        </div>
                    </div>
                </div>
            @endif

            {{-- NEWSLETTER --}}
            <div class="footer-newsletter">

                <h4>LETTRE D'INFORMATION</h4>

                <p>
                    Recevez les actualités et les informations
                    de l'ONFP directement par e-mail.
                </p>

                <form class="newsletter" action="{{ route('newsletter.subscribe') }}" method="POST">

                    @csrf

                    <label class="sr-only" for="nl-email-footer">
                        Votre adresse e-mail
                    </label>

                    <input id="nl-email-footer" type="email" name="email" placeholder="Votre adresse e-mail"
                        autocomplete="email" maxlength="254" required>

                    <div
                        style="display:flex; align-items:flex-start; gap:8px; margin:10px 0; font-size:12px; line-height:1.5;">

                        <input id="nl-consent-footer" type="checkbox" name="consent" value="1" required
                            style="width:14px; height:14px; flex-shrink:0; margin:2px 0 0;">

                        <label for="nl-consent-footer" style="margin:0;">
                            J'accepte de recevoir les informations de l'ONFP par e-mail.
                        </label>

                    </div>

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
