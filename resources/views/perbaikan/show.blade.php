@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-semibold mb-4">Detail Perbaikan</h2>

    <div class="bg-white p-6 shadow rounded">
        <p><strong>Nama Alat:</strong> {{ $item->nama_alat }}</p>
        <p><strong>Kondisi:</strong> {{ $item->kondisi }}</p>
        <p><strong>Lokasi:</strong> {{ $item->lokasi }}</p>
        <p><strong>Tanggal Perbaikan:</strong> {{ $item->tanggal_perbaikan }}</p>

        <div class="mt-4">
            <a href="{{ route('perbaikan.index') }}" class="px-4 py-2 border rounded">Kembali</a>
            <a href="{{ route('perbaikan.edit', $item->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded ml-2">Edit</a>
            <form action="{{ route('perbaikan.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 text-white px-4 py-2 rounded ml-2">Hapus</button>
            </form>
        </div>
    </div>
@endsection
