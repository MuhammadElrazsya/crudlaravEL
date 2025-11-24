<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Data Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <a href="{{ route('products.create') }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-md">
                    Tambah Produk
                </a>

                <table class="w-full mt-4 border-collapse">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $p)
                        <tr>
                            <td class="border p-2">{{ $p->name }}</td>
                            <td class="border p-2">{{ $p->price }}</td>
                            <td class="border p-2 flex gap-2">

                                <a href="{{ route('products.edit', $p->id) }}"
                                   class="px-3 py-1 bg-yellow-500 text-white rounded">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $p->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-600 text-white rounded"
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
