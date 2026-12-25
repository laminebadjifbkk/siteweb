<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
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

        <h1 style="color:{{ $success ? '#198754' : ($confirmationRequired ? '#F28500' : '#dc3545') }};">
            @if($success)
                Inscription confirmée
            @elseif($confirmationRequired)
                Confirmation de votre inscription
            @else
                Confirmation impossible
            @endif
        </h1>

        <p style="line-height:1.8;">
            {{ $message }}
        </p>

        @if($confirmationRequired && $token)
            <form
                method="POST"
                action="{{ route('newsletter.confirm.store', array_merge(['token' => $token], request()->query())) }}"
                style="margin-top:30px;"
            >
                @csrf

                <button
                    type="submit"
                    class="btn btn-solid"
                    style="border:0;cursor:pointer;padding:14px 28px;"
                >
                    Confirmer mon inscription
                </button>
            </form>
        @endif

        <a
            href="{{ route('home') }}"
            class="btn btn-solid"
            style="display:inline-block;margin-top:20px;"
        >
            Retour au site de l'ONFP
        </a>

    </main>
</body>
</html>
