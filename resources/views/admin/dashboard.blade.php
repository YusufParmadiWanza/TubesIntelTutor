@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-1" style="font-family: 'Fira Code', monospace;"><i class="fas fa-terminal text-primary-custom me-2"></i>Dashboard Admin</h3>
        <p class="text-muted">Ringkasan sistem Tutor Cerdas Pemrograman Dasar.</p>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white;">
            <div class="card-body">
                <h6 class="text-uppercase text-white fw-bold mb-3" style="letter-spacing: 1px; opacity: 0.9;">Total Siswa</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold mb-0" style="font-family: 'Fira Code', monospace;">{{ $stats['total_students'] }}</h2>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
            <div class="card-body">
                <h6 class="text-uppercase text-white fw-bold mb-3" style="letter-spacing: 1px; opacity: 0.9;">Total Materi</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold mb-0" style="font-family: 'Fira Code', monospace;">{{ $stats['total_materials'] }}</h2>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, var(--secondary), #d97706); color: white;">
            <div class="card-body">
                <h6 class="text-uppercase text-white fw-bold mb-3" style="letter-spacing: 1px; opacity: 0.9;">Total Kuis</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold mb-0" style="font-family: 'Fira Code', monospace;">{{ $stats['total_quizzes'] }}</h2>
                    <i class="fas fa-tasks fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #ef4444, #b91c1c); color: white;">
            <div class="card-body">
                <h6 class="text-uppercase text-white fw-bold mb-3" style="letter-spacing: 1px; opacity: 0.9;">Kuis Diselesaikan</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold mb-0" style="font-family: 'Fira Code', monospace;">{{ $stats['total_attempts'] }}</h2>
                    <i class="fas fa-check-double fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column -->
    <div class="col-md-8 mb-4">
        <div class="card border-0">
            <div class="card-header pt-4 pb-2 border-bottom">
                <h5 class="fw-bold"><i class="fas fa-history text-secondary me-2"></i> Pengerjaan Kuis Terbaru</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Siswa</th>
                                <th>Kuis</th>
                                <th>Skor</th>
                                <th>Klasifikasi KNN</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttempts as $attempt)
                                <tr>
                                    <td class="ps-4 fw-medium text-white">{{ $attempt->user->name }}</td>
                                    <td class="text-white">{{ Str::limit($attempt->quiz->title, 30) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $attempt->score >= $attempt->quiz->passing_score ? 'success' : 'danger' }}">
                                            {{ number_format($attempt->score, 1) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $attempt->category_badge }}">
                                            {{ $attempt->knn_category ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-muted small" style="font-family: 'Fira Code', monospace;">{{ $attempt->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data pengerjaan kuis.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer border-top text-center p-3" style="background: transparent;">
                <a href="{{ route('admin.results.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">Lihat Semua Hasil</a>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-4">
        <!-- KNN Stats -->
        <div class="card border-0 mb-4">
            <div class="card-header pt-4 pb-2 border-bottom">
                <h5 class="fw-bold"><i class="fas fa-chart-pie text-info me-2"></i> Distribusi KNN</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-success me-2"></i> High (Sangat Baik)</span>
                        <span class="badge bg-success rounded-pill fs-6">{{ $classificationStats['High'] ?? 0 }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-warning me-2"></i> Medium (Cukup Baik)</span>
                        <span class="badge bg-warning rounded-pill fs-6">{{ $classificationStats['Medium'] ?? 0 }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-danger me-2"></i> Low (Perlu Perbaikan)</span>
                        <span class="badge bg-danger rounded-pill fs-6">{{ $classificationStats['Low'] ?? 0 }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Top Students -->
        <div class="card border-0">
            <div class="card-header pt-4 pb-2 border-bottom">
                <h5 class="fw-bold"><i class="fas fa-medal text-warning me-2"></i> Peringkat Siswa</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($topStudents as $index => $student)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div class="d-flex align-items-center">
                                <div class="text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold; background: linear-gradient(135deg, var(--primary), var(--secondary)); font-family: 'Fira Code', monospace;">
                                    #{{ $index + 1 }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-white">{{ $student->name }}</h6>
                                    <small class="text-muted">{{ $student->quiz_attempts_count }} Kuis Dikerjakan</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary fs-6">{{ number_format($student->quiz_attempts_avg_score, 1) }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item p-4 text-center text-muted">Belum ada data peringkat siswa.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
