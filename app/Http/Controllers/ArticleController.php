<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(10); // ou get() si pas de pagination
        return view('articles.index', compact('articles'));
    }


    public function create()
    {
        return view('articles.create');
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'video' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('articles', 'public');
        }
      if ($request->hasFile('video')) {

        $validated['video'] = $request->file(key: 'video')->store('articles', 'public');
    }
        Article::create($validated);

        return redirect()->route('articles.list')->with('success', 'Article créé avec succès.');
    }
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'video' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $validated['image'] = $request->file('image')->store('articles', 'public');
        }

            if ($request->hasFile('video')) {
        if ($article->video) {
            Storage::disk('public')->delete($article->video);
        }
        $validated['video'] = $request->file('video')->store('articles', 'public');
    }

        $article->update($validated);

        return redirect()->route('articles.list')->with('success', 'Article mis à jour.');
    }

    public function destroy(Article $article)
    {
        // Supprimer l'image si elle existe
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('articles.list')->with('success', 'Article supprimé.');
    }
}
