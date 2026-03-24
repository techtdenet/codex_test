<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    /**
     * 記事一覧を表示する。
     */
    public function index(): View
    {
        $articles = Article::query()
            ->with('source')
            ->withCount('comments')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('articles.index', compact('articles'));
    }

    /**
     * 記事詳細を表示する。
     */
    public function show(Article $article): View
    {
        $article->load([
            'source',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ]);

        return view('articles.show', compact('article'));
    }
}
