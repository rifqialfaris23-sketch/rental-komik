<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2>Manajemen Data Member</h2>
            <span style="font-size: 12px; color: #78716c; font-weight: 500;">Keanggotaan & Pelanggan Terdaftar</span>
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
                        <h3 style="font-size: 16px; font-weight: 700; color: #18181b;">Daftar Member</h3>
                        <p style="font-size: 13px; color: #78716c;">Total {{ $members->count() }} anggota terdaftar.</p>
                    </div>
                    <a href="{{ route('members.create') }}" 
                       style="background-color: #18181b; color: #ffffff; padding: 9px 16px; border-radius: 6px; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        + Daftar Member Baru
                    </a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left; width: 50px;">No</th>
                            <th style="text-align: left;">Kode Member</th>
                            <th style="text-align: left;">Nama Lengkap</th>
                            <th style="text-align: left;">No. HP</th>
                            <th style="text-align: left;">Alamat</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: right; width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $index => $member)
                            <tr>
                                <td style="font-family: 'JetBrains Mono', monospace; color: #78716c;">{{ $index + 1 }}</td>
                                <td style="font-family: 'JetBrains Mono', monospace; font-weight: 600; color: #18181b;">
                                    {{ $member->kode_member }}
                                </td>
                                <td style="font-weight: 700; color: #18181b;">{{ $member->nama }}</td>
                                <td style="font-family: 'JetBrains Mono', monospace; color: #57534e; font-size: 13px;">{{ $member->no_hp }}</td>
                                <td style="color: #57534e; max-width: 240px;">{{ $member->alamat }}</td>
                                <td style="text-align: center;">
                                    @if ($member->status === 'aktif')
                                        <span style="background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Aktif
                                        </span>
                                    @else
                                        <span style="background-color: #f4f4f5; color: #52525b; border: 1px solid #e4e4e7; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('members.edit', $member->id) }}" 
                                       style="background-color: #ffffff; color: #18181b; border: 1px solid #d6d3d1; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block; margin-right: 4px;">
                                        Edit
                                    </a>
                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus data member ini?');">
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
                                    Belum ada data member terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>