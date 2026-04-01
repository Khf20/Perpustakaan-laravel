@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 100px; margin-bottom: 2rem;">
    <div class="mb-4">
        <h6 class="text-primary fw-bold text-uppercase">Akun Saya</h6>
        <h2 class="fw-bold">Riwayat Peminjaman</h2>
        <p class="text-muted">Berikut adalah daftar buku yang pernah dan sedang Anda pinjam.</p>
    </div>

    @if($transaksi->count() > 0)
        <div class="row g-4">
            @foreach($transaksi as $item)
                <div class="col-12">
                    <div class="card shadow-sm" style="border-radius: 1rem; border: none; overflow: hidden;">
                        <div class="card-body p-0">
                            <div class="row g-0">
                                <!-- Cover -->
                                <div class="col-auto d-none d-md-block">
                                    @if($item->buku && $item->buku->cover)
                                        <img src="{{ asset('uploads/covers/' . $item->buku->cover) }}" alt="Cover" style="width: 100px; height: 140px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 100px; height: 140px;">
                                            <i class="bi bi-book text-muted" style="font-size: 2rem;"></i>
                                        </div>
                                    @endif
                                </div>
                                <!-- Info -->
                                <div class="col p-3 p-md-4 d-flex flex-column justify-content-center">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        @if($item->status === 'dipinjam')
                                            @if($item->isTerlambat())
                                                <span class="badge bg-danger bg-opacity-10 text-danger">
                                                    <i class="bi bi-exclamation-triangle me-1"></i>Terlambat ({{ abs($item->sisaHari()) }} hari)
                                                </span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-10 text-warning">
                                                    <i class="bi bi-clock me-1"></i>Dipinjam (sisa {{ $item->sisaHari() }} hari)
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success">
                                                <i class="bi bi-check-circle me-1"></i>Dikembalikan
                                            </span>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold mb-1">{{ $item->buku->judul ?? 'Buku tidak ditemukan' }}</h6>
                                    <p class="text-muted small mb-2">{{ $item->buku->pengarang ?? '-' }}</p>
                                    <div class="d-flex flex-wrap gap-3 small text-muted">
                                        <span><i class="bi bi-calendar-event me-1"></i>Pinjam: {{ $item->tanggal_pinjam->format('d M Y') }}</span>
                                        <span><i class="bi bi-calendar-x me-1"></i>Deadline: {{ $item->tanggal_deadline ? $item->tanggal_deadline->format('d M Y') : '-' }}</span>
                                        @if($item->tanggal_kembali)
                                            <span><i class="bi bi-calendar-check me-1"></i>Kembali: {{ $item->tanggal_kembali->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $transaksi->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-clock-history text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">Anda belum pernah meminjam buku.</p>
            <a href="{{ route('home') }}#katalog" class="btn btn-primary btn-custom">
                <i class="bi bi-search me-1"></i> Jelajahi Katalog
            </a>
        </div>
    @endif
</div>
@endsection
