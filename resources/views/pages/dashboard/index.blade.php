@extends('app')
@section('title', 'Dashboard')
@section('body')
    <div class="w-full overflow-auto">
        <x-header title="Dashboard" />

        <section class="grid w-full gap-5 overflow-auto p-5">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Total barang masuk</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $data->where('type', 'IN')->sum('qty') }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-blue-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
                            <path
                                d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <path d="m7.5 4.27 9 5.15" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Total barang keluar</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $data->where('type', 'OUT')->sum('qty') }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-red-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-arrow-down-right-icon lucide-arrow-down-right">
                            <path d="m7 7 10 10" />
                            <path d="M17 7v10H7" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Stok tersedia</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $item->sum('current_stock') }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-green-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-trending-up-icon lucide-trending-up">
                            <path d="M16 7h6v6" />
                            <path d="m22 7-8.5 8.5-5-5L2 17" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Nilai inventory</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">Rp
                            {{-- {{ number_format($item->sum('current_stock') * $item->sum('cost'), 0, ',', '.') }} --}}
                            {{ number_format($inventoryValue, 0, ',', '.') }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-orange-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-dollar-sign-icon lucide-dollar-sign">
                            <line x1="12" x2="12" y1="2" y2="22" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                </div>

                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Barang masuk tahun ini</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $inYear }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-blue-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
                            <path
                                d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <path d="m7.5 4.27 9 5.15" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Barang keluar tahun ini</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $outYear }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-red-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-arrow-down-right-icon lucide-arrow-down-right">
                            <path d="m7 7 10 10" />
                            <path d="M17 7v10H7" />
                        </svg>
                    </div>
                </div>

                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Barang masuk bulan ini</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $inMonth }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-blue-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
                            <path
                                d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <path d="m7.5 4.27 9 5.15" />
                        </svg>
                    </div>
                </div>

                <div class="flex flex-col gap-3 rounded border bg-white p-5 shadow">
                    <span class="font-medium text-gray-400">Barang keluar bulan ini</span>
                    <div class="flex w-full justify-between">
                        <span class="text-xl font-medium">{{ $outMonth }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6 h-full text-red-500" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-arrow-down-right-icon lucide-arrow-down-right">
                            <path d="m7 7 10 10" />
                            <path d="M17 7v10H7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="w-full space-y-3 overflow-auto">
                <div>
                    <h3 class="text-xl font-semibold">Daftar Barang</h3>
                    <p class="text-sm font-medium">Kelola dan pantau semua barang</p>
                </div>
                <table class="min-w-full border border-gray-300 bg-white text-xs sm:text-sm">
                <thead>
                    <tr class="truncate *:border-b *:border-gray-300 *:bg-gray-100 *:px-6 *:py-3 *:text-sm *:font-semibold *:text-gray-600">
                        <th class="w-96 max-w-96 text-left">Nama Barang</th>
                        <th class="w-96 max-w-96 text-left">Kategori</th>

                        {{-- Tampilkan kolom Masuk hanya jika bukan admin --}}
                        @if(auth()->user()->role !== 'admin')
                            <th class="text-center">Masuk</th>
                        @endif

                        <th class="text-center">Keluar</th>
                        <th class="text-center">Stok</th>

                        {{-- Tampilkan kolom Total hanya jika bukan admin --}}
                        @if(auth()->user()->role !== 'admin')
                            <th class="text-center">Total</th>
                        @endif
                    </tr>
                </thead>

                    <tbody>
                        @forelse ($dataTables as $itm)
                            <tr class="capitalize *:border-b *:border-gray-300 *:px-6 *:py-4 hover:bg-gray-300">
                                <td class="text-left font-medium">{{ $itm['productName'] }}</td>
                                <td class="text-left font-medium text-gray-400">{{ $itm['category'] }}</td>
                                {{-- Tampilkan kolom Masuk hanya jika bukan admin --}}
                                @if(auth()->user()->role !== 'admin')
                                <td class="@if ($itm['totalMasuk'] > 0) text-green-500 @else text-black @endif text-center font-semibold">
                                    {{ $itm['totalMasuk'] }}
                                </td>
                                @endif

                                <td class="@if ($itm['totalKeluar'] > 0) text-red-500 @else text-black @endif text-center font-semibold">
                                    {{ $itm['totalKeluar'] }}
                                </td>

                                <td class="text-center font-semibold">{{ $itm['stok'] }}</td>

                                {{-- Tampilkan kolom Total hanya jika bukan admin --}}
                                @if(auth()->user()->role !== 'admin')
                                    <td class="text-center font-semibold">Rp {{ number_format($itm['cost'] * $itm['totalMasuk'] - $itm['totalKeluar'], 0, ',', '.') }}</td>
                                @endif

                                {{-- <td>{{ $itm->item->name }}</td>
                                <td>{{ $itm->item->category->name }}</td>
                                <td>{{ $itm->item->category->name }}</td> --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-7 text-center font-medium">Belum ada produk yang ditampilkan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>
    </div>
@endsection
