@extends('app')
@section('title', 'Login')
@section('body')
    <section class="flex h-screen w-full items-center justify-center bg-[#E3E7EF]">

        @if ($errors->has('login_error'))
            <div
                class="absolute left-1/2 top-10 w-max -translate-x-1/2 rounded border border-red-400 bg-red-100 px-4 py-3 text-center text-xs text-red-700 sm:text-sm">
                <strong class="font-bold capitalize">{{ $errors->first('login_error') }}</strong>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST"
            class="mx-5 w-full max-w-sm rounded border border-black/20 bg-white px-6 py-10 shadow-md sm:mx-0">
            @csrf
            <div class="mb-5 flex w-full flex-col items-center justify-center gap-3">
                <img src="{{ asset('img/logo.webp') }}" alt="logo" class="h-max w-full max-w-24">
                <p class="text-xl font-semibold capitalize">PD Kirana Jaya</p>
            </div>
            <div class="mb-5">
                <label for="username" class="relative inline-block w-full rounded border border-black">
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                        class="peer w-full appearance-none rounded p-2 font-medium placeholder-transparent focus:outline-none"
                        placeholder=" " autocomplete="off" />
                    <span
                        class="pointer-events-none absolute left-2 top-1/2 -translate-y-1/2 bg-white px-1 text-sm font-semibold transition-all peer-focus:-translate-y-8 peer-[:not(:placeholder-shown)]:-translate-y-8">Username</span>
                </label>
                @error('username')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="relative inline-block w-full rounded border border-black">
                    <input type="password" id="password" name="password"
                        class="peer w-full appearance-none rounded p-2 font-medium placeholder-transparent focus:outline-none"
                        placeholder=" " autocomplete="off" />
                    <span
                        class="pointer-events-none absolute left-2 top-1/2 -translate-y-1/2 bg-white px-1 text-sm font-semibold transition-all peer-focus:-translate-y-8 peer-[:not(:placeholder-shown)]:-translate-y-8">Password</span>
                </label>
                @error('password')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="cursor-pointer mt-5 w-full rounded bg-blue-600 p-3 font-bold text-white transition-colors duration-300 hover:bg-blue-500">Login</button>
        </form>

    </section>
@endsection
