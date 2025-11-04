@extends('app')
@section('title', 'User')
@section('body')
<div class="w-full overflow-auto">
    <x-header title="User" />

    <section class="grid w-full gap-2 overflow-auto p-5">
        <a href="{{ route('admin.users.create') }}"
            class="w-max rounded bg-green-300 px-3 py-1.5 text-sm font-medium shadow">Tambah User +</a>

        <table class="min-w-full border border-gray-300 bg-white text-xs sm:text-sm">
            <thead>
                <tr
                    class="truncate *:border-b *:border-gray-300 *:bg-gray-100 *:px-6 *:py-3 *:text-sm *:font-semibold *:text-gray-600">
                    <th class="text-left">#</th>
                    <th class="text-left">Nama</th>
                    <th class="text-left">Role</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr class="capitalize *:border-b *:border-gray-300 *:px-6 *:py-4 hover:bg-gray-300">
                        <td>{{ $loop->iteration }}</td>
                        <td class="truncate">{{ $user->name }}</td>
                        <td class="truncate">{{ $user->role }}</td>
                        <td class="text-right">
                            <div class="flex gap-1.5 place-self-end">
                                <a class="text-blue-500" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Apakah anda ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-5 text-center font-medium">Tidak ada user</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
