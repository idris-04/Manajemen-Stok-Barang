@extends('app')
@section('title', 'Proses Pembelian')
@section('body')
<div class="p-5">

    <x-header title="Proses Pembelian" />

    <form action="{{ route('petugas.stok-akan-dibeli.proses.store', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="font-semibold text-sm">Upload Bukti Pembelian</label>
            <input type="file" name="bukti_pembelian" class="w-full border rounded p-2" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>

</div>
@endsection
    