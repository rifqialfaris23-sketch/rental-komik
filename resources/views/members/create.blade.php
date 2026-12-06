<x-app-layout>
    <x-slot name="header">
        <h2>Pendaftaran Member Baru</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm p-6">
                <form action="{{ route('members.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-bold mb-2" style="color: #18181b;">Kode Member</label>
                            <input type="text" name="kode_member" value="{{ old('kode_member', $kodeOtomatis) }}" readonly
                                   style="background-color: #f5f5f4 !important; font-family: 'JetBrains Mono', monospace; font-weight: 600;" class="w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2" style="color: #18181b;">Status Keanggotaan</label>
                            <select name="status" class="w-full" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-bold mb-2" style="color: #18181b;">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required class="w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2" style="color: #18181b;">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required class="w-full">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold mb-2" style="color: #18181b;">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" placeholder="Masukkan alamat domisili member..." required class="w-full">{{ old('alamat') }}</textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 8px; border-top: 1px solid #e7e5e4; padding-top: 16px;">
                        <a href="{{ route('members.index') }}" 
                           style="background-color: #ffffff; color: #18181b; border: 1px solid #d6d3d1; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 13px; text-decoration: none;">
                            Batal
                        </a>
                        <button type="submit" 
                                style="background-color: #18181b; color: #ffffff; padding: 8px 18px; border-radius: 6px; font-weight: 600; font-size: 13px; border: none; cursor: pointer;">
                            Simpan Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>