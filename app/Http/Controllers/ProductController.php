<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Product::all();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('produk.create', compact('categories'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
    ]);

    Product::create([
        'name' => $request->name,
        'price' => $request->price,
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
}

public function edit($id){
    $produk = Product::findOrFail($id);
    $categories = Category::all();
    return view('produk.edit', compact('produk', 'categories'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'nullable',
        'price' => 'nullable|numeric',
        'category_id' => 'nullable|exists:categories,id',
    ]);

    $produk = Product::findOrFail($id);
    $data =  $request->all();
    $produk->update($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
}
}
