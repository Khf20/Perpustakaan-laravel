@extends('layouts.app')

@section('content')
@php
    $kategoriColors = [
        'Teknologi' => ['bg' => 'primary', 'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'],
        'Pertanian' => ['bg' => 'success', 'gradient' => 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)'],
        'Ekonomi'   => ['bg' => 'warning', 'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'],
        'Kesehatan' => ['bg' => 'info',    'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)'],
    ];
    $catColor = $kategoriColors[$buku->kategori] ?? ['bg' => 'secondary', 'gradient' => 'linear-gradient(135deg, #a8a8a8 0%, #636363 100%)'];
@endphp
<div class="container" style="margin-top: 100px; margin-bottom: 2rem;">
    <div class="mb-4">
        <a href="{{ route('home') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="row g-4">
        <!-- Cover -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm" style="border-radius: 1rem; border: none; overflow: hidden;">
                @if($buku->cover)
                    <img src="{{ asset('uploads/covers/' . $buku->cover) }}" class="card-img-top" alt="Cover {{ $buku->judul }}" style="width: 100%; height: 350px; object-fit: cover;">
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center text-white" style="height: 350px; background: {{ $catColor['gradient'] }};">
                        <i class="bi bi-journal-bookmark" style="font-size: 3.5rem; opacity: 0.4;"></i>
                        <span class="fw-bold mt-2 px-4 text-center" style="font-size: 1rem; line-height: 1.4; opacity: 0.9;">{{ Str::limit($buku->judul, 50) }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Detail -->
        <div class="col-md-8 col-lg-9">
            <span class="badge bg-{{ $catColor['bg'] }} bg-opacity-10 text-{{ $catColor['bg'] }} mb-2">{{ $buku->kategori }}</span>
            <h2 class="fw-bold mb-2">{{ $buku->judul }}</h2>
            <p class="text-muted mb-4">Oleh: {{ $buku->pengarang }}</p>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="bg-light rounded p-3 text-center">
                        <small class="text-muted d-block">Penerbit</small>
                        <strong class="small">{{ $buku->penerbit }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-light rounded p-3 text-center">
                        <small class="text-muted d-block">Tahun Terbit</small>
                        <strong class="small">{{ $buku->tahun_terbit }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-light rounded p-3 text-center">
                        <small class="text-muted d-block">Kategori</small>
                        <strong class="small">{{ $buku->kategori }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-light rounded p-3 text-center">
                        <small class="text-muted d-block">Stok</small>
                        <strong class="small {{ $buku->stok > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $buku->stok > 0 ? $buku->stok . ' tersedia' : 'Habis' }}
                        </strong>
                    </div>
                </div>
            </div>

            @if($buku->stok > 0)
                @auth
                    @if(Auth::user()->role === 'user')
                        <button type="button" class="btn btn-primary btn-custom btn-lg px-4" onclick="openPinjamModal({{ $buku->id }}, '{{ addslashes($buku->judul) }}', '{{ addslashes($buku->pengarang) }}')">
                            <i class="bi bi-bookmark-plus me-1"></i> Pinjam Buku Ini
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-custom btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Meminjam
                    </a>
                @endauth
            @else
                <button class="btn btn-secondary btn-custom btn-lg px-4" disabled>
                    <i class="bi bi-x-circle me-1"></i> Stok Habis
                </button>
            @endif
        </div>
    </div>

    <!-- Buku Terkait -->
    @if($bukuTerkait->count() > 0)
    <div class="mt-5 pt-4" style="border-top: 1px solid #e9ecef;">
        <h5 class="fw-bold mb-4">Buku Terkait</h5>
        <div class="row g-4">
            @foreach($bukuTerkait as $related)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card book-card shadow-sm h-100">
                        <a href="{{ route('buku.show', $related->id) }}" class="text-decoration-none">
                            @php
                                $relColor = $kategoriColors[$related->kategori] ?? ['bg' => 'secondary', 'gradient' => 'linear-gradient(135deg, #a8a8a8 0%, #636363 100%)'];
                            @endphp
                            @if($related->cover)
                                <img src="{{ asset('uploads/covers/' . $related->cover) }}" class="card-img-top book-cover" alt="Cover">
                            @else
                                <div class="book-cover d-flex flex-column align-items-center justify-content-center text-white" style="background: {{ $relColor['gradient'] }};">
                                    <i class="bi bi-journal-bookmark" style="font-size: 2rem; opacity: 0.4;"></i>
                                    <span class="fw-bold mt-1 px-2 text-center" style="font-size: 0.75rem; line-height: 1.3; opacity: 0.85;">{{ Str::limit($related->judul, 35) }}</span>
                                </div>
                            @endif
                        </a>
                        <div class="card-body">
                            <a href="{{ route('buku.show', $related->id) }}" class="text-decoration-none text-dark">
                                <h6 class="card-title fw-semibold">{{ $related->judul }}</h6>
                            </a>
                            <p class="card-text text-muted small mb-0">{{ $related->pengarang }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
