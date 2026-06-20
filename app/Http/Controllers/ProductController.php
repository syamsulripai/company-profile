<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{

    $products = Product::all();


    return view(
        'admin.products.index',
        compact('products')
    );

}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
{

return view('admin.products.create');

}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{


$request->validate([

'nama'=>'required',

'deskripsi'=>'required',

'gambar'=>'image|max:2048'

]);



$gambar = null;



if($request->hasFile('gambar')){


$gambar = $request->file('gambar')
->store('produk','public');


}



Product::create([

'nama'=>$request->nama,

'deskripsi'=>$request->deskripsi,

'gambar'=>$gambar

]);



return redirect('/products');


}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
{

return view(
'admin.products.show',
compact('product')
);

}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
{

return view(
'admin.products.edit',
compact('product')
);

}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
{


$request->validate([

'nama'=>'required',

'deskripsi'=>'required',

'gambar'=>'image|max:2048'

]);



$gambar = $product->gambar;



if($request->hasFile('gambar')){


if($product->gambar){

\Storage::disk('public')
->delete($product->gambar);

}



$gambar = $request->file('gambar')
->store('produk','public');


}



$product->update([

'nama'=>$request->nama,

'deskripsi'=>$request->deskripsi,

'gambar'=>$gambar

]);



return redirect('/products');


}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
{

if($product->gambar){

\Storage::disk('public')
->delete($product->gambar);

}


$product->delete();


return redirect('/products');

}

public function pdf()
{
    $products = Product::all();

    $pdf = Pdf::loadView(
        'admin.products.pdf',
        compact('products')
    );

    return $pdf->download('laporan-produk.pdf');
}

}
