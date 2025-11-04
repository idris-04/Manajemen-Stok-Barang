<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.category.index', [
            'datas' => Category::select('id', 'name')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('pages.category.tambah-kategori');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|unique:categories,name'
        ], [
            'name.required' => 'Nama perlu diisi.',
            'name.unique' => 'Nama sudah digunakan.'
        ]);

        Category::create($validated);

        return to_route('kategori.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $kategori)
    {
        $this->authorizeAdmin();

        return view('pages.category.edit-kategori', [
            'category' => $kategori
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $kategori)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'nullable|unique:categories,name,' . $kategori->id
        ]);

        $kategori->update($validated);

        return to_route('kategori.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $kategori)
    {
        $this->authorizeAdmin();

        $kategori->delete();

        return redirect()->back();
    }

    /**
     * Cek role admin
     */
    private function authorizeAdmin()
    {
        if(auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized: hanya admin yang bisa mengakses halaman ini.');
        }
    }
}
