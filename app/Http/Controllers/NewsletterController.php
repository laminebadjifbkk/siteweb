<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterConfirmationMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class NewsletterController extends Controller
{
    /**
     * Enregistrer une demande d'inscription.
     */
    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'consent' => ['required', 'accepted'],
        ], [
            'email.required' => 'Veuillez renseigner votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'consent.accepted' => 'Votre consentement est nécessaire pour vous inscrire.',
        ]);

        $email = Str::lower(trim($validated['email']));

        $subscriber = NewsletterSubscriber::where('email', $email)->first();

        if ($subscriber && $subscriber->isConfirmed()) {
            return back()->with(
                'newsletter_status',
                'Si votre adresse nécessite une confirmation, vous recevrez un e-mail de notre part.'
            );
        }

        $token = Str::random(64);

        if (! $subscriber) {
            $subscriber = new NewsletterSubscriber();
            $subscriber->email = $email;
        }

        $subscriber->status = 'pending';
        $subscriber->consent_at = now();
        $subscriber->confirmed_at = null;
        $subscriber->unsubscribed_at = null;
        $subscriber->confirmation_token_hash = hash('sha256', $token);
        $subscriber->source = 'site_web';

        $subscriber->save();

        try {
            $confirmationUrl = URL::temporarySignedRoute(
                'newsletter.confirm',
                now()->addHours(24),
                ['token' => $token]
            );

            Mail::to($subscriber->email)->send(
                new NewsletterConfirmationMail($confirmationUrl)
            );
        } catch (Throwable $exception) {
            Log::error('Échec de l’envoi de confirmation newsletter.', [
                'subscriber_id' => $subscriber->id,
                'exception' => $exception->getMessage(),
            ]);

            return back()->with(
                'newsletter_error',
                'Nous ne pouvons pas envoyer le message de confirmation pour le moment. Veuillez réessayer ultérieurement.'
            );
        }

        return back()->with(
            'newsletter_status',
            'Votre demande a été enregistrée. Consultez votre messagerie pour confirmer votre inscription.'
        );
    }

    /**
     * Afficher la page de confirmation.
     *
     * Cette méthode GET ne modifie jamais l'inscription.
     */
    public function confirm(Request $request, string $token): View
    {
        $subscriber = NewsletterSubscriber::where(
            'confirmation_token_hash',
            hash('sha256', $token)
        )->first();

        if (! $subscriber || $subscriber->status !== 'pending') {
            return view('newsletter.confirm-result', [
                'success' => false,
                'message' => 'Ce lien est invalide, expiré ou a déjà été utilisé.',
                'confirmationRequired' => false,
                'token' => null,
            ]);
        }

        return view('newsletter.confirm-result', [
            'success' => false,
            'message' => 'Votre adresse e-mail est en attente de confirmation. Cliquez sur le bouton ci-dessous pour finaliser votre inscription.',
            'confirmationRequired' => true,
            'token' => $token,
        ]);
    }

    /**
     * Confirmer effectivement l'inscription après action volontaire.
     */
    public function confirmStore(Request $request, string $token): View
    {
        $subscriber = DB::transaction(function () use ($token) {
            $lockedSubscriber = NewsletterSubscriber::query()
                ->where(
                    'confirmation_token_hash',
                    hash('sha256', $token)
                )
                ->lockForUpdate()
                ->first();

            if (! $lockedSubscriber || $lockedSubscriber->status !== 'pending') {
                return null;
            }

            $lockedSubscriber->status = 'confirmed';
            $lockedSubscriber->confirmed_at = now();
            $lockedSubscriber->unsubscribed_at = null;
            $lockedSubscriber->confirmation_token_hash = null;

            // Jeton stable utilisé dans les liens de désinscription.
            $unsubscribeToken = $lockedSubscriber->unsubscribeToken();

            $lockedSubscriber->unsubscribe_token_hash = hash(
                'sha256',
                $unsubscribeToken
            );

            $lockedSubscriber->save();

            return $lockedSubscriber;
        });

        if (! $subscriber) {
            return view('newsletter.confirm-result', [
                'success' => false,
                'message' => 'Ce lien est invalide, expiré ou a déjà été utilisé.',
                'confirmationRequired' => false,
                'token' => null,
            ]);
        }

        return view('newsletter.confirm-result', [
            'success' => true,
            'message' => 'Votre adresse e-mail est maintenant confirmée. Vous recevrez les actualités et informations de l’ONFP.',
            'confirmationRequired' => false,
            'token' => null,
        ]);
    }

    /**
     * Afficher la page de confirmation de désinscription.
     * Un GET ne désabonne jamais directement l'utilisateur.
     */
    public function unsubscribeForm(string $token): View
    {
        $subscriber = NewsletterSubscriber::where(
            'unsubscribe_token_hash',
            hash('sha256', $token)
        )->first();

        if (! $subscriber) {
            throw new NotFoundHttpException();
        }

        return view('newsletter.unsubscribe', [
            'token' => $token,
            'alreadyUnsubscribed' => $subscriber->status === 'unsubscribed',
        ]);
    }

    /**
     * Exécuter la désinscription après confirmation explicite.
     */
    public function unsubscribe(Request $request, string $token): View
    {
        $subscriber = DB::transaction(function () use ($token) {
            $lockedSubscriber = NewsletterSubscriber::query()
                ->where(
                    'unsubscribe_token_hash',
                    hash('sha256', $token)
                )
                ->lockForUpdate()
                ->first();

            if (! $lockedSubscriber) {
                return null;
            }

            if ($lockedSubscriber->status !== 'unsubscribed') {
                $lockedSubscriber->status = 'unsubscribed';
                $lockedSubscriber->unsubscribed_at = now();
                $lockedSubscriber->confirmation_token_hash = null;
                $lockedSubscriber->save();
            }

            return $lockedSubscriber;
        });

        if (! $subscriber) {
            throw new NotFoundHttpException();
        }

        return view('newsletter.unsubscribe-result');
    }
}
