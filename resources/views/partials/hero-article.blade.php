@php
    $youtubeId = ($principal ?? false) ? $article->youtubeId() : null;

    $articleUrl = Route::has('articles.show')
        ? route('articles.show', $article->slug)
        : url('actualites');
@endphp

@if ($youtubeId)
    <div class="une-item une-item-video">
        <iframe class="une-video" src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
            title="{{ $article->title }}"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
        </iframe>

        <a class="une-texte" href="{{ $articleUrl }}">
            <span class="une-meta">
                <span class="une-domaine">{{ $article->domaine->name ?? 'Actualité' }}</span>
                <time datetime="{{ $article->published_at->toDateString() }}">
                    {{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                </time>
            </span>
            <span class="une-titre">{{ $article->title }}</span>
        </a>
    </div>
@else
    <a class="une-item" href="{{ $articleUrl }}">
        @if ($article->featured_image)
            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->image_alt ?: '' }}"
                onerror="this.remove()">
        @endif

        <span class="une-texte">
            <span class="une-meta">
                <span class="une-domaine">{{ $article->domaine->name ?? 'Actualité' }}</span>
                <time datetime="{{ $article->published_at->toDateString() }}">
                    {{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                </time>
            </span>
            <span class="une-titre">{{ $article->title }}</span>
        </span>
    </a>
@endif
