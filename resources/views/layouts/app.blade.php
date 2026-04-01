<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERPUSTAKAAN POLIJE PSDKU SIDOARJO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Prevent FOUC: apply saved theme instantly -->
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>

    <style>
        /* ================================================
           CSS VARIABLES (Light Mode Defaults)
        ================================================ */
        :root {
            --bg-body: #f8f9fa;
            --bg-card: #ffffff;
            --bg-navbar: rgba(255, 255, 255, 0.95);
            --text-primary: #212529;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
            --shadow-card: rgba(0, 0, 0, 0.08);
            --bg-step-icon: #e9ecef;
            --bg-search: #ffffff;
            --filter-bg: #ffffff;
            --filter-border: #dee2e6;
            --bg-light-soft: #f8f9fa;
            --modal-bg: #ffffff;
        }

        /* ================================================
           DARK MODE OVERRIDES
        ================================================ */
        [data-bs-theme="dark"] {
            --bg-body: #0f1117;
            --bg-card: #1a1d27;
            --bg-navbar: rgba(15, 17, 23, 0.95);
            --text-primary: #e4e6eb;
            --text-muted: #8b8fa3;
            --border-color: #2d3143;
            --shadow-card: rgba(0, 0, 0, 0.25);
            --bg-step-icon: #252836;
            --bg-search: #1a1d27;
            --filter-bg: #1a1d27;
            --filter-border: #2d3143;
            --bg-light-soft: #1a1d27;
            --modal-bg: #1a1d27;
        }

        [data-bs-theme="dark"] body {
            background-color: var(--bg-body) !important;
            color: var(--text-primary);
        }

        /* Navbar Dark */
        [data-bs-theme="dark"] .navbar {
            background-color: var(--bg-navbar) !important;
            border-bottom: 1px solid var(--border-color);
        }
        [data-bs-theme="dark"] .navbar .nav-link {
            color: var(--text-muted) !important;
        }
        [data-bs-theme="dark"] .navbar .nav-link:hover,
        [data-bs-theme="dark"] .navbar .nav-link.active {
            color: var(--text-primary) !important;
        }
        [data-bs-theme="dark"] .navbar-toggler-icon {
            filter: invert(1);
        }

        /* Cards Dark */
        [data-bs-theme="dark"] .book-card,
        [data-bs-theme="dark"] .card {
            background: var(--bg-card) !important;
            border-color: var(--border-color) !important;
        }
        [data-bs-theme="dark"] .book-card:hover {
            box-shadow: 0 15px 30px var(--shadow-card) !important;
        }
        [data-bs-theme="dark"] .card-title,
        [data-bs-theme="dark"] .book-card a.text-dark {
            color: var(--text-primary) !important;
        }
        [data-bs-theme="dark"] .card-text.text-muted {
            color: var(--text-muted) !important;
        }

        /* Filter chips Dark */
        [data-bs-theme="dark"] .filter-chip {
            background: var(--filter-bg);
            border-color: var(--filter-border);
            color: var(--text-muted);
        }
        [data-bs-theme="dark"] .filter-chip:hover,
        [data-bs-theme="dark"] .filter-chip.active {
            border-color: #3b82f6;
            color: #60a5fa;
            background: rgba(59, 130, 246, 0.1);
        }

        /* Steps Dark */
        [data-bs-theme="dark"] .step-icon {
            background-color: var(--bg-step-icon) !important;
        }
        [data-bs-theme="dark"] .step-card h5 {
            color: var(--text-primary);
        }

        /* Search Box Dark */
        [data-bs-theme="dark"] .search-box {
            background: var(--bg-search) !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        [data-bs-theme="dark"] .search-box input {
            background: transparent !important;
            color: var(--text-primary) !important;
        }
        [data-bs-theme="dark"] .search-box input::placeholder {
            color: var(--text-muted);
        }

        /* Form controls Dark */
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: var(--bg-card) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        /* Modal Dark */
        [data-bs-theme="dark"] .modal-content {
            background-color: var(--modal-bg) !important;
        }
        [data-bs-theme="dark"] .modal-title,
        [data-bs-theme="dark"] .modal-body h6 {
            color: var(--text-primary) !important;
        }
        [data-bs-theme="dark"] .bg-light {
            background-color: var(--bg-step-icon) !important;
        }

        /* Footer Dark */
        [data-bs-theme="dark"] footer {
            background-color: #0a0c12 !important;
        }

        /* Misc Dark */
        [data-bs-theme="dark"] .text-dark {
            color: var(--text-primary) !important;
        }
        [data-bs-theme="dark"] .text-muted {
            color: var(--text-muted) !important;
        }
        [data-bs-theme="dark"] h1, [data-bs-theme="dark"] h2,
        [data-bs-theme="dark"] h3, [data-bs-theme="dark"] h4,
        [data-bs-theme="dark"] h5, [data-bs-theme="dark"] h6 {
            color: var(--text-primary);
        }
        [data-bs-theme="dark"] .table {
            --bs-table-bg: var(--bg-card);
            --bs-table-color: var(--text-primary);
        }

        /* ================================================
           DARK MODE TOGGLE BUTTON
        ================================================ */
        .theme-toggle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1.5px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            position: relative;
            overflow: hidden;
        }
        .theme-toggle:hover {
            border-color: #3b82f6;
            color: #3b82f6;
            transform: rotate(15deg);
        }
        .theme-toggle .icon-sun,
        .theme-toggle .icon-moon {
            position: absolute;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Light mode: show moon, hide sun */
        [data-bs-theme="light"] .theme-toggle .icon-sun {
            opacity: 0;
            transform: rotate(-90deg) scale(0);
        }
        [data-bs-theme="light"] .theme-toggle .icon-moon {
            opacity: 1;
            transform: rotate(0) scale(1);
        }
        /* Dark mode: show sun, hide moon */
        [data-bs-theme="dark"] .theme-toggle .icon-sun {
            opacity: 1;
            transform: rotate(0) scale(1);
        }
        [data-bs-theme="dark"] .theme-toggle .icon-moon {
            opacity: 0;
            transform: rotate(90deg) scale(0);
        }

        /* ================================================
           BASE STYLES (unchanged)
        ================================================ */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-body);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Navbar */
        .navbar {
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            background-color: var(--bg-navbar) !important;
        }
        .navbar-brand {
            font-weight: 700;
            color: #0d6efd !important;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.80), rgba(10, 88, 202, 0.88)), url('{{ asset("images/fotobackgroud.jpg") }}') center/cover;
            padding: 100px 0;
            color: white;
            border-radius: 0 0 3rem 3rem;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(13, 110, 253, 0.2);
        }

        /* Search Box */
        .search-box {
            background: var(--bg-search);
            padding: 10px;
            border-radius: 50rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .search-box input {
            border: none;
            box-shadow: none !important;
            padding-left: 20px;
            background: transparent;
        }
        .search-box button {
            border-radius: 50rem;
            padding: 10px 30px;
        }

        /* Book Cards */
        .book-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: var(--bg-card);
            cursor: pointer;
        }
        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px var(--shadow-card) !important;
        }
        .book-cover {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }
        .book-card .card-title {
            font-weight: 600;
            font-size: 1.05rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .book-card .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
        }

        /* Steps */
        .step-icon {
            width: 60px;
            height: 60px;
            background-color: var(--bg-step-icon);
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 15px;
            transition: all 0.3s ease;
        }
        .step-card:hover .step-icon {
            background-color: #0d6efd;
            color: white;
        }

        /* Buttons & Modals */
        .btn-custom {
            border-radius: 0.5rem;
            font-weight: 500;
        }
        .modal-content {
            border-radius: 1.5rem;
            border: none;
        }
        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }
        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
        }

        /* Toast */
        .toast-container-custom {
            position: fixed;
            top: 5rem;
            right: 1rem;
            z-index: 9999;
        }

        /* Filter chips */
        .filter-chip {
            display: inline-block;
            padding: 0.35rem 1rem;
            border-radius: 50rem;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1.5px solid var(--filter-border);
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.2s ease;
            background: var(--filter-bg);
        }
        .filter-chip:hover, .filter-chip.active {
            border-color: #0d6efd;
            color: #0d6efd;
            background: rgba(13, 110, 253, 0.05);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-book-half fs-4"></i>
                E-PERPUS POLIJE SIDOARJO
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="{{ route('home') }}#katalog">Katalog Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="{{ route('home') }}#informasi">Informasi</a>
                    </li>
                    @auth
                        @if(Auth::user()->role === 'user')
                        <li class="nav-item">
                            <a class="nav-link fw-medium {{ request()->routeIs('user.riwayat') ? 'active' : '' }}" href="{{ route('user.riwayat') }}">
                                <i class="bi bi-clock-history me-1"></i>Riwayat
                            </a>
                        </li>
                        @endif
                    @endauth
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    <!-- Dark Mode Toggle -->
                    <button class="theme-toggle" id="themeToggle" title="Ganti tema" aria-label="Toggle dark mode">
                        <i class="bi bi-sun-fill icon-sun"></i>
                        <i class="bi bi-moon-fill icon-moon"></i>
                    </button>

                    @auth
                        <span class="small me-2" style="color: var(--text-muted);">
                            <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                        </span>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-custom btn-sm px-3">
                                <i class="bi bi-grid me-1"></i>Admin
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-custom btn-sm px-3">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-custom px-4">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Toast Notifications -->
    <div class="toast-container-custom">
        @if(session('success'))
        <div class="toast align-items-center text-bg-success border-0 show" role="alert" data-bs-autohide="true" data-bs-delay="4000">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
        @endif
        @if(session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show" role="alert" data-bs-autohide="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
        @endif
    </div>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3 text-white"><i class="bi bi-book-half me-2"></i>E-Perpus Polije Sidoarjo</h5>
                    <p class="text-white-50 small pe-md-5">Sistem Informasi Perpustakaan Terpadu. Memudahkan mahasiswa dan dosen dalam mencari dan meminjam literatur pendukung perkuliahan.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3 text-white">Tautan Cepat</h6>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('home') }}#katalog" class="text-white-50 text-decoration-none">Katalog Buku</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Aturan Peminjaman</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Kontak Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3 text-white">Kontak Kami</h6>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Kampus 4 PSDKU, Kab. Sidoarjo, Jawa Timur</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> perpus.sidoarjo@polije.ac.id</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +62 812 3456 7890</li>
                    </ul>
                </div>
            </div>
            <hr class="border-white-50 my-4">
            <div class="text-center text-white-50 small">
                &copy; 2026 Perpustakaan Polije PSDKU Sidoarjo. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <!-- Login Modal (untuk guest di halaman home) -->
    @guest
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="loginModalLabel">Masuk ke Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-4">Silakan login terlebih dahulu untuk dapat meminjam buku secara online.</p>
                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="modal-nim" class="form-label small fw-medium">NIM / NIDN</label>
                            <input type="text" class="form-control" id="modal-nim" name="nim" placeholder="Masukkan NIM/NIDN Anda" required>
                        </div>
                        <div class="mb-4">
                            <label for="modal-password" class="form-label small fw-medium">Kata Sandi</label>
                            <input type="password" class="form-control" id="modal-password" name="password" placeholder="Masukkan kata sandi" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-custom py-2 mb-3">Masuk Sekarang</button>
                        <div class="text-center small">
                            Lupa kata sandi? <a href="#" class="text-decoration-none">Hubungi Admin</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endguest

    <!-- Pinjam Confirmation Modal -->
    @auth
    <div class="modal fade" id="pinjamModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Konfirmasi Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="bi bi-book text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <p class="text-muted small mb-2">Anda akan meminjam buku:</p>
                    <h6 class="fw-bold mb-1" id="pinjamJudul"></h6>
                    <p class="text-muted small mb-3" id="pinjamPengarang"></p>
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted">Tanggal Pinjam:</span>
                            <span class="fw-medium">{{ now()->format('d M Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mt-1">
                            <span class="text-muted">Batas Pengembalian:</span>
                            <span class="fw-medium text-danger">{{ now()->addDays(7)->format('d M Y') }}</span>
                        </div>
                    </div>
                    <form id="pinjamForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 btn-custom py-2">
                            <i class="bi bi-check-lg me-1"></i> Ya, Pinjam Buku Ini
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ========================================
        // DARK MODE TOGGLE
        // ========================================
        const themeToggle = document.getElementById('themeToggle');

        themeToggle.addEventListener('click', function () {
            const html = document.documentElement;
            const current = html.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';

            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
        });

        // ========================================
        // Navbar scroll effect
        // ========================================
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow');
            } else {
                navbar.classList.remove('shadow');
            }
        });

        // ========================================
        // Auto-init Bootstrap toasts
        // ========================================
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toast').forEach(function (el) {
                new bootstrap.Toast(el).show();
            });
        });

        // ========================================
        // Pinjam Modal: set data
        // ========================================
        function openPinjamModal(id, judul, pengarang) {
            document.getElementById('pinjamJudul').textContent = judul;
            document.getElementById('pinjamPengarang').textContent = 'Oleh: ' + pengarang;
            document.getElementById('pinjamForm').action = '/pinjam/' + id;
            new bootstrap.Modal(document.getElementById('pinjamModal')).show();
        }
    </script>
</body>
</html>