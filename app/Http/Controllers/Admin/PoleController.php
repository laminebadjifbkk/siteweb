<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PoleController extends Controller
{
    public function index(): View
    {
        $poles = Pole::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.poles.index', compact('poles'));
    }

    public function create(): View
    {
        $pole = new Pole([
            'color' => '#00853F',
            'is_active' => true,
        ]);

        return view('admin.poles.form', compact('pole'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePole($request);

        Pole::create($data);

        return redirect()
            ->route('admin.poles.index')
            ->with('success', 'Le pôle régional a été créé avec succès.');
    }

    public function edit(Pole $pole): View
    {
        return view('admin.poles.form', compact('pole'));
    }

    public function update(Request $request, Pole $pole): RedirectResponse
    {
        $data = $this->validatePole($request, $pole);

        $pole->update($data);

        return redirect()
            ->route('admin.poles.index')
            ->with('success', 'Le pôle régional a été modifié avec succès.');
    }

    public function toggle(Pole $pole): RedirectResponse
    {
        $pole->update([
            'is_active' => ! $pole->is_active,
        ]);

        $message = $pole->is_active
            ? 'Le pôle régional a été activé.'
            : 'Le pôle régional a été désactivé.';

        return redirect()
            ->route('admin.poles.index')
            ->with('success', $message);
    }

    private function validatePole(
        Request $request,
        ?Pole $pole = null
    ): array {
        $regions = collect(
            preg_split('/\R/u', (string) $request->input('regions_text', ''))
        )
            ->map(fn ($region) => trim($region))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $request->merge([
            'regions' => $regions,
            'is_active' => $request->boolean('is_active'),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],

            'slug' => [
                'required',
                'string',
                'alpha_dash',
                'max:120',
                Rule::unique('poles', 'slug')->ignore($pole?->id),
            ],

            'city' => ['required', 'string', 'max:100'],

            'regions' => ['required', 'array', 'min:1'],
            'regions.*' => ['required', 'string', 'max:100'],

            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'manager' => ['nullable', 'string', 'max:120'],

            'color' => [
                'required',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'map_x' => ['nullable', 'numeric', 'min:0', 'max:720'],
            'map_y' => ['nullable', 'numeric', 'min:0', 'max:564'],

            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
    }
}
