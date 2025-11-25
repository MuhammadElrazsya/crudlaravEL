<x-app-layout>
    <div class="w-full flex flex-col items-center mt-8">

        {{-- 🔔 Alert Sukses Modern --}}
        @if (session('success'))
            <div id="alert-success"
                class="fixed bottom-6 left-6 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border 
                       bg-white text-gray-800 font-medium animate-fade-in"
                style="min-width: 260px; border-left: 6px solid #22c55e;">

                {{-- Bulatan Hijau Estetik --}}
                <span class="w-3 h-3 rounded-full bg-green-500 shadow"></span>

                {{ session('success') }}
            </div>

            {{-- Script Auto-Hide --}}
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('alert-success');
                    if (alert) {
                        alert.classList.add('animate-fade-out');
                        setTimeout(() => alert.remove(), 500);
                    }
                }, 2500);
            </script>

            {{-- CSS Animasi --}}
            <style>
                .animate-fade-in {
                    opacity: 0;
                    transform: translateY(20px);
                    transition: all .4s ease;
                }

                .animate-fade-in {
                    opacity: 1;
                    transform: translateY(0);
                }

                .animate-fade-out {
                    opacity: 0;
                    transform: translateY(20px);
                    transition: all .4s ease;
                }
            </style>
        @endif


        {{-- 🏷 Judul Modern TANPA IKON --}}
        <h1 id="judul-dashboard"
    class="text-8xl font-extrabold mb-12 opacity-0 translate-y-6
           bg-gradient-to-r from-blue-500 via-purple-600 to-pink-600
           bg-clip-text text-transparent 
           drop-shadow-[0_4px_10px_rgba(0,0,0,0.25)]
           tracking-[6px]"
    style="font-family: 'Poppins', sans-serif;">
    DATA PERBAIKAN ALAT ELEKTROMEDIS
</h1>

<script>
    // Animasi muncul setelah halaman tampil
    window.addEventListener('load', () => {
        const j = document.getElementById('judul-dashboard');
        setTimeout(() => {
            j.style.transition = "all 0.9s ease";
            j.style.opacity = "1";
            j.style.transform = "translateY(0)";
        }, 150);
    });
</script>


        {{-- 🧾 Tabel --}}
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
                                    @csrf
                                    @method('DELETE')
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


        {{-- ➕ Tombol Tambah Data (Bawah Kiri) --}}
        <div class="w-3/4 flex justify-start mt-4">
            <a href="{{ route('perbaikan.create') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow">
                + Tambah Data Perbaikan
            </a>
        </div>

    </div>
</x-app-layout>
