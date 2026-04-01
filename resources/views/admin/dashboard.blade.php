@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h4 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h4>
        <p class="text-muted mb-0">Berikut ringkasan data perpustakaan Anda.</p>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3 d-flex align-items-center justify-content-center">
                        <i class="bi bi-journal-bookmark-fill text-primary fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $totalBuku }}</h3>
                        <p class="mb-0 text-muted small">Total Buku</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 p-3 d-flex align-items-center justify-content-center">
                        <i class="bi bi-arrow-left-right text-warning fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $totalDipinjam }}</h3>
                        <p class="mb-0 text-muted small">Sedang Dipinjam</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 p-3 d-flex align-items-center justify-content-center">
                        <i class="bi bi-check-circle-fill text-success fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $totalDikembalikan }}</h3>
                        <p class="mb-0 text-muted small">Dikembalikan</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger bg-opacity-10 p-3 d-flex align-items-center justify-content-center">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $totalTerlambat }}</h3>
                        <p class="mb-0 text-muted small">Terlambat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart & Notifikasi -->
    <div class="row g-4 mb-4">
        <!-- Chart -->
        <div class="col-lg-8">
            <div class="card shadow-sm" style="border-radius: 1rem; border: none;">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4">
                    <div>
                        <h6 class="fw-bold mb-0">Statistik Peminjaman</h6>
                        <p class="text-muted small mb-0">Data 6 bulan terakhir</p>
                    </div>
                    <div class="d-flex gap-3 small">
                        <span class="d-flex align-items-center gap-1">
                            <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#3b82f6;"></span> Dipinjam
                        </span>
                        <span class="d-flex align-items-center gap-1">
                            <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#10b981;"></span> Dikembalikan
                        </span>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <canvas id="chartPeminjaman" height="260"></canvas>
                </div>
            </div>
        </div>

        <!-- Notifikasi Panel -->
        <div class="col-lg-4">
            <div class="card shadow-sm" style="border-radius: 1rem; border: none; height: 100%;">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-bell-fill text-warning me-1"></i> Peringatan
                        </h6>
                        <span class="badge bg-danger">{{ $notifTerlambat->count() + $notifHampirDeadline->count() }}</span>
                    </div>
                </div>
                <div class="card-body px-4 pb-4" style="max-height: 320px; overflow-y: auto;">
                    @if($notifTerlambat->count() > 0)
                        <p class="text-danger fw-semibold small mb-2"><i class="bi bi-exclamation-triangle me-1"></i>Terlambat Dikembalikan</p>
                        @foreach($notifTerlambat as $notif)
                            <div class="d-flex gap-2 mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;">
                                    <i class="bi bi-clock text-danger" style="font-size:0.8rem;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small fw-medium">{{ Str::limit($notif->buku->judul ?? '-', 28) }}</p>
                                    <p class="mb-0 text-muted" style="font-size:0.7rem;">
                                        {{ $notif->user->name ?? '-' }} · <span class="text-danger fw-medium">{{ abs($notif->sisaHari()) }} hari lalu</span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if($notifHampirDeadline->count() > 0)
                        <p class="text-warning fw-semibold small mb-2 {{ $notifTerlambat->count() > 0 ? 'mt-2' : '' }}"><i class="bi bi-clock-history me-1"></i>Hampir Jatuh Tempo</p>
                        @foreach($notifHampirDeadline as $notif)
                            <div class="d-flex gap-2 mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;">
                                    <i class="bi bi-hourglass-split text-warning" style="font-size:0.8rem;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small fw-medium">{{ Str::limit($notif->buku->judul ?? '-', 28) }}</p>
                                    <p class="mb-0 text-muted" style="font-size:0.7rem;">
                                        {{ $notif->user->name ?? '-' }} · <span class="text-warning fw-medium">{{ $notif->sisaHari() }} hari lagi</span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if($notifTerlambat->count() === 0 && $notifHampirDeadline->count() === 0)
                        <div class="text-center py-4">
                            <i class="bi bi-emoji-smile text-success" style="font-size: 2.5rem;"></i>
                            <p class="text-muted small mt-2 mb-0">Semua peminjaman dalam kondisi aman!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="card shadow-sm" style="border-radius: 1rem; border: none;">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4">
            <h6 class="fw-bold mb-0">Aktivitas Terbaru</h6>
            <a href="{{ route('admin.laporan') }}" class="text-decoration-none small">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal</th>
                            <th>Deadline</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $item)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $item->user->name ?? '-' }}</td>
                            <td class="text-muted">{{ Str::limit($item->buku->judul ?? '-', 35) }}</td>
                            <td class="text-muted small">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="small">
                                @if($item->tanggal_deadline)
                                    <span class="{{ $item->isTerlambat() ? 'text-danger fw-medium' : 'text-muted' }}">
                                        {{ $item->tanggal_deadline->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'dipinjam')
                                    @if($item->isTerlambat())
                                        <span class="badge bg-danger bg-opacity-10 text-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning">Dipinjam</span>
                                    @endif
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada aktivitas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // ========================================
    // CHART.JS: Statistik Peminjaman
    // ========================================
    const ctx = document.getElementById('chartPeminjaman').getContext('2d');

    const gradient1 = ctx.createLinearGradient(0, 0, 0, 260);
    gradient1.addColorStop(0, 'rgba(59, 130, 246, 0.25)');
    gradient1.addColorStop(1, 'rgba(59, 130, 246, 0)');

    const gradient2 = ctx.createLinearGradient(0, 0, 0, 260);
    gradient2.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
    gradient2.addColorStop(1, 'rgba(16, 185, 129, 0)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Dipinjam',
                    data: {!! json_encode($chartPinjam) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,
                },
                {
                    label: 'Dikembalikan',
                    data: {!! json_encode($chartKembali) !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: '#10b981',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { family: 'Poppins', size: 12 },
                    bodyFont: { family: 'Poppins', size: 11 },
                    cornerRadius: 8,
                    padding: 12,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: { family: 'Poppins', size: 11 },
                        color: '#94a3b8',
                        stepSize: 1,
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.04)',
                    },
                    border: { display: false },
                },
                x: {
                    ticks: {
                        font: { family: 'Poppins', size: 11 },
                        color: '#94a3b8',
                    },
                    grid: { display: false },
                    border: { display: false },
                }
            },
        }
    });
</script>
@endsection
