@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Ringkasan Operasional & Statistik')

@section('content')
<!-- Welcome Banner (Figma Match) -->
<div class="p-4 rounded-4 mb-4 text-white d-flex justify-content-between align-items-center flex-wrap gap-3 shadow-sm" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #005F87 100%);">
    <div>
        <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }} 👋</h4>
        <p class="text-white-50 small mb-0">Berikut adalah ikhtisar operasional, status siswa, pembayaran QRIS, dan jadwal bimbingan belajar BIMBA BRAVO hari ini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.students.create') }}" class="btn btn-bimba-primary btn-sm">
            <i class="bi bi-person-plus-fill"></i> Tambah Siswa Baru
        </a>
        <a href="{{ route('admin.invoices.create') }}" class="btn btn-bimba-soft-blue btn-sm">
            <i class="bi bi-receipt"></i> Buat Tagihan
        </a>
    </div>
</div>

<!-- Top Stat Cards (Real Database Aggregates) -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-secondary small fw-semibold">Siswa Aktif</span>
                <h3 class="fw-extrabold mb-0 mt-1" style="color: var(--bb-blue);">{{ $totalActiveStudents }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-people-fill me-1" style="color: var(--bb-blue);"></i> Terdaftar aktif</small>
            </div>
            <div class="stat-icon blue">
                <i class="bi bi-person-check-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-secondary small fw-semibold">Tutor Aktif</span>
                <h3 class="fw-extrabold mb-0 mt-1" style="color: var(--bb-orange);">{{ $totalActiveTutors }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-mortarboard-fill me-1" style="color: var(--bb-orange);"></i> Tim pengajar</small>
            </div>
            <div class="stat-icon orange">
                <i class="bi bi-person-badge-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-secondary small fw-semibold">Pendaftaran Menunggu</span>
                <h3 class="fw-extrabold mb-0 mt-1" style="color: #b45309;">{{ $pendingEnrollments }}</h3>
                <small style="font-size: 0.75rem;">
                    @if($pendingEnrollments > 0)
                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-circle me-1"></i> Perlu verifikasi</span>
                    @else
                        <span class="text-success"><i class="bi bi-check2-circle me-1"></i> Semua tuntas</span>
                    @endif
                </small>
            </div>
            <div class="stat-icon yellow">
                <i class="bi bi-person-plus-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-secondary small fw-semibold">Jadwal Hari Ini ({{ $todayIndoDay }})</span>
                <h3 class="fw-extrabold mb-0 mt-1" style="color: var(--bb-dark-blue);">{{ $schedulesToday }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-calendar2-check text-success me-1"></i> Sesi bimbingan</small>
            </div>
            <div class="stat-icon blue">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>
</div>

<!-- Financial & Attendance Highlights -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="admin-card p-3 mb-0 h-100" style="border-left: 4px solid #10B981 !important;">
            <span class="small text-secondary fw-semibold">Total Pembayaran Lunas:</span>
            <h4 class="fw-extrabold text-success mb-1 mt-1">Rp {{ number_format($totalPaidAmount, 0, ',', '.') }}</h4>
            <div class="small text-muted">{{ $paidInvoicesCount }} transaksi berhasil diproses</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card p-3 mb-0 h-100" style="border-left: 4px solid var(--bb-orange) !important;">
            <span class="small text-secondary fw-semibold">Pembayaran Menunggu / Pending:</span>
            <h4 class="fw-extrabold mb-1 mt-1" style="color: var(--bb-orange);">Rp {{ number_format($totalPendingAmount, 0, ',', '.') }}</h4>
            <div class="small text-muted">{{ $pendingInvoicesCount }} tagihan menunggu pembayaran QRIS</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card p-3 mb-0 h-100" style="border-left: 4px solid var(--bb-blue) !important;">
            <span class="small text-secondary fw-semibold">Rasio Kehadiran Bulan Ini:</span>
            <h4 class="fw-extrabold mb-1 mt-1" style="color: var(--bb-blue);">{{ $attendanceRate }}%</h4>
            <div class="small text-muted">Berdasarkan total absensi siswa tercatat</div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span class="fw-bold" style="color: var(--bb-text-primary);"><i class="bi bi-bar-chart-line-fill me-2" style="color: var(--bb-blue);"></i> Tren Pendaftaran Siswa (6 Bulan)</span>
            </div>
            <div class="admin-card-body">
                <canvas id="enrollmentChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span class="fw-bold" style="color: var(--bb-text-primary);"><i class="bi bi-cash-coin me-2" style="color: var(--bb-orange);"></i> Realisasi Pembayaran Bulanan (Rp)</span>
            </div>
            <div class="admin-card-body">
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables: Recent Registrations & Invoices -->
<div class="row g-4 mb-4">
    <!-- Pendaftaran Siswa Terbaru -->
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span class="fw-bold" style="color: var(--bb-text-primary);"><i class="bi bi-person-lines-fill me-2" style="color: var(--bb-blue);"></i> Pendaftaran Siswa Baru Terbaru</span>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-bimba-soft-blue">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background-color: var(--bb-extra-light);">
                        <tr>
                            <th>No. Reg</th>
                            <th>Nama Siswa</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $stud)
                            <tr>
                                <td class="fw-bold" style="color: var(--bb-text-primary);">{{ $stud->registration_number }}</td>
                                <td>
                                    <div class="fw-semibold" style="color: var(--bb-text-primary);">{{ $stud->full_name }}</div>
                                    <small class="text-muted">Wali: {{ $stud->parent->name ?? '-' }}</small>
                                </td>
                                <td><span class="badge-bimba-blue">{{ $stud->program->name ?? '-' }}</span></td>
                                <td>{!! $stud->status_badge !!}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.students.show', $stud->id) }}" class="btn btn-sm btn-light border" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($stud->status === 'pending')
                                            <form action="{{ route('admin.students.approve', $stud->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Setujui Pendaftaran">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data siswa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Transaksi Pembayaran Terbaru -->
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span class="fw-bold" style="color: var(--bb-text-primary);"><i class="bi bi-receipt me-2" style="color: var(--bb-orange);"></i> Transaksi & Tagihan Terbaru</span>
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-sm btn-bimba-soft-blue">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background-color: var(--bb-extra-light);">
                        <tr>
                            <th>No. Invoice</th>
                            <th>Peruntukan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentInvoices as $inv)
                            <tr>
                                <td class="fw-bold font-monospace" style="color: var(--bb-text-primary);">{{ $inv->invoice_number }}</td>
                                <td>
                                    <div class="fw-semibold text-truncate" style="max-width: 160px; color: var(--bb-text-primary);">{{ $inv->title }}</div>
                                    <small class="text-muted">{{ $inv->user->name ?? '-' }}</small>
                                </td>
                                <td class="fw-bold" style="color: var(--bb-blue);">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                                <td>{!! $inv->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('admin.invoices.show', $inv->id) }}" class="btn btn-sm btn-light border">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Sesi Bimbingan Hari Ini -->
