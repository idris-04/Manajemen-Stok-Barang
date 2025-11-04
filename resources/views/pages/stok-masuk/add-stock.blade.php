@extends('app')
@section('title', 'Tambah Stok Masuk')
@section('body')
    <div class="w-full overflow-auto">
        <x-header title="Tambah Stok Masuk" />

        <section class="grid w-full gap-2 overflow-auto p-5">
            <div class="space-y-3 border bg-slate-100 p-2 shadow">
                <div>
                    <h2 class="text-lg font-semibold">Form Stok Masuk</h2>
                    <p class="text-sm">Isi semua data stok dengan lengkap</p>
                </div>
                <form action="{{ route('add-stock-in') }}" method="POST" class="grid grid-cols-2 gap-4">
                    @csrf
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="item_id" class="text-sm font-semibold">Nama Produk</label>
                        <select id="item_id" name="item_id" class="rounded bg-white px-3 py-1.5 text-sm">
                            <option value="" default hidden>--Pilih Produk--</option>
                            @foreach ($products as $product)
                                <option value={{ $product->id }}>{{ $product->name }}</option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="qty" class="text-sm font-semibold">Jumlah Barang Masuk</label>
                        <input placeholder="Masukkan jumlah barang masuk..." type="number" id="qty" name="qty"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('qty')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="note" class="text-sm font-semibold">Catatan</label>
                        <input placeholder="Catatan..." type="text" id="note" name="note"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('note')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <button type="submit"
                            class="w-max cursor-pointer self-end rounded bg-green-300 px-3 py-1.5 text-sm font-medium">
                            Stok Barang Masuk</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
