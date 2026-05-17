@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-1" style="font-family: 'Fira Code', monospace;"><i class="fas fa-terminal text-primary-custom me-2"></i>Dashboard Pembelajaran</h3>
        <p class="text-muted">Pantau progres dan rekomendasi belajar adaptif Anda.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card h-100" style="border-left: 4px solid var(--primary) !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded-circle p-3" style="background: rgba(249, 115, 22, 0.15); color: var(--primary);">
                            <i class="fas fa-tasks fa-2x"></i>
                        </div>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small text-uppercase fw-semibold" style="letter-spacing: 1px;">Kuis Selesai</p>
                        <h3 class="mb-0 fw-bold" style="font-family: 'Fira Code', monospace;">{{ $stats['quizzes_taken'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card h-100" style="border-left: 4px solid #10b981 !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded-circle p-3" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small text-uppercase fw-semibold" style="letter-spacing: 1px;">Rata-rata Skor</p>
                        <h3 class="mb-0 fw-bold" style="font-family: 'Fira Code', monospace;">{{ number_format($stats['average_score'], 1) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" style="border-left: 4px solid var(--secondary) !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded-circle p-3" style="background: rgba(245, 158, 11, 0.15); color: var(--secondary);">
                            <i class="fas fa-trophy fa-2x"></i>
                        </div>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small text-uppercase fw-semibold" style="letter-spacing: 1px;">Skor Tertinggi</p>
                        <h3 class="mb-0 fw-bold" style="font-family: 'Fira Code', monospace;">{{ number_format($stats['highest_score'], 1) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column -->
    <div class="col-lg-8 mb-4">
        
        <!-- Adaptive Recommendation -->
        <div class="card mb-4">
            <div class="card-header pt-4 pb-0">
                <h5 class="fw-bold"><i class="fas fa-brain text-primary-custom me-2"></i> Rekomendasi Sistem (KNN)</h5>
            </div>
            <div class="card-body">
                @if($latestRecommendation)
                    @php
                        // Map category colors to our dark theme friendly colors
                        $catColor = $categoryInfo['color'];
                        if($catColor == 'success') { $bgCat = 'rgba(16,185,129,0.1)'; $borderCat = 'rgba(16,185,129,0.3)'; $textCat = '#34d399'; }
                        elseif($catColor == 'warning') { $bgCat = 'rgba(245,158,11,0.1)'; $borderCat = 'rgba(245,158,11,0.3)'; $textCat = '#fbbf24'; }
                        elseif($catColor == 'danger') { $bgCat = 'rgba(239,68,68,0.1)'; $borderCat = 'rgba(239,68,68,0.3)'; $textCat = '#f87171'; }
                        else { $bgCat = 'rgba(249,115,22,0.1)'; $borderCat = 'rgba(249,115,22,0.3)'; $textCat = 'var(--primary)'; }
                    @endphp
                    <div class="alert mb-4" style="background: {{ $bgCat }}; border: 1px solid {{ $borderCat }}; color: {{ $textCat }}; border-radius: 12px;">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="{{ $categoryInfo['icon'] }} fa-3x"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading fw-bold mb-1" style="color: {{ $textCat }}">Status: {{ $categoryInfo['label'] }}</h5>
                                <p class="mb-0" style="color: #e2e8f0;">{{ $latestRecommendation->recommendation_text }}</p>
                            </div>
                        </div>
                    </div>

                    @if($suggestedMaterials->count() > 0)
                        <h6 class="fw-semibold mb-3" style="color: var(--text-main);">Materi yang Disarankan untuk Anda:</h6>
                        <div class="row">
                            @foreach($suggestedMaterials as $material)
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 border-0" style="background: rgba(15,23,42,0.5);">
                                        <div class="card-body text-center p-3">
                                            <i class="fas fa-book-open text-primary-custom fa-2x mb-3"></i>
                                            <h6 class="card-title fw-bold text-truncate text-white" title="{{ $material->title }}">{{ $material->title }}</h6>
                                            <div class="mb-2">
                                                <span class="badge bg-{{ $material->difficulty_color }}">{{ $material->difficulty_label }}</span>
                                            </div>
                                            <a href="{{ route('student.materials.show', $material->slug) }}" class="btn btn-sm btn-outline-primary mt-2 rounded-pill w-100">Pelajari <i class="fas fa-arrow-right ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="text-center p-4">
                        <i class="fas fa-robot fa-4x mb-3" style="color: rgba(255,255,255,0.1);"></i>
                        <p class="text-muted">Sistem belum memiliki cukup data untuk memberikan rekomendasi. Silakan kerjakan kuis terlebih dahulu.</p>
                        <a href="{{ route('student.materials.index') }}" class="btn btn-primary rounded-pill mt-2">Mulai Belajar</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Attempts -->
        <div class="card">
            <div class="card-header pt-4 pb-2">
                <h5 class="fw-bold"><i class="fas fa-history text-secondary me-2"></i> Riwayat Kuis Terakhir</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Kuis</th>
                                <th>Tanggal</th>
                                <th>Skor</th>
                                <th>Kategori KNN</th>
                                <th class="pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttempts as $attempt)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-white">{{ $attempt->quiz->title }}</div>
                                        <small class="text-muted">{{ $attempt->duration_seconds }} detik</small>
                                    </td>
                                    <td>{{ $attempt->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        @php $isPassed = $attempt->score >= $attempt->quiz->passing_score; @endphp
                                        <span class="badge {{ $isPassed ? 'bg-success' : 'bg-danger' }}">
                                            {{ number_format($attempt->score, 1) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $attempt->category_badge }}">
                                            {{ $attempt->knn_category ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <a href="{{ route('student.quizzes.result', $attempt->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-code"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada eksekusi kuis yang diselesaikan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        
        <!-- Progress Chart -->
        <div class="card mb-4">
            <div class="card-header pt-4 pb-2">
                <h5 class="fw-bold"><i class="fas fa-chart-area" style="color:#10b981;"></i> Grafik Perkembangan</h5>
            </div>
            <div class="card-body">
                @if($chartData->count() > 0)
                    <!-- Placeholder for simple CSS bar chart -->
                    <div class="d-flex align-items-end justify-content-between mt-3" style="height: 150px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 5px;">
                        @foreach($chartData as $data)
                            <div class="d-flex flex-column align-items-center" style="width: 15%;" title="Skor: {{ $data['score'] }}">
                                <div class="rounded-top" style="background: linear-gradient(0deg, var(--primary), var(--primary-light)); height: {{ $data['score'] }}%; width: 100%; opacity: 0.9; transition: height 0.5s;"></div>
                                <small class="text-muted mt-2" style="font-size: 0.7rem; font-family: 'Fira Code', monospace;">{{ $data['date'] }}</small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted small">
                        Belum ada data eksekusi (log) skor yang cukup untuk menampilkan grafik.
                    </div>
                @endif
            </div>
        </div>

        <!-- Explore -->
        <div class="card">
            <div class="card-header pt-4 pb-2">
                <h5 class="fw-bold"><i class="fas fa-compass text-secondary me-2"></i> Eksplorasi Modul</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($newMaterials as $material)
                        <li class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-semibold text-truncate text-white" style="max-width: 180px;">{{ $material->title }}</h6>
                                    <span class="badge bg-primary">{{ $material->topic_label }}</span>
                                </div>
                                <a href="{{ route('student.materials.show', $material->slug) }}" class="btn btn-sm btn-primary rounded-circle" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-play" style="margin-left:2px;"></i>
                                </a>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item p-4 text-center text-muted">
                            // All modules compiled successfully.<br>Anda telah menjelajahi semua materi.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
