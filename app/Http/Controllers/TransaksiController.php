<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\TransaksiPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Proses peminjaman buku.
     * Menggunakan DB Transaction + deadline 7 hari.
     */
    public function pinjam($id_buku)
    {
        $user = Auth::user();

        // Cek apakah user sudah meminjam buku yang sama dan belum dikembalikan
        $sudahPinjam = TransaksiPeminjaman::where('user_id', $user->id)
            ->where('buku_id', $id_buku)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Anda sudah meminjam buku ini dan belum mengembalikannya.');
        }

        try {
            DB::transaction(function () use ($id_buku, $user) {
                // Lock baris buku untuk update agar tidak race condition
                $buku = Buku::lockForUpdate()->findOrFail($id_buku);

                if ($buku->stok <= 0) {
                    throw new \Exception('Stok buku habis, tidak dapat meminjam.');
                }

                // Insert transaksi peminjaman dengan deadline 7 hari
                TransaksiPeminjaman::create([
                    'user_id' => $user->id,
                    'buku_id' => $buku->id,
                    'tanggal_pinjam' => now(),
                    'tanggal_deadline' => now()->addDays(7),
                    'tanggal_kembali' => null,
                    'status' => 'dipinjam',
                ]);

                // Kurangi stok buku
                $buku->decrement('stok');
            });

            return back()->with('success', 'Buku berhasil dipinjam! Batas waktu pengembalian: ' . now()->addDays(7)->format('d M Y'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Menampilkan riwayat peminjaman user yang sedang login.
     */
    public function riwayat()
    {
        $user = Auth::user();

        $transaksi = TransaksiPeminjaman::with('buku')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('user.riwayat', compact('transaksi'));
    }
}
