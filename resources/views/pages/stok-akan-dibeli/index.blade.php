@extends('app')
@section('title', 'Stok Akan Dibeli')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="Stok Akan Dibeli" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        @if(auth()->user()->role === 'petugas')
            <div class="flex gap-2 mb-3">
                <a href="{{ route('petugas.stok-akan-dibeli.create') }}"
                class="w-max rounded bg-green-300 px-3 py-1.5 text-sm font-medium shadow">
                Tambah Barang +
                </a>

                @if($stok->count() > 0)
                    <form action="{{ route('petugas.stok-akan-dibeli.beli-semua') }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin membeli semua stok ini?')">
                        @csrf
                        <button type="submit"
                                class="rounded bg-green-300 text-black px-3 py-1.5 text-sm font-medium shadow hover:bg-green-400 transition">
                            Beli Semua
                        </button>

                    </form>
                @endif
            </div>
        @endif
        <table class="min-w-full border border-gray-300 bg-white text-xs sm:text-sm">
            <thead>
                <tr class="truncate *:border-b *:border-gray-300 *:bg-gray-100 *:px-6 *:py-3 *:text-sm *:font-semibold *:text-gray-600">
                    <th class="text-left">#</th>
                    <th class="text-left">Nama Barang</th>
                    <th class="text-left">Jumlah</th>
                    <th class="text-left">Harga</th>
                    <th class="text-left">Tanggal Rencana Beli</th>
                    <th class="text-left">Total Harga</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($stok as $data)
                    <tr class="capitalize *:border-b *:border-gray-300 *:px-6 *:py-4 hover:bg-gray-100">
                        <td>{{ $loop->iteration }}</td>
                        <td class="truncate">{{ $data->item->name??'-' }}</td>
                        <td>{{ $data->jumlah }}</td>
                        <td>Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->tanggal_rencana_beli)->format('d M Y') }}</td>
                        <td>Rp {{ number_format($data->jumlah * $data->harga, 0, ',', '.') }}</td>

                        <td class="text-right">
                            @if(auth()->user()->role === 'petugas')
                                <div class="flex place-self-end gap-1.5 justify-end">
                                    <a class="text-blue-500" href="{{ route('petugas.stok-akan-dibeli.edit', $data) }}">Edit</a>
                                    <a href="{{ route('petugas.stok-akan-dibeli.proses', $data->id) }}"
                                        class="text-green-600 font-semibold">Proses
                                    </a>
                                    <form action="{{ route('petugas.stok-akan-dibeli.destroy', $data) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah anda ingin menghapus data ini?')">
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
                        <td colspan="7" class="p-5 text-center font-medium">Belum ada data stok yang akan dibeli</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
