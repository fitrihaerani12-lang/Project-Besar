<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $categories = Category::when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%");
        })
        ->latest()
        ->paginate(10);

        $categories->appends($request->only('keyword'));

        return view('admin.categories.index', compact('categories', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create():View
    {
        return view('admin.categories.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'      => 'required|min:5',
        ]);

        // simpan ke database
        Category::create([
            'nama'      => $request->nama,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Data Berhasil Disimpan!');
    }

    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|min:5',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'kategori  berhasil dihapus');
    }

}
