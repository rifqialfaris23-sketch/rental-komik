<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comic;
use App\Models\Member;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Dummy Koleksi Komik
        $comics = [
            [
                'judul' => 'One Piece',
                'pengarang' => 'Eiichiro Oda',
                'volume' => 106,
                'stok' => 5,
                'harga_sewa' => 5000,
            ],
            [
                'judul' => 'Jujutsu Kaisen',
                'pengarang' => 'Gege Akutami',
                'volume' => 24,
                'stok' => 4,
                'harga_sewa' => 5000,
            ],
            [
                'judul' => 'Spy x Family',
                'pengarang' => 'Tatsuya Endo',
                'volume' => 12,
                'stok' => 6,
                'harga_sewa' => 4500,
            ],
            [
                'judul' => 'Chainsaw Man',
                'pengarang' => 'Tatsuki Fujimoto',
                'volume' => 15,
                'stok' => 3,
                'harga_sewa' => 5000,
            ],
            [
                'judul' => 'Frieren: Beyond Journey\'s End',
                'pengarang' => 'Kanehito Yamada',
                'volume' => 11,
                'stok' => 4,
                'harga_sewa' => 5500,
            ],
            [
                'judul' => 'Blue Lock',
                'pengarang' => 'Muneyuki Kaneshiro',
                'volume' => 22,
                'stok' => 5,
                'harga_sewa' => 4500,
            ],
        ];

        foreach ($comics as $comic) {
            Comic::firstOrCreate(
                ['judul' => $comic['judul'], 'volume' => $comic['volume']],
                $comic
            );
        }

        // 2. Data Dummy Member (Nama VTuber Indonesia)
        $members = [
            [
                'kode_member' => 'MBR-0001',
                'nama' => 'Kobo Kanaeru',
                'no_hp' => '081290011001',
                'alamat' => 'Jl. Pawang Hujan No. 12, Jakarta Selatan',
                'status' => 'aktif',
            ],
            [
                'kode_member' => 'MBR-0002',
                'nama' => 'Vestia Zeta',
                'no_hp' => '081290011002',
                'alamat' => 'Komplek Secret Archive Blok V-7, Tangerang Selatan',
                'status' => 'aktif',
            ],
            [
                'kode_member' => 'MBR-0003',
                'nama' => 'Kaela Kovalskia',
                'no_hp' => '081290011003',
                'alamat' => 'Jl. Pandai Besi No. 99, Bandung',
                'status' => 'aktif',
            ],
            [
                'kode_member' => 'MBR-0004',
                'nama' => 'Moona Hoshinova',
                'no_hp' => '081290011004',
                'alamat' => 'Perumahan Cahaya Bulan Blok M-3, Depok',
                'status' => 'aktif',
            ],
            [
                'kode_member' => 'MBR-0005',
                'nama' => 'Mythia Batford',
                'no_hp' => '081290011005',
                'alamat' => 'Jl. Kastil Kelelawar No. 8, Bogor',
                'status' => 'aktif',
            ],
            [
                'kode_member' => 'MBR-0006',
                'nama' => 'Kureiji Ollie',
                'no_hp' => '081290011006',
                'alamat' => 'Jl. Zombieland Raya No. 13, Bekasi',
                'status' => 'aktif',
            ],
            [
                'kode_member' => 'MBR-0007',
                'nama' => 'Mika Melatika',
                'no_hp' => '081290011007',
                'alamat' => 'Jl. Hantu Gentayangan No. 4, Jakarta Barat',
                'status' => 'nonaktif',
            ],
        ];

        foreach ($members as $member) {
            Member::firstOrCreate(
                ['kode_member' => $member['kode_member']],
                $member
            );
        }
    }
}