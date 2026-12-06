<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // READ: Menampilkan daftar seluruh member
    public function index()
    {
        $members = Member::latest()->get();
        return view('members.index', compact('members'));
    }

    // CREATE (Form): Menampilkan form pendaftaran member baru
    public function create()
    {
        // Generate kode member otomatis (contoh: MBR-0001)
        $lastMember = Member::latest('id')->first();
        $nextNumber = $lastMember ? $lastMember->id + 1 : 1;
        $kodeOtomatis = 'MBR-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('members.create', compact('kodeOtomatis'));
    }

    // CREATE (Proses): Menyimpan data member ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_member' => 'required|string|unique:members,kode_member',
            'nama'        => 'required|string|max:255',
            'no_hp'       => 'required|string|max:20',
            'alamat'      => 'required|string',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Data member berhasil didaftarkan.');
    }

    // UPDATE (Form): Menampilkan form edit data member
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // UPDATE (Proses): Memperbarui data member
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'kode_member' => 'required|string|unique:members,kode_member,' . $member->id,
            'nama'        => 'required|string|max:255',
            'no_hp'       => 'required|string|max:20',
            'alamat'      => 'required|string',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Data member berhasil diperbarui.');
    }

    // DELETE: Menghapus data member
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')->with('success', 'Data member berhasil dihapus.');
    }
}