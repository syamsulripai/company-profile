<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicArticleController extends Controller
{

    public function index()
    {
        $articles = Article::latest()->get();

        return view(
            'public.artikel.index',
            compact('articles')
        );
    }


    public function show(Article $article)
    {
        return view(
            'public.artikel.show',
            compact('article')
        );
    }

}