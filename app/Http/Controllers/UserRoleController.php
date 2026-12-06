<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    // READ: Menampilkan seluruh akun pengguna beserta role aktifnya
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        $roles = Role::all();

        return view('users.index', compact('users', 'roles'));
    }

    // CREATE: Admin membuat akun pengguna baru dan langsung menetapkan role-nya
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'Akun pengguna baru & hak akses berhasil ditambahkan.');
    }

    // UPDATE (RBAC): Mengubah role pengguna secara dinamis
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        // Cegah admin menurunkan role akunnya sendiri agar tidak terkunci keluar
        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return back()->with('error', 'Tidak dapat mengubah role akun Admin yang sedang Anda gunakan.');
        }

        // syncRoles mengganti role lama dengan role baru yang dipilih
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', "Hak akses untuk {$user->name} berhasil diubah menjadi " . strtoupper($request->role) . ".");
    }

    // DELETE: Menghapus akun pengguna
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}