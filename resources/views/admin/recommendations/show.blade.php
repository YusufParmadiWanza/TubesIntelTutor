@extends('layouts.app')

@section('title', 'Detail Rekomendasi Adaptif')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0">Detail Analisis Siswa</h3>
        <p class="text-muted">Hasil klasifikasi KNN dan rekomendasi materi untuk: <strong>{{ $recommendation->user->name }}</strong></p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.recommendations.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Student Info Card -->
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header pt-4 bg-transparent border-bottom-0">
                <h5 class="fw-bold"><i class="fas fa-user text-primary-custom me-2"></i> Profil Siswa</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; font-size: 24px; font-weight: bold;">
                        {{ substr($recommendation->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">{{ $recommendation->user->name }}</h5>
                        <p class="text-muted mb-0 small">{{ $recommendation->user->email }}</p>
                    </div>
                </div>

                <hr class="border-secondary opacity-25">

                <div class="mb-3">
                    <span class="text-muted small d-block mb-1 text-uppercase fw-semibold">Kuis yang Dikerjakan</span>
                    <strong class="text-white">{{ $recommendation->quizAttempt->quiz->title ?? 'N/A' }}</strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block mb-1 text-uppercase fw-semibold">Waktu Pengerjaan</span>
                    <strong class="text-white">{{ $recommendation->quizAttempt->created_at->format('d F Y, H:i') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <!-- Performance & KNN Result Card -->
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header pt-4 pb-2 bg-transparent">
                <h5 class="fw-bold"><i class="fas fa-chart-pie text-secondary me-2"></i> Hasil Performa & Klasifikasi (KNN)</h5>
            </div>
            <div class="card-body">
                <div class="row text-center mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="p-3 rounded bg-dark border border-secondary border-opacity-25 h-100">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-2">Skor Kuis</span>
                            <div class="fs-2 fw-bold text-white" style="font-family: 'Fira Code', monospace;">{{ $recommendation->quizAttempt->score ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="p-3 rounded bg-dark border border-secondary border-opacity-25 h-100">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-2">Salah / Benar</span>
                            <div class="fs-4 fw-bold text-white mt-2" style="font-family: 'Fira Code', monospace;">
                                <span class="text-danger">{{ $recommendation->quizAttempt->wrong_answers ?? 0 }}</span> / 
                                <span class="text-success">{{ $recommendation->quizAttempt->correct_answers ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded h-100" style="background: rgba(var(--bs-{{ $categoryInfo['color'] }}-rgb), 0.1); border: 1px solid rgba(var(--bs-{{ $categoryInfo['color'] }}-rgb), 0.3);">
                            <span class="text-{{ $categoryInfo['color'] }} small text-uppercase fw-bold d-block mb-2">Level Terklasifikasi</span>
                            <div class="fs-4 fw-bold text-{{ $categoryInfo['color'] }} mt-2 text-uppercase">
                                <i class="{{ $categoryInfo['icon'] }} me-2"></i> {{ $recommendation->category }}
                            </div>
                            <div class="small fw-semibold mt-1 text-{{ $categoryInfo['color'] }} opacity-75">
                                ({{ $categoryInfo['label'] }})
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-0">
                    <h6 class="fw-bold text-muted mb-3 text-uppercase small">Teks Rekomendasi yang Diberikan ke Siswa:</h6>
                    <div class="p-4 rounded" style="background: var(--bg-sidebar); border-left: 4px solid var(--bs-{{ $categoryInfo['color'] }});">
                        <p class="mb-0 text-white" style="line-height: 1.6; font-size: 1.05rem;">
                            "{{ $recommendation->recommendation_text }}"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <!-- Recommended Materials Detail -->
        <div class="card border-0 shadow-sm">
            <div class="card-header pt-4 pb-2 bg-transparent">
                <h5 class="fw-bold"><i class="fas fa-book-open text-primary-custom me-2"></i> Modul Adaptive yang Disarankan Sistem</h5>
                <p class="text-muted small mb-0 mt-1">Sistem mencari materi dengan <code>difficulty_level = '{{ $categoryInfo['level_id'] }}'</code> sesuai aturan ITS.</p>
            </div>
            <div class="card-body">
                @php
                    $materials = [];
                    if (!empty($recommendation->suggested_materials)) {
                        $materials = \App\Models\Material::whereIn('id', $recommendation->suggested_materials)->get();
                    }
                @endphp

                @if(count($materials) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Judul Materi</th>
                                    <th>Topik</th>
                                    <th>Tingkat Kesulitan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($materials as $material)
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted">#{{ $material->id }}</td>
                                        <td class="fw-bold text-white">{{ $material->title }}</td>
                                        <td><span class="badge bg-secondary">{{ $material->topic_label }}</span></td>
                                        <td>
                                            <span class="badge bg-{{ $material->difficulty_color }}">
                                                {{ $material->difficulty_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert bg-dark border-secondary text-center py-4 text-muted">
                        <i class="fas fa-info-circle fa-2x mb-3 d-block opacity-50"></i>
                        Tidak ada materi spesifik yang direkomendasikan pada sesi ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
