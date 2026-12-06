<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat 3 Role (Admin, Kasir, Member)
        $roleAdmin  = Role::firstOrCreate(['name' => 'admin']);
        $roleKasir  = Role::firstOrCreate(['name' => 'kasir']);
        $roleMember = Role::firstOrCreate(['name' => 'member']);

        // 2. Membuat Akun Default untuk Role ADMIN
        $admin = User::firstOrCreate(
            ['email' => 'admin@rental.com'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->assignRole($roleAdmin);

        // 3. Membuat Akun Default untuk Role KASIR
        $kasir = User::firstOrCreate(
            ['email' => 'kasir@rental.com'],
            [
                'name' => 'Petugas Kasir',
                'password' => Hash::make('password123'),
            ]
        );
        $kasir->assignRole($roleKasir);

        // 4. Membuat Akun Default untuk Role MEMBER
        $member = User::firstOrCreate(
            ['email' => 'member@rental.com'],
            [
                'name' => 'Member Pelanggan',
                'password' => Hash::make('password123'),
            ]
        );
        $member->assignRole($roleMember);
    }
}