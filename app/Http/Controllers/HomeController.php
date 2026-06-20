<?php

namespace App\Http\Controllers;


use App\Models\Article;
use App\Models\Product;


class HomeController extends Controller
{


public function index()
{


return view('home', [

'article' => Article::latest()->limit(3)->get(),

'product' => Product::latest()->limit(3)->get()

]);


}



}