<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2>Pengelolaan User & Hak Akses (RBAC)</h2>
            <span style="font-size: 12px; color: #78716c; font-weight: 500;">Kontrol Otorisasi Admin, Kasir & Member</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="background-color: #fff1f2; border: 1px solid #fecdd3; border-left: 4px solid #e11d48; color: #9f1239; padding: 12px 16px; border-radius: 8px; font-size: 14px; font-weight: 500;">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Tambah User & Assign Role --}}
            <div class="bg-white overflow-hidden shadow-sm p-6">
                <h3 style="font-size: 15px; font-weight: 700; color: #18181b; margin-bottom: 4px;">Tambah Akun Pengguna Baru</h3>
                <p style="font-size: 13px; color: #78716c; margin-bottom: 16px;">Buat akun baru untuk petugas kasir, admin tambahan, atau member.</p>

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                        <div>
                            <label class="block text-xs font-bold mb-1" style="color: #57534e;">Nama Lengkap</label>
                            <input type="text" name="name" placeholder="Nama user..." required class="w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1" style="color: #57534e;">Email Login</label>
                            <input type="email" name="email" placeholder="user@rental.com" required class="w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1" style="color: #57534e;">Password</label>
                            <input type="text" name="password" placeholder="Min. 6 karakter" required class="w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1" style="color: #57534e;">Tetapkan Role</label>
                            <select name="role" class="w-full" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ strtoupper($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit" 
                                    style="width: 100%; background-color: #18181b; color: #ffffff; padding: 9px 14px; border-radius: 6px; font-weight: 600; font-size: 13px; border: none; cursor: pointer;">
                                + Tambah Akun
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabel Manajemen Role RBAC --}}
            <div class="bg-white overflow-hidden shadow-sm p-6">
                <div style="margin-bottom: 16px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: #18181b;">Daftar Pengguna & Matriks Role</h3>
                    <p style="font-size: 13px; color: #78716c;">Ubah hak akses pengguna secara langsung melalui dropdown role di bawah ini.</p>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left; width: 50px;">No</th>
                            <th style="text-align: left;">Nama Pengguna</th>
                            <th style="text-align: left;">Email</th>
                            <th style="text-align: center;">Role Saat Ini</th>
                            <th style="text-align: left;">Ubah Hak Akses (RBAC)</th>
                            <th style="text-align: right; width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            @php
                                $currentRole = $user->getRoleNames()->first() ?? 'member';
                            @endphp
                            <tr>
                                <td style="font-family: 'JetBrains Mono', monospace; color: #78716c;">{{ $index + 1 }}</td>
                                <td style="font-weight: 700; color: #18181b;">
                                    {{ $user->name }}
                                    @if ($user->id === Auth::id())
                                        <span style="font-size: 11px; color: #78716c; font-weight: 500;">(Anda)</span>
                                    @endif
                                </td>
                                <td style="font-family: 'JetBrains Mono', monospace; font-size: 13px; color: #57534e;">
                                    {{ $user->email }}
                                </td>
                                <td style="text-align: center;">
                                    @if ($currentRole === 'admin')
                                        <span style="background-color: #18181b; color: #ffffff; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Admin
                                        </span>
                                    @elseif ($currentRole === 'kasir')
                                        <span style="background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Kasir
                                        </span>
                                    @else
                                        <span style="background-color: #f4f4f5; color: #52525b; border: 1px solid #e4e4e7; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            Member
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('users.updateRole', $user->id) }}" method="POST" style="display: flex; align-items: center; gap: 6px;">
                                        @csrf
                                        @method('PUT')
                                        <select name="role" style="padding: 5px 10px !important; font-size: 12px !important;">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->name }}" {{ $currentRole === $role->name ? 'selected' : '' }}>
                                                    {{ strtoupper($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" 
                                                style="background-color: #ffffff; color: #18181b; border: 1px solid #d6d3d1; padding: 5px 12px; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td style="text-align: right;">
                                    @if ($user->id !== Auth::id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    style="background-color: #fff1f2; color: #be123c; border: 1px solid #fecdd3; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size: 12px; color: #a8a29e;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>