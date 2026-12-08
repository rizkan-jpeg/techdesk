<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/** Knowledge base, readable by any signed-in account. */
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('body', 'like', "%$s%")))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->orderBy('category')->orderBy('title')->get();

        return view('kb.index', compact('articles'));
    }

    public function show(Article $article)
    {
        $article->increment('views');

        return view('kb.show', ['article' => $article, 'related' => Article::where('category', $article->category)->whereKeyNot($article->id)->take(3)->get()]);
    }
}
