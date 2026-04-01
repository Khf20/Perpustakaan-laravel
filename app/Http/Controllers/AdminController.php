<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\TransaksiPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin.
     */
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalDipinjam = TransaksiPeminjaman::where('status', 'dipinjam')->count();
        $totalDikembalikan = TransaksiPeminjaman::where('status', 'dikembalikan')->count();
        $totalTerlambat = TransaksiPeminjaman::where('status', 'dipinjam')
            ->whereNotNull('tanggal_deadline')
            ->where('tanggal_deadline', '<', now())
            ->count();

        // 5 peminjaman terbaru
        $transaksiTerbaru = TransaksiPeminjaman::with(['user', 'buku'])
            ->latest()
            ->limit(5)
            ->get();

        // ========== DATA CHART: Peminjaman per bulan (6 bulan terakhir) ==========
        $chartData = TransaksiPeminjaman::select(
                DB::raw("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan"),
                DB::raw("COUNT(*) as total_pinjam"),
                DB::raw("SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) as total_kembali")
            )
            ->where('tanggal_pinjam', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Lengkapi bulan yang mungkin kosong
        $chartLabels = [];
        $chartPinjam = [];
        $chartKembali = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i)->format('Y-m');
            $label = now()->subMonths($i)->translatedFormat('M Y');
            $chartLabels[] = $label;
            $data = $chartData->firstWhere('bulan', $bulan);
            $chartPinjam[] = $data ? $data->total_pinjam : 0;
            $chartKembali[] = $data ? $data->total_kembali : 0;
        }

        // ========== NOTIFIKASI: Buku terlambat & hampir deadline ==========
        $notifTerlambat = TransaksiPeminjaman::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_deadline')
            ->where('tanggal_deadline', '<', now())
            ->latest()
            ->limit(10)
            ->get();

        $notifHampirDeadline = TransaksiPeminjaman::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_deadline')
            ->whereBetween('tanggal_deadline', [now(), now()->addDays(2)])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalDipinjam', 'totalDikembalikan', 'totalTerlambat',
            'transaksiTerbaru', 'chartLabels', 'chartPinjam', 'chartKembali',
            'notifTerlambat', 'notifHampirDeadline'
        ));
    }

    // ================================================================
    // CRUD BUKU
    // ================================================================

    /**
     * Menampilkan daftar semua buku (admin) dengan pagination.
     */
    public function indexBuku(Request $request)
    {
        $keyword = $request->input('keyword');

        $buku = Buku::when($keyword, function ($query) use ($keyword) {
                $query->where('judul', 'LIKE', "%{$keyword}%")
                      ->orWhere('pengarang', 'LIKE', "%{$keyword}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.buku.index', compact('buku', 'keyword'));
    }

    /**
     * Menampilkan form tambah buku.
     */
    public function createBuku()
    {
        return view('admin.buku.create');
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function storeBuku(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'judul.required' => 'Judul buku wajib diisi.',
            'pengarang.required' => 'Nama pengarang wajib diisi.',
            'penerbit.required' => 'Nama penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit.',
            'kategori.required' => 'Kategori wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'cover.image' => 'Cover harus berupa file gambar.',
            'cover.max' => 'Ukuran cover maksimal 2MB.',
        ]);

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $validated['cover'] = $filename;
        }

        Buku::create($validated);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit buku.
     */
    public function editBuku($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    /**
     * Mengupdate data buku.
     */
    public function updateBuku(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover && file_exists(public_path('uploads/covers/' . $buku->cover))) {
                unlink(public_path('uploads/covers/' . $buku->cover));
            }
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $validated['cover'] = $filename;
        }

        $buku->update($validated);

        return redirect()->route('admin.buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus data buku.
     */
    public function destroyBuku($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && file_exists(public_path('uploads/covers/' . $buku->cover))) {
            unlink(public_path('uploads/covers/' . $buku->cover));
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus!');
    }

    // ================================================================
    // LAPORAN & PENGEMBALIAN
    // ================================================================

    /**
     * Menampilkan laporan transaksi yang sedang dipinjam dengan pagination.
     */
    public function laporan()
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->latest()
            ->paginate(15);

        return view('admin.laporan', compact('transaksi'));
    }

    /**
     * Proses pengembalian buku.
     */
    public function kembalikanBuku($id_transaksi)
    {
        try {
            DB::transaction(function () use ($id_transaksi) {
                $transaksi = TransaksiPeminjaman::lockForUpdate()->findOrFail($id_transaksi);

                if ($transaksi->status === 'dikembalikan') {
                    throw new \Exception('Buku ini sudah dikembalikan sebelumnya.');
                }

                $transaksi->update([
                    'status' => 'dikembalikan',
                    'tanggal_kembali' => now(),
                ]);

                $buku = Buku::lockForUpdate()->findOrFail($transaksi->buku_id);
                $buku->increment('stok');
            });

            return back()->with('success', 'Buku berhasil dikembalikan! Stok telah diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
