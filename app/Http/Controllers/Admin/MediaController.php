<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleAttachment;
use App\Models\ArticleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'type' => ['nullable', 'in:all,featured,gallery,document,unattached'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $disk = Storage::disk('public');

        $type = $request->input('type', 'all');
        $search = trim($request->input('search', ''));

        $medias = collect();

        /*
         * Images principales des articles
         */
        if (in_array($type, ['all', 'featured'])) {
            $articles = Article::withTrashed()
                ->whereNotNull('featured_image')
                ->with('domaine')
                ->get();

            foreach ($articles as $article) {
                $path = $article->featured_image;

                if (! $disk->exists($path)) {
                    continue;
                }

                $medias->push([
                    'path' => $path,
                    'name' => $article->featured_image_original_name ?: 'Image sans nom original',
                    'category' => 'featured',
                    'category_label' => 'Image principale',
                    'article' => $article,
                    'article_title' => $article->getTranslation(
                        'title',
                        app()->getLocale()
                    ),
                    'size' => $disk->size($path),
                    'mime_type' => $disk->mimeType($path),
                    'url' => $disk->url($path),
                    'created_at' => $article->updated_at,
                    'associated' => true,
                ]);
            }
        }

        /*
         * Photos des galeries
         */
        if (in_array($type, ['all', 'gallery'])) {
            $images = ArticleImage::with('article.domaine')->get();

            foreach ($images as $image) {
                $path = $image->path;

                if (! $disk->exists($path)) {
                    continue;
                }

                $article = $image->article;

                $medias->push([
                    'path' => $path,
                    'name' => $image->original_name ?: 'Photo sans nom original',
                    'category' => 'gallery',
                    'category_label' => 'Photo de galerie',
                    'article' => $article,
                    'article_title' => $article
                        ? $article->getTranslation(
                            'title',
                            app()->getLocale()
                        )
                        : null,
                    'size' => $disk->size($path),
                    'mime_type' => $disk->mimeType($path),
                    'url' => $disk->url($path),
                    'created_at' => $image->created_at,
                    'associated' => $article !== null,
                ]);
            }
        }

        /*
         * Documents joints
         */
        if (in_array($type, ['all', 'document'])) {
            $attachments = ArticleAttachment::with('article')->get();

            foreach ($attachments as $attachment) {
                $path = $attachment->path;

                if (! $disk->exists($path)) {
                    continue;
                }

                $article = $attachment->article;

                $medias->push([
                    'path' => $path,
                    'name' => $attachment->original_name ?: 'Document sans nom original',
                    'category' => 'document',
                    'category_label' => 'Document',
                    'article' => $article,
                    'article_title' => $article
                        ? $article->getTranslation(
                            'title',
                            app()->getLocale()
                        )
                        : null,
                    'size' => $disk->size($path),
                    'mime_type' => $attachment->mime_type
                        ?: $disk->mimeType($path),
                    'url' => $disk->url($path),
                    'created_at' => $attachment->created_at,
                    'associated' => $article !== null,
                ]);
            }
        }

        /*
         * Recherche des fichiers physiques non associés
         */
        if (in_array($type, ['all', 'unattached'])) {
            $references = collect();

            Article::withTrashed()
                ->whereNotNull('featured_image')
                ->pluck('featured_image')
                ->each(fn ($path) => $references->push($path));

            ArticleImage::pluck('path')
                ->each(fn ($path) => $references->push($path));

            ArticleAttachment::pluck('path')
                ->each(fn ($path) => $references->push($path));

            $references = $references->unique();

            foreach ($disk->allFiles('articles') as $path) {
                if ($references->contains($path)) {
                    continue;
                }

                if (! $disk->exists($path)) {
                    continue;
                }

                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                $medias->push([
                    'path' => $path,
                    'name' => 'Fichier non associé',
                    'category' => in_array($extension, ['pdf', 'doc', 'docx', 'xls', 'xlsx'])
                        ? 'document'
                        : 'unattached',
                    'category_label' => 'Non associé',
                    'article' => null,
                    'article_title' => null,
                    'size' => $disk->size($path),
                    'mime_type' => $disk->mimeType($path),
                    'url' => $disk->url($path),
                    'created_at' => null,
                    'associated' => false,
                ]);
            }
        }

        /*
         * Recherche textuelle
         */
        if ($search !== '') {
            $medias = $medias->filter(function ($media) use ($search) {
                return str_contains(
                    mb_strtolower($media['name']),
                    mb_strtolower($search)
                ) || str_contains(
                    mb_strtolower($media['article_title'] ?? ''),
                    mb_strtolower($search)
                );
            });
        }

        $medias = $medias
            ->sortByDesc('created_at')
            ->values();

        $total = $medias->count();

        $page = max(1, $request->integer('page', 1));

        $perPage = 20;

        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $medias->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $statistics = [
            'featured' => Article::withTrashed()
                ->whereNotNull('featured_image')
                ->count(),

            'gallery' => ArticleImage::count(),

            'documents' => ArticleAttachment::count(),

            'unattached' => $this->countUnattachedFiles($disk),
        ];

        return view('admin.medias.index', [
            'medias' => $paginated,
            'statistics' => $statistics,
            'type' => $type,
            'search' => $search,
        ]);
    }

    private function countUnattachedFiles($disk): int
    {
        $references = collect();

        Article::withTrashed()
            ->whereNotNull('featured_image')
            ->pluck('featured_image')
            ->each(fn ($path) => $references->push($path));

        ArticleImage::pluck('path')
            ->each(fn ($path) => $references->push($path));

        ArticleAttachment::pluck('path')
            ->each(fn ($path) => $references->push($path));

        return collect($disk->allFiles('articles'))
            ->diff($references->unique())
            ->count();
    }
}
