<x-app-layout>
    <x-slot name="header">
        <h2>Ringkasan Sistem</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm p-8" style="border-left: 4px solid #18181b !important;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <p style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #f43f5e; margin-bottom: 4px;">
                            Sistem Informasi Rental Komik
                        </p>
                        <h3 style="font-size: 24px; font-weight: 800; color: #18181b; margin-bottom: 6px;">
                            Halo, {{ Auth::user()->name }}
                        </h3>
                        <p style="color: #57534e; font-size: 14px;">
                            Gunakan menu navigasi di atas untuk mengelola inventaris komik, keanggotaan, dan sirkulasi peminjaman.
                        </p>
                    </div>
                    <div style="background-color: #fafaf9; border: 1px solid #e7e5e4; padding: 10px 16px; border-radius: 8px; text-align: right;">
                        <span style="display: block; font-size: 11px; color: #78716c; text-transform: uppercase; font-weight: 600;">Hak Akses Aktif</span>
                        <span style="font-family: 'JetBrains Mono', monospace; font-size: 14px; font-weight: 700; color: #18181b; text-transform: uppercase;">
                            {{ Auth::user()->getRoleNames()->first() ?? 'User' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>