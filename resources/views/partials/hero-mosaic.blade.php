<section class="une" aria-labelledby="titre-une">
    <div class="container">
        <div class="une-head">
            <h1 id="titre-une">Former le Sénégal de demain.</h1>
            <a href="{{ url('actualites') }}">Toutes les actualités</a>
        </div>

        @if ($une->isEmpty())
            <p>Aucun article publié pour le moment.</p>
        @else
            <div class="une-grid n{{ $une->count() }}">
                @foreach ($une as $article)
                    <a class="une-item"
                        href="{{ Route::has('articles.show') ? route('articles.show', $article->slug) : url('actualites') }}">
                        @if ($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}"
                                alt="{{ $article->image_alt ?: '' }}"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}" onerror="this.remove()">
                        @endif
                        <span class="une-texte">
                            <span class="une-meta">
                                <span class="une-domaine">{{ $article->domaine->name ?? 'Actualité' }}</span>
                                <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time>
                            </span>
                            <span class="une-titre">{{ $article->title }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
