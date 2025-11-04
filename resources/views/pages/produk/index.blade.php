@extends('app')
@section('title', 'Produk')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="Produk" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        {{-- Tombol Tambah Barang hanya untuk admin --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('produk.create') }}"
               class="w-max rounded bg-green-300 px-3 py-1.5 text-sm font-medium shadow">Tambah Barang +</a>
        @endif

        <table class="min-w-full border border-gray-300 bg-white text-xs sm:text-sm">
            <thead>
                <tr class="truncate *:border-b *:border-gray-300 *:bg-gray-100 *:px-6 *:py-3 *:text-sm *:font-semibold *:text-gray-600">
                    <th class="text-left">#</th>
                    <th class="text-left">Kode Barang</th>
                    <th class="text-left">Nama Barang</th>
                    <th class="text-left">Kategori</th>
                    <th class="text-left">Unit</th>
                    <th class="text-center">Qty</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Min. Stok</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $data)
                    <tr class="capitalize *:border-b *:border-gray-300 *:px-6 *:py-4 hover:bg-gray-300">
                        <td>{{ $loop->iteration }}</td>
                        <td class="truncate">{{ $data->code }}</td>
                        <td class="truncate">{{ $data->name }}</td>
                        <td class="truncate">{{ $data->category->name }}</td>
                        <td class="truncate">{{ $data->unit }}</td>
                        <td class="truncate text-center">{{ $data->current_stock }}</td>
                        <td class="truncate text-center">Rp {{ number_format($data->cost, 0, ',', '.') }}</td>
                        <td class="truncate text-center">{{ $data->min_stock }}</td>
                        <td class="truncate text-center">Rp {{ number_format($data->cost * (($data->in_sum ?? 0) - ($data->out_sum ?? 0)), 0, ',', '.') }}</td>
                        <td class="truncate text-center">
                            <a href="{{ asset('storage/' . $data->image) }}" target="_blank" rel="noopener noreferrer" class="text-blue-500 hover:underline">Lihat gambar</a>
                        </td>
                        <td class="text-right">
                            @if(auth()->user()->role === 'admin')
                                <div class="flex gap-1.5 place-self-end">
                                    <a class="text-blue-500" href="{{ route('produk.edit', $data) }}">Edit</a>
                                    <form action="{{ route('produk.destroy', $data) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah anda ingin menghapus data tersebut ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cursor-pointer text-red-600">Hapus</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-gray-400">Tidak ada aksi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="p-5 text-center font-medium">Tidak ada barang</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
