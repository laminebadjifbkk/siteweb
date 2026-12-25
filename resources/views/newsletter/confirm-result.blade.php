<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmation newsletter - ONFP</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <main style="max-width:650px;margin:80px auto;padding:30px 20px;text-align:center;">
        <img
            src="{{ asset('assets/img/ONFP_logo_header.svg') }}"
            alt="Logo ONFP"
            style="width:100px;height:auto;margin-bottom:25px;"
        >

        <h1 style="color:{{ $success ? '#198754' : '#dc3545' }};">
            {{ $success ? 'Inscription confirmée' : 'Confirmation impossible' }}
        </h1>

        <p style="line-height:1.8;">{{ $message }}</p>

        <a href="{{ route('home') }}" class="btn btn-solid" style="display:inline-block;margin-top:20px;">
            Retour au site de l'ONFP
        </a>
    </main>
</body>
</html>
