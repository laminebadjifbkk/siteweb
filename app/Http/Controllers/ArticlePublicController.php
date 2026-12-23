<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\ArticleController;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticlePublicController extends Controller
{
    public function show(string $slug): View
    {
        $article = $this->trouver($slug)->load([
            'domaine', 'images', 'tags',
            'comments' => fn ($q) => $q->where('approved', true)->oldest(),
        ]);

        // Une seule vue par visiteur et par session, sans changer la date de modification
        $cle = 'vu_article_' . $article->id;
        if (! session()->has($cle)) {
            Article::withoutTimestamps(fn () => $article->increment('views'));
            session()->put($cle, true);
        }

        $lies = Article::published()->where('visibility', 'public')
            ->whereKeyNot($article->id)
            ->where('domaine_id', $article->domaine_id)
            ->latest('published_at')->take(3)->get();

        $body = ArticleController::nettoyer($article->body);
        $minutes = max(1, (int) round(count(preg_split('/\s+/u', trim(strip_tags($body)))) / 220));

        $relatedArticles = Article::published()
        ->where('visibility', 'public')
        ->where('id', '<>', $article->id)
        ->whereNotNull('featured_image')
        ->where('featured_image', '<>', '')
        ->latest('published_at')
        ->limit(5)
        ->get();

        return view('admin.articles.article', compact('article', 'body', 'lies', 'minutes', 'relatedArticles'));
    }

    public function commenter(Request $request, string $slug): RedirectResponse
    {
        $article = $this->trouver($slug);
        abort_unless($article->comments_enabled, 403);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:80'],
            'email'   => ['required', 'email', 'max:150'],
            'content' => ['required', 'string', 'min:3', 'max:2000'],
            'website' => ['prohibited'], // champ piège contre les robots
        ]);

        $article->comments()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'content' => $data['content'],
        ]);

        return redirect()->to(route('articles.show', $slug) . '#commentaires')
            ->with('commentaire', 'Merci ! Votre commentaire sera publié après validation.');
    }

    private function trouver(string $slug): Article
    {
        return Article::published()
            ->where('visibility', 'public')
            ->where('slug->' . app()->getLocale(), $slug)
            ->firstOrFail();
    }
}
