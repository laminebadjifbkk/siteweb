<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\MessageReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message as MailMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MessageReplyController extends Controller
{
    public function store(Request $request, Message $message): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:30000'],
        ], [
            'subject.required' => 'L’objet de la réponse est obligatoire.',
            'body.required' => 'Le contenu de la réponse est obligatoire.',
            'body.max' => 'La réponse ne doit pas dépasser 30 000 caractères.',
        ]);

        $reply = $message->replies()->create([
            'user_id' => $request->user()->id,
            'recipient_email' => $message->email,
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'status' => 'en_attente',
        ]);

        return $this->sendReply($reply);
    }

    public function retry(Message $message, MessageReply $reply): RedirectResponse
    {
        abort_unless($reply->message_id === $message->id, 404);

        if (!in_array($reply->status, ['echec', 'en_attente'], true)) {
            return back()->with(
                'error',
                'Cette réponse ne peut pas être renvoyée.'
            );
        }

        return $this->sendReply($reply);
    }

    private function sendReply(MessageReply $reply): RedirectResponse
    {
        try {
            Mail::raw($reply->body, function (MailMessage $mail) use ($reply) {
                $mail->to($reply->recipient_email)
                    ->subject($reply->subject);
            });

            $reply->update([
                'status' => 'envoye',
                'sent_at' => now(),
                'error' => null,
            ]);

            $reply->message->update([
                'status' => 'repondu',
                'read_at' => $reply->message->read_at ?? now(),
                'read_by' => $reply->message->read_by ?? auth()->id(),
            ]);

            return redirect()
                ->route('admin.messages.show', $reply->message_id)
                ->with('success', 'Réponse envoyée et enregistrée avec succès.');

        } catch (Throwable $exception) {
            $reply->update([
                'status' => 'echec',
                'error' => mb_substr($exception->getMessage(), 0, 5000),
            ]);

            Log::error('Échec de l’envoi d’une réponse à un message ONFP.', [
                'message_id' => $reply->message_id,
                'reply_id' => $reply->id,
                'recipient' => $reply->recipient_email,
                'exception' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('admin.messages.show', $reply->message_id)
                ->with(
                    'error',
                    'L’envoi de la réponse a échoué. Son contenu est conservé dans l’historique. Vous pourrez réessayer.'
                );
        }
    }
}
