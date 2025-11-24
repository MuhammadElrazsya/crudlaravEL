<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Data Perbaikan Alat Elektromedis
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-white p-6 rounded-lg shadow">

                <!-- Judul tambahan di atas tombol -->
                <h2 class="text-2xl font-bold mb-4 text-gray-900">
                    CRUT MARAI MUMETTTT
                </h2>

                <a href="{{ route('perbaikan.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Tambah Data Perbaikan
                </a>

                <table class="w-full mt-6 border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-3">Nama Alat</th>
                            <th class="border p-3">Kondisi</th>
                            <th class="border p-3">Lokasi</th>
                            <th class="border p-3">Tanggal Perbaikan</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($perbaikans as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-3">{{ $p->nama_alat }}</td>
                            <td class="border p-3">{{ $p->kondisi }}</td>
                            <td class="border p-3">{{ $p->lokasi }}</td>
                            <td class="border p-3">{{ $p->tanggal }}</td>

                            <td class="border p-3 flex gap-2">
                                <a href="{{ route('perbaikan.edit', $p->id) }}"
                                   class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('perbaikan.destroy', $p->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700"
                                            onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>