@extends('app')
@section('title', 'Riwayat Pembelian')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="Riwayat Pembelian" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        <table class="min-w-full border border-gray-300 bg-white text-xs sm:text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 text-sm font-semibold border-b border-gray-300">
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Nama Barang</th>
                    <th class="px-4 py-3 text-left">Jumlah</th>
                    <th class="px-4 py-3 text-left">Harga</th>
                    <th class="px-4 py-3 text-left">Total Harga</th>
                    <th class="px-4 py-3 text-left">Tanggal Beli</th>
                    <th class="px-4 py-3 text-left">Bukti Pembelian</th>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Aksi</th> <!-- Kolom aksi baru -->
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $data)
                    <tr class="hover:bg-gray-50 border-b border-gray-200">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $data->item->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $data->jumlah }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($data->tanggal_beli)->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">
                            @if($data->bukti_pembelian)
                                <a href="{{ asset('bukti_pembelian/' . $data->bukti_pembelian) }}" 
                                target="_blank" 
                                class="text-blue-600 hover:underline">
                                {{ $data->bukti_pembelian }}
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td class="px-4 py-3">{{ $data->user->name ?? '-' }}</td>
                        <td class="px-4 py-3 flex gap-2">
                        <!-- Tombol Edit -->
                        <a href="{{ route('riwayat-pembelian.edit', $data->id) }}" 
                        class="px-2 py-1 bg-white border border-blue-500 text-blue-500 rounded hover:bg-blue-500 hover:text-white">
                        Edit
                        </a>

                        <!-- Tombol Delete -->
                        <form action="{{ route('riwayat-pembelian.destroy', $data->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2 py-1 bg-white border border-red-500 text-red-500 rounded hover:bg-red-500 hover:text-white">
                                Delete
                            </button>
                        </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-5 text-center text-gray-600 font-medium">
                            Belum ada riwayat pembelian
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
