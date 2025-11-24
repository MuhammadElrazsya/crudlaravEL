<x-app-layout>
    <div class="w-full flex flex-col items-center mt-8">

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-600 text-white rounded shadow w-3/4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-3xl font-bold mb-6 text-gray-800 w-3/4 text-center">
            📋 Data Perbaikan Alat Elektromedis
        </h2>

        <a href="{{ route('perbaikan.create') }}"
           class="mb-6 bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition font-semibold w-3/4 text-left">
            + Tambah Data Perbaikan
        </a>

        <div class="w-3/4 bg-white rounded-xl shadow-xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-900">
                    <tr>
                        <th class="py-3 px-5">Nama Alat</th>
                        <th class="py-3 px-5">Kondisi</th>
                        <th class="py-3 px-5">Lokasi</th>
                        <th class="py-3 px-5">Tanggal Perbaikan</th>
                        <th class="py-3 px-5 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-800">
                    @forelse($perbaikans as $p)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="py-3 px-5">{{ $p->nama_alat }}</td>
                            <td class="py-3 px-5 text-center">
                                <span class="bg-red-600 text-white py-1 px-3 rounded-full text-sm shadow">
                                    {{ $p->kondisi }}
                                </span>
                            </td>
                            <td class="py-3 px-5">{{ $p->lokasi }}</td>
                            <td class="py-3 px-5">{{ $p->tanggal_perbaikan }}</td>
                            
                            <td class="py-3 px-5 text-center flex gap-2 justify-center">
                                <a href="{{ route('perbaikan.edit', $p->id) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition shadow">
                                   ✏ Edit
                                </a>

                                <form action="{{ route('perbaikan.destroy', $p->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition shadow">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">
                                Tidak ada data perbaikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
