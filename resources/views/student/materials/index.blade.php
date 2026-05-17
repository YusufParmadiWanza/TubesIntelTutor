@extends('layouts.app')

@section('title', 'Daftar Materi Belajar')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-1 text-white" style="font-family: 'Fira Code', monospace;"><i class="fas fa-book-reader text-primary-custom me-2"></i>Materi Pembelajaran</h3>
        <p class="text-muted">Pilih materi yang ingin Anda pelajari hari ini.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        @php
            $alertClass = 'info';
            $iconClass = 'fas fa-info-circle';
            if ($currentLevel === 'rendah') {
                $alertClass = 'danger';
                $iconClass = 'fas fa-seedling';
            } elseif ($currentLevel === 'sedang') {
                $alertClass = 'warning';
                $iconClass = 'fas fa-chart-line';
            } elseif ($currentLevel === 'tinggi') {
                $alertClass = 'success';
                $iconClass = 'fas fa-star';
            }
        @endphp
        <div class="alert border-0 shadow-sm" style="background: rgba(var(--bs-{{ $alertClass }}-rgb), 0.1); color: var(--bs-{{ $alertClass }}); border: 1px solid rgba(var(--bs-{{ $alertClass }}-rgb), 0.3) !important; border-radius: 12px; border-left: 4px solid var(--bs-{{ $alertClass }}) !important;">
            <div class="d-flex align-items-center">
                <i class="{{ $iconClass }} fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Algoritma Adaptive Learning Aktif</h6>
                    <p class="mb-0 small">{{ $ruleMessage }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($materials as $material)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0" style="background: rgba(15,23,42,0.5);">
                <div class="card-body d-flex flex-column p-4">
                    <div class="mb-3 text-center">
                        <i class="fas fa-book-open text-primary-custom fa-3x mb-3 opacity-75"></i>
                    </div>
                    
                    <div class="mb-3 text-center">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 border border-primary-subtle" style="font-family: 'Fira Code', monospace;">
                            Topik: {{ $material->topic_label }}
                        </span>
                        <h5 class="card-title fw-bold text-white mb-2" style="line-height: 1.4;">{{ $material->title }}</h5>
                    </div>
                    
                    <p class="card-text text-muted small flex-grow-1 text-center">
                        {{ Str::limit($material->description, 100) }}
                    </p>
                    
                    <div class="mt-3 d-flex justify-content-between align-items-center pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <div class="text-muted small" style="font-family: 'Fira Code', monospace;">
                            <i class="fas fa-list-ol me-1"></i> Modul #{{ $material->order }}
                        </div>
                        <a href="{{ route('student.materials.show', $material->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold">
                            Pelajari <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info border-0 shadow-sm" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3) !important; border-radius: 12px;">
                <i class="fas fa-info-circle me-2"></i> Belum ada materi pembelajaran yang tersedia saat ini.
            </div>
        </div>
    @endforelse
</div>
@endsection
