<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan katalog buku dengan filter, sorting, dan pagination.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $kategori = $request->input('kategori');
        $sort = $request->input('sort', 'terbaru');

        $buku = Buku::cari($keyword)
            ->kategori($kategori)
            ->urutkan($sort)
            ->paginate(12)
            ->withQueryString();

        $daftarKategori = Buku::daftarKategori();

        // Statistik untuk hero section
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'user')->count();
        $totalPeminjaman = TransaksiPeminjaman::count();

        return view('home', compact(
            'buku', 'keyword', 'kategori', 'sort', 'daftarKategori',
            'totalBuku', 'totalUser', 'totalPeminjaman'
        ));
    }

    /**
     * Menampilkan detail buku.
     */
    public function show($id)
    {
        $buku = Buku::findOrFail($id);

        // Buku terkait (kategori sama, bukan buku ini sendiri)
        $bukuTerkait = Buku::where('kategori', $buku->kategori)
            ->where('id', '!=', $buku->id)
            ->limit(4)
            ->get();

        return view('buku.show', compact('buku', 'bukuTerkait'));
    }
}
