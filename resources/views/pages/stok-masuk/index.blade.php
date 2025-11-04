@extends('app')
@section('title', 'Stok Masuk')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="Stok Masuk" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        {{-- Tombol Tambah Stok hanya untuk admin --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('add-stock-in') }}"
               class="w-max rounded bg-green-300 px-3 py-1.5 text-sm font-medium shadow mb-2 inline-block">
               Tambah Stok Masuk +
            </a>
        @endif

        <table class="min-w-full border border-gray-300 bg-white text-xs sm:text-sm">
            <thead>
                <tr class="truncate *:border-b *:border-gray-300 *:bg-gray-100 *:px-6 *:py-3 *:text-sm *:font-semibold *:text-gray-600">
                    <th class="text-left">#</th>
                    <th class="text-left">Kode Barang</th>
                    <th class="text-left">Nama Barang</th>
                    <th class="text-center">Qty</th>
                    <th class="text-left">Unit</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Type</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $data)
                    <tr class="capitalize *:border-b *:border-gray-300 *:px-6 *:py-4 hover:bg-gray-300">
                        <td>{{ $loop->iteration }}</td>
                        <td class="truncate">{{ $data->item->code }}</td>
                        <td class="truncate">{{ $data->item->name }}</td>
                        <td class="truncate text-center">{{ $data->qty }}</td>
                        <td class="truncate">{{ $data->item->unit }}</td>
                        <td class="truncate text-center">Rp {{ number_format($data->item->cost, 0, ',', '.') }}</td>
                        <td class="truncate text-center font-medium text-green-600">{{ $data->type }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-5 text-center font-medium">Tidak ada barang</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
