@extends('layouts.admin')

@section('page-title', 'Tambah Buku')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('admin.buku.index') }}" class="text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Buku
                </a>
            </div>

            <div class="card shadow-sm" style="border-radius: 1rem; border: none;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Tambah Buku Baru</h5>

                    <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label small fw-medium">Judul Buku</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul buku" required>
                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pengarang" class="form-label small fw-medium">Pengarang</label>
                            <input type="text" class="form-control @error('pengarang') is-invalid @enderror" id="pengarang" name="pengarang" value="{{ old('pengarang') }}" placeholder="Nama pengarang" required>
                            @error('pengarang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="penerbit" class="form-label small fw-medium">Penerbit</label>
                                <input type="text" class="form-control @error('penerbit') is-invalid @enderror" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" placeholder="Nama penerbit" required>
                                @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahun_terbit" class="form-label small fw-medium">Tahun Terbit</label>
                                <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="2024" required>
                                @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label small fw-medium">Kategori</label>
                                <input type="text" class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Teknologi" required>
                                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label small fw-medium">Stok</label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="cover" class="form-label small fw-medium">Cover Buku (opsional)</label>
                            <input type="file" class="form-control @error('cover') is-invalid @enderror" id="cover" name="cover" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2MB.</div>
                            @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-custom w-100 py-2">
                            <i class="bi bi-plus-lg me-1"></i> Simpan Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
