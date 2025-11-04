<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.produk.index', [
            'products' => Items::withSum([
                'movements as in_sum' => fn($q) => $q->where('type', 'IN')
            ], 'qty')
            ->withSum([
                'movements as out_sum' => fn($q) => $q->where('type', 'OUT')
            ], 'qty')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('pages.produk.tambah-produk', [
            'categories' => Category::select('id', 'name')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'code' => 'required|unique:items,code',
            'name' => 'required|unique:items,name',
            'category_id' => 'required',
            'unit' => 'required',
            'cost' => 'required|numeric',
            'min_stock' => 'required|min:1|numeric',
            'image' => 'required|file|mimes:jpg,jpeg,png'
        ]);

        $path = $request->file('image')->store('items', 'public');
        $validated['image'] = $path;

        Items::create($validated);

        return to_route('produk.index');
    }

    public function edit(Items $produk)
    {
        $this->authorizeAdmin();

        return view('pages.produk.edit-produk', [
            'produk' => $produk,
            'categories' => Category::select('id', 'name')->get()
        ]);
    }

    public function update(Request $request, Items $produk)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'code' => 'sometimes|nullable|unique:items,code,' . $produk->id,
            'name' => 'sometimes|nullable|unique:items,name,' . $produk->id,
            'category_id' => 'sometimes|nullable',
            'unit' => 'sometimes|nullable',
            'cost' => 'sometimes|nullable|numeric',
            'min_stock' => 'sometimes|nullable|min:1|numeric',
            'image' => 'sometimes|nullable|file|mimes:jpg,png'
        ]);

        if ($request->hasFile('image')) {
            if ($produk->image) {
                Storage::disk('public')->delete($produk->image);
            }
            $validated['image'] = $request->file('image')->store('items', 'public');
        } else {
            unset($validated['image']);
        }

        $produk->update($validated);

        return to_route('produk.index');
    }

    public function destroy(Items $produk)
    {
        $this->authorizeAdmin();

        if ($produk->image) {
            Storage::disk('public')->delete($produk->image);
        }
        $produk->delete();

        return redirect()->back();
    }

    /**
     * Cek role admin
     */
    private function authorizeAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized: hanya admin yang bisa mengakses halaman ini.');
        }
    }
}
