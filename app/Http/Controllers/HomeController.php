<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Article;
use App\Models\Domaine;
use App\Models\Pole;

class HomeController extends Controller
{
   public function index(): View
    {
        $articles = Article::published()
            ->where('visibility', 'public')
            ->with('domaine')
            ->latest('published_at')
            ->take(5)
            ->get();

            return view('site.index', [
                'une'       => $articles,          // mosaïque : 5 articles
                'dernieres' => $articles->take(3), // « Les dernières nouvelles » : 3 cartes
            ]);
    }

    public function actualites(Request $request): View
    {
        $publics = Article::published()->where('visibility', 'public');

        $domaines = Domaine::whereIn('id', (clone $publics)
            ->whereNotNull('domaine_id')
            ->select('domaine_id'))->get();

        $locale = app()->getLocale();
        $q = mb_strtolower($request->string('q')->trim()->value());

        $articles = $publics
            ->with(['domaine', 'images'])
            ->when($request->integer('domaine'), fn ($query, $id) => $query->where('domaine_id', $id))
            ->when($q !== '', fn ($query) => $query->whereRaw(
                "LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, ?))) LIKE ?",
                ['$."' . $locale . '"', "%{$q}%"]
            ))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('site.actualites', compact('articles', 'domaines'));
    }

    public function polesregionaux(): View
    {
        $poles = Pole::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('site.poles-regionaux', compact('poles'));
    }

    public function apropos(): View
    {
        $poles = Pole::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('site.a-propos', compact('poles'));
    }

    public function inscription(): View { return view('site.inscription'); }

    /* public function polesregionaux(): View { return view('site.poles-regionaux'); } */
    public function missions(): View { return view('site.missions'); }
    public function documentation(): View { return view('site.documentation'); }
    public function operateurs(): View { return view('site.operateurs'); }
    public function formations(): View { return view('site.formations'); }
    public function marchespublics(): View { return view('site.marches-publics'); }
    public function contact(): View { return view('site.contact'); }
    public function certification(): View { return view('site.certification'); }
    public function entreprises(): View { return view('site.entreprises'); }
    public function mentionslegales(): View { return view('site.mentions-legales'); }
    public function plandusite(): View { return view('site.plan-du-site'); }
}
