@extends('layouts.parent')

@section('title', 'Progres Belajar & Milestone Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-graph-up text-success me-2"></i>Milestone Perkembangan Belajar</h3>
        @if($student)
            <p class="text-muted mb-0">Pantau kemajuan membaca, menulis, berhitung, dan motorik ananda <strong>{{ $student->full_name }}</strong>.</p>
        @else
            <p class="text-muted mb-0">Pantau kemajuan belajar siswa.</p>
        @endif
    </div>
</div>

@if(count($grouped) > 0)
    <div class="row g-4">
        @foreach($grouped as $category => $items)
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">
                        @if($category === 'Membaca')
                            <i class="bi bi-book-half text-primary me-2"></i>
                        @elseif($category === 'Menulis')
                            <i class="bi bi-pencil-square text-info me-2"></i>
                        @elseif($category === 'Berhitung')
                            <i class="bi bi-calculator-fill text-warning me-2"></i>
                        @else
                            <i class="bi bi-star-fill text-success me-2"></i>
                        @endif
                        {{ $category }}
                    </h5>
                    <span class="badge bg-light text-dark border">{{ $items->where('status', 'tercapai')->count() }}/{{ $items->count() }} Tercapai</span>
                </div>
                <div class="card-body p-4 pt-2">
                    @foreach($items as $item)
                    <div class="p-3 mb-3 bg-light rounded-3 border border-light-subtle">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">{{ $item->milestone_name }}</span>
                            @if($item->status === 'tercapai')
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i> Tercapai</span>
                            @elseif($item->status === 'proses')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle"><i class="bi bi-hourglass-split me-1"></i> Sedang Belajar ({{ $item->percentage }}%)</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Belum Mulai</span>
                            @endif
                        </div>
                        <div class="progress mb-2" style="height: 7px;">
                            <div class="progress-bar {{ $item->status === 'tercapai' ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $item->percentage }}%"></div>
                        </div>
                        @if($item->notes)
                            <small class="text-muted d-block fst-italic">"{{ $item->notes }}"</small>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
<div class="card border-0 shadow-sm rounded-4 p-5 text-center">
    <i class="bi bi-flag text-muted fs-1 mb-2"></i>
    <h6 class="fw-semibold text-dark">Belum ada milestone progres yang dicatat</h6>
    <p class="text-muted small mb-0">Tutor pembimbing akan memperbarui tahapan kemampuan anak secara bertahap.</p>
</div>
@endif
@endsection
