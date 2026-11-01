@extends('layouts.admin')

@section('title', 'Tambah Siswa Baru')
@section('page_title', 'Tambah Siswa Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i> Formulir Input Data Siswa Baru</span>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.students.store') }}" method="POST">
                    @csrf

                    <h6 class="fw-bold text-primary mb-3">1. Orang Tua & Program Bimbingan</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilih Akun Orang Tua <span class="text-danger">*</span></label>
                            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Orang Tua --</option>
                                @foreach($parents as $p)
                                    <option value="{{ $p->id }}" {{ old('parent_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} ({{ $p->email }} - {{ $p->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Bimbel <span class="text-danger">*</span></label>
                            <select name="program_id" class="form-select @error('program_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Program --</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ old('program_id') == $prog->id ? 'selected' : '' }}>
                                        {{ $prog->name }} ({{ $prog->level_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelompok Belajar / Kelas</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- Belum Ditentukan / Bebas --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->program->name ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mode Bimbingan <span class="text-danger">*</span></label>
                            <select name="learning_mode" class="form-select" required>
                                <option value="offline" {{ old('learning_mode') === 'offline' ? 'selected' : '' }}>Tatap Muka di Bimbel (Offline)</option>
                                <option value="online" {{ old('learning_mode') === 'online' ? 'selected' : '' }}>Interaktif Online Zoom</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary mb-3">2. Biodata Calon Siswa</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required placeholder="Contoh: Aira Salsabila Wijaya">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nama Panggilan</label>
                            <input type="text" name="nickname" class="form-control" value="{{ old('nickname') }}" placeholder="Contoh: Aira">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="g_l" value="L" {{ old('gender') === 'L' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="g_l">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="g_p" value="P" {{ old('gender') === 'P' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="g_p">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tempat Lahir</label>
                            <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place') }}" placeholder="Jakarta">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Asal Sekolah</label>
                            <input type="text" name="school_origin" class="form-control" value="{{ old('school_origin') }}" placeholder="TK / SD...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tingkat Kelas Saat Ini</label>
                            <input type="text" name="school_grade" class="form-control" value="{{ old('school_grade') }}" placeholder="TK B / Kelas 2 SD...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Keaktifan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Catatan Khusus</label>
                            <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Catatan kebiasaan / minat anak...">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Data Siswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
