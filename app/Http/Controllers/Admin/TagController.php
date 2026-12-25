<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::withCount('articles')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.tags.index', compact('tags'));
    }

    public function create(): View
    {
        $tag = new Tag();

        return view('admin.tags.form', compact('tag'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTag($request);

        Tag::create([
            'name' => [
                'fr' => $data['name_fr'],
                'en' => $data['name_en'] ?? $data['name_fr'],
            ],
            'slug' => $data['slug'],
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Le mot-clé a été créé avec succès.');
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.form', compact('tag'));
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $data = $this->validateTag($request, $tag);

        $translations = $tag->getTranslations('name');

        $translations['fr'] = $data['name_fr'];
        $translations['en'] = $data['name_en'] ?? $data['name_fr'];

        $tag->setTranslations('name', $translations);
        $tag->slug = $data['slug'];
        $tag->save();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Le mot-clé a été modifié avec succès.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        if ($tag->articles()->exists()) {
            return back()->with(
                'error',
                'Ce mot-clé ne peut pas être supprimé car il est associé à des articles.'
            );
        }

        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Le mot-clé a été supprimé.');
    }

    private function validateTag(
        Request $request,
        ?Tag $tag = null
    ): array {
        $slug = trim((string) $request->input('slug', ''));

        if ($slug === '') {
            $slug = Str::slug((string) $request->input('name_fr', ''));
        }

        $request->merge(['slug' => $slug]);

        return $request->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'alpha_dash',
                'max:255',
                Rule::unique('tags', 'slug')->ignore($tag?->id),
            ],
        ]);
    }
}
