<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2>Manajemen Data Komik</h2>
            <span style="font-size: 12px; color: #78716c; font-weight: 500;">Master Katalog & Inventaris Buku</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 px-4 py-3 mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm p-6">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div>
                        <h3 style="font-size: 16px; font-weight: 700; color: #18181b;">Koleksi Komik</h3>
                        <p style="font-size: 13px; color: #78716c;">Total {{ $comics->count() }} judul terdaftar dalam sistem.</p>
                    </div>
                    <a href="{{ route('comics.create') }}" 
                       style="background-color: #18181b; color: #ffffff; padding: 9px 16px; border-radius: 6px; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        + Tambah Komik
                    </a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left; width: 50px;">No</th>
                            <th style="text-align: left;">Judul Komik</th>
                            <th style="text-align: left;">Pengarang</th>
                            <th style="text-align: center;">Vol</th>
                            <th style="text-align: center;">Stok</th>
                            <th style="text-align: right;">Tarif / Hari</th>
                            <th style="text-align: right; width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($comics as $index => $comic)
                            <tr>
                                <td style="font-family: 'JetBrains Mono', monospace; color: #78716c;">{{ $index + 1 }}</td>
                                <td style="font-weight: 700; color: #18181b;">{{ $comic->judul }}</td>
                                <td style="color: #57534e;">{{ $comic->pengarang }}</td>
                                <td style="text-align: center; font-family: 'JetBrains Mono', monospace;">
                                    <span style="background-color: #f5f5f4; border: 1px solid #e7e5e4; padding: 2px 8px; border-radius: 4px; font-size: 12px;">
                                        #{{ $comic->volume }}
                                    </span>
                                </td>
                                <td style="text-align: center; font-family: 'JetBrains Mono', monospace; font-weight: 600;">
                                    {{ $comic->stok }} eks
                                </td>
                                <td style="text-align: right; font-family: 'JetBrains Mono', monospace; font-weight: 600; color: #18181b;">
                                    Rp {{ number_format($comic->harga_sewa, 0, ',', '.') }}
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('comics.edit', $comic->id) }}" 
                                       style="background-color: #ffffff; color: #18181b; border: 1px solid #d6d3d1; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block; margin-right: 4px;">
                                        Edit
                                    </a>
                                    <form action="{{ route('comics.destroy', $comic->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus komik ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                style="background-color: #fff1f2; color: #be123c; border: 1px solid #fecdd3; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 32px; color: #78716c;">
                                    Belum ada data komik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>