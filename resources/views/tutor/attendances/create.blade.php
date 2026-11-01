@extends('layouts.tutor')

@section('title', 'Input Absensi Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.attendances.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Absensi
    </a>
    <h3 class="fw-bold mt-2 mb-1">Input Presensi Kehadiran Siswa</h3>
    <p class="text-muted mb-0">Pilih jadwal bimbingan dan tanggal, lalu tentukan status kehadiran siswa binaan Anda.</p>
</div>

<!-- Form Pemilihan Jadwal -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('tutor.attendances.create') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="schedule_id" class="form-label fw-semibold">Pilih Sesi Jadwal Mengajar <span class="text-danger">*</span></label>
                <select name="schedule_id" id="schedule_id" class="form-select" onchange="this.form.submit()" required>
                    <option value="">-- Pilih Jadwal Bimbingan --</option>
                    @foreach($mySchedules as $ms)
                        <option value="{{ $ms->id }}" {{ (request('schedule_id', $schedule->id ?? null) == $ms->id) ? 'selected' : '' }}>
                            {{ $ms->day_of_week }} ({{ substr($ms->start_time, 0, 5) }} - {{ substr($ms->end_time, 0, 5) }}) &bull; {{ $ms->program->name ?? '-' }} ({{ $ms->bimbaClass->name ?? 'Kelas' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label fw-semibold">Tanggal Pertemuan</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ request('date', $date ?? date('Y-m-d')) }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100 rounded-pill">
                    <i class="bi bi-arrow-repeat me-1"></i> Muat Siswa
                </button>
            </div>
        </form>
    </div>
</div>

@if($schedule)
<form action="{{ route('tutor.attendances.store') }}" method="POST">
    @csrf
    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
    <input type="hidden" name="date" value="{{ request('date', $date ?? date('Y-m-d')) }}">

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold text-dark mb-0">Daftar Siswa di Kelas Ini</h5>
                <small class="text-muted">{{ $schedule->program->name ?? '-' }} &bull; {{ $schedule->bimbaClass->name ?? 'Reguler' }} &bull; Tanggal: <strong>{{ \Carbon\Carbon::parse(request('date', $date ?? date('Y-m-d')))->format('d F Y') }}</strong></small>
            </div>
            <div class="d-none d-md-block">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="setAllAttendance('hadir')">
                    Set Semua Hadir
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 50px;">No</th>
                            <th>Nama Siswa</th>
                            <th>NISB</th>
                            <th style="min-width: 280px;">Status Kehadiran</th>
                            <th>Catatan Keaktifan / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $st)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>
                                <input type="hidden" name="attendances[{{ $index }}][student_id]" value="{{ $st->id }}">
                                <div class="fw-bold text-dark">{{ $st->full_name }}</div>
                                <small class="text-muted">{{ $st->nickname ? 'Panggilan: ' . $st->nickname : '' }}</small>
                            </td>
                            <td class="fw-mono small text-muted">{{ $st->registration_number }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check att-status" name="attendances[{{ $index }}][status]" id="hadir_{{ $st->id }}" value="hadir" checked>
                                    <label class="btn btn-outline-success btn-sm" for="hadir_{{ $st->id }}"><i class="bi bi-check-lg"></i> Hadir</label>

                                    <input type="radio" class="btn-check att-status" name="attendances[{{ $index }}][status]" id="izin_{{ $st->id }}" value="izin">
                                    <label class="btn btn-outline-info btn-sm" for="izin_{{ $st->id }}">Izin</label>

                                    <input type="radio" class="btn-check att-status" name="attendances[{{ $index }}][status]" id="sakit_{{ $st->id }}" value="sakit">
                                    <label class="btn btn-outline-warning btn-sm" for="sakit_{{ $st->id }}">Sakit</label>

                                    <input type="radio" class="btn-check att-status" name="attendances[{{ $index }}][status]" id="alpa_{{ $st->id }}" value="alpa">
                                    <label class="btn btn-outline-danger btn-sm" for="alpa_{{ $st->id }}">Alpa</label>
                                </div>
                            </td>
                            <td class="pe-4">
                                <input type="text" name="attendances[{{ $index }}][notes]" class="form-control form-control-sm" placeholder="Contoh: Sangat aktif membaca...">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-people text-muted fs-1 d-block mb-2"></i>
                                <h6 class="fw-semibold text-dark">Belum ada siswa aktif yang terdaftar di kelas/jadwal ini</h6>
                                <p class="text-muted small mb-0">Hubungi Admin untuk menempatkan siswa ke dalam rombel kelas ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($students->isNotEmpty())
        <div class="card-footer bg-white border-0 py-3 text-end pe-4">
            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                <i class="bi bi-check2-circle me-1"></i> Simpan Presensi Kehadiran
            </button>
        </div>
        @endif
    </div>
</form>

<script>
function setAllAttendance(status) {
    document.querySelectorAll('.att-status[value="' + status + '"]').forEach(function(radio) {
        radio.checked = true;
    });
}
</script>
@else
<div class="card border-0 shadow-sm rounded-4 p-5 text-center">
    <i class="bi bi-arrow-up-circle text-primary fs-1 mb-2"></i>
    <h5 class="fw-bold text-dark">Silakan pilih sesi jadwal mengajar di atas</h5>
    <p class="text-muted small mb-0">Daftar nama siswa akan otomatis ditampilkan untuk diisi presensinya.</p>
</div>
@endif
@endsection
