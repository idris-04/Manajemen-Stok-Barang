@extends('app')
@section('title', 'Edit Kategori')
@section('body')
    <div class="w-full overflow-auto">
        <x-header title="Edit Kategori" />

        <section class="grid w-full gap-2 overflow-auto p-5">
            <div class="space-y-3 border bg-slate-100 p-2 shadow">
                <div>
                    <h2 class="text-lg font-semibold">Form Kategori</h2>
                    <p class="text-sm">Isi semua data kategori dengan lengkap</p>
                </div>
                <form action="{{ route('kategori.update', $category->id) }}" method="POST" class="grid grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <label for="name" class="text-sm font-semibold">Nama Kategori</label>
                        <input placeholder="Masukkan nama kategori..." type="text" id="name" name="name"
                            value="{{ $category->name }}"
                            class="rounded bg-white px-3 py-1.5 text-sm">
                        @error('name')
                            <span class="text-xs font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-span-2 flex flex-col gap-1.5">
                        <button type="submit"
                            class="w-max cursor-pointer self-end rounded bg-green-300 px-3 py-1.5 text-sm font-medium">Update
                            Kategori</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
