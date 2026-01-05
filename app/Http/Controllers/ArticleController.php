<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // mostra il form per creare un articolo
    public function create()
    {
        return view('articles.create');
    }

    // salva l'articolo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        Article::create([
            'title' => $request->title,
            'body' => $request->body,
            'image' => $imagePath,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('home')
            ->with('message', 'Articolo inviato per revisione');
    }
}
