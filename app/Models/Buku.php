<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    /**
     * Nama tabel yang digunakan oleh model.
     */
    protected $table = 'buku';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'stok',
        'cover',
    ];

    /**
     * Relasi: Buku memiliki banyak transaksi peminjaman.
     */
    public function transaksiPeminjaman()
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'buku_id');
    }

    /**
     * Scope: Filter berdasarkan kategori.
     */
    public function scopeKategori($query, $kategori)
    {
        if ($kategori) {
            return $query->where('kategori', $kategori);
        }
        return $query;
    }

    /**
     * Scope: Pencarian berdasarkan keyword.
     */
    public function scopeCari($query, $keyword)
    {
        if ($keyword) {
            return $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'LIKE', "%{$keyword}%")
                  ->orWhere('pengarang', 'LIKE', "%{$keyword}%")
                  ->orWhere('kategori', 'LIKE', "%{$keyword}%");
            });
        }
        return $query;
    }

    /**
     * Scope: Sorting.
     */
    public function scopeUrutkan($query, $sort)
    {
        return match ($sort) {
            'judul_asc' => $query->orderBy('judul', 'asc'),
            'judul_desc' => $query->orderBy('judul', 'desc'),
            'stok' => $query->orderBy('stok', 'desc'),
            'terlama' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('created_at', 'desc'), // terbaru
        };
    }

    /**
     * Ambil daftar kategori unik.
     */
    public static function daftarKategori()
    {
        return self::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
    }
}
