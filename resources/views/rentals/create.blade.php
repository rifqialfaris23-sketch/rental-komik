<x-app-layout>
    <x-slot name="header">
        <h2>Input Transaksi Peminjaman</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm p-6">
                <form action="{{ route('rentals.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2" style="color: #18181b;">Pilih Member (Hanya Status Aktif)</label>
                        <select name="member_id" class="w-full" required>
                            <option value="">-- Pilih Anggota Penyewa --</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}">
                                    {{ $member->kode_member }} — {{ $member->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2" style="color: #18181b;">Pilih Komik (Hanya Stok Tersedia)</label>
                        <select name="comic_id" class="w-full" required>
                            <option value="">-- Pilih Judul Komik --</option>
                            @foreach ($comics as $comic)
                                <option value="{{ $comic->id }}">
                                    {{ $comic->judul }} (Vol. {{ $comic->volume }}) — Rp {{ number_format($comic->harga_sewa, 0, ',', '.') }}/hari [Stok: {{ $comic->stok }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-bold mb-2" style="color: #18181b;">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required class="w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2" style="color: #18181b;">Rencana Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali_rencana" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required class="w-full">
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 8px; border-top: 1px solid #e7e5e4; padding-top: 16px;">
                        <a href="{{ route('rentals.index') }}" 
                           style="background-color: #ffffff; color: #18181b; border: 1px solid #d6d3d1; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 13px; text-decoration: none;">
                            Batal
                        </a>
                        <button type="submit" 
                                style="background-color: #18181b; color: #ffffff; padding: 8px 18px; border-radius: 6px; font-weight: 600; font-size: 13px; border: none; cursor: pointer;">
                            Proses Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>