<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - E-Perpus Polije PSDKU Sidoarjo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            z-index: 1050;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand h5 {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }
        .sidebar-brand small {
            opacity: 0.5;
            font-size: 0.75rem;
        }
        .sidebar-nav {
            padding: 1rem 0;
        }
        .sidebar-nav .nav-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            padding: 0.75rem 1.25rem 0.5rem;
            font-weight: 600;
        }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.65);
            padding: 0.65rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 0;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        .sidebar-nav .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.06);
        }
        .sidebar-nav .nav-link.active {
            color: white;
            background: rgba(59, 130, 246, 0.15);
            border-left-color: #3b82f6;
            font-weight: 500;
        }
        .sidebar-nav .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* Top Bar */
        .topbar {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.75rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Content Area */
        .content-area {
            padding: 1.5rem;
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
        }

        .btn-custom {
            border-radius: 0.5rem;
            font-weight: 500;
        }
        .form-control {
            border-radius: 0.5rem;
            padding: 0.65rem 1rem;
        }
        .modal-content {
            border-radius: 1rem;
            border: none;
        }

        /* Badge for sidebar */
        .sidebar-badge {
            font-size: 0.65rem;
            padding: 0.2em 0.55em;
            border-radius: 50rem;
        }

        /* Notification bell */
        .notif-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .notif-btn:hover {
            background: #f0f2f5;
        }
        .notif-btn .notif-count {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #ef4444;
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }
        .notif-dropdown {
            width: 360px;
            max-height: 400px;
            overflow-y: auto;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            border-radius: 1rem;
            padding: 0;
        }
        .notif-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f0f2f5;
            transition: background 0.2s ease;
        }
        .notif-item:hover {
            background: #f8f9fa;
        }
        .notif-item:last-child {
            border-bottom: none;
        }

        /* Toast container */
        .toast-container-custom {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 9999;
        }

        /* Mobile responsive */
        .sidebar-toggle {
            display: none;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: inline-flex;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-book-half text-primary" style="font-size: 1.5rem;"></i>
                <div>
                    <h5 class="mb-0">E-Perpus</h5>
                    <small>Panel Admin</small>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
                @php
                    $jumlahTerlambatSidebar = \App\Models\TransaksiPeminjaman::where('status', 'dipinjam')
                        ->whereNotNull('tanggal_deadline')
                        ->where('tanggal_deadline', '<', now())
                        ->count();
                @endphp
                @if($jumlahTerlambatSidebar > 0)
                    <span class="badge bg-danger sidebar-badge ms-auto">{{ $jumlahTerlambatSidebar }}</span>
                @endif
            </a>

            <div class="nav-label mt-2">Manajemen</div>

            <a href="{{ route('admin.buku.index') }}" class="nav-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark-fill"></i>
                Kelola Buku
            </a>

            <a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                Laporan Peminjaman
                @php
                    $jumlahDipinjam = \App\Models\TransaksiPeminjaman::where('status', 'dipinjam')->count();
                @endphp
                @if($jumlahDipinjam > 0)
                    <span class="badge bg-warning sidebar-badge ms-auto">{{ $jumlahDipinjam }}</span>
                @endif
            </a>

            <div class="nav-label mt-2">Lainnya</div>

            <a href="{{ route('home') }}" class="nav-link" target="_blank">
                <i class="bi bi-globe2"></i>
                Lihat Website
                <i class="bi bi-box-arrow-up-right ms-auto" style="font-size: 0.75rem; opacity: 0.5;"></i>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent" style="color: rgba(255,255,255,0.5);">
                    <i class="bi bi-box-arrow-left"></i>
                    Keluar
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h6 class="mb-0 fw-semibold text-muted">@yield('page-title', 'Dashboard')</h6>
            </div>
            <div class="d-flex align-items-center gap-3">
                <!-- Notification Bell -->
                @php
                    $notifCountTopbar = \App\Models\TransaksiPeminjaman::where('status', 'dipinjam')
                        ->whereNotNull('tanggal_deadline')
                        ->where('tanggal_deadline', '<', now())
                        ->count();
                    $notifItemsTopbar = \App\Models\TransaksiPeminjaman::with(['user', 'buku'])
                        ->where('status', 'dipinjam')
                        ->whereNotNull('tanggal_deadline')
                        ->where('tanggal_deadline', '<', now())
                        ->latest()
                        ->limit(5)
                        ->get();
                @endphp
                <div class="dropdown">
                    <button class="notif-btn" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="bi bi-bell" style="font-size: 1.1rem;"></i>
                        @if($notifCountTopbar > 0)
                            <span class="notif-count">{{ $notifCountTopbar > 9 ? '9+' : $notifCountTopbar }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end notif-dropdown">
                        <li class="px-3 py-2 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0 small">Notifikasi</h6>
                                @if($notifCountTopbar > 0)
                                    <span class="badge bg-danger">{{ $notifCountTopbar }} terlambat</span>
                                @else
                                    <span class="badge bg-success">Semua aman</span>
                                @endif
                            </div>
                        </li>
                        @forelse($notifItemsTopbar as $notif)
                        <li class="notif-item">
                            <div class="d-flex gap-2">
                                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;">
                                    <i class="bi bi-exclamation-triangle text-danger" style="font-size:0.85rem;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small fw-medium">{{ Str::limit($notif->buku->judul ?? '-', 30) }}</p>
                                    <p class="mb-0 text-muted" style="font-size:0.7rem;">{{ $notif->user->name ?? '-' }} · Terlambat {{ abs($notif->sisaHari()) }} hari</p>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="notif-item text-center py-4">
                            <i class="bi bi-check-circle text-success" style="font-size:1.5rem;"></i>
                            <p class="mb-0 text-muted small mt-1">Tidak ada buku terlambat</p>
                        </li>
                        @endforelse
                        @if($notifCountTopbar > 0)
                        <li class="px-3 py-2 border-top text-center">
                            <a href="{{ route('admin.laporan') }}" class="text-decoration-none small fw-medium">Lihat Semua →</a>
                        </li>
                        @endif
                    </ul>
                </div>

                <span class="small text-muted">
                    <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                </span>
            </div>
        </div>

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

        <!-- Page Content -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        // Sidebar toggle (mobile)
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // Auto-init Bootstrap toasts
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toast').forEach(function (el) {
                new bootstrap.Toast(el).show();
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
