<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Domaine;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /** Balises autorisées dans le contenu de l'éditeur (le reste est retiré). */
    private const ALLOWED_TAGS = '<p><div><br><h2><h3><ul><ol><li><blockquote><a><b><strong><i><em><u>';

    public function index(): View
    {
        // Statut en base -> code court utilisé par la vue (onglets, pastilles)
        $statuses = [
            'published' => 'pub',
            'review'    => 'rev',
            'scheduled' => 'sch',
            'draft'     => 'dra',
            'archived'  => 'arc',
        ];

        // Si tes colonnes ou relations portent d'autres noms, tout se règle ici.
        $articles = Article::with(['domaine', 'user'])
            ->latest()
            ->get()
            ->map(fn (Article $a) => [
                'id' => $a->id,
                't'  => $a->title,
                'r'  => $a->domaine->name ?? 'Sans rubrique',
                'a'  => $a->user->name ?? '—',
                's'  => $statuses[$a->status] ?? 'dra',
                'd'  => Carbon::parse($a->published_at ?? $a->created_at)->format('Y-m-d'),
                'v'  => (int) ($a->views ?? 0),
                'u'  => route('admin.articles.edit', $a),
            ]);

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return $this->formulaire(new Article());
    }

    public function edit(Article $article): View
    {
        return $this->formulaire($article);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->enregistrer($request, new Article());
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        return $this->enregistrer($request, $article);
    }

    private function formulaire(Article $article): View
    {
        return view('admin.articles.create', [
            'article'  => $article,
            'domaines' => Domaine::all(),
            'tags'     => old('tags', $article->tags->pluck('name')->all()),
            'body'     => $this->nettoyer(old('body', $article->body)),
        ]);
    }

    private function enregistrer(Request $request, Article $article): RedirectResponse
    {
        $dejaProtege = $article->visibility === 'password' && filled($article->password);

        $data = $request->validate([
            'title'            => ['required', 'string', 'max:120'],
            'slug'             => ['nullable', 'string', 'max:140'],
            'body'             => ['required_unless:status,draft', 'nullable', 'string'],
            'excerpt'          => ['nullable', 'string', 'max:200'],
            'status'           => ['required', 'in:draft,review,published,scheduled,archived'],
            'date'             => ['required_if:status,scheduled', 'nullable', 'date', 'after_or_equal:today'],
            'time'             => ['nullable', 'date_format:H:i'],
            'visibility'       => ['required', 'in:public,private,password'],
            'password'         => [Rule::requiredIf($request->input('visibility') === 'password' && ! $dejaProtege), 'nullable', 'string', 'max:100'],
            'domaine_id'       => ['nullable', Rule::exists(Domaine::class, 'id')],
            'image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt'        => ['nullable', 'string', 'max:255'],
            'tags'             => ['nullable', 'array', 'max:10'],
            'tags.*'           => ['string', 'max:40'],
            'photos'           => ['nullable', 'array', 'max:10'],
            'photos.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'supprimer'        => ['nullable', 'array'],
            'supprimer.*'      => ['integer'],
            'meta_title'       => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'video_url' => ['nullable', 'url', 'max:255', 'regex:~^https://(www\.|m\.)?(youtube\.com|youtu\.be)/~'],
        ]);

        // Un article déjà publié garde sa date d'origine.
        $publishedAt = $article->published_at;
        if ($data['status'] === 'scheduled') {
            $publishedAt = Carbon::parse($data['date'] . ' ' . ($data['time'] ?? '09:00'));
            if ($publishedAt->isPast()) {
                return back()->withInput()->withErrors(['date' => 'Choisissez une date future.']);
            }
        } elseif ($data['status'] === 'published') {
            if (! $publishedAt || $publishedAt->isFuture()) {
                $publishedAt = now();
            }
        } elseif ($data['status'] !== 'archived') {
            $publishedAt = null;
        }

        $password = null;
        if ($data['visibility'] === 'password') {
            $password = filled($data['password'] ?? null) ? bcrypt($data['password']) : $article->password;
        }

        $ancienneImage = $article->featured_image;
        $image = $ancienneImage;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('articles/images', 'public');
        } elseif ($request->boolean('remove_image')) {
            $image = null;
        }

        $article->fill([
            'user_id'          => $article->user_id ?? $request->user()->id,
            'domaine_id'       => $data['domaine_id'] ?? null,
            'title'            => $data['title'],
            'slug'             => $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $article->id),
            'body'             => $this->nettoyer($data['body'] ?? ''),
            'excerpt'          => $data['excerpt'] ?? null,
            'status'           => $data['status'],
            'published_at'     => $publishedAt,
            'visibility'       => $data['visibility'],
            'password'         => $password,
            'featured'         => $request->boolean('featured'),
            'comments_enabled' => $request->boolean('comments'),
            'seo_index'        => $request->boolean('index'),
            'featured_image'   => $image,
            'image_alt'        => $data['image_alt'] ?? null,
            'meta_title'       => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'video_url'        => $data['video_url'] ?? null,
        ])->save();

        if ($ancienneImage && $ancienneImage !== $image) {
            Storage::disk('public')->delete($ancienneImage);
        }

        // Galerie : retrait des photos cochées (de cet article uniquement), puis ajout
        foreach ($article->images()->whereIn('id', $data['supprimer'] ?? [])->get() as $photo) {
            Storage::disk('public')->delete($photo->path);
            $photo->delete();
        }

        foreach ($request->file('photos', []) as $fichier) {
            $article->images()->create(['path' => $fichier->store('articles/galerie', 'public')]);
        }

        $article->tags()->sync($this->idsDesTags($data['tags'] ?? []));

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Article « ' . $article->title . ' » enregistré.');
    }

    /** Retrouve ou crée les mots-clés, et renvoie leurs identifiants. */
    private function idsDesTags(array $noms): array
    {
        $locale = app()->getLocale();

        return collect($noms)->map(fn ($n) => trim($n))->filter()->unique()->map(function ($nom) use ($locale) {
            $tag = Tag::where("name->{$locale}", $nom)->first();

            if (! $tag) {
                $tag = new Tag();
                $tag->name = $nom;
                $tag->slug = Str::slug($nom);
                $tag->save();
            }

            return $tag->id;
        })->all();
    }

    /** Ne garde que les balises autorisées, sans attributs (sauf les liens sûrs). */
    public static function nettoyer(?string $html): string
    {
        $html = strip_tags($html ?? '', self::ALLOWED_TAGS);
        if (trim($html) === '') {
            return '';
        }

        $doc = new \DOMDocument();
        $avant = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>');
        libxml_clear_errors();
        libxml_use_internal_errors($avant);

        $body = $doc->getElementsByTagName('body')->item(0);

        foreach ($body->getElementsByTagName('*') as $element) {
            foreach (iterator_to_array($element->attributes) as $attribut) {
                $lienSur = $element->nodeName === 'a'
                    && $attribut->nodeName === 'href'
                    && preg_match('#^(https?://|mailto:)#i', $attribut->nodeValue);

                if (! $lienSur) {
                    $element->removeAttribute($attribut->nodeName);
                }
            }
        }

        $propre = '';
        foreach ($body->childNodes as $noeud) {
            $propre .= $doc->saveHTML($noeud);
        }

        return $propre;
    }

    /** Slug unique : mon-titre, mon-titre-2, mon-titre-3… */
    private function uniqueSlug(string $source, ?int $ignorer = null): string
    {
        $base = Str::slug($source) ?: 'article';
        $slug = $base;
        $i = 2;

        $locale = app()->getLocale();

        while (Article::withTrashed()->where("slug->{$locale}", $slug)
            ->when($ignorer, fn ($q) => $q->where('id', '!=', $ignorer))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function destroy(Article $article): RedirectResponse
{
    $titre = $article->title;
    $article->delete();

    return redirect()
        ->route('admin.articles.index')
        ->with('success', 'Article « ' . $titre . ' » supprimé.');
}

public function destroyMany(Request $request): RedirectResponse
{
    $data = $request->validate([
        'ids'   => ['required', 'array'],
        'ids.*' => ['integer'],
    ]);

    $articles = Article::whereIn('id', $data['ids'])->get();
    $articles->each->delete();

    return redirect()
        ->route('admin.articles.index')
        ->with('success', $articles->count() . ' article(s) supprimé(s).');
}
}
