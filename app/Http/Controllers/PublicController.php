<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicController extends Controller
{
    public function home()
    {
        $articles = Article::where('is_accepted', true)
            ->latest()
            ->get();

        return view('welcome', compact('articles'));
    }
}
