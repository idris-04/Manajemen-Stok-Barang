@extends('app')
@section('title', 'Edit Riwayat Pembelian')

@section('body')
<div class="w-full max-w-2xl mx-auto p-5">
    <x-header title="Edit Riwayat Pembelian" />

    <form action="{{ route('riwayat-pembelian.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-5 rounded shadow-md">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Nama Barang</label>
            <select name="item_id" class="border p-2 rounded w-full" required>
                <option value="" hidden>--Pilih Barang--</option>
                @foreach($items as $i)
                    <option value="{{ $i->id }}" {{ $item->item_id == $i->id ? 'selected' : '' }}>
                        {{ $i->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Jumlah</label>
            <input type="number" name="jumlah" value="{{ $item->jumlah }}" class="border p-2 rounded w-full" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Harga</label>
            <input type="number" name="harga" value="{{ $item->harga }}" class="border p-2 rounded w-full" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Tanggal Beli</label>
            <input type="date" name="tanggal_beli" value="{{ \Carbon\Carbon::parse($item->tanggal_beli)->format('Y-m-d') }}" class="border p-2 rounded w-full" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Bukti Pembelian</label>
            @if($item->bukti_pembelian)
                <div class="mb-2">
                    <a href="{{ asset('bukti_pembelian/'.$item->bukti_pembelian) }}" target="_blank" class="text-blue-600 hover:underline">
                        {{ $item->bukti_pembelian }}
                    </a>
                </div>
            @endif
            <input type="file" name="bukti_pembelian" class="border p-2 rounded w-full" accept=".jpg,.jpeg,.png,.pdf">
            <p class="text-xs text-gray-500">Kosongkan jika tidak ingin mengganti file</p>
        </div>

        <div class="flex gap-2 mt-3">
            <!-- Tombol Simpan Hijau -->
            <button type="submit"class="px-2 py-1 bg-white border border-blue-500 text-blue-500 rounded hover:bg-blue-500 hover:text-white">
                Simpan
            </button>

            <!-- Tombol Cancel Merah -->
            <a href="{{ route('riwayat-pembelian.index') }}" class="px-2 py-1 bg-white border border-red-500 text-red-500 rounded hover:bg-red-500 hover:text-white">
                Cancel
            </a>
        </div>
        </div>
    </form>
</div>
@endsection
