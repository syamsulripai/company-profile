<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahArtikel' => Article::count(),
            'jumlahProduk' => Product::count()
        ]);
    }
}