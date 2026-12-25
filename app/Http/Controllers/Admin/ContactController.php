<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'equipe');

        if (! in_array($type, ['equipe', 'contact'], true)) {
            $type = 'equipe';
        }

        $contacts = Contact::where('type', $type)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', compact('contacts', 'type'));
    }

    public function create(Request $request): View
    {
        $type = $request->query('type', 'equipe');

        if (! in_array($type, ['equipe', 'contact'], true)) {
            $type = 'equipe';
        }

        $contact = new Contact([
            'type' => $type,
            'is_active' => true,
        ]);

        return view('admin.contacts.form', compact('contact'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateContact($request);
        unset($data['remove_photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('contacts', 'public');
        }

        $contact = Contact::create($data);

        return redirect()
            ->route('admin.contacts.index', ['type' => $contact->type])
            ->with('success', 'La fiche a été créée avec succès.');
    }

    public function edit(Contact $contact): View
    {
        return view('admin.contacts.form', compact('contact'));
    }

    public function update(
        Request $request,
        Contact $contact
    ): RedirectResponse {
        $data = $this->validateContact($request);
        unset($data['remove_photo']);

        $anciennePhoto = $contact->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('contacts', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $data['photo'] = null;
        }

        $contact->update($data);

        if (
            $anciennePhoto
            && $anciennePhoto !== $contact->photo
            && str_starts_with($anciennePhoto, 'contacts/')
        ) {
            Storage::disk('public')->delete($anciennePhoto);
        }

        return redirect()
            ->route('admin.contacts.index', ['type' => $contact->type])
            ->with('success', 'La fiche a été modifiée avec succès.');
    }

    public function show(Contact $contact): View
    {
        return view('admin.contacts.show', compact('contact'));
    }

    public function toggle(Contact $contact): RedirectResponse
    {
        $contact->update([
            'is_active' => ! $contact->is_active,
        ]);

        $message = $contact->is_active
            ? 'La fiche a été activée.'
            : 'La fiche a été désactivée.';

        return redirect()
            ->route('admin.contacts.index', ['type' => $contact->type])
            ->with('success', $message);
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $type = $contact->type;
        $photo = $contact->photo;

        $contact->delete();

        if ($photo && str_starts_with($photo, 'contacts/')) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.contacts.index', ['type' => $type])
            ->with('success', 'La fiche a été supprimée.');
    }

    private function validateContact(Request $request): array
    {
        $request->merge([
            'is_active' => $request->boolean('is_active'),
        ]);

        return $request->validate([
            'type' => [
                'required',
                Rule::in(['equipe', 'contact']),
            ],

            'name' => ['required', 'string', 'max:150'],
            'position' => ['nullable', 'string', 'max:150'],
            'service' => ['nullable', 'string', 'max:150'],

            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'description' => ['nullable', 'string', 'max:5000'],

            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],

            'remove_photo' => ['nullable', 'boolean'],
        ]);
    }
}
