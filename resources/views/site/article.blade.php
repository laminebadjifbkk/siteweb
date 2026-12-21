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

        .tags span {
            display: inline-block;
            background: #e3f2ea;
            color: #05603a;
            border-radius: 99px;
            padding: 3px 12px;
            margin: 0 6px 6px 0;
            font-weight: 700;
        }

        .partage a {
            margin-left: 12px;
            font-weight: 700;
        }

        .commentaire {
            border-top: 1px solid #dfe7e2;
            padding: 12px 0;
        }

        .form-com {
            display: grid;
            gap: 6px;
            margin-top: 20px;
        }

        .form-com input,
        .form-com textarea {
            font: inherit;
            padding: 10px;
            border: 1px solid #9fb0a6;
            border-radius: 8px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-com button {
            justify-self: start;
        }

        .ok {
            color: #05603a;
            font-weight: 700;
        }

        .erreur {
            color: #b3151b;
            margin: 0;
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
                · {{ $article->domaine->name ?? 'Actualité' }} · {{ $minutes }} min de lecture
                · {{ number_format($article->views, 0, ',', ' ') }} vue(s)
                @if ($article->comments_enabled) · <a href="#commentaires">{{ $article->comments->count() }}
                commentaire(s)</a> @endif
            </p>

            @if ($article->featured_image)
                <img class="une" src="{{ asset('storage/' . $article->featured_image) }}"
                    alt="{{ $article->image_alt ?: $article->title }}">
            @endif

            {{-- $body est nettoyé dans le contrôleur --}}
            {!! $body !!}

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

            @if ($article->tags->isNotEmpty())
                <p class="tags">
                    @foreach ($article->tags as $tag)
                        <span>#{{ $tag->name }}</span>
                    @endforeach
                </p>
            @endif

            @php $adresse = route('articles.show', $article->slug); @endphp
            <p class="partage">Partager :
                <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . $adresse) }}" target="_blank"
                    rel="noopener">WhatsApp</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($adresse) }}" target="_blank"
                    rel="noopener">Facebook</a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($adresse) }}" target="_blank"
                    rel="noopener">LinkedIn</a>
            </p>

            @if ($article->comments_enabled)
                <section id="commentaires">
                    <h2>Commentaires ({{ $article->comments->count() }})</h2>

                    @if (session('commentaire'))
                        <p class="ok" role="status">{{ session('commentaire') }}</p>
                    @endif

                    @forelse ($article->comments as $comment)
                        <div class="commentaire">
                            <b>{{ $comment->name }}</b> · {{ $comment->created_at->locale('fr')->diffForHumans() }}
                            <p style="white-space:pre-line">{{ $comment->content }}</p>
                        </div>
                    @empty
                        <p>Soyez le premier à réagir.</p>
                    @endforelse

                    <form class="form-com" method="POST" action="{{ route('articles.comment', $article->slug) }}">
                        @csrf
                        @foreach ($errors->all() as $erreur)
                            <p class="erreur">{{ $erreur }}</p>
                        @endforeach
                        <label for="c-nom">Nom</label>
                        <input id="c-nom" name="name" value="{{ old('name') }}" maxlength="80" required>
                        <label for="c-email">E-mail (non publié)</label>
                        <input id="c-email" name="email" type="email" value="{{ old('email') }}" required>
                        <input name="website" tabindex="-1" autocomplete="off" style="display:none" aria-hidden="true">
                        <label for="c-texte">Commentaire</label>
                        <textarea id="c-texte" name="content" rows="4" maxlength="2000"
                            required>{{ old('content') }}</textarea>
                        <button type="submit" class="btn btn-green">Envoyer</button>
                    </form>
                </section>
            @endif

            @if ($lies->isNotEmpty())
                <h2>À lire aussi</h2>
                <ul>
                    @foreach ($lies as $autre)
                        <li><a href="{{ route('articles.show', $autre->slug) }}">{{ $autre->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </article>
    </main>

    @include('partials.footer')

</body>

</html>
