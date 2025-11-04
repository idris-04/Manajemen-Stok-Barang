<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Kirana Jaya')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="preload" as="image" href="/img/logo.webp" type="image/webp" fetchpriority="high">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <div class="mx-auto flex h-screen w-full overflow-auto bg-white">
        {{-- Sidebar --}}
        @if (!request()->routeIs('login'))
            <x-sidebar>
                <ul class="p-4 space-y-2">
                    @auth
                        {{-- Menu khusus Admin --}}
                        @if(Auth::user()->role === 'admin')
                            <li><a href="{{ route('admin.dashboard') }}" class="text-blue-600">Dashboard Admin</a></li>
                            <li><a href="{{ route('admin.users.index') }}" class="text-blue-600">Kelola User</a></li>
                        @endif

                        {{-- Menu untuk Admin dan Petugas --}}
                        @if(in_array(Auth::user()->role, ['admin', 'petugas']))
                            <li><a href="{{ route('petugas.dashboard') }}" class="text-green-600">Dashboard Petugas</a></li>
                            <li><a href="{{ route('petugas.stok-akan-dibeli.index') }}" class="text-gray-700">Stok Akan Dibeli</a></li>
                        @endif

                        {{-- Menu umum --}}
                        <li><a href="{{ url('/profile') }}" class="text-gray-700">Profil Saya</a></li>
                    @endauth

                    @guest
                        <li><a href="{{ route('login') }}" class="text-gray-500">Login</a></li>
                    @endguest
                </ul>
            </x-sidebar>
        @endif

        {{-- Konten Halaman --}}
        <div class="flex-1 p-6">
            @yield('body')
        </div>
    </div>
</body>

</html>
