<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use Illuminate\Http\Request;

class ComicController extends Controller
{
    // READ: Menampilkan daftar komik untuk Admin & Kasir
    public function index()
    {
        $comics = Comic::latest()->get();
        return view('comics.index', compact('comics'));
    }

    // CREATE (Form): Menampilkan form tambah komik
    public function create()
    {
        return view('comics.create');
    }

    // CREATE (Proses): Menyimpan data komik baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:255',
            'pengarang'  => 'required|string|max:255',
            'volume'     => 'required|integer|min:1',
            'stok'       => 'required|integer|min:0',
            'harga_sewa' => 'required|integer|min:0',
        ]);

        Comic::create($validated);

        return redirect()->route('comics.index')->with('success', 'Data komik berhasil ditambahkan!');
    }

    // UPDATE (Form): Menampilkan form edit komik
    public function edit(Comic $comic)
    {
        return view('comics.edit', compact('comic'));
    }

    // UPDATE (Proses): Memperbarui data komik di database
    // UPDATE (Proses): Memperbarui data komik di database
    public function update(Request $request, Comic $comic)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:255',
            'pengarang'  => 'required|string|max:255',
            'volume'     => 'required|integer|min:1',
            'stok'       => 'required|integer|min:0',
            'harga_sewa' => 'required|integer|min:0',
        ]);

        $comic->update($validated);

        return redirect()->route('comics.index')->with('success', 'Data komik berhasil diperbarui!');
    }

    // DELETE: Menghapus data komik
    public function destroy(Comic $comic)
    {
        $comic->delete();

        return redirect()->route('comics.index')->with('success', 'Data komik berhasil dihapus!');
    }

    // READ (Khusus Role Member): Melihat katalog komik tanpa tombol Edit/Hapus
    public function katalogMember()
    {
        $comics = Comic::where('stok', '>', 0)->latest()->get();
        return view('comics.katalog', compact('comics'));
    }
}