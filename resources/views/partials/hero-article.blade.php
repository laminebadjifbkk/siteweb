<a class="une-item"
    href="{{ Route::has('articles.show') ? route('articles.show', $article->slug) : url('actualites') }}">
    @if ($article->featured_image)
        <img src="{{ asset('storage/' . $article->featured_image) }}"
            alt="{{ $article->image_alt ?: '' }}" onerror="this.remove()">
    @endif
    <span class="une-texte">
        <span class="une-meta">
            <span class="une-domaine">{{ $article->domaine->name ?? 'Actualité' }}</span>
            <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time>
        </span>
        <span class="une-titre">{{ $article->title }}</span>
    </span>
</a>
