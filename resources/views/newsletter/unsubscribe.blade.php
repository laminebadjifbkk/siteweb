<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Désinscription newsletter - ONFP</title>

    <link rel="stylesheet"
      href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">

    <style>
        .newsletter-unsubscribe {
            max-width: 650px;
            margin: 70px auto;
            padding: 45px 35px;
            text-align: center;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(0, 0, 0, 0.07);
        }

        .newsletter-unsubscribe__logo {
            display: block;
            width: 115px;
            height: auto;
            margin: 0 auto 30px;
        }

        .newsletter-unsubscribe h1 {
            margin: 0 0 18px;
            color: #F28500;
            font-size: clamp(24px, 4vw, 32px);
            font-weight: 700;
            line-height: 1.3;
        }

        .newsletter-unsubscribe__message {
            max-width: 540px;
            margin: 0 auto;
            color: #555555;
            font-size: 16px;
            line-height: 1.8;
        }

        .newsletter-unsubscribe__actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 14px;
            margin-top: 30px;
        }

        .newsletter-unsubscribe__button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 48px;
            padding: 13px 25px;
            border: 2px solid transparent;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .2s ease,
                        color .2s ease,
                        border-color .2s ease,
                        transform .2s ease,
                        box-shadow .2s ease;
        }

        .newsletter-unsubscribe__button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
        }

        .newsletter-unsubscribe__button--primary {
            background: #F28500;
            color: #ffffff;
        }

        .newsletter-unsubscribe__button--primary:hover {
            background: #d97300;
            border-color: #d97300;
            color: #ffffff;
        }

        .newsletter-unsubscribe__button--secondary {
            background: #ffffff;
            color: #F28500;
            border-color: #F28500;
        }

        .newsletter-unsubscribe__button--secondary:hover {
            background: #fff5e9;
            color: #d97300;
            border-color: #d97300;
        }

        @media (max-width: 600px) {
            .newsletter-unsubscribe {
                margin: 25px 15px;
                padding: 35px 22px;
                border-radius: 14px;
            }

            .newsletter-unsubscribe__logo {
                width: 100px;
            }

            .newsletter-unsubscribe__actions {
                flex-direction: column;
                align-items: stretch;
            }

            .newsletter-unsubscribe__button {
                width: 100%;
                box-sizing: border-box;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .newsletter-unsubscribe__button {
                transition: none;
            }

            .newsletter-unsubscribe__button:hover {
                transform: none;
            }
        }
    </style>
</head>

<body>
    <main class="newsletter-unsubscribe">

        <img
            src="{{ asset('assets/img/ONFP_logo_header.svg') }}"
            alt="Logo ONFP"
            class="newsletter-unsubscribe__logo"
        >

        @if ($alreadyUnsubscribed)

            <h1 style="color:#198754;">Vous êtes déjà désinscrit</h1>

            <p class="newsletter-unsubscribe__message">
                Cette adresse ne recevra plus les campagnes de la newsletter ONFP.
            </p>

        @else

            <h1>Confirmer votre désinscription</h1>

            <p class="newsletter-unsubscribe__message">
                Souhaitez-vous réellement ne plus recevoir
                la lettre d'information de l'ONFP ?
            </p>

            <div class="newsletter-unsubscribe__actions">
                <form
                    method="POST"
                    action="{{ route('newsletter.unsubscribe', $token) }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="newsletter-unsubscribe__button newsletter-unsubscribe__button--primary"
                    >
                        Confirmer ma désinscription
                    </button>
                </form>
            </div>

        @endif

        <div class="newsletter-unsubscribe__actions">
            <a
                href="{{ route('home') }}"
                class="newsletter-unsubscribe__button newsletter-unsubscribe__button--secondary"
            >
                Retour au site de l'ONFP
            </a>
        </div>

    </main>
</body>
</html>
