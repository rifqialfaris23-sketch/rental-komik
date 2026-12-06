<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Komik
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('comics.update', $comic->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul Komik</label>
                        <input type="text" name="judul" value="{{ old('judul', $comic->judul) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Pengarang</label>
                        <input type="text" name="pengarang" value="{{ old('pengarang', $comic->pengarang) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Volume</label>
                            <input type="number" name="volume" value="{{ old('volume', $comic->volume) }}" min="1" required class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Stok Buku</label>
                            <input type="number" name="stok" value="{{ old('stok', $comic->stok) }}" min="0" required class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga Sewa (Rp)</label>
                            <input type="number" name="harga_sewa" value="{{ old('harga_sewa', $comic->harga_sewa) }}" min="0" required class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('comics.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Batal</a>
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Update Komik</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>