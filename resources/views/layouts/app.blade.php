<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* 1. Base & Tipografi Editorial */
        body {
body {
            background-color: #f5f5f4 !important;
            background-image: radial-gradient(#d6d3d1 1px, transparent 1px) !important;
            background-size: 20px 20px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            color: #18181b;
            -webkit-font-smoothing: antialiased;
        }
        }

        /* Sembunyikan teks nyasar di atas navbar jika ada */
        body > div > nav + header + main, body > nav { position: relative; }

        /* 2. Navbar Clean Dark Ink (Hitam Arang Tajam) */
        nav.bg-white {
            background-color: #18181b !important;
            border-bottom: 1px solid #27272a !important;
            box-shadow: none !important;
        }
        /* Logo Laravel jadi putih terang */
        nav.bg-white svg {
            color: #f43f5e !important;
            fill: currentColor;
        }
        /* Link Menu Navigasi */
        nav.bg-white .hidden a {
            color: #a1a1aa !important;
            font-size: 14px;
            font-weight: 500;
            border-bottom-width: 2px !important;
            padding-top: 4px;
        }
        nav.bg-white .hidden a:hover {
            color: #ffffff !important;
            border-color: #52525b !important;
        }
        /* Menu yang sedang aktif (garis bawah merah aksen) */
        nav.bg-white .hidden a.border-indigo-400 {
            color: #ffffff !important;
            border-color: #f43f5e !important;
            font-weight: 600;
        }

        /* Perbaikan Tombol Dropdown User di Kanan Atas */
        nav.bg-white .sm\:flex.sm\:items-center button {
            background-color: #27272a !important;
            color: #f4f4f5 !important;
            border: 1px solid #3f3f46 !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
        }
        nav.bg-white .sm\:flex.sm\:items-center button:hover {
            background-color: #3f3f46 !important;
        }
        /* Isi Dropdown saat diklik */
        nav.bg-white .rounded-md.ring-1 {
            background-color: #ffffff !important;
            border: 1px solid #e4e4e7 !important;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important;
        }
        nav.bg-white .rounded-md.ring-1 a,
        nav.bg-white .rounded-md.ring-1 button {
            background-color: transparent !important;
            color: #18181b !important;
            border: none !important;
        }
        nav.bg-white .rounded-md.ring-1 a:hover,
        nav.bg-white .rounded-md.ring-1 button:hover {
            background-color: #f4f4f5 !important;
        }

        /* 3. Header Judul Halaman (Minimalis & Tajam) */
        header.bg-white {
            background-color: #fafaf9 !important;
            border-bottom: 1px solid #e7e5e4 !important;
            box-shadow: none !important;
        }
        header h2 {
            color: #18181b !important;
            font-size: 20px !important;
            font-weight: 800 !important;
            letter-spacing: -0.025em;
        }

        /* 4. Kartu Konten (Flat dengan Border Presisi ala Aplikasi Modern) */
        .bg-white.overflow-hidden.shadow-sm {
            background-color: #ffffff !important;
            border-radius: 10px !important;
            border: 1px solid #e7e5e4 !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03) !important;
        }

        /* 5. Tabel Modern Minimalis (Tanpa Header Ungu Norak) */
        table {
            width: 100%;
            border-collapse: collapse !important;
            border: 1px solid #e7e5e4 !important;
            border-radius: 8px;
            overflow: hidden;
        }
        table thead {
            background-color: #fafaf9 !important;
            border-bottom: 1px solid #e7e5e4 !important;
        }
        table thead th {
            color: #57534e !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 12px 16px !important;
            border: none !important;
        }
        table tbody tr {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f5f5f4 !important;
            transition: background-color 0.12s ease;
        }
        table tbody tr:hover {
            background-color: #fafaf9 !important;
        }
        table tbody td {
            color: #292524 !important;
            font-size: 14px !important;
            padding: 14px 16px !important;
            border: none !important;
        }

        /* 6. Input Form Clean */
        input[type="text"], input[type="number"], input[type="email"], input[type="date"], select, textarea {
            background-color: #ffffff !important;
            border: 1px solid #d6d3d1 !important;
            border-radius: 6px !important;
            padding: 8px 12px !important;
            font-size: 14px !important;
            color: #18181b !important;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #18181b !important;
            box-shadow: 0 0 0 2px rgba(24, 24, 27, 0.1) !important;
            outline: none !important;
        }

        /* 7. Alert / Notifikasi */
        .bg-green-100 {
            background-color: #f0fdf4 !important;
            border: 1px solid #bbf7d0 !important;
            border-left: 4px solid #16a34a !important;
            color: #166534 !important;
            border-radius: 8px !important;
            font-size: 14px;
            font-weight: 500;
        }
    </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
