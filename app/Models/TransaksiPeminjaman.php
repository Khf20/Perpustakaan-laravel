<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPeminjaman extends Model
{
    /**
     * Nama tabel yang digunakan oleh model.
     */
    protected $table = 'transaksi_peminjaman';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_deadline',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_kembali' => 'date',
            'tanggal_deadline' => 'date',
        ];
    }

    /**
     * Relasi: Transaksi dimiliki oleh seorang User.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Transaksi terkait dengan satu Buku.
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    /**
     * Cek apakah peminjaman sudah melewati deadline.
     */
    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tanggal_deadline
            && now()->greaterThan($this->tanggal_deadline);
    }

    /**
     * Hitung sisa hari sebelum deadline.
     * Negatif = sudah terlambat.
     */
    public function sisaHari(): int
    {
        if (!$this->tanggal_deadline) {
            return 0;
        }
        return (int) now()->startOfDay()->diffInDays($this->tanggal_deadline, false);
    }
}
