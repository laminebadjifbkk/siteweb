@extends('layout.admin')

@section('title', 'Administration - Messages reçus')
@section('heading', 'Messages reçus')
@section('subtitle')
    {{ $messages->total() }}
    {{ $messages->total() > 1 ? 'messages enregistrés' : 'message enregistré' }}
    · {{ $nouveaux }} non lu(s)
@endsection

@push('styles')
<style>
    .messages-table-wrap {overflow-x:auto}
    .messages-table {
        width:100%;
        min-width:760px;
        border-collapse:collapse
    }
    .messages-table th {
        padding:12px;
        text-align:left;
        font-size:12px;
        color:var(--muted);
        font-weight:600;
        white-space:nowrap;
        border-bottom:1px solid var(--line)
    }
    .messages-table td {
        padding:14px 12px;
        border-bottom:1px solid var(--line);
        vertical-align:middle;
        font-size:14px
    }
    .sender {display:flex;align-items:center;gap:11px}
    .sender-avatar {
        width:40px;height:40px;flex-shrink:0;
        display:flex;align-items:center;justify-content:center;
        border-radius:50%;
        background:var(--surface);
        border:1px solid var(--line);
        color:var(--muted);
        font-weight:700
    }
    .sender-name {font-weight:600}
    .muted {font-size:12px;color:var(--muted);margin-top:3px}
    .message-subject {font-weight:600}
    .message-date {white-space:nowrap;color:var(--muted);font-size:13px}
    .message-status {
        display:inline-flex;align-items:center;gap:6px;
        padding:5px 10px;border-radius:20px;
        font-size:12px;font-weight:600;white-space:nowrap
    }
    .message-status.new {background:var(--ok-bg);color:var(--ok)}
    .message-status.read {background:var(--surface);color:var(--muted)}
    .message-status i {
        width:6px;height:6px;border-radius:50%;
        background:currentColor
    }
    .message-actions {
        display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap
    }
    .message-actions form {margin:0}
    .message-btn {
        display:inline-flex;align-items:center;justify-content:center;
        min-height:32px;padding:5px 10px;
        border:1px solid var(--line);border-radius:6px;
        background:var(--surface);color:var(--ink);
        font:inherit;font-size:12px;text-decoration:none;
        cursor:pointer;white-space:nowrap
    }
    .message-btn:hover {border-color:var(--muted)}
    .message-btn.danger {color:var(--bad)}
    .message-row.unread {background:var(--surface)}
    .message-empty {
        text-align:center;padding:42px 20px;color:var(--muted)
    }
    .message-empty strong {
        display:block;color:var(--ink);font-size:16px;margin-bottom:7px
    }
    .messages-pagination {margin-top:18px}
    @media(max-width:700px) {
        .messages-table {min-width:760px}
    }
</style>
@endpush

@section('content')
<div class="card">

    @if(session('success'))
        <div class="flash success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flash error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="messages-table-wrap">
        <table class="messages-table">
            <thead>
                <tr>
                    <th>Expéditeur</th>
                    <th>Objet</th>
                    <th>Date de réception</th>
                    <th>Statut</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($messages as $message)
                    <tr class="{{ $message->read_at ? '' : 'unread' }}">
                        <td>
                            <div class="sender">
                                <div class="sender-avatar">
                                    {{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="sender-name">
                                        {{ $message->name }}
                                    </div>
                                    <div class="muted">
                                        {{ $message->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="message-subject">
                                {{ ucfirst($message->subject) }}
                            </div>
                            @if($message->phone)
                                <div class="muted">{{ $message->phone }}</div>
                            @endif
                        </td>

                        <td>
                            <div class="message-date">
                                {{ $message->created_at->format('d/m/Y') }}
                            </div>
                            <div class="muted">
                                {{ $message->created_at->format('H:i') }}
                            </div>
                        </td>

                        <td>
                            @if($message->read_at)
                                <span class="message-status read">
                                    <i></i> Lu
                                </span>
                            @else
                                <span class="message-status new">
                                    <i></i> Nouveau
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="message-actions">
                                <a class="message-btn"
                                   href="{{ route('admin.messages.show', $message) }}">
                                    Consulter
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.messages.destroy', $message) }}"
                                      onsubmit="return confirm('Supprimer définitivement ce message ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="message-btn danger" type="submit">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="message-empty">
                            <strong>Aucun message reçu</strong>
                            Les demandes envoyées depuis le formulaire de contact
                            apparaîtront ici.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($messages->hasPages())
        <div class="messages-pagination">
            {{ $messages->links() }}
        </div>
    @endif

</div>
@endsection
