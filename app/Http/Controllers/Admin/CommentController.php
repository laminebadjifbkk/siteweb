<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleComment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $statut = $request->query('statut', 'all');
        $recherche = trim((string) $request->query('q', ''));

        if (! in_array($statut, ['all', 'pending', 'approved'], true)) {
            $statut = 'all';
        }

        $query = ArticleComment::with('article')
            ->latest();

        if ($statut === 'pending') {
            $query->where('approved', false);
        } elseif ($statut === 'approved') {
            $query->where('approved', true);
        }

        if ($recherche !== '') {
            $query->where(function ($q) use ($recherche) {
                $q->where('name', 'like', "%{$recherche}%")
                    ->orWhere('email', 'like', "%{$recherche}%")
                    ->orWhere('content', 'like', "%{$recherche}%");
            });
        }

        $comments = $query->paginate(15)->withQueryString();

        $statistiques = [
            'total' => ArticleComment::count(),
            'attente' => ArticleComment::where('approved', false)->count(),
            'publies' => ArticleComment::where('approved', true)->count(),
        ];

        return view('admin.comments', compact(
            'comments',
            'statistiques',
            'statut',
            'recherche'
        ));
    }

    public function approve(ArticleComment $comment): RedirectResponse
    {
        $comment->forceFill(['approved' => true])->save();

        return back()->with('success', 'Le commentaire a été approuvé et publié.');
    }

    public function destroy(ArticleComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Le commentaire a été supprimé.');
    }
}
