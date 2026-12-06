<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2>Transaksi Peminjaman & Pengembalian</h2>
            <span style="font-size: 12px; color: #78716c; font-weight: 500;">Sirkulasi Sewa & Perhitungan Denda Otomatis</span>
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
                        <h3 style="font-size: 16px; font-weight: 700; color: #18181b;">Log Transaksi Rental</h3>
                        <p style="font-size: 13px; color: #78716c;">Tarif denda keterlambatan: Rp 2.000 / hari.</p>
                    </div>
                    <a href="{{ route('rentals.create') }}" 
                       style="background-color: #18181b; color: #ffffff; padding: 9px 16px; border-radius: 6px; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        + Input Peminjaman Baru
                    </a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left;">Penyewa</th>
                            <th style="text-align: left;">Komik</th>
                            <th style="text-align: center;">Tgl Pinjam</th>
                            <th style="text-align: center;">Batas Kembali</th>
                            <th style="text-align: right;">Biaya & Denda</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: right; width: 190px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals as $rental)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #18181b;">{{ $rental->member->nama }}</div>
                                    <div style="font-family: 'JetBrains Mono', monospace; font-size: 11px; color: #78716c;">
                                        {{ $rental->member->kode_member }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #18181b;">{{ $rental->comic->judul }}</div>
                                    <div style="font-size: 12px; color: #78716c;">Vol. #{{ $rental->comic->volume }}</div>
                                </td>
                                <td style="text-align: center; font-family: 'JetBrains Mono', monospace; font-size: 13px;">
                                    {{ $rental->tanggal_pinjam }}
                                </td>
                                <td style="text-align: center; font-family: 'JetBrains Mono', monospace; font-size: 13px;">
                                    {{ $rental->tanggal_kembali_rencana }}
                                </td>
                                <td style="text-align: right; font-family: 'JetBrains Mono', monospace;">
                                    <div style="font-weight: 600; color: #18181b;">
                                        Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}
                                    </div>
                                    @if ($rental->denda > 0)
                                        <div style="font-size: 11px; color: #be123c; font-weight: 600;">
                                            + Denda Rp {{ number_format($rental->denda, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    @if ($rental->status === 'dipinjam')
                                        <span style="background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Dipinjam
                                        </span>
                                    @else
                                        <span style="background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Kembali ({{ $rental->tanggal_kembali_aktual }})
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    @if ($rental->status === 'dipinjam')
                                        <form action="{{ route('rentals.kembalikan', $rental->id) }}" method="POST" style="display: inline-block; margin-right: 4px;" onsubmit="return confirm('Konfirmasi pengembalian komik ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    style="background-color: #16a34a; color: #ffffff; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('rentals.destroy', $rental->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus catatan transaksi ini?');">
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
                                    Belum ada transaksi peminjaman tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>