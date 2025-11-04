<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\Stock_Movements;
use App\Models\RiwayatPembelian;
use App\Models\StokAkanDibeli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokAkanDibeliController extends Controller
{
    // Tampilkan daftar stok yang akan dibeli
    public function index()
    {
        $stok = StokAkanDibeli::with('item')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.stok-akan-dibeli.index', compact('stok'));
    }

    // Form tambah stok
    public function create()
    {
        $items = Items::all();
        return view('pages.stok-akan-dibeli.create', compact('items'));
    }

    // Simpan stok baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'tanggal_rencana_beli' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['total_harga'] = $validated['jumlah'] * $validated['harga'];

        StokAkanDibeli::create($validated);

        return redirect()
            ->route('petugas.stok-akan-dibeli.index')
            ->with('success', 'Data stok akan dibeli berhasil ditambahkan.');
    }

    // Form edit stok
    public function edit($id)
    {
        $data = StokAkanDibeli::where('user_id', Auth::id())->findOrFail($id);
        $items = Items::all();
        return view('pages.stok-akan-dibeli.edit', compact('data', 'items'));
    }

    // Update stok
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'tanggal_rencana_beli' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['total_harga'] = $validated['jumlah'] * $validated['harga'];

        $stok = StokAkanDibeli::where('user_id', Auth::id())->findOrFail($id);
        $stok->update($validated);

        return redirect()
            ->route('petugas.stok-akan-dibeli.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    // Hapus stok
    public function destroy($id)
    {
        $stok = StokAkanDibeli::where('user_id', Auth::id())->findOrFail($id);

        // Hapus file bukti pembelian jika ada
        if ($stok->bukti_pembelian) {
            $filePath = public_path('bukti_pembelian/' . $stok->bukti_pembelian);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $stok->delete();

        return redirect()
            ->route('petugas.stok-akan-dibeli.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    /**
     * Beli semua stok sekaligus
     * Catat di Stock_Movements & RiwayatPembelian
     */
    public function beliSemua()
    {
        $userId = Auth::id();

        DB::transaction(function () use ($userId) {
            $stokList = StokAkanDibeli::with('item')
                ->where('user_id', $userId)
                ->get();

            if ($stokList->isEmpty()) {
                abort(404, 'Tidak ada stok yang akan dibeli.');
            }

            foreach ($stokList as $stok) {
                // Catat stok masuk
                Stock_Movements::create([
                    'item_id' => $stok->item_id,
                    'type' => 'IN',
                    'qty' => $stok->jumlah,
                    'note' => 'Stok masuk dari pembelian',
                    'moved_at' => now(),
                ]);

                // Catat riwayat pembelian
                RiwayatPembelian::create([
                    'item_id' => $stok->item_id,
                    'jumlah' => $stok->jumlah,
                    'harga' => $stok->harga,
                    'total_harga' => $stok->total_harga,
                    'tanggal_beli' => now(),
                    'user_id' => $userId,
                    'bukti_pembelian' => $stok->bukti_pembelian ?? null,
                ]);
            }

            // Hapus semua stok yang sudah dibeli
            StokAkanDibeli::where('user_id', $userId)->delete();
        });

        return redirect()
            ->route('petugas.stok-akan-dibeli.index')
            ->with('success', 'Semua stok berhasil dibeli dan dicatat di riwayat pembelian.');
    }

    // Form proses pembelian satu stok dengan upload bukti
    public function formProses($id)
    {
        $data = StokAkanDibeli::findOrFail($id);
        return view('pages.stok-akan-dibeli.proses', compact('data'));
    }

    // Proses pembelian satu stok dan upload bukti
    public function storeProses(Request $request, $id)
{
    $request->validate([
        'bukti_pembelian' => 'required|image|max:2048',
    ]);

    $stok = StokAkanDibeli::findOrFail($id);

    // Hapus file lama jika ada
    if ($stok->bukti_pembelian ?? false) {
        unlink(public_path('bukti_pembelian/' . $stok->bukti_pembelian));
    }

    // Upload file baru
    $file = $request->file('bukti_pembelian');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('bukti_pembelian'), $filename);

    // Simpan nama file ke stok
    $stok->bukti_pembelian = $filename;
    $stok->save();

    return redirect()
        ->route('petugas.stok-akan-dibeli.index')
        ->with('success', 'Bukti pembelian berhasil diupload.');
}

}
