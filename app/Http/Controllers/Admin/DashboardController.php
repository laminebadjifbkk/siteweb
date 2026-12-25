<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Domaine;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $scheduled = fn () => Article::where(fn ($q) => $q
            ->where('status', 'scheduled')
            ->orWhere(fn ($q) => $q->where('status', 'published')->where('published_at', '>', now())));

        $kpis = [
            'published' => Article::published()->count(),
            'month'     => Article::published()->where('published_at', '>=', now()->startOfMonth())->count(),
            'review'    => Article::where('status', 'review')->count(),
            'late'      => Article::where('status', 'review')->where('updated_at', '<', now()->subDays(3))->count(),
            'draft'     => Article::where('status', 'draft')->count(),
            'scheduled' => $scheduled()->count(),
        ];

        // Tableau : les 50 articles les plus récents
        $articles = Article::with(['domaine', 'user'])->latest()->limit(50)->get()
            ->map(fn (Article $a) => [
                't'   => $this->titre($a),
                'r'   => $a->domaine->name ?? 'Sans domaine',
                'a'   => $a->user->name ?? '-',
                's'   => $this->statut($a),
                'd'   => $a->published_at?->locale('fr')->isoFormat('D MMM YYYY') ?? '-',
                'url' => Route::has('admin.articles.edit') ? route('admin.articles.edit', $a) : null,
            ])->values();

        // Publications des 6 derniers mois
        $debut = now()->startOfMonth()->subMonths(5);
        $parMois = Article::published()->where('published_at', '>=', $debut)->pluck('published_at')
            ->countBy(fn ($date) => $date->format('Y-m'));
        $mois = collect(range(0, 5))->map(function ($i) use ($debut, $parMois) {
            $m = $debut->copy()->addMonths($i);

            return [Str::ucfirst($m->locale('fr')->isoFormat('MMMM YYYY')), $parMois->get($m->format('Y-m'), 0)];
        });

        // Répartition : 3 premiers domaines, puis le reste
        $domaines = Domaine::withCount('articles')->get()
            ->where('articles_count', '>', 0)->sortByDesc('articles_count')->values();
        $parts = $domaines->take(3)->map(fn ($d) => [$d->name ?? 'Domaine', $d->articles_count]);
        $reste = $domaines->skip(3)->sum('articles_count') + Article::whereNull('domaine_id')->count();
        if ($reste > 0) {
            $parts->push(['Autres', $reste]);
        }

        $prochaines = $scheduled()->with('user')->where('published_at', '>', now())
            ->orderBy('published_at')->limit(5)->get()
            ->map(fn (Article $a) => [
                $a->published_at->format('j'),
                $a->published_at->locale('fr')->isoFormat('MMM'),
                $this->titre($a),
                ($a->user->name ?? '-') . ' · ' . $a->published_at->format('H:i'),
            ])->values();

        $recents = Article::with('user')->latest('updated_at')->limit(5)->get()
            ->map(fn (Article $a) => [
                Str::upper(Str::substr($a->user->name ?? '?', 0, 2)),
                $this->titre($a),
                $a->updated_at->locale('fr')->diffForHumans(),
            ])->values();

        return view('admin.dashboard', compact('kpis', 'articles', 'mois', 'parts', 'prochaines', 'recents'));
    }

    private function titre(Article $article): string
    {
        return $article->title ?: 'Sans titre';
    }

    private function statut(Article $article): string
    {
        return match (true) {
            $article->status === 'scheduled',
            $article->status === 'published' && (bool) $article->published_at?->isFuture() => 'sch',
            $article->status === 'published' => 'pub',
            $article->status === 'review' => 'rev',
            default => 'dra',
        };
    }
}
