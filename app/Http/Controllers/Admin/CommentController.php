<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(): View
    {
        $comments = ArticleComment::with('article')->orderBy('approved')->latest()->paginate(20);

        return view('admin.comments', compact('comments'));
    }

    public function approve(ArticleComment $comment): RedirectResponse
    {
        $comment->forceFill(['approved' => true])->save();

        return back();
    }

    public function destroy(ArticleComment $comment): RedirectResponse
    {
        $comment->delete();

        return back();
    }
}
