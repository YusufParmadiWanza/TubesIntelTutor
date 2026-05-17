@extends('layouts.app')

@section('title', 'Detail Evaluasi: ' . $attempt->user->name)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-1 text-white" style="font-family: 'Fira Code', monospace;"><i class="fas fa-microscope text-primary-custom me-2"></i>Detail Hasil Evaluasi Siswa</h3>
        <p class="text-muted">Kuis: <span class="text-white">{{ $attempt->quiz->title }}</span></p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.results.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Profil Siswa -->
        <div class="card border-0 mb-4" style="background: var(--bg-card);">
            <div class="card-body text-center p-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: rgba(56,189,248,0.1); border: 1px solid rgba(56,189,248,0.3);">
                    <i class="fas fa-user fa-3x text-info"></i>
                </div>
                <h5 class="fw-bold mb-1 text-white" style="font-family: 'Fira Code', monospace;">{{ $attempt->user->name }}</h5>
                <p class="text-muted small mb-0">{{ $attempt->user->email }}</p>
                <hr style="border-color: rgba(255,255,255,0.1);">
                <div class="d-flex justify-content-between text-muted small">
                    <span>Mulai:</span>
                    <span class="text-info fw-semibold" style="font-family: 'Fira Code', monospace;">{{ $attempt->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- KNN Info -->
        @php
            $catColorClass = $attempt->category_badge;
            $borderHex = '#3b82f6'; $textHex = '#60a5fa'; $bgHex = 'rgba(59,130,246,0.1)';
            if($catColorClass == 'success') { $borderHex = '#10b981'; $textHex = '#34d399'; $bgHex = 'rgba(16,185,129,0.1)'; }
            elseif($catColorClass == 'warning') { $borderHex = '#f59e0b'; $textHex = '#fbbf24'; $bgHex = 'rgba(245,158,11,0.1)'; }
            elseif($catColorClass == 'danger') { $borderHex = '#ef4444'; $textHex = '#f87171'; $bgHex = 'rgba(239,68,68,0.1)'; }
        @endphp

        <div class="card border-0 shadow-sm" style="background: var(--bg-card); border-top: 4px solid {{ $borderHex }} !important;">
            <div class="card-header pt-4 pb-2 border-bottom-0" style="background: transparent;">
                <h6 class="fw-bold text-uppercase text-white" style="letter-spacing: 1px;"><i class="fas fa-robot me-2" style="color: {{ $textHex }};"></i> Klasifikasi KNN Sistem</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <span class="badge fs-5 rounded-pill px-4 py-2" style="background: {{ $bgHex }}; color: {{ $textHex }}; border: 1px solid {{ $borderHex }}60; font-family: 'Fira Code', monospace;">
                        {{ $attempt->knn_category ?? 'Belum Diklasifikasi' }}
                    </span>
                </div>
                <div class="alert border-0 small" style="background: rgba(15,23,42,0.6); border: 1px solid rgba(255,255,255,0.05) !important; color: #cbd5e1; border-radius: 12px; border-left: 3px solid {{ $borderHex }} !important;">
                    <strong class="d-block mb-1 text-white"><i class="fas fa-lightbulb text-warning me-1"></i> Rekomendasi ITS:</strong>
                    <span style="line-height: 1.6;">{{ $attempt->recommendation->recommendation_text ?? 'Tidak ada rekomendasi spesifik.' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <!-- Score Board -->
        <div class="card border-0 mb-4" style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.05) !important;">
            <div class="card-body p-4">
                <div class="row align-items-center text-center">
                    <div class="col-4" style="border-right: 1px solid rgba(255,255,255,0.1);">
                        <div class="text-uppercase small text-muted mb-1" style="letter-spacing: 1px;">Nilai Akhir</div>
                        <div class="display-4 fw-bold {{ $attempt->score >= $attempt->quiz->passing_score ? 'text-success' : 'text-danger' }}" style="font-family: 'Fira Code', monospace; text-shadow: 0 0 15px {{ $attempt->score >= $attempt->quiz->passing_score ? 'rgba(16,185,129,0.3)' : 'rgba(239,68,68,0.3)' }};">
                            {{ number_format($attempt->score, 1) }}
                        </div>
                    </div>
                    <div class="col-4" style="border-right: 1px solid rgba(255,255,255,0.1);">
                        <div class="text-uppercase small text-muted mb-1" style="letter-spacing: 1px;">Benar / Salah</div>
                        <div class="fs-4 fw-bold" style="font-family: 'Fira Code', monospace;">
                            <span class="text-success">{{ $attempt->correct_answers }}</span> <span class="text-muted">/</span> <span class="text-danger">{{ $attempt->wrong_answers }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-uppercase small text-muted mb-1" style="letter-spacing: 1px;">Durasi</div>
                        <div class="fs-4 fw-bold text-warning" style="font-family: 'Fira Code', monospace;">
                            {{ floor($attempt->duration_seconds / 60) }}m {{ $attempt->duration_seconds % 60 }}s
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jawaban Detail -->
        <div class="card border-0" style="background: var(--bg-card);">
            <div class="card-header pt-4 pb-3" style="background: transparent; border-bottom: 1px solid rgba(255,255,255,0.05);">
                <h5 class="fw-bold text-white mb-0"><i class="fas fa-tasks text-primary-custom me-2"></i> Lembar Jawaban</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" style="--bs-table-bg: transparent;">
                        <thead style="background: rgba(15,23,42,0.6);">
                            <tr>
                                <th class="ps-4 text-muted border-bottom-0">No</th>
                                <th class="text-muted border-bottom-0">Pertanyaan</th>
                                <th class="text-center text-muted border-bottom-0">Kunci</th>
                                <th class="text-center text-muted border-bottom-0">Jwb Siswa</th>
                                <th class="pe-4 text-center text-muted border-bottom-0">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attempt->answers as $index => $answer)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <td class="ps-4 text-muted" style="font-family: 'Fira Code', monospace;">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="text-truncate text-white" style="max-width: 300px;" title="{{ $answer->question->question_text }}">
                                            {{ $answer->question->question_text }}
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold text-success" style="font-family: 'Fira Code', monospace;">{{ $answer->question->correct_option_key }}</td>
                                    <td class="text-center fw-bold {{ $answer->is_correct ? 'text-success' : 'text-danger' }}" style="font-family: 'Fira Code', monospace;">{{ $answer->selected_option_key ?? '-' }}</td>
                                    <td class="pe-4 text-center">
                                        @if($answer->is_correct)
                                            <i class="fas fa-check-circle text-success fs-5"></i>
                                        @else
                                            <i class="fas fa-times-circle text-danger fs-5"></i>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
