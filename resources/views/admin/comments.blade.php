@extends('layout.admin')

@section('title', 'Administration-Commentaires')
@section('heading', 'Commentaires')

@section('content')
    <div class="card">
        @forelse ($comments as $comment)
            <div style="border-bottom:1px solid var(--line);padding:12px 0;overflow-wrap:anywhere">
                <b>{{ $comment->name }}</b> · {{ $comment->email }} ·
                {{ $comment->created_at->format('d/m/Y H:i') }}
                <div>Article : {{ $comment->article->title ?? 'supprimé' }}</div>
                <p style="white-space:pre-line">{{ $comment->content }}</p>
                <div style="display:flex;gap:8px">
                    @if (! $comment->approved)
                        <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn">Approuver</button>
                        </form>
                    @else
                        <span class="tag s-pub">Publié</span>
                    @endif
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}"
                        onsubmit="return confirm('Supprimer ce commentaire ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Aucun commentaire.</p>
        @endforelse

        {{ $comments->links('pagination::simple-default') }}
    </div>
@endsection
