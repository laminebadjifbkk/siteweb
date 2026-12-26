<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Confirmation newsletter - ONFP</title>
    <link rel="stylesheet"
      href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">

    <style>
        .newsletter-confirmation {
            max-width: 650px;
            margin: 70px auto;
            padding: 45px 35px;
            text-align: center;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(0, 0, 0, 0.07);
        }

        .newsletter-confirmation__logo {
            display: block;
            width: 115px;
            height: auto;
            margin: 0 auto 30px;
        }

        .newsletter-confirmation h1 {
            margin: 0 0 18px;
            font-size: clamp(24px, 4vw, 32px);
            font-weight: 700;
            line-height: 1.3;
        }

        .newsletter-confirmation__message {
            max-width: 540px;
            margin: 0 auto;
            color: #555555;
            font-size: 16px;
            line-height: 1.8;
        }

        .newsletter-confirmation__actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 14px;
            margin-top: 32px;
        }

        .newsletter-confirmation__button {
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

        .newsletter-confirmation__button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
        }

        .newsletter-confirmation__button--primary {
            background: #F28500;
            color: #ffffff;
        }

        .newsletter-confirmation__button--primary:hover {
            background: #d97300;
            color: #ffffff;
        }

        .newsletter-confirmation__button--secondary {
            background: #ffffff;
            color: #F28500;
            border-color: #F28500;
        }

        .newsletter-confirmation__button--secondary:hover {
            background: #fff5e9;
            color: #d97300;
            border-color: #d97300;
        }

        @media (max-width: 600px) {
            .newsletter-confirmation {
                margin: 25px 15px;
                padding: 35px 22px;
                border-radius: 14px;
            }

            .newsletter-confirmation__logo {
                width: 100px;
            }

            .newsletter-confirmation__actions {
                flex-direction: column;
                align-items: stretch;
            }

            .newsletter-confirmation__button {
                width: 100%;
                box-sizing: border-box;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .newsletter-confirmation__button {
                transition: none;
            }

            .newsletter-confirmation__button:hover {
                transform: none;
            }
        }
    </style>
</head>

<body>
    <main class="newsletter-confirmation">

        <img
            src="{{ asset('assets/img/ONFP_logo_header.svg') }}"
            alt="Logo ONFP"
            class="newsletter-confirmation__logo"
        >

        <h1 style="color:{{ $success ? '#198754' : ($confirmationRequired ? '#F28500' : '#dc3545') }};">
            @if($success)
                Inscription confirmée
            @elseif($confirmationRequired)
                Confirmation de votre inscription
            @else
                Confirmation impossible
            @endif
        </h1>

        <p class="newsletter-confirmation__message">
            {{ $message }}
        </p>

        <div class="newsletter-confirmation__actions">

            @if($confirmationRequired && $token)
                <form
                    method="POST"
                    action="{{ route('newsletter.confirm.store', array_merge(['token' => $token], request()->query())) }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="newsletter-confirmation__button newsletter-confirmation__button--primary"
                    >
                        Confirmer mon inscription
                    </button>
                </form>
            @endif

            <a
                href="{{ route('home') }}"
                class="newsletter-confirmation__button newsletter-confirmation__button--secondary"
            >
                Retour au site de l'ONFP
            </a>

        </div>

    </main>
</body>
</html>
