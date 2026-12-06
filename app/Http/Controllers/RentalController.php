<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Member;
use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RentalController extends Controller
{
    // READ: Menampilkan seluruh daftar transaksi rental
    public function index()
    {
        $rentals = Rental::with(['member', 'comic', 'user'])->latest()->get();
        return view('rentals.index', compact('rentals'));
    }

    // CREATE (Form): Menampilkan form transaksi peminjaman baru
    public function create()
    {
        $members = Member::where('status', 'aktif')->orderBy('nama')->get();
        $comics  = Comic::where('stok', '>', 0)->orderBy('judul')->get();

        return view('rentals.create', compact('members', 'comics'));
    }

    // CREATE (Proses): Simpan transaksi & potong stok otomatis
    public function store(Request $request)
    {
        $request->validate([
            'member_id'               => 'required|exists:members,id',
            'comic_id'                => 'required|exists:comics,id',
            'tanggal_pinjam'          => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $comic = Comic::findOrFail($request->comic_id);

        if ($comic->stok < 1) {
            return back()->with('error', 'Stok komik sedang habis!');
        }

        // Hitung selisih hari sewa (minimal 1 hari)
        $tglPinjam  = Carbon::parse($request->tanggal_pinjam);
        $tglRencana = Carbon::parse($request->tanggal_kembali_rencana);
        $lamaHari   = max(1, $tglPinjam->diffInDays($tglRencana));

        $totalBayar = $comic->harga_sewa * $lamaHari;

        Rental::create([
            'member_id'               => $request->member_id,
            'comic_id'                => $request->comic_id,
            'user_id'                 => Auth::id(),
            'tanggal_pinjam'          => $request->tanggal_pinjam,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'total_bayar'             => $totalBayar,
            'denda'                   => 0,
            'status'                  => 'dipinjam',
        ]);

        // Kurangi stok komik
        $comic->decrement('stok');

        return redirect()->route('rentals.index')->with('success', 'Transaksi peminjaman berhasil dicatat & stok komik berkurang.');
    }

    // UPDATE (Proses Pengembalian): Hitung denda keterlambatan & kembalikan stok
    public function kembalikan(Rental $rental)
    {
        if ($rental->status === 'kembali') {
            return back();
        }

        $hariIni    = Carbon::today();
        $tglRencana = Carbon::parse($rental->tanggal_kembali_rencana);

        // Hitung denda jika hari ini melewati batas tanggal kembali rencana (Rp 2.000/hari)
        $denda = 0;
        if ($hariIni->gt($tglRencana)) {
            $hariTelat = $tglRencana->diffInDays($hariIni);
            $denda     = $hariTelat * 2000;
        }

        $rental->update([
            'tanggal_kembali_aktual' => $hariIni->toDateString(),
            'denda'                  => $denda,
            'status'                 => 'kembali',
        ]);

        // Tambah kembali stok komik
        $rental->comic->increment('stok');

        $pesan = $denda > 0
            ? 'Komik dikembalikan dengan denda keterlambatan Rp ' . number_format($denda, 0, ',', '.')
            : 'Komik berhasil dikembalikan tepat waktu tanpa denda.';

        return redirect()->route('rentals.index')->with('success', $pesan);
    }

    // DELETE: Menghapus data transaksi (pulihkan stok jika status masih dipinjam)
    public function destroy(Rental $rental)
    {
        if ($rental->status === 'dipinjam') {
            $rental->comic->increment('stok');
        }

        $rental->delete();

        return redirect()->route('rentals.index')->with('success', 'Data transaksi berhasil dihapus.');
    }

    // READ (Khusus Role Member): Melihat daftar riwayat peminjaman
    public function riwayatMember()
    {
        $rentals = Rental::with(['member', 'comic'])->latest()->get();
        return view('rentals.riwayat', compact('rentals'));
    }
}