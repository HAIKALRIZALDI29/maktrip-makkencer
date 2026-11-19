<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('author')->latest()->paginate(9);

        return view('front.articles.index', compact('articles'));
    }

    public function show(string $slug)
    {
        $article = Article::with('author')->where('slug', $slug)->firstOrFail();

        $relatedArticles = Article::with('author')
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        return view('front.articles.show', compact('article', 'relatedArticles'));
    }
}
