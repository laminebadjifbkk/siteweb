<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Désinscription newsletter - ONFP</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <main style="max-width:650px;margin:80px auto;padding:30px 20px;text-align:center;">
        <img
            src="{{ asset('assets/img/ONFP_logo_header.svg') }}"
            alt="Logo ONFP"
            style="width:100px;height:auto;margin-bottom:25px;"
        >

        @if ($alreadyUnsubscribed)
            <h1>Vous êtes déjà désinscrit</h1>
            <p>Cette adresse ne recevra plus les campagnes de la newsletter ONFP.</p>
        @else
            <h1>Confirmer votre désinscription</h1>

            <p>
                Souhaitez-vous réellement ne plus recevoir
                la lettre d'information de l'ONFP ?
            </p>

            <form method="POST" action="{{ route('newsletter.unsubscribe', $token) }}">
                @csrf

                <button type="submit" class="btn btn-solid">
                    Confirmer ma désinscription
                </button>
            </form>
        @endif

        <p style="margin-top:25px;">
            <a href="{{ route('home') }}">Retour au site de l'ONFP</a>
        </p>
    </main>
</body>
</html>
