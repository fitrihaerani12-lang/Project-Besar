<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $keyword = $request->keyword;

        $products = Product::when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('deskripsi', 'like', "%{$keyword}%");
        })

            ->with('category')
            ->latest()
            ->paginate(10);

        $products->appends($request->only('keyword'));

        return view('admin.products.index', compact('products', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create(): View
    {
        $categories = \App\Models\Category::all();
        return view('admin.products.create', compact('categories'));
    }
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama' => 'required|min:5',
            'deskripsi' => 'required|min:10',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpeg,jpg,png|max:2048'
        ]);

        // upload gambar
        $gambar = $request->file('gambar');
        $gambar->storeAs('products', $gambar->hashName(), 'public');

        // simpan ke database
        Product::create([
            'category_id' => $request->category_id,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambar->hashName()
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Data Berhasil Disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $product = Product::findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $product = Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama' => 'required|min:5',
            'deskripsi' => 'required|min:10',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'image|mimes:jpeg,jpg,png|max:2048'
        ]);

        //get product by ID
        $product = Product::findOrFail($id);

        //check if image is uploaded
        if ($request->hasFile('gambar')) {

            //delete old image
            Storage::disk('public')->delete('products/' . $product->gambar);

            //upload new image
            $gambar = $request->file('gambar');
            $gambar->storeAs('products', $gambar->hashName(), 'public');

            //update product with new image
            $product->update([
                'category_id' => $request->category_id,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'harga' => $request->harga,
                'stok' => $request->stok,
                'gambar' => $gambar->hashName()
            ]);
        } else {

            //update product without image
            $product->update([
                'category_id' => $request->category_id,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'harga' => $request->harga,
                'stok' => $request->stok
            ]);
        }

        //redirect to index
        return redirect()->route('admin.products.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        if ($product->gambar) {
            Storage::disk('public')->delete('products/' . $product->gambar);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
