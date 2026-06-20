<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PublicProductController extends Controller
{

    public function index()
    {
        $products = Product::latest()->get();

        return view(
            'public.produk.index',
            compact('products')
        );
    }


    public function show(Product $product)
    {
        return view(
            'public.produk.show',
            compact('product')
        );
    }

}