<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Support\HtmlContentSanitizer;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Page::with('user')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title->fr', 'like', "%{$search}%")
                    ->orWhere('title->en', 'like', "%{$search}%")
                    ->orWhere('slug->fr', 'like', "%{$search}%")
                    ->orWhere('slug->en', 'like', "%{$search}%");
            });
        }

        if (in_array($request->status, ['draft', 'published'], true)) {
            $query->where('status', $request->status);
        }

        $pages = $query->paginate(15)->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        $page = new Page();

        return view('admin.pages.form', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePage($request);

        $this->ensureUniqueSlugs($data);

        $status = $data['status'];

        Page::create([
            'user_id' => Auth::id(),
            'title' => [
                'fr' => $data['title_fr'],
                'en' => $data['title_en'] ?: $data['title_fr'],
            ],
            'slug' => [
                'fr' => $data['slug_fr'],
                'en' => $data['slug_en'],
            ],
            'excerpt' => [
                'fr' => $data['excerpt_fr'] ?? '',
                'en' => $data['excerpt_en'] ?? '',
            ],
            'content' => [
                'fr' => $data['content_fr'],
                'en' => $data['content_en'] ?? '',
            ],
            'meta_title' => [
                'fr' => $data['meta_title_fr'] ?? '',
                'en' => $data['meta_title_en'] ?? '',
            ],
            'meta_description' => [
                'fr' => $data['meta_description_fr'] ?? '',
                'en' => $data['meta_description_en'] ?? '',
            ],
            'status' => $status,
            'published_at' => $status === 'published'
                ? now()
                : null,
        ]);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'La page institutionnelle a été créée avec succès.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validatePage($request);

        $this->ensureUniqueSlugs($data, $page);

        $wasPublished = $page->status === 'published';
        $status = $data['status'];

        $page->setTranslations('title', [
            'fr' => $data['title_fr'],
            'en' => $data['title_en'] ?: $data['title_fr'],
        ]);

        $page->setTranslations('slug', [
            'fr' => $data['slug_fr'],
            'en' => $data['slug_en'],
        ]);

        foreach ([
            'excerpt' => ['excerpt_fr', 'excerpt_en'],
            'content' => ['content_fr', 'content_en'],
            'meta_title' => ['meta_title_fr', 'meta_title_en'],
            'meta_description' => ['meta_description_fr', 'meta_description_en'],
        ] as $field => [$fr, $en]) {
            $page->setTranslations($field, [
                'fr' => $data[$fr] ?? '',
                'en' => $data[$en] ?? '',
            ]);
        }

        $page->status = $status;

        if ($status === 'draft') {
            $page->published_at = null;
        } elseif (! $wasPublished || ! $page->published_at) {
            $page->published_at = now();
        }

        $page->save();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'La page institutionnelle a été modifiée avec succès.');
    }

    public function toggle(Page $page): RedirectResponse
    {
        if ($page->status === 'published') {
            $page->status = 'draft';
            $page->published_at = null;
            $message = 'La page a été dépubliée.';
        } else {
            $page->status = 'published';
            $page->published_at = now();
            $message = 'La page a été publiée.';
        }

        $page->save();

        return back()->with('success', $message);
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'La page institutionnelle a été supprimée.');
    }

    private function validatePage(Request $request): array
    {
        $data = $request->validate([
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],

            'slug_fr' => ['nullable', 'string', 'max:255'],
            'slug_en' => ['nullable', 'string', 'max:255'],

            'excerpt_fr' => ['nullable', 'string'],
            'excerpt_en' => ['nullable', 'string'],

            'content_fr' => ['required', 'string'],
            'content_en' => ['nullable', 'string'],

            'meta_title_fr' => ['nullable', 'string', 'max:255'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],

            'meta_description_fr' => ['nullable', 'string', 'max:500'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],

            'status' => ['required', 'in:draft,published'],
        ]);

        // Nettoyage sécurisé des contenus HTML français et anglais.
        $data['content_fr'] = HtmlContentSanitizer::clean(
            $data['content_fr']
        );

        $data['content_en'] = HtmlContentSanitizer::clean(
            $data['content_en'] ?? ''
        );

        $data['slug_fr'] = Str::slug(
            $data['slug_fr'] ?: $data['title_fr']
        );

        $data['slug_en'] = Str::slug(
            $data['slug_en'] ?: ($data['title_en'] ?: $data['title_fr'])
        );

        return $data;
    }

    private function ensureUniqueSlugs(
        array $data,
        ?Page $page = null
    ): void {
        foreach (['fr', 'en'] as $locale) {
            $slug = $data["slug_{$locale}"];

            $query = Page::query()
                ->where("slug->{$locale}", $slug);

            if ($page) {
                $query->where('id', '!=', $page->id);
            }

            if ($query->exists()) {
                throw ValidationException::withMessages([
                    "slug_{$locale}" => "Ce slug existe déjà pour la langue {$locale}.",
                ]);
            }
        }
    }
}
