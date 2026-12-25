<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $campaign->subject }}</title>
</head>

<body style="margin:0;padding:0;background:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#263238;">

    <div style="max-width:680px;margin:30px auto;background:#ffffff;border:1px solid #e5e7eb;">

        <div style="padding:24px;text-align:center;border-bottom:3px solid #F28500;">
            <img
                src="{{ asset('assets/img/logo-onfp.png') }}"
                alt="ONFP"
                style="max-width:180px;height:auto;"
            >
        </div>

        @if($campaign->preheader)
            <div style="padding:16px 30px 0;color:#6b7280;font-size:13px;">
                {{ $campaign->preheader }}
            </div>
        @endif

        <div style="padding:30px;line-height:1.7;font-size:15px;">
            {!! $campaign->html_body !!}
        </div>

        <div style="padding:24px 30px;background:#f8f9fa;border-top:1px solid #e5e7eb;text-align:center;">

            <p style="margin:0 0 12px;font-size:12px;color:#6b7280;">
                Vous recevez ce message parce que vous avez confirmé
                votre inscription à la newsletter de l'ONFP.
            </p>

            <p style="margin:0;font-size:12px;">
                <a href="{{ $unsubscribeUrl }}" style="color:#F28500;">
                    Se désinscrire de la newsletter
                </a>
            </p>

            <p style="margin:16px 0 0;font-size:11px;color:#9ca3af;">
                Office National de Formation Professionnelle — Sénégal
            </p>
        </div>

    </div>

</body>
</html>
