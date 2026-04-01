@extends('layouts.admin')

@section('page-title', 'Laporan Peminjaman')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Peminjaman Aktif</h4>
            <p class="text-muted small mb-0">Menampilkan {{ $transaksi->total() }} transaksi yang masih dipinjam.</p>
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 1rem; border: none;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 50px;">No</th>
                            <th>Peminjam</th>
                            <th>NIM</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $index => $item)
                        <tr class="{{ $item->isTerlambat() ? 'table-danger table-active' : '' }}">
                            <td class="ps-4 text-muted">{{ $transaksi->firstItem() + $index }}</td>
                            <td class="fw-medium">{{ $item->user->name }}</td>
                            <td class="text-muted small">{{ $item->user->nim }}</td>
                            <td>{{ Str::limit($item->buku->judul, 30) }}</td>
                            <td class="text-muted small">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="small">
                                @if($item->tanggal_deadline)
                                    <span class="{{ $item->isTerlambat() ? 'text-danger fw-bold' : 'text-muted' }}">
                                        {{ $item->tanggal_deadline->format('d M Y') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($item->isTerlambat())
                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Terlambat {{ abs($item->sisaHari()) }}h
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-clock me-1"></i>Sisa {{ $item->sisaHari() }}h
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <form action="{{ route('admin.kembalikan', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success btn-custom">
                                        <i class="bi bi-check-lg me-1"></i> Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-emoji-smile" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Tidak ada buku yang sedang dipinjam.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $transaksi->links('pagination::bootstrap-5') }}
    </div>
@endsection
