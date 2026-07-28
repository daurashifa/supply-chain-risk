<?php

namespace App\Http\Controllers;

use App\Models\AnalysisArticle;
use Illuminate\Http\Request;

class AdminAnalysisArticleController extends Controller
{
    public function index()
    {
        $articles = AnalysisArticle::latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'author' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        AnalysisArticle::create([
            'title' => $request->title,
            'category' => $request->category,
            'summary' => $request->summary,
            'content' => $request->content,
            'author' => $request->author,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel analisis berhasil ditambahkan.');
    }

    public function edit(AnalysisArticle $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, AnalysisArticle $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'author' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $article->update([
            'title' => $request->title,
            'category' => $request->category,
            'summary' => $request->summary,
            'content' => $request->content,
            'author' => $request->author,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel analisis berhasil diperbarui.');
    }

    public function destroy(AnalysisArticle $article)
    {
        $article->delete();

        return back()->with('success', 'Artikel analisis berhasil dihapus.');
    }
}