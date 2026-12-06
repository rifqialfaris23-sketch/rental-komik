<x-app-layout>
    <x-slot name="header">
        <h2>Riwayat Sirkulasi Peminjaman</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm p-6">
                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left;">Nama Member</th>
                            <th style="text-align: left;">Judul Komik</th>
                            <th style="text-align: center;">Tgl Pinjam</th>
                            <th style="text-align: center;">Batas Kembali</th>
                            <th style="text-align: right;">Total Biaya</th>
                            <th style="text-align: center;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals as $rental)
                            <tr>
                                <td style="font-weight: 600;">{{ $rental->member->nama }}</td>
                                <td>{{ $rental->comic->judul }} (Vol. #{{ $rental->comic->volume }})</td>
                                <td style="text-align: center; font-family: 'JetBrains Mono', monospace;">{{ $rental->tanggal_pinjam }}</td>
                                <td style="text-align: center; font-family: 'JetBrains Mono', monospace;">{{ $rental->tanggal_kembali_rencana }}</td>
                                <td style="text-align: right; font-family: 'JetBrains Mono', monospace;">
                                    Rp {{ number_format($rental->total_bayar + $rental->denda, 0, ',', '.') }}
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: {{ $rental->status === 'dipinjam' ? '#b45309' : '#15803d' }};">
                                        {{ $rental->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 32px; color: #78716c;">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>