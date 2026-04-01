@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section text-center position-relative mt-5">
        <div class="container position-relative z-1">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 mb-3 rounded-pill">
                <i class="bi bi-lightning-charge-fill me-1"></i> Perpustakaan Digital Polije PSDKU Sidoarjo
            </span>
            <h1 class="display-4 fw-bold mb-3">Temukan Buku Favoritmu</h1>
            <p class="lead mb-5 opacity-75">Jelajahi ribuan koleksi buku, jurnal, dan karya ilmiah dari perpustakaan Polije Kampus 4 Sidoarjo secara digital.</p>

            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <form class="search-box d-flex" action="{{ route('home') }}" method="GET">
                        @if($kategori ?? false)
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                        @endif
                        <input type="text" name="keyword" class="form-control" placeholder="Cari judul buku, pengarang, atau subjek..." value="{{ $keyword ?? '' }}">
                        <button class="btn btn-primary fw-medium" type="submit">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </form>
                </div>
            </div>

            <!-- Statistik Ringkas di Hero -->
            <div class="row justify-content-center mt-5 g-3">
                <div class="col-auto">
                    <div class="d-flex align-items-center gap-2 text-white">
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                            <i class="bi bi-journal-bookmark"></i>
                        </div>
                        <div class="text-start">
                            <h5 class="fw-bold mb-0">{{ $totalBuku ?? 0 }}</h5>
                            <small class="opacity-75" style="font-size:0.7rem;">Koleksi Buku</small>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="d-flex align-items-center gap-2 text-white">
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="text-start">
                            <h5 class="fw-bold mb-0">{{ $totalUser ?? 0 }}</h5>
                            <small class="opacity-75" style="font-size:0.7rem;">Anggota Aktif</small>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="d-flex align-items-center gap-2 text-white">
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <div class="text-start">
                            <h5 class="fw-bold mb-0">{{ $totalPeminjaman ?? 0 }}</h5>
                            <small class="opacity-75" style="font-size:0.7rem;">Total Peminjaman</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Meminjam Section -->
    <section id="informasi" class="container mb-5 pb-4">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Prosedur</h6>
            <h2 class="fw-bold">Cara Meminjam Buku</h2>
            <p class="text-muted col-md-6 mx-auto">Ikuti empat langkah mudah berikut untuk meminjam buku dari perpustakaan kami secara online.</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3 step-card">
                <div class="step-icon"><i class="bi bi-person-check"></i></div>
                <h5 class="fw-semibold">1. Login Akun</h5>
                <p class="text-muted small">Masuk menggunakan NIM/NIDN Anda yang terdaftar.</p>
            </div>
            <div class="col-md-3 step-card">
                <div class="step-icon"><i class="bi bi-search"></i></div>
                <h5 class="fw-semibold">2. Cari Buku</h5>
                <p class="text-muted small">Temukan buku yang Anda butuhkan melalui katalog.</p>
            </div>
            <div class="col-md-3 step-card">
                <div class="step-icon"><i class="bi bi-cart-plus"></i></div>
                <h5 class="fw-semibold">3. Klik Pinjam</h5>
                <p class="text-muted small">Ajukan peminjaman buku secara online melalui web.</p>
            </div>
            <div class="col-md-3 step-card">
                <div class="step-icon"><i class="bi bi-building-check"></i></div>
                <h5 class="fw-semibold">4. Ambil Fisik</h5>
                <p class="text-muted small">Ambil buku fisik di meja layanan sirkulasi perpustakaan.</p>
            </div>
        </div>
    </section>

    <!-- Katalog Buku Section -->
    <section id="katalog" class="container mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <h6 class="text-primary fw-bold text-uppercase">
                    {{ ($keyword ?? '') ? 'Hasil Pencarian' : 'Koleksi Terbaru' }}
                </h6>
                <h2 class="fw-bold mb-0">
                    {{ ($keyword ?? '') ? 'Pencarian: "' . $keyword . '"' : 'Katalog Buku' }}
                </h2>
            </div>
            @if($keyword ?? false)
                <a href="{{ route('home') }}" class="text-decoration-none fw-medium small">
                    <i class="bi bi-x-lg me-1"></i> Reset
                </a>
            @endif
        </div>

        <!-- Filter & Sorting -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
            <a href="{{ route('home', array_merge(request()->except('kategori'), ['kategori' => ''])) }}" class="filter-chip {{ !($kategori ?? '') ? 'active' : '' }}">
                Semua
            </a>
            @if(isset($daftarKategori))
                @foreach($daftarKategori as $kat)
                    <a href="{{ route('home', array_merge(request()->except('kategori'), ['kategori' => $kat])) }}" class="filter-chip {{ ($kategori ?? '') === $kat ? 'active' : '' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            @endif

            <div class="ms-auto">
                <select class="form-select form-select-sm" style="width: auto; border-radius: 50rem; font-size: 0.8rem;" onchange="window.location.href=this.value">
                    <option value="{{ route('home', array_merge(request()->except('sort'), ['sort' => 'terbaru'])) }}" {{ ($sort ?? '') === 'terbaru' || !($sort ?? '') ? 'selected' : '' }}>Terbaru</option>
                    <option value="{{ route('home', array_merge(request()->except('sort'), ['sort' => 'judul_asc'])) }}" {{ ($sort ?? '') === 'judul_asc' ? 'selected' : '' }}>Judul A-Z</option>
                    <option value="{{ route('home', array_merge(request()->except('sort'), ['sort' => 'judul_desc'])) }}" {{ ($sort ?? '') === 'judul_desc' ? 'selected' : '' }}>Judul Z-A</option>
                    <option value="{{ route('home', array_merge(request()->except('sort'), ['sort' => 'stok'])) }}" {{ ($sort ?? '') === 'stok' ? 'selected' : '' }}>Stok Terbanyak</option>
                </select>
            </div>
        </div>

        @if(isset($buku) && $buku->count() > 0)
            <div class="row g-4">
                @foreach($buku as $item)
                    @php
                        // Warna berbeda berdasarkan kategori
                        $kategoriColors = [
                            'Teknologi' => ['bg' => 'primary', 'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'],
                            'Pertanian' => ['bg' => 'success', 'gradient' => 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)'],
                            'Ekonomi'   => ['bg' => 'warning', 'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'],
                            'Kesehatan' => ['bg' => 'info',    'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)'],
                        ];
                        $catColor = $kategoriColors[$item->kategori] ?? ['bg' => 'secondary', 'gradient' => 'linear-gradient(135deg, #a8a8a8 0%, #636363 100%)'];
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card book-card shadow-sm h-100">
                            <a href="{{ route('buku.show', $item->id) }}" class="text-decoration-none">
                                @if($item->cover)
                                    <img src="{{ asset('uploads/covers/' . $item->cover) }}" class="card-img-top book-cover" alt="Cover {{ $item->judul }}">
                                @else
                                    {{-- Cover placeholder berwarna dengan inisial --}}
                                    <div class="book-cover d-flex flex-column align-items-center justify-content-center text-white position-relative" style="background: {{ $catColor['gradient'] }};">
                                        <i class="bi bi-journal-bookmark" style="font-size: 2.5rem; opacity: 0.4;"></i>
                                        <span class="fw-bold mt-2 px-3 text-center" style="font-size: 0.85rem; line-height: 1.3; opacity: 0.9;">{{ Str::limit($item->judul, 40) }}</span>
                                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-white bg-opacity-25 text-white" style="font-size: 0.65rem;">{{ $item->tahun_terbit }}</span>
                                    </div>
                                @endif
                            </a>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-{{ $catColor['bg'] }} bg-opacity-10 text-{{ $catColor['bg'] }} mb-2 align-self-start">{{ $item->kategori }}</span>
                                <a href="{{ route('buku.show', $item->id) }}" class="text-decoration-none text-dark">
                                    <h5 class="card-title">{{ $item->judul }}</h5>
                                </a>
                                <p class="card-text text-muted small mb-3">Oleh: {{ $item->pengarang }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    @if($item->stok > 0)
                                        <span class="small text-success fw-medium">
                                            <i class="bi bi-check-circle me-1"></i>Tersedia ({{ $item->stok }})
                                        </span>
                                        @auth
                                            @if(Auth::user()->role === 'user')
                                                <button type="button" class="btn btn-sm btn-primary btn-custom" onclick="openPinjamModal({{ $item->id }}, '{{ addslashes($item->judul) }}', '{{ addslashes($item->pengarang) }}')">
                                                    Pinjam
                                                </button>
                                            @endif
                                        @else
                                            <button class="btn btn-sm btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#loginModal">Pinjam</button>
                                        @endauth
                                    @else
                                        <span class="small text-danger fw-medium">
                                            <i class="bi bi-x-circle me-1"></i>Dipinjam
                                        </span>
                                        <button class="btn btn-sm btn-secondary btn-custom" disabled>Habis</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $buku->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">
                    {{ ($keyword ?? '') ? 'Tidak ada buku yang ditemukan untuk pencarian "' . $keyword . '".' : 'Belum ada koleksi buku.' }}
                </p>
                @if($keyword ?? false)
                    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-custom">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                    </a>
                @endif
            </div>
        @endif
    </section>
@endsection