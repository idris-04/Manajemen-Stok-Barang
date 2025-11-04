<aside id="sidebar" class="relative bottom-0 top-0 z-50 h-screen w-56 border-r border-gray-300 shadow lg:z-0 lg:h-full">
    <div class="flex h-full w-56 flex-col justify-between gap-10 p-3">
        <div class="flex flex-col gap-10 text-[#525252]">
            <div class="flex items-center gap-3 px-1 pt-5">
                <img src="{{ asset('img/logo.webp') }}" alt="logo" class="h-max w-10 min-w-10 md:w-12 md:min-w-12">
                <p class="text-sm font-semibold uppercase md:text-base">PD Kirana Jaya</p>
            </div>
            <ul class="truncate px-2">
                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} mb-3 flex h-10 cursor-pointer list-none items-center gap-2 rounded p-2">
                        <svg class="{{ request()->routeIs('dashboard') ? 'stroke-1' : '' }} h-full" viewBox="0 0 15 15"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2.8 1h-.05c-.229 0-.426 0-.6.041A1.5 1.5 0 0 0 1.04 2.15c-.04.174-.04.37-.04.6v2.5c0 .229 0 .426.041.6A1.5 1.5 0 0 0 2.15 6.96c.174.04.37.04.6.04h2.5c.229 0 .426 0 .6-.041A1.5 1.5 0 0 0 6.96 5.85c.04-.174.04-.37.04-.6v-2.5c0-.229 0-.426-.041-.6A1.5 1.5 0 0 0 5.85 1.04C5.676 1 5.48 1 5.25 1H2.8Zm-.417 1.014c.043-.01.11-.014.417-.014h2.4c.308 0 .374.003.417.014a.5.5 0 0 1 .37.37c.01.042.013.108.013.416v2.4c0 .308-.003.374-.014.417a.5.5 0 0 1-.37.37C5.575 5.996 5.509 6 5.2 6H2.8c-.308 0-.374-.003-.417-.014a.5.5 0 0 1-.37-.37C2.004 5.575 2 5.509 2 5.2V2.8c0-.308.003-.374.014-.417a.5.5 0 0 1 .37-.37ZM9.8 1h-.05c-.229 0-.426 0-.6.041A1.5 1.5 0 0 0 8.04 2.15c-.04.174-.04.37-.04.6v2.5c0 .229 0 .426.041.6A1.5 1.5 0 0 0 9.15 6.96c.174.04.37.04.6.04h2.5c.229 0 .426 0 .6-.041a1.5 1.5 0 0 0 1.11-1.109c.04-.174.04-.37.04-.6v-2.5c0-.229 0-.426-.041-.6a1.5 1.5 0 0 0-1.109-1.11c-.174-.04-.37-.04-.6-.04H9.8Zm-.417 1.014c.043-.01.11-.014.417-.014h2.4c.308 0 .374.003.417.014a.5.5 0 0 1 .37.37c.01.042.013.108.013.416v2.4c0 .308-.004.374-.014.417a.5.5 0 0 1-.37.37c-.042.01-.108.013-.416.013H9.8c-.308 0-.374-.003-.417-.014a.5.5 0 0 1-.37-.37C9.004 5.575 9 5.509 9 5.2V2.8c0-.308.003-.374.014-.417a.5.5 0 0 1 .37-.37ZM2.75 8h2.5c.229 0 .426 0 .6.041A1.5 1.5 0 0 1 6.96 9.15c.04.174.04.37.04.6v2.5c0 .229 0 .426-.041.6a1.5 1.5 0 0 1-1.109 1.11c-.174.04-.37.04-.6.04h-2.5c-.229 0-.426 0-.6-.041a1.5 1.5 0 0 1-1.11-1.109c-.04-.174-.04-.37-.04-.6v-2.5c0-.229 0-.426.041-.6A1.5 1.5 0 0 1 2.15 8.04c.174-.04.37-.04.6-.04Zm.05 1c-.308 0-.374.003-.417.014a.5.5 0 0 0-.37.37C2.004 9.425 2 9.491 2 9.8v2.4c0 .308.003.374.014.417a.5.5 0 0 0 .37.37c.042.01.108.013.416.013h2.4c.308 0 .374-.004.417-.014a.5.5 0 0 0 .37-.37c.01-.042.013-.108.013-.416V9.8c0-.308-.003-.374-.014-.417a.5.5 0 0 0-.37-.37C5.575 9.004 5.509 9 5.2 9H2.8Zm7-1h-.05c-.229 0-.426 0-.6.041A1.5 1.5 0 0 0 8.04 9.15c-.04.174-.04.37-.04.6v2.5c0 .229 0 .426.041.6a1.5 1.5 0 0 0 1.109 1.11c.174.041.371.041.6.041h2.5c.229 0 .426 0 .6-.041a1.5 1.5 0 0 0 1.109-1.109c.041-.174.041-.371.041-.6V9.75c0-.229 0-.426-.041-.6a1.5 1.5 0 0 0-1.109-1.11c-.174-.04-.37-.04-.6-.04H9.8Z"
                                fill="currentColor" fill-rule="evenodd" />
                        </svg>
                        <span class="text-sm">Dashboard</span>
                    </a>
                </li>

                {{-- Manajemen --}}
                <h2 class="px-2 pb-2 text-xs font-semibold text-gray-400">Manajemen</h2>

                <li><a href="{{ route('stok-masuk') }}"
                        class="{{ request()->routeIs('stok-masuk', 'add-stock-in') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} flex h-10 items-center gap-2 rounded p-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="{{ request()->routeIs('stok-masuk', 'add-stock-in') ? 'stroke-2' : '' }} h-full"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <path d="m7.5 4.27 9 5.15" />
                        </svg>
                        <span class="text-sm">Stok Masuk</span>
                    </a>
                </li>

                <li><a href="{{ route('stok-keluar') }}"
                        class="{{ request()->routeIs('stok-keluar', 'add-stock-out') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} flex h-10 items-center gap-2 rounded p-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="{{ request()->routeIs('stok-keluar', 'add-stock-out') ? 'stroke-2' : '' }} h-full"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22v-9" />
                            <path d="M15.17 2.21a1.67 1.67 0 0 1 1.63 0L21 4.57a1.93 1.93 0 0 1 0 3.36L8.82 14.79a1.655 1.655 0 0 1-1.64 0L3 12.43a1.93 1.93 0 0 1 0-3.36z" />
                            <path d="M20 13v3.87a2.06 2.06 0 0 1-1.11 1.83l-6 3.08a1.93 1.93 0 0 1-1.78 0l-6-3.08A2.06 2.06 0 0 1 4 16.87V13" />
                        </svg>
                        <span class="text-sm">Stok Keluar</span>
                    </a>
                </li>

                {{-- Pembelian --}}
                <h2 class="px-2 py-2 text-xs font-semibold text-gray-400">Pembelian</h2>

                @if(auth()->user()->role === 'petugas')
                <li>
                    <a href="{{ route('petugas.stok-akan-dibeli.index') }}"
                        class="{{ request()->routeIs('petugas.stok-akan-dibeli.*') 
                            ? 'font-semibold bg-blue-300/30 text-blue-500' 
                            : '' }} flex h-10 items-center gap-2 rounded p-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M6 2l1.5 4h9L18 2H6z" />
                            <path d="M3 6h18v16H3V6z" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>

                        <span class="text-sm">Stok Akan Dibeli</span>
                    </a>
                </li>
                @endif


                    <!-- Contoh di sidebar.blade.php -->
                <li>
                    <a href="{{ route('petugas.riwayat-pembelian.index') }}"
                        class="{{ request()->routeIs('petugas.riwayat-pembelian.*') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} flex h-10 items-center gap-2 rounded p-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full text-gray-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                        </svg>

                        <span class="text-sm">Riwayat Pembelian</span>
                    </a>
                </li>

                {{-- Master Data --}}
                <h2 class="px-2 py-2 text-xs font-semibold text-gray-400">Master Data</h2>
                <li><a href="{{ route('produk.index') }}"
                        class="{{ request()->routeIs('produk.*') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} flex h-10 items-center gap-2 rounded p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M9 8h7" />
                            <path d="M8 12h6" />
                            <path d="M11 16h5" />
                        </svg>
                        <span class="text-sm">Produk</span>
                    </a>
                </li>
                <li><a href="{{ route('kategori.index') }}"
                        class="{{ request()->routeIs('kategori.*') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} flex h-10 items-center gap-2 rounded p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 5H3" />
                            <path d="M16 12H3" />
                            <path d="M11 19H3" />
                            <path d="m15 18 2 2 4-4" />
                        </svg>
                        <span class="text-sm">Kategori</span>
                    </a>
                </li>

                @if(auth()->user()->role === 'admin')
                <li>
                    <h2 class="px-2 py-2 text-xs font-semibold text-gray-400">Manajemen User</h2>
                    <a href="{{ route('admin.users.index') }}"
                        class="{{ request()->routeIs('admin.users.*') ? 'font-semibold bg-blue-300/30 text-blue-500' : '' }} flex h-10 items-center gap-2 rounded p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M4 21v-2a4 4 0 0 1 3-3.87" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span class="text-sm">User</span>
                    </a>
                </li>
                @endif

            </ul>
        </div>

        {{-- Logout --}}
        <div class="p-3">
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')"
                class="inline-block flex list-none items-center justify-between p-2 text-red-500">
                @csrf
                <button type="submit" class="flex h-5 cursor-pointer items-center gap-1">
                    <svg class="size-full" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="m21.207 11.793l-5.914 5.914l-1.414-1.414l3.5-3.5H7.793v-2h9.586l-3.5-3.5l1.414-1.414l5.914 5.914Zm-11.414-7.5h-5v15h5v2h-7v-19h7v2Z"
                            fill="currentColor" />
                    </svg>
                    <p>Logout</p>
                </button>
            </form>
        </div>
    </div>
</aside>
