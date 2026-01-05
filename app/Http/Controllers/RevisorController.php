<?php

namespace App\Http\Controllers;

use App\Models\Article;

class RevisorController extends Controller
{
    // richiesta ruolo revisore
    public function request()
    {
        auth()->user()->update([
            'is_revisor' => true,
        ]);

        return redirect()->back()
            ->with('message', 'Richiesta revisore inviata');
    }

    // dashboard revisore
    public function dashboard()
    {
        $articles = Article::where('is_accepted', null)->get();

        return view('revisor.dashboard', compact('articles'));
    }

    // approva articolo
    public function accept(Article $article)
    {
        $article->update([
            'is_accepted' => true,
        ]);

        return redirect()->back()
            ->with('message', 'Articolo approvato');
    }

    // rifiuta articolo
    public function reject(Article $article)
    {
        $article->update([
            'is_accepted' => false,
        ]);

        return redirect()->back()
            ->with('message', 'Articolo rifiutato');
    }
}
