<section class="une" aria-labelledby="titre-une">
    <div class="container">
        {{-- <div class="une-head">
            <h1 id="titre-une">Former le Sénégal de demain.</h1>
            <a href="{{ url('actualites') }}">Toutes les actualités</a>
        </div> --}}

        @if ($une->isEmpty())
            <p>Aucun article publié pour le moment.</p>
        @else
            <div class="une-grid n{{ $une->count() }}">
                <div class="une-carrousel" role="region" aria-roledescription="carrousel" aria-label="Derniers articles">
                    <div class="une-piste">
                        @foreach ($une as $article)
                            {{-- @include('partials.hero-article', ['principal' => $loop->first]) --}}
                            @include('partials.hero-article', [
                                'article' => $article,
                                'principal' => $loop->first,
                            ])
                        @endforeach
                    </div>
                    @if ($une->count() > 1)
                        <div class="une-commandes">
                            @foreach ($une as $article)
                                <button type="button" class="une-point" aria-label="Article {{ $loop->iteration }}"></button>
                            @endforeach
                            <button type="button" class="une-pause">Pause</button>
                        </div>
                    @endif
                </div>

                @foreach ($une->skip(1) as $article)
                    {{-- @include('partials.hero-article') --}}
                    @include('partials.hero-article', [
                        'article' => $article,
                        'principal' => false,
                    ])
                @endforeach
            </div>
        @endif
    </div>
</section>

<script>
    document.querySelectorAll('.une-carrousel').forEach(function (bloc) {
        const piste = bloc.querySelector('.une-piste');
        const points = bloc.querySelectorAll('.une-point');
        const pause = bloc.querySelector('.une-pause');
        if (!pause) return;

        let arret = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const courant = () => Math.round(piste.scrollLeft / piste.clientWidth);
        const aller = i => piste.scrollTo({ left: i * piste.clientWidth, behavior: 'smooth' });
        const marquer = () => points.forEach((p, i) => p.setAttribute('aria-current', i === courant()));
        const libelle = () => pause.textContent = arret ? 'Lecture' : 'Pause';

        points.forEach((p, i) => p.addEventListener('click', () => aller(i)));
        pause.addEventListener('click', () => { arret = !arret; libelle(); });
        piste.addEventListener('scroll', marquer);

        setInterval(() => {
            // en pause aussi pendant le survol ou la navigation au clavier
            if (arret || piste.matches(':hover') || piste.contains(document.activeElement)) return;
            aller((courant() + 1) % points.length);
        }, 5000);

        marquer();
        libelle();
    });
</script>
