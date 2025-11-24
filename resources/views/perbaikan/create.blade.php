@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-semibold mb-4">Tambah Data Perbaikan</h2>

    <div class="bg-white p-6 shadow rounded">
        <form action="{{ route('perbaikan.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Nama Alat</label>
                <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" class="w-full border px-3 py-2 rounded" required>
                @error('nama_alat') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Kondisi</label>
                <input type="text" name="kondisi" value="{{ old('kondisi') }}" class="w-full border px-3 py-2 rounded" required>
                @error('kondisi') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="w-full border px-3 py-2 rounded" required>
                @error('lokasi') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Tanggal Perbaikan</label>
                <input type="date" name="tanggal_perbaikan" value="{{ old('tanggal_perbaikan') }}" class="w-full border px-3 py-2 rounded" required>
                @error('tanggal_perbaikan') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="flex gap-3">
                <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('perbaikan.index') }}" class="px-4 py-2 border rounded">Batal</a>
            </div>
        </form>
    </div>
@endsection
