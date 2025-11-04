@extends('app')
@section('title', 'Edit User')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="Edit User" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        <div class="space-y-3 border bg-slate-100 p-2 shadow">
            <div>
                <h2 class="text-lg font-semibold">Form User</h2>
                <p class="text-sm">Perbarui data user dengan lengkap</p>
            </div>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="grid grid-cols-2 gap-4">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="name" class="text-sm font-semibold">Nama</label>
                    <input type="text" id="name" name="name" placeholder="Masukkan nama user..."
                        class="rounded bg-white px-3 py-1.5 text-sm" value="{{ old('name', $user->name) }}">
                    @error('name')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Username -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="username" class="text-sm font-semibold">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username..."
                        class="rounded bg-white px-3 py-1.5 text-sm" value="{{ old('username', $user->username) }}">
                    @error('username')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="password" class="text-sm font-semibold">Password
                        <span class="text-gray-400">(kosongkan jika tidak ingin diubah)</span>
                    </label>
                    <input type="password" id="password" name="password"
                        placeholder="Masukkan password baru jika ingin diubah"
                        class="rounded bg-white px-3 py-1.5 text-sm">
                    @error('password')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <label for="role" class="text-sm font-semibold">Role</label>
                    <select id="role" name="role" class="rounded bg-white px-3 py-1.5 text-sm">
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    </select>
                    @error('role')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="col-span-2 flex flex-col gap-1.5">
                    <button type="submit"
                        class="w-max self-end rounded bg-green-300 px-3 py-1.5 text-sm font-medium hover:bg-green-400">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
