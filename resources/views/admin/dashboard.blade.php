@extends('layout.admin')

@section('title', 'Administration-Tableau de bord')
@section('heading', 'Tableau de bord')

@section('content')
    <section class="kpis" aria-label="Indicateurs clés">
        <div class="card kpi">
            <div class="l">Articles publiés</div>
            <div class="v" data-n="{{ $kpis['published'] }}">0</div>
            <div class="d"><span class="pill up">+{{ $kpis['month'] }}</span> ce mois-ci</div>
        </div>
        <div class="card kpi">
            <div class="l">En attente de relecture</div>
            <div class="v" data-n="{{ $kpis['review'] }}">0</div>
            <div class="d"><span class="pill wt">{{ $kpis['late'] }}</span> sans modification depuis 3 jours</div>
        </div>
        <div class="card kpi">
            <div class="l">Brouillons</div>
            <div class="v" data-n="{{ $kpis['draft'] }}">0</div>
            <div class="d"><span class="pill nf">À terminer</span></div>
        </div>
        <div class="card kpi">
            <div class="l">Planifiés</div>
            <div class="v" data-n="{{ $kpis['scheduled'] }}">0</div>
            <div class="d"><span class="pill nf">À venir</span></div>
        </div>
    </section>

    <section class="grid">
        <div class="stack">
            <div class="card">
                <div class="ch">
                    <h2>Publications des 6 derniers mois</h2>
                </div>
                <div class="bars" id="months"></div>
            </div>

            <div class="card">
                <div class="ch">
                    <h2>Articles récents (50 max.)</h2>
                    @if (Route::has('admin.articles.index'))
                        <a href="{{ route('admin.articles.index') }}">Gérer tous les articles</a>
                    @endif
                </div>
                <div class="tools">
                    <div class="seg" id="flt" role="group" aria-label="Filtrer par statut">
                        <button type="button" data-s="all" class="on">Tous</button>
                        <button type="button" data-s="pub">Publiés</button>
                        <button type="button" data-s="rev">En relecture</button>
                        <button type="button" data-s="sch">Planifiés</button>
                        <button type="button" data-s="dra">Brouillons</button>
                    </div>
                    <input id="q" type="search" placeholder="Rechercher un article ou un auteur…"
                        aria-label="Rechercher un article">
                </div>
                <div class="tw">
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Statut</th>
                                <th>Date de publication</th>
                            </tr>
                        </thead>
                        <tbody id="rows"></tbody>
                    </table>
                </div>
                <p class="empty" id="none" hidden>Aucun article ne correspond à ces critères.</p>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="ch">
                    <h2>Articles par domaine</h2>
                </div>
                <div class="donut"><svg viewBox="0 0 42 42" id="donut" role="img"
                        aria-label="Répartition des articles par domaine"></svg>
                    <ul id="dl"></ul>
                </div>
            </div>
            <div class="card">
                <div class="ch">
                    <h2>Prochaines publications</h2>
                </div>
                <ul class="list" id="plan"></ul>
            </div>
            <div class="card">
                <div class="ch">
                    <h2>Dernières modifications</h2>
                </div>
                <ul class="list" id="act"></ul>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const articles = @json($articles);
        const months = @json($mois);
        const cats = @json($parts);
        const plan = @json($prochaines);
        const acts = @json($recents);

        const sl = { pub: 'Publié', rev: 'En relecture', sch: 'Planifié', dra: 'Brouillon' };
        const colors = ['--c2', '--accent', '--c3', '--c4'];

        /* Les textes viennent de la base : toujours les échapper avant innerHTML */
        const esc = v => String(v).replace(/[&<>"']/g,
            c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
        const vide = txt => `<li><div>${txt}</div></li>`;

        /* Compteurs */
        document.querySelectorAll('[data-n]').forEach(el => {
            const n = +el.dataset.n,
                t0 = performance.now();
            (function f(t) {
                const p = Math.max(0, Math.min((t - t0) / 800, 1));
                el.textContent = fmt(Math.round(n * (1 - Math.pow(1 - p, 3))));
                if (p < 1) requestAnimationFrame(f)
            })(t0)
        });

        /* Publications par mois */
        const max = Math.max(1, ...months.map(([, v]) => v));
        $('#months').innerHTML = months.map(([n, v]) =>
            `<div class="bar"><div class="t"><span>${esc(n)}</span><b>${fmt(v)}</b></div><div class="tr"><div style="width:${v / max * 100}%"></div></div></div>`
        ).join('');

        /* Donut */
        (function () {
            const total = cats.reduce((s, [, v]) => s + v, 0);
            let off = 25, h = '';
            cats.forEach(([, v], i) => {
                const pc = v / total * 100;
                h += `<circle cx="21" cy="21" r="15.9155" fill="none" stroke="var(${colors[i]})" stroke-width="6" stroke-dasharray="${pc} ${100 - pc}" stroke-dashoffset="${off}"/>`;
                off -= pc;
            });
            $('#donut').innerHTML = h +
                `<text x="21" y="22.6" text-anchor="middle" font-size="6.5" font-weight="700" fill="var(--ink)">${total}</text>`;
            $('#dl').innerHTML = cats.map(([n, v], i) =>
                `<li><i style="background:var(${colors[i]})"></i>${esc(n)}<b>${Math.round(v / total * 100)} %</b></li>`
            ).join('');
        })();

        /* Tableau : filtre + recherche */
        let st = 'all';

        function rows() {
            const q = $('#q').value.toLowerCase();
            const r = articles.filter(o => (st === 'all' || o.s === st) && (o.t + o.a + o.r).toLowerCase().includes(q));
            $('#rows').innerHTML = r.map(o => {
                const titre = o.url ? `<a class="t" href="${esc(o.url)}">${esc(o.t)}</a>` : `<span class="t">${esc(o.t)}</span>`;
                return `<tr><td>${titre}<small>${esc(o.r)}</small></td><td>${esc(o.a)}</td><td><span class="tag s-${o.s}">${sl[o.s]}</span></td><td>${esc(o.d)}</td></tr>`;
            }).join('');
            $('#none').hidden = r.length > 0;
        }
        document.querySelectorAll('#flt button').forEach(b => b.onclick = () => {
            document.querySelectorAll('#flt button').forEach(x => x.classList.remove('on'));
            b.classList.add('on');
            st = b.dataset.s;
            rows();
        });
        $('#q').oninput = rows;
        rows();

        /* Listes */
        $('#plan').innerHTML = plan.map(([j, m, t, i]) =>
            `<li><div class="day"><b>${esc(j)}</b><span>${esc(m)}</span></div><div>${esc(t)}<small>${esc(i)}</small></div></li>`
        ).join('') || vide('Aucune publication planifiée.');
        $('#act').innerHTML = acts.map(([i, t, w]) =>
            `<li><div class="av">${esc(i)}</div><div>${esc(t)}<small>${esc(w)}</small></div></li>`
        ).join('') || vide('Aucune modification récente.');
    </script>
@endpush
