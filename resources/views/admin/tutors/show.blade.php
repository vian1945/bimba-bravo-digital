@extends('layouts.admin')

@section('title', 'Profil Tutor')
@section('page_title', 'Detail Tutor')

@section('content')
<div class="admin-card p-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        @if($tutor->photo_url)
            <img src="{{ $tutor->photo_url }}" alt="Foto {{ $tutor->user->name }}" class="rounded-circle" style="width:96px;height:96px;object-fit:cover">
        @endif
        <div>
            <h4 class="fw-bold mb-1">{{ $tutor->user->name }}</h4>
            <p class="text-muted mb-0">{{ $tutor->education ?: 'Pendidikan belum diisi' }}</p>
        </div>
    </div>
    <dl class="row">
        <dt class="col-sm-3">NIP</dt><dd class="col-sm-9">{{ $tutor->nip }}</dd>
        <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $tutor->user->email }}</dd>
        <dt class="col-sm-3">Nomor telepon</dt><dd class="col-sm-9">{{ $tutor->user->phone ?: '-' }}</dd>
        <dt class="col-sm-3">Spesialisasi</dt><dd class="col-sm-9">{{ $tutor->specializations ?: '-' }}</dd>
        <dt class="col-sm-3">Profil</dt><dd class="col-sm-9" style="white-space:pre-line">{{ $tutor->bio ?: '-' }}</dd>
        <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $tutor->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
        <dt class="col-sm-3">Tampil di website</dt><dd class="col-sm-9">{{ $tutor->is_published ? 'Ya' : 'Tidak' }}</dd>
    </dl>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.tutors.edit', $tutor) }}" class="btn btn-primary">Edit Tutor</a>
        <a href="{{ route('admin.tutors.index') }}" class="btn btn-outline-secondary">Daftar Tutor</a>
    </div>
</div>
@endsection
