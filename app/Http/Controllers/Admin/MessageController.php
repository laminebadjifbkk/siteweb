<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $messages = Message::with(['reader'])
            ->latest()
            ->paginate(15);

        $nouveaux = Message::where('status', 'nouveau')->count();

        return view('admin.messages.index', compact('messages', 'nouveaux'));
    }

    public function show(Message $message): View
    {
        if (!$message->read_at) {
            $message->update([
                'read_at' => now(),
                'read_by' => auth()->id(),
                'status' => 'lu',
            ]);
        }

        $message->load([
            'reader',
            'replies.user',
        ]);

        return view('admin.messages.show', compact('message'));
    }

    public function toggle(Message $message): RedirectResponse
    {
        if ($message->read_at) {
            $message->update([
                'read_at' => null,
                'read_by' => null,
                'status' => 'nouveau',
            ]);
        } else {
            $message->update([
                'read_at' => now(),
                'read_by' => auth()->id(),
                'status' => 'lu',
            ]);
        }

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Statut du message mis à jour.');
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message supprimé.');
    }
}
