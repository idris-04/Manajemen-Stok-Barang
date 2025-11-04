<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\Stock_Movements;
use Illuminate\Http\Request;

class StokController extends Controller
{
    /**
     * Menampilkan daftar stok masuk
     */
    public function stokMasuk()
    {
        return view('pages.stok-masuk.index', [
            'products' => Stock_Movements::where('type', 'IN')->get()
        ]);
    }

    /**
     * Form tambah stok masuk
     */
    public function addInStock()
    {
        $this->authorizeAdmin();

        return view('pages.stok-masuk.add-stock', [
            'products' => Items::get()
        ]);
    }

    /**
     * Proses tambah stok masuk
     */
    public function stockInProcess(Request $request)
    {
        $this->authorizeAdmin();

        $base = $request->validate([
            'item_id' => 'required|exists:items,id',
        ]);

        $item = Items::findOrFail($base['item_id']);

        $minQty = ($item->current_stock < $item->min_stock)
            ? $item->min_stock
            : 1;

        $validated = $request->validate([
            'qty' => 'required|numeric|min:' . $minQty,
            'note' => 'sometimes|nullable',
        ]);

        Stock_Movements::create(array_merge($base, $validated, ['type' => "IN"]));

        return to_route('stok-masuk');
    }

    /**
     * Menampilkan daftar stok keluar
     */
    public function stokKeluar()
    {
        return view('pages.stok-keluar.index', [
            'products' => Stock_Movements::where('type', 'OUT')->get()
        ]);
    }

    /**
     * Form tambah stok keluar
     */
    public function addOutStock()
    {
        $this->authorizeAdmin();

        return view('pages.stok-keluar.add-stock', [
            'products' => Items::get()
        ]);
    }

    /**
     * Proses tambah stok keluar
     */
    public function stockOutProcess(Request $request)
    {
        $this->authorizeAdmin();

        $base = $request->validate([
            'item_id' => 'required|exists:items,id',
        ]);

        $item = Items::findOrFail($base['item_id']);

        $validated = $request->validate([
            'qty' => 'required|numeric|max:' . $item->current_stock,
            'note' => 'sometimes|nullable',
        ]);

        Stock_Movements::create(array_merge($base, $validated, ['type' => 'OUT']));

        return to_route('stok-keluar');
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
