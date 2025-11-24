<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-semibold mb-4 text-gray-800 text-center">
            ✏ Edit Data Perbaikan
        </h2>

        @if ($errors->any())
            <div class="mb-4 bg-red-500 text-white p-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perbaikan.update', $perbaikan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nama Alat</label>
                <input type="text" name="nama_alat"
                    value="{{ old('nama_alat', $perbaikan->nama_alat) }}"
                    class="w-full border px-3 py-2 rounded focus:ring focus:ring-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Kondisi</label>
                <select name="kondisi"
                    class="w-full border px-3 py-2 rounded focus:ring focus:ring-blue-300" required>
                    <option value="baik" {{ $perbaikan->kondisi == 'baik' ? 'selected' : '' }}>baik</option>
                    <option value="rusak" {{ $perbaikan->kondisi == 'rusak' ? 'selected' : '' }}>rusak</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Lokasi</label>
                <input type="text" name="lokasi"
                    value="{{ old('lokasi', $perbaikan->lokasi) }}"
                    class="w-full border px-3 py-2 rounded focus:ring focus:ring-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Tanggal Perbaikan</label>
                <input type="date" name="tanggal_perbaikan"
                    value="{{ old('tanggal_perbaikan', $perbaikan->tanggal_perbaikan) }}"
                    class="w-full border px-3 py-2 rounded focus:ring focus:ring-blue-300" required>
            </div>

            <div class="flex justify-center gap-3 mt-5">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    💾 Update
                </button>

                <a href="{{ route('perbaikan.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
                    ⬅ Kembali
                </a>
            </div>

        </form>
    </div>
</x-app-layout>
