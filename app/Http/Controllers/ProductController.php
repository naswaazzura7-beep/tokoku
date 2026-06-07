<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        return view('products.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('products', 'public');
        }

        $product = new Product();

        $product->nama = $request->nama;
        $product->harga = $request->harga;
        $product->jumlah = $request->jumlah;
        $product->deskripsi = $request->deskripsi;
        $product->gambar = $gambar;

        $product->save();

        return redirect('/products');
    }

    public function edit($id)
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        $product = Product::find($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        $product = Product::find($id);

        $gambar = $product->gambar;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('products', 'public');
        }

        $product->nama = $request->nama;
        $product->harga = $request->harga;
        $product->jumlah = $request->jumlah;
        $product->deskripsi = $request->deskripsi;
        $product->gambar = $gambar;

        $product->save();

        return redirect('/products');
    }

    public function destroy($id)
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        Product::destroy($id);

        return redirect('/products');
    }
}