<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\PublicProductController;



Route::get('/login',
[AuthController::class,'login']);


Route::post('/login',
[AuthController::class,'prosesLogin']);


Route::get('/logout',
[AuthController::class,'logout']);


Route::get('/admin',
[DashboardController::class,'index'])
->middleware('admin');

Route::get('/', [HomeController::class,'index']);

Route::get('/artikel',
[PublicArticleController::class,'index']);

Route::get('/artikel/{article}',
[PublicArticleController::class,'show']);

Route::get('/produk',
[PublicProductController::class,'index']);

Route::get('/produk/{product}',
[PublicProductController::class,'show']);

Route::get('/articles-pdf',
[ArticleController::class,'pdf']);

Route::get('/products-pdf',
[ProductController::class,'pdf']);

Route::resource('articles',
ArticleController::class)
->middleware('admin');

Route::resource(
'products',
ProductController::class
);