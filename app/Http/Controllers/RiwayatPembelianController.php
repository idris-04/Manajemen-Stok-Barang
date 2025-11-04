<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPembelian;
use Illuminate\Http\Request;
use App\Models\Items;

class RiwayatPembelianController extends Controller
{
    /**
     * Menampilkan semua riwayat pembelian.
     */
    public function index()
    {
        // Tampilkan semua riwayat pembelian
        $riwayat = RiwayatPembelian::with('item')
            ->orderBy('tanggal_beli', 'desc')
            ->get();

        return view('pages.riwayat-pembelian.index', compact('riwayat'));
    }

    /**
     * Tampilkan form edit riwayat pembelian.
     */
public function edit($id)
{
    $item = RiwayatPembelian::findOrFail($id);
    $items = \App\Models\Items::all(); // Ambil semua barang
    return view('pages.riwayat-pembelian.edit', compact('item', 'items'));
}


    /**
     * Proses update riwayat pembelian.
     */
public function update(Request $request, $id)
{
    $request->validate([
        'item_id' => 'required|exists:items,id',
        'jumlah' => 'required|numeric',
        'harga' => 'required|numeric',
        'tanggal_beli' => 'required|date',
        'bukti_pembelian' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $riwayat = RiwayatPembelian::findOrFail($id);

    $riwayat->item_id = $request->item_id;
    $riwayat->jumlah = $request->jumlah;
    $riwayat->harga = $request->harga;
    $riwayat->total_harga = $request->jumlah * $request->harga;
    $riwayat->tanggal_beli = $request->tanggal_beli;

    // Upload bukti pembelian jika ada
    if ($request->hasFile('bukti_pembelian')) {
        $file = $request->file('bukti_pembelian');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('bukti_pembelian'), $filename);
        $riwayat->bukti_pembelian = $filename;
    }

    $riwayat->save();

    return redirect()->route('riwayat-pembelian.index')
                     ->with('success', 'Riwayat pembelian berhasil diperbarui.');
}


    /**
     * Hapus riwayat pembelian.
     */
    public function destroy($id)
    {
        $item = RiwayatPembelian::findOrFail($id);
        $item->delete();

        return redirect()->route('riwayat-pembelian.index')
                         ->with('success', 'Riwayat pembelian berhasil dihapus.');
    }
}
