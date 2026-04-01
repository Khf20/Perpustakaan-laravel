@extends('layouts.admin')

@section('page-title', 'Kelola Buku')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Buku</h4>
            <p class="text-muted small mb-0">Total: {{ $buku->total() }} buku</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.buku.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari buku..." value="{{ $keyword ?? '' }}" style="width: 200px; border-radius: 50rem;">
                <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius: 50rem;">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-custom btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </a>
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 1rem; border: none;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 50px;">No</th>
                            <th style="width: 60px;">Cover</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $index => $item)
                        <tr>
                            <td class="ps-4 text-muted">{{ $buku->firstItem() + $index }}</td>
                            <td>
                                @if($item->cover)
                                    <img src="{{ asset('uploads/covers/' . $item->cover) }}" alt="Cover" class="rounded" style="width: 40px; height: 55px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 55px;">
                                        <i class="bi bi-image text-muted small"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-medium">{{ Str::limit($item->judul, 40) }}</td>
                            <td class="text-muted small">{{ $item->pengarang }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $item->kategori }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $item->stok }}</span>
                            </td>
                            <td class="text-center pe-4">
                                <a href="{{ route('admin.buku.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Belum ada data buku.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $buku->links('pagination::bootstrap-5') }}
    </div>
@endsection
