@extends('layouts.app')

@section('content')
    <div class="container" style="margin-top: 100px;">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm" style="border-radius: 1.5rem; border: none;">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-book-half text-primary" style="font-size: 2.5rem;"></i>
                            <h4 class="fw-bold mt-2">Masuk ke Akun</h4>
                            <p class="text-muted small">Silakan login terlebih dahulu untuk dapat meminjam buku secara online.</p>
                        </div>

                        {{-- Flash message error --}}
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.process') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="nim" class="form-label small fw-medium">NIM / NIDN</label>
                                <input type="text"
                                       class="form-control @error('nim') is-invalid @enderror"
                                       id="nim"
                                       name="nim"
                                       placeholder="Masukkan NIM/NIDN Anda"
                                       value="{{ old('nim') }}"
                                       required
                                       autofocus>
                                @error('nim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-medium">Kata Sandi</label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Masukkan kata sandi"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-custom py-2 mb-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </button>

                            <div class="text-center small">
                                <a href="{{ route('home') }}" class="text-decoration-none">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
