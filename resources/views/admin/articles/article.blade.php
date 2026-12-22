<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->meta_title ?: $article->title }} - ONFP</title>
    <meta name="description" content="{{ $article->meta_description ?: $article->excerpt }}">
    @unless ($article->seo_index)
        <meta name="robots" content="noindex">
    @endunless
    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" sizes="any">
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        .article {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .article h1 {
            line-height: 1.2;
        }

        .article .une {
            width: 100%;
            height: auto;
            border-radius: 12px;
        }

        .galerie {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .galerie img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 10px;
            display: block;
        }

        .video {
            width: 100%;
            aspect-ratio: 16 / 9;
            border: 0;
            border-radius: 12px;
            display: block;
        }
    </style>
</head>

<body>

    @include('partials.navbar', ['active' => 'actualites'])

    <main id="contenu">
        <article class="article">
            <p><a href="{{ route('actualites') }}">← Toutes les actualités</a></p>
            <h1>{{ $article->title }}</h1>
            <p><time
                    datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time>
            </p>

            @if ($article->featured_image)
                <img class="une" src="{{ asset('storage/' . $article->featured_image) }}"
                    alt="{{ $article->image_alt ?: $article->title }}">
            @endif

            {{-- $body est nettoyé dans le contrôleur --}}
            {!! $body !!}

            @if ($article->youtubeId())
                <h2>Vidéo</h2>
                <iframe class="video" src="https://www.youtube-nocookie.com/embed/{{ $article->youtubeId() }}"
                    title="Vidéo : {{ $article->title }}" allow="encrypted-media; picture-in-picture" allowfullscreen
                    loading="lazy"></iframe>
            @endif

            @if ($article->images->isNotEmpty())
                <h2>Photos</h2>
                <div class="galerie">
                    @foreach ($article->images as $photo)
                        <a href="{{ asset('storage/' . $photo->path) }}" target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $photo->path) }}" loading="lazy"
                                alt="{{ $article->title }}, photo {{ $loop->iteration }}">
                        </a>
                    @endforeach
                </div>
            @endif
        </article>
    </main>

    @include('partials.footer')

</body>

</html>
