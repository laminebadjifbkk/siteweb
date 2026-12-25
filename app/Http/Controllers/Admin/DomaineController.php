<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Domaine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Str;

class DomaineController extends Controller
{
    public function index(): View
    {
        $domaines = Domaine::withCount('articles')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.domaines.index', compact('domaines'));
    }

    public function create(): View
    {
        $domaine = new Domaine();

        return view('admin.domaines.form', compact('domaine'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDomaine($request);

        Domaine::create([
            'name' => [
                'fr' => $data['name_fr'],
                'en' => $data['name_en'] ?? $data['name_fr'],
            ],
            'slug' => $data['slug'],
        ]);

        return redirect()
            ->route('admin.domaines.index')
            ->with('success', 'La rubrique a été créée avec succès.');
    }

    public function edit(Domaine $domaine): View
    {
        return view('admin.domaines.form', compact('domaine'));
    }

    public function update(Request $request, Domaine $domaine): RedirectResponse
    {
        $data = $this->validateDomaine($request, $domaine);

        $translations = $domaine->getTranslations('name');

        $translations['fr'] = $data['name_fr'];
        $translations['en'] = $data['name_en'] ?? $data['name_fr'];

        $domaine->setTranslations('name', $translations);
        $domaine->slug = $data['slug'];
        $domaine->save();

        return redirect()
            ->route('admin.domaines.index')
            ->with('success', 'La rubrique a été modifiée avec succès.');
    }

    public function destroy(Domaine $domaine): RedirectResponse
    {
        if ($domaine->articles()->exists()) {
            return back()->with(
                'error',
                'Cette rubrique ne peut pas être supprimée car elle est associée à des articles.'
            );
        }

        $domaine->delete();

        return redirect()
            ->route('admin.domaines.index')
            ->with('success', 'La rubrique a été supprimée.');
    }

    private function validateDomaine(
        Request $request,
        ?Domaine $domaine = null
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
                Rule::unique('domaines', 'slug')->ignore($domaine?->id),
            ],
        ]);
    }
}
