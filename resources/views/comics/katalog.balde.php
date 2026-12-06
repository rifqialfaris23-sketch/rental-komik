<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Katalog Komik Tersedia
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($comics as $comic)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                        <h3 class="text-lg font-bold text-gray-900">{{ $comic->judul }} (Vol. {{ $comic->volume }})</h3>
                        <p class="text-sm text-gray-600 mb-3">Karya: {{ $comic->pengarang }}</p>
                        <div class="flex justify-between items-center border-t pt-3 mt-3">
                            <span class="text-sm font-semibold text-green-600">Stok: {{ $comic->stok }} buku</span>
                            <span class="text-sm font-bold text-blue-600">Rp {{ number_format($comic->harga_sewa, 0, ',', '.') }} / hari</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 col-span-3 text-center">Belum ada komik yang tersedia untuk disewa.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>