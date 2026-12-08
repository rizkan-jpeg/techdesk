<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleAdminController extends Controller
{
    public function index() { return view('admin.articles.index', ['articles' => Article::orderBy('category')->orderBy('title')->get()]); }

    public function create() { return view('admin.articles.form', ['article' => new Article]); }

    public function store(Request $request)
    {
        Article::create($this->validated($request));

        return redirect()->route('admin.articles.index')->with('ok', 'Artikel diterbitkan.');
    }

    public function edit(Article $article) { return view('admin.articles.form', compact('article')); }

    public function update(Request $request, Article $article)
    {
        $article->update($this->validated($request));

        return redirect()->route('admin.articles.index')->with('ok', 'Artikel diperbarui.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('ok', 'Artikel dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'category' => ['required', Rule::in(Ticket::CATEGORIES)],
            'summary' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:10000'],
        ]);
    }
}
