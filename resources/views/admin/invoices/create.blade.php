@extends('layouts.admin')

@section('title', 'Terbitkan Tagihan Baru')
@section('page_title', 'Terbitkan Tagihan Siswa Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i> Formulir Terbitkan Tagihan Baru</span>
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.invoices.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                            <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required onchange="updateSuggestedAmount()">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($students as $st)
                                    <option value="{{ $st->id }}" data-spp="{{ (int)$st->program->monthly_fee }}" data-prog="{{ $st->program->name }}">
                                        {{ $st->full_name }} ({{ $st->program->name }}) - Ortu: {{ $st->parent->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Tagihan <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="spp_bulanan">SPP Bulanan</option>
                                <option value="pendaftaran">Biaya Pendaftaran</option>
                                <option value="produk">Modul / Buku Pembelajaran</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Periode Bulan</label>
                            <input type="text" name="period_month" class="form-control" value="{{ Carbon\Carbon::now()->translatedFormat('F Y') }}" placeholder="Contoh: Oktober 2026">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Judul / Uraian Tagihan <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" value="SPP Bimbingan Belajar {{ Carbon\Carbon::now()->translatedFormat('F Y') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="amount" class="form-control" value="350000" min="1000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Batas Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control" value="{{ Carbon\Carbon::now()->addDays(7)->format('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-qr-code me-1"></i> Terbitkan & Buat QRIS Dinamis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateSuggestedAmount() {
        const select = document.getElementById('student_id');
        const selected = select.options[select.selectedIndex];
        const spp = selected?.getAttribute('data-spp');
        if (spp) {
            document.getElementById('amount').value = spp;
        }
    }
</script>
@endsection
