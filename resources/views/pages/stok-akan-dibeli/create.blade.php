@extends('app')
@section('title', 'Tambah Stok Akan Dibeli')

@section('body')
<div class="w-full overflow-auto">
    <x-header title="Tambah Stok Akan Dibeli" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        <div class="space-y-3 border bg-slate-100 p-2 shadow">
            <div>
                <h2 class="text-lg font-semibold">Form Stok Akan Dibeli</h2>
                <p class="text-sm">Isi semua data stok dengan lengkap</p>
            </div>

            <form action="{{ route('petugas.stok-akan-dibeli.store') }}" method="POST" class="grid grid-cols-2 gap-4">
                @csrf

                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="item_id" class="text-sm font-semibold">Nama Barang</label>
                    <select id="item_id" name="item_id" class="rounded bg-white px-3 py-1.5 text-sm">
                        <option value="" hidden>--Pilih Barang--</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="jumlah" class="text-sm font-semibold">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" placeholder="Masukkan jumlah..." 
                           class="rounded bg-white px-3 py-1.5 text-sm">
                    @error('jumlah')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="harga" class="text-sm font-semibold">Harga</label>
                    <input type="number" id="harga" name="harga" placeholder="Masukkan harga..." 
                           class="rounded bg-white px-3 py-1.5 text-sm">
                    @error('harga')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="tanggal_rencana_beli" class="text-sm font-semibold">Tanggal Rencana Beli</label>
                    <input type="date" id="tanggal_rencana_beli" name="tanggal_rencana_beli" 
                           class="rounded bg-white px-3 py-1.5 text-sm">
                    @error('tanggal_rencana_beli')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2 flex flex-col gap-1.5">
                    <button type="submit" 
                            class="w-max cursor-pointer self-end rounded bg-green-300 px-3 py-1.5 text-sm font-medium">
                        Tambah Stok
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
