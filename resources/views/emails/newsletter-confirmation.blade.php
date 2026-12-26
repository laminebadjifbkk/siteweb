<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmation newsletter ONFP</title>
</head>
<body style="margin:0;padding:30px 15px;background:#f5f5f5;font-family:Arial,sans-serif;color:#333;">
    <div style="max-width:600px;margin:auto;padding:30px;background:#fff;border-radius:8px;">
        <div style="text-align:center;margin-bottom:25px;">
            <img
                src="{{ asset('assets/img/ONFP_logo_header.svg') }}"
                alt="ONFP"
                style="max-width:100px;height:auto;"
            >
        </div>

        <h2 style="color:#F28500;">Confirmation de votre inscription</h2>

        <p>Bonjour,</p>

        <p>
            Vous avez demandé à recevoir la lettre d'information
            de l'{{ $siteSettings['site_name'] ?? 'ONFP' }} ({{ $siteSettings['site_acronym'] ?? 'ONFP' }}).
        </p>

        <p>
            Pour confirmer votre adresse e-mail et activer votre inscription,
            veuillez cliquer sur le bouton ci-dessous.
        </p>

        <p style="text-align:center;margin:30px 0;">
            <a
                href="{{ $confirmationUrl }}"
                style="display:inline-block;padding:14px 24px;background:#F28500;color:#fff;text-decoration:none;border-radius:5px;font-weight:bold;"
            >
                Confirmer mon inscription
            </a>
        </p>

        <p>
            Ce lien est valable pendant 24 heures et ne peut être utilisé
            qu'une seule fois.
        </p>

        <p>
            Si vous n'êtes pas à l'origine de cette demande,
            vous pouvez simplement ignorer ce message.
        </p>

        <hr style="border:0;border-top:1px solid #eee;margin:25px 0;">

        <p style="font-size:12px;color:#777;">
            Office National de Formation Professionnelle<br>
            Dakar, Sénégal<br>
            <a href="https://www.onfp.sn">www.onfp.sn</a>
        </p>
    </div>
</body>
</html>
