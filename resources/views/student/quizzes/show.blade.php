@extends('layouts.app')

@section('title', 'Persiapan Kuis: ' . $quiz->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 mt-4" style="background: var(--bg-card);">
            <div class="card-header p-4 text-center border-bottom-0" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 16px 16px 0 0;">
                <i class="fas fa-clipboard-check fa-4x mb-3 text-white" style="opacity: 0.8;"></i>
                <h3 class="fw-bold mb-0 text-white" style="font-family: 'Fira Code', monospace;">{{ $quiz->title }}</h3>
            </div>
            
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <p class="text-muted lead">{{ $quiz->description ?? 'Uji pemahaman Anda pada topik ini.' }}</p>
                </div>

                <div class="row text-center mb-5 p-4 rounded-4" style="background: rgba(15,23,42,0.6); border: 1px solid rgba(255,255,255,0.05);">
                    <div class="col-4" style="border-right: 1px solid rgba(255,255,255,0.1);">
                        <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                        <h5 class="fw-bold text-white">{{ $quiz->duration_minutes }}</h5>
                        <span class="text-muted small text-uppercase" style="letter-spacing: 1px; font-family: 'Fira Code', monospace;">Menit</span>
                    </div>
                    <div class="col-4" style="border-right: 1px solid rgba(255,255,255,0.1);">
                        <i class="fas fa-question-circle fa-2x text-info mb-2"></i>
                        <h5 class="fw-bold text-white">{{ $quiz->questions()->count() }}</h5>
                        <span class="text-muted small text-uppercase" style="letter-spacing: 1px; font-family: 'Fira Code', monospace;">Soal</span>
                    </div>
                    <div class="col-4">
                        <i class="fas fa-star fa-2x text-success mb-2"></i>
                        <h5 class="fw-bold text-white">{{ $quiz->passing_score }}</h5>
                        <span class="text-muted small text-uppercase" style="letter-spacing: 1px; font-family: 'Fira Code', monospace;">Batas Lulus</span>
                    </div>
                </div>

                <div class="alert mb-4" style="background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.3); color: #fbbf24; border-radius: 12px; border-left: 4px solid var(--secondary) !important;">
                    <h6 class="fw-bold text-white"><i class="fas fa-exclamation-triangle me-2 text-warning"></i> Perhatian!</h6>
                    <ul class="mb-0 small ps-3 mt-2" style="color: #cbd5e1;">
                        <li>Waktu akan mulai berjalan setelah Anda menekan tombol "Mulai Kuis".</li>
                        <li>Pastikan koneksi internet stabil.</li>
                        <li>Jawaban akan otomatis tersimpan jika waktu habis.</li>
                        <li>Hasil kuis ini akan dianalisis oleh algoritma K-Nearest Neighbors (KNN) untuk memberikan rekomendasi belajar yang adaptif.</li>
                    </ul>
                </div>

                <div class="d-grid gap-3 mt-5">
                    @if(isset($passedAttempt) && $passedAttempt)
                        <div class="alert mb-0 text-start" style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); color: #34d399; border-radius: 12px; border-left: 4px solid #10b981 !important;">
                            <h6 class="fw-bold mb-1"><i class="fas fa-check-circle me-2"></i> Kuis Selesai ({{ $passedAttempt->knn_category }})</h6>
                            <p class="mb-0 small">Anda telah mendapatkan nilai Cukup/Sangat Baik pada kuis ini. Anda tidak perlu mengulang kuis ini lagi.</p>
                        </div>
                        <a href="{{ route('student.quizzes.result', $passedAttempt->id) }}" class="btn btn-success w-100 btn-lg rounded-pill fw-bold shadow-sm" style="font-family: 'Fira Code', monospace;">
                            <i class="fas fa-chart-bar me-2"></i> Lihat Hasil Analisis Anda
                        </a>
                    @elseif($ongoingAttempt)
                        <a href="{{ route('student.quizzes.take', $ongoingAttempt->id) }}" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark shadow-sm">
                            <i class="fas fa-play me-2"></i> Lanjutkan Kuis yang Sedang Berjalan
                        </a>
                    @else
                        <form action="{{ route('student.quizzes.start', $quiz->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold shadow-sm" style="font-family: 'Fira Code', monospace;">
                                <i class="fas fa-rocket me-2"></i> Mulai Kuis Sekarang
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('student.materials.show', $quiz->material->slug) }}" class="btn btn-outline-secondary rounded-pill fw-bold" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Materi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
