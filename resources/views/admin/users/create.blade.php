@extends('app')
@section('title', 'Tambah User')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="Tambah User" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        <div class="space-y-3 border bg-slate-100 p-2 shadow">
            <div>
                <h2 class="text-lg font-semibold">Form User</h2>
                <p class="text-sm">Isi semua data user dengan lengkap</p>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-2 gap-4">
                @csrf

                <!-- Nama -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="name" class="text-sm font-semibold">Nama</label>
                    <input placeholder="Masukkan nama user..." type="text" id="name" name="name"
                        class="rounded bg-white px-3 py-1.5 text-sm" value="{{ old('name') }}">
                    @error('name')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Username -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="username" class="text-sm font-semibold">Username</label>
                    <input placeholder="Masukkan username..." type="text" id="username" name="username"
                        class="rounded bg-white px-3 py-1.5 text-sm" value="{{ old('username') }}">
                    @error('username')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="password" class="text-sm font-semibold">Password</label>
                    <input placeholder="Masukkan password..." type="password" id="password" name="password"
                        class="rounded bg-white px-3 py-1.5 text-sm">
                    @error('password')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="role" class="text-sm font-semibold">Role</label>
                    <select id="role" name="role" class="rounded bg-white px-3 py-1.5 text-sm">
                        <option value="" hidden>--Pilih Role--</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    </select>
                    @error('role')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <button type="submit"
                        class="w-max self-end rounded bg-green-300 px-3 py-1.5 text-sm font-medium hover:bg-green-400">
                        Tambah User
                    </button>
                </div>

            </form>
        </div>
    </section>
</div>
@endsection
