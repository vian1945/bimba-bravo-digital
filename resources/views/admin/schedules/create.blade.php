@extends('layouts.admin')

@section('title', 'Tambah Jadwal Bimbingan')
@section('page_title', 'Tambah Jadwal Bimbingan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-calendar-plus text-primary me-2"></i> Formulir Jadwal Bimbingan</span>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.schedules.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Bimbel <span class="text-danger">*</span></label>
                            <select name="program_id" class="form-select" required>
                                <option value="">-- Pilih Program --</option>
                                @foreach($programs as $p)
                                    <option value="{{ $p->id }}" {{ old('program_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelompok Belajar / Kelas</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- Semua Kelas / Umum --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->program->name ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tutor Pengampu <span class="text-danger">*</span></label>
                            <select name="tutor_id" class="form-select" required>
                                <option value="">-- Pilih Tutor --</option>
                                @foreach($tutors as $t)
                                    <option value="{{ $t->id }}" {{ old('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name }} ({{ $t->specializations }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Hari Bimbingan <span class="text-danger">*</span></label>
                            <select name="day_of_week" class="form-select" required>
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d)
                                    <option value="{{ $d }}" {{ old('day_of_week') === $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', '09:00') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', '10:00') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mode Bimbingan <span class="text-danger">*</span></label>
                            <select name="learning_mode" class="form-select" required>
                                <option value="offline">Tatap Muka di Bimbel (Offline)</option>
                                <option value="online">Kelas Online Zoom / GMeet</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Materi / Subjek <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required placeholder="Contoh: Calistung Membaca Fonik / Matematika SD">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ruangan atau Tautan Belajar</label>
                            <input type="text" name="room_or_link" class="form-control" value="{{ old('room_or_link', 'Ruang Ceria 1') }}" placeholder="Ruang Ceria 1 / Link Zoom">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch pt-2">
                                <input class="form-check-input" type="checkbox" name="is_published" id="pubSwitch" value="1" checked>
                                <label class="form-check-label small fw-semibold" for="pubSwitch">Tayangkan jadwal ini di halaman publik dan portal</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
