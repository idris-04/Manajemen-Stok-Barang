@extends('app')
@section('title', 'Tambah Produk')
@section('body')
    <div class="w-full overflow-auto">
        <x-header title="Tambah Produk" />

        <section class="grid w-full gap-2 overflow-auto p-5">
            <div class="space-y-3 border bg-slate-100 p-2 shadow">
                <div>
                    <h2 class="text-lg font-semibold">Form Produk</h2>
                    <p class="text-sm">Isi semua data produk dengan lengkap</p>
                </div>
                <form action="{{ route('produk.store') }}" method="POST" class="grid grid-cols-2 gap-4"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="name" class="text-sm font-semibold">Nama Barang</label>
                        <input placeholder="Masukkan nama barang..." type="text" id="name" name="name"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('name')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="category_id" class="text-sm font-semibold">Kategori</label>
                        <select id="category_id" name="category_id" class="rounded bg-white px-3 py-1.5 text-sm">
                            <option value="" default hidden>--Pilih Kategori--</option>
                            @foreach ($categories as $category)
                                <option value={{ $category->id }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="code" class="text-sm font-semibold">Kode Barang</label>
                        <input placeholder="Masukkan kode barang..." type="text" id="code" name="code"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('code')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="unit" class="text-sm font-semibold">Unit</label>
                        <input placeholder="Contoh: pcs" type="text" id="unit" name="unit"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('unit')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="cost" class="text-sm font-semibold">Harga</label>
                        <input placeholder="Masukkan harga barang..." type="number" id="cost" name="cost"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('cost')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="min_stock" class="text-sm font-semibold">Stok Minimal</label>
                        <input placeholder="Masukkan minimal stok barang..." type="number" id="min_stock" name="min_stock"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('min_stock')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="image" class="text-sm font-semibold">Gambar</label>
                        <input type="file" accept="image/*" id="image" name="image"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('image')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <button type="submit"
                            class="w-max cursor-pointer self-end rounded bg-green-300 px-3 py-1.5 text-sm font-medium">Tambah
                            barang</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
