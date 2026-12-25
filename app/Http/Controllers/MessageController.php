<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => [
                'required',
                'string',
                'in:formation,vae,entreprise,operateur,marches,forum,presse,autre',
            ],
            'message' => ['required', 'string', 'max:10000'],
            'consent' => ['accepted'],
        ], [
            'name.required' => 'Veuillez renseigner votre nom.',
            'email.required' => 'Veuillez renseigner votre adresse e-mail.',
            'email.email' => 'Veuillez renseigner une adresse e-mail valide.',
            'subject.required' => 'Veuillez choisir un objet.',
            'subject.in' => 'L’objet sélectionné est invalide.',
            'message.required' => 'Veuillez saisir votre message.',
            'consent.accepted' => 'Vous devez accepter l’utilisation de vos données pour envoyer votre demande.',
        ]);

        Message::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'consent' => true,
            'status' => 'nouveau',
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les meilleurs délais.');
    }
}
