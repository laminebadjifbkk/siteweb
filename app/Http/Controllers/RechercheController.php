<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RechercheController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $q = trim((string) $request->query('q', ''));
        $locale = app()->getLocale();

        $pages = [
            [
                'title' => 'Accueil',
                'description' => 'Présentation de l’Office National de Formation Professionnelle.',
                'url' => route('home'),
                'keywords' => 'ONFP Sénégal formation professionnelle',
            ],
            [
                'title' => 'Présentation et gouvernance',
                'description' => 'Présentation institutionnelle et gouvernance de l’ONFP.',
                'url' => route('a-propos'),
                'keywords' => 'historique statut tutelle conseil administration',
            ],
            [
                'title' => 'Nos missions',
                'description' => 'Les missions et attributions de l’ONFP.',
                'url' => route('missions'),
                'keywords' => 'étude recherche formation certification',
            ],
            [
                'title' => 'Pôles territoires',
                'description' => 'Présentation des pôles régionaux de l’ONFP.',
                'url' => route('poles-regionaux'),
                'keywords' => 'Saint-Louis Matam Tambacounda Ziguinchor Kaolack Thiès',
            ],
            /* [
                'title' => 'Catalogue des formations',
                'description' => 'Rubrique consacrée aux formations professionnelles.',
                'url' => route('formations'),
                'keywords' => 'formation professionnelle qualifiante certifiante apprentissage',
            ],
            [
                'title' => 'Documentation',
                'description' => 'Rubrique documentaire de l’ONFP.',
                'url' => route('documentation'),
                'keywords' => 'documentation publications textes rapports études guides',
            ], */
            [
                'title' => 'Certification et VAE',
                'description' => 'Certification et validation des acquis de l’expérience.',
                'url' => route('certification'),
                'keywords' => 'certification validation acquis expérience diplôme',
            ],
            [
                'title' => 'Entreprises et employeurs',
                'description' => 'Services et informations destinés aux entreprises.',
                'url' => route('entreprises'),
                'keywords' => 'entreprises employeurs salariés compétences',
            ],
            [
                'title' => 'Opérateurs de formation',
                'description' => 'Informations relatives aux opérateurs de formation.',
                'url' => route('operateurs'),
                'keywords' => 'opérateurs agrément formation',
            ],
            [
                'title' => 'Marchés publics',
                'description' => 'Informations sur les marchés publics de l’ONFP.',
                'url' => route('marches-publics'),
                'keywords' => 'appels offres marchés publics',
            ],
            [
                'title' => 'Contact',
                'description' => 'Coordonnées et moyens de contacter l’ONFP.',
                'url' => route('contact'),
                'keywords' => 'adresse téléphone email contact',
            ],
        ];

        $pagesTrouvees = collect();

        $articlesQuery = Article::query()
            ->published()
            ->where('visibility', 'public')
            ->whereNotNull("slug->{$locale}")
            ->where("slug->{$locale}", '<>', '');

        if ($q !== '') {
            $terme = '%' . mb_strtolower($q) . '%';
            $path = '$."' . $locale . '"';

            $articlesQuery->where(function ($query) use ($terme, $path) {
                foreach (['title', 'excerpt', 'body'] as $field) {
                    $query->orWhereRaw(
                        "LOWER(JSON_UNQUOTE(JSON_EXTRACT(`{$field}`, ?))) LIKE ?",
                        [$path, $terme]
                    );
                }
            });

            $articlesQuery->latest('published_at');

            $normaliser = fn ($value) => Str::ascii(
                mb_strtolower($value)
            );

            $pagesTrouvees = collect($pages)
                ->filter(function ($page) use ($q, $normaliser) {
                    $contenu = $page['title'] . ' '
                        . $page['description'] . ' '
                        . $page['keywords'];

                    return str_contains(
                        $normaliser($contenu),
                        $normaliser($q)
                    );
                })
                ->values();
        } else {
            $articlesQuery->whereRaw('1 = 0');
        }

        $articles = $articlesQuery
            ->with('domaine')
            ->paginate(10)
            ->withQueryString();

        $total = $articles->total() + $pagesTrouvees->count();

        return view('site.recherche', compact(
            'q',
            'articles',
            'pagesTrouvees',
            'total'
        ));
    }
}
