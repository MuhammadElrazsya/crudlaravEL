@extends('layouts.crud')

@section('content')

<div class="max-w-4xl mx-auto bg-white text-black p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4">Tambah Data Perbaikan</h2>

    <form action="{{ route('perbaikan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="font-semibold">Nama Alat</label>
            <input type="text" name="nama_alat" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label class="font-semibold">Kondisi</label>
            <input type="text" name="kondisi" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label class="font-semibold">Lokasi</label>
            <input type="text" name="lokasi" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label class="font-semibold">Tanggal Perbaikan</label>
            <input type="date" name="tanggal_perbaikan" class="w-full border p-2 rounded">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

@endsection
