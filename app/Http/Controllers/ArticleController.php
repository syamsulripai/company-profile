<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;


class ArticleController extends Controller
{


    public function index()
    {

        $articles = Article::all();


        return view(
            'admin.articles.index',
            compact('articles')
        );

    }



    public function create()
    {

        return view(
            'admin.articles.create'
        );

    }



    public function store(Request $request)
    {

        $request->validate([

            'judul'=>'required',

            'isi'=>'required',

            'gambar'=>'image|max:2048'

        ]);



        $gambar = null;


if($request->hasFile('gambar')){

    $gambar = $request->file('gambar')
    ->store('artikel','public');

}




        Article::create([

            'judul'=>$request->judul,

            'isi'=>$request->isi,

            'gambar'=>$gambar

        ]);



        return redirect('/articles');

    }

    public function edit(Article $article)
{

    return view(
        'admin.articles.edit',
        compact('article')
    );

}

    public function update(Request $request, Article $article)
{


$request->validate([

'judul'=>'required',

'isi'=>'required',

'gambar'=>'image|max:2048'

]);



$gambar = $article->gambar;



if($request->hasFile('gambar')){


    if($article->gambar){

        Storage::disk('public')
        ->delete($article->gambar);

    }


    $gambar = $request->file('gambar')
    ->store('artikel','public');


}



$article->update([

'judul'=>$request->judul,

'isi'=>$request->isi,

'gambar'=>$gambar

]);



return redirect('/articles');


}

    public function destroy(Article $article)
{


if($article->gambar){

Storage::disk('public')
->delete($article->gambar);

}


$article->delete();


return redirect('/articles');


}


    public function show(Article $article)
{

    return view(
        'admin.articles.show',
        compact('article')
    );

}

    public function pdf()
{

    $articles = Article::all();

    $pdf = Pdf::loadView(
        'admin.articles.pdf',
        compact('articles')
    );

    return $pdf->download('laporan-artikel.pdf');

}

}