<div class="admin-card">
    <div class="admin-card-header">
        <span class="fw-bold" style="color: var(--bb-text-primary);"><i class="bi bi-calendar-event-fill me-2" style="color: var(--bb-yellow);"></i> Sesi Bimbingan Belajar Hari Ini ({{ $todayIndoDay }})</span>
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-bimba-soft-blue">Kelola Semua Jadwal</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background-color: var(--bb-extra-light);">
                <tr>
                    <th>Waktu</th>
                    <th>Program & Kelompok</th>
                    <th>Materi / Subjek</th>
                    <th>Tutor Pengampu</th>
                    <th>Ruangan / Tautan</th>
                    <th>Mode</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todaySchedulesList as $sch)
                    <tr>
                        <td class="fw-bold" style="color: var(--bb-blue);">{{ $sch->time_range }}</td>
                        <td>
                            <strong style="color: var(--bb-text-primary);">{{ $sch->program->name ?? '-' }}</strong>
                            <div class="text-muted small">{{ $sch->bimbaClass->name ?? 'Semua Siswa' }}</div>
                        </td>
                        <td>{{ $sch->subject }}</td>
                        <td>{{ $sch->tutor->user->name ?? '-' }}</td>
                        <td>{{ $sch->room_or_link ?? '-' }}</td>
                        <td><span class="badge-bimba-blue">{{ strtoupper($sch->learning_mode) }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ada jadwal bimbingan belajar untuk hari ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Enrollment Chart with BIMBA BRAVO Brand Blue #0096C7
    const ctxEnrollment = document.getElementById('enrollmentChart').getContext('2d');
    new Chart(ctxEnrollment, {
        type: 'bar',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Siswa Baru',
                data: {!! json_encode($enrollmentChartData) !!},
                backgroundColor: 'rgba(0, 150, 199, 0.85)',
                borderColor: '#0077A8',
                borderWidth: 1.5,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // Revenue Chart with BIMBA BRAVO Brand Orange #FF8A00
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Penerimaan (Rp)',
                data: {!! json_encode($revenueChartData) !!},
                backgroundColor: 'rgba(255, 138, 0, 0.15)',
                borderColor: '#FF8A00',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#FF8A00',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000).toLocaleString() + 'k';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
