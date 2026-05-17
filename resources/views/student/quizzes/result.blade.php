@extends('layouts.app')

@section('title', 'Hasil Kuis')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <!-- Score Summary -->
        <div class="card border-0 mb-4 overflow-hidden shadow-lg" style="background: var(--bg-card);">
            <div class="row g-0">
                <div class="col-md-5 p-5 d-flex flex-column justify-content-center align-items-center text-center relative" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                    <h5 class="opacity-75 text-uppercase fw-bold mb-2 text-white" style="letter-spacing: 2px;">Nilai Akhir</h5>
                    
                    @php
                        $isPassed = $attempt->score >= $attempt->quiz->passing_score;
                        $scoreColor = $isPassed ? 'text-white' : 'text-warning';
                    @endphp
                    
                    <div class="display-1 fw-bold {{ $scoreColor }} mb-2" style="font-family: 'Fira Code', monospace; text-shadow: 0 4px 15px rgba(0,0,0,0.3);">{{ number_format($attempt->score, 0) }}</div>
                    <div class="opacity-75 mb-4 text-white" style="font-family: 'Fira Code', monospace;">dari 100</div>
                    
                    @if($isPassed)
                        <span class="badge fs-6 rounded-pill px-4 py-2" style="background: rgba(16,185,129,0.2); color: #34d399; border: 1px solid rgba(16,185,129,0.4); font-family: 'Fira Code', monospace;"><i class="fas fa-check-circle me-1"></i> LULUS</span>
                    @else
                        <span class="badge fs-6 rounded-pill px-4 py-2" style="background: rgba(239,68,68,0.2); color: #f87171; border: 1px solid rgba(239,68,68,0.4); font-family: 'Fira Code', monospace;"><i class="fas fa-times-circle me-1"></i> TIDAK LULUS</span>
                    @endif
                </div>
                
                <div class="col-md-7 p-5">
                    <h4 class="fw-bold mb-4 border-bottom pb-3 text-white" style="border-color: rgba(255,255,255,0.1) !important;">Statistik Pengerjaan</h4>
                    
                    <div class="row mb-4">
                        <div class="col-6 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="p-3 rounded-circle me-3" style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3);">
                                    <i class="fas fa-check fa-lg text-success"></i>
                                </div>
                                <div>
                                    <div class="text-muted small text-uppercase" style="letter-spacing: 1px;">Jawaban Benar</div>
                                    <div class="fs-5 fw-bold text-white" style="font-family: 'Fira Code', monospace;">{{ $attempt->correct_answers }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="p-3 rounded-circle me-3" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);">
                                    <i class="fas fa-times fa-lg text-danger"></i>
                                </div>
                                <div>
                                    <div class="text-muted small text-uppercase" style="letter-spacing: 1px;">Jawaban Salah</div>
                                    <div class="fs-5 fw-bold text-white" style="font-family: 'Fira Code', monospace;">{{ $attempt->wrong_answers }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <div class="p-3 rounded-circle me-3" style="background: rgba(56,189,248,0.1); border: 1px solid rgba(56,189,248,0.3);">
                                    <i class="fas fa-stopwatch fa-lg text-info"></i>
                                </div>
                                <div>
                                    <div class="text-muted small text-uppercase" style="letter-spacing: 1px;">Waktu Pengerjaan</div>
                                    <div class="fs-5 fw-bold text-white" style="font-family: 'Fira Code', monospace;">{{ floor($attempt->duration_seconds / 60) }}m {{ $attempt->duration_seconds % 60 }}s</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <div class="p-3 rounded-circle me-3" style="background: rgba(249,115,22,0.1); border: 1px solid rgba(249,115,22,0.3);">
                                    <i class="fas fa-list-ol fa-lg text-primary-custom"></i>
                                </div>
                                <div>
                                    <div class="text-muted small text-uppercase" style="letter-spacing: 1px;">Total Soal</div>
                                    <div class="fs-5 fw-bold text-white" style="font-family: 'Fira Code', monospace;">{{ $attempt->total_questions }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Recommendation (Pedagogical Model) -->
        @php
            $catColorClass = $categoryInfo['color'];
            $borderHex = '#3b82f6'; $textHex = '#60a5fa'; $bgHex = 'rgba(59,130,246,0.1)';
            if($catColorClass == 'success') { $borderHex = '#10b981'; $textHex = '#34d399'; $bgHex = 'rgba(16,185,129,0.1)'; }
            elseif($catColorClass == 'warning') { $borderHex = '#f59e0b'; $textHex = '#fbbf24'; $bgHex = 'rgba(245,158,11,0.1)'; }
            elseif($catColorClass == 'danger') { $borderHex = '#ef4444'; $textHex = '#f87171'; $bgHex = 'rgba(239,68,68,0.1)'; }
        @endphp

        <div class="card border-0 mb-4 shadow-sm" style="background: var(--bg-card); border-left: 4px solid {{ $borderHex }} !important;">
            <div class="card-header pt-4 pb-2 border-bottom-0" style="background: transparent;">
                <h5 class="fw-bold d-flex align-items-center text-white text-uppercase" style="letter-spacing: 1px;">
                    <i class="fas fa-robot me-3" style="color: {{ $textHex }};"></i> 
                    Analisis & Rekomendasi Cerdas (ITS)
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="alert mb-4" style="background: {{ $bgHex }}; border: 1px solid {{ $borderHex }}40; border-radius: 12px;">
                    <div class="d-flex align-items-start">
                        <div class="me-3 mt-1">
                            <i class="{{ $categoryInfo['icon'] }} fa-3x" style="color: {{ $textHex }};"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-2" style="color: {{ $textHex }}; font-family: 'Fira Code', monospace;">Kategori Kemampuan: {{ $attempt->knn_category }}</h5>
                            <p class="mb-0" style="color: #cbd5e1; line-height: 1.6;">{{ $attempt->recommendation->recommendation_text ?? 'Terus semangat belajar!' }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-end">
                    <a href="{{ route('student.dashboard') }}" class="btn rounded-pill px-4 fw-bold text-dark shadow" style="background-color: {{ $borderHex }}; border: none;">
                        {{ $categoryInfo['action'] }} <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Review Answers -->
        @if($attempt->knn_category !== 'Low')
        <div class="card border-0 mb-4" style="background: var(--bg-card);">
            <div class="card-header p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: rgba(255,255,255,0.1) !important; background: transparent;">
                <h5 class="fw-bold mb-0 text-white"><i class="fas fa-search me-2 text-primary-custom"></i> Review Jawaban</h5>
                <button class="btn btn-sm btn-outline-secondary rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#reviewCollapse" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);">
                    Tampilkan / Sembunyikan
                </button>
            </div>
            <div class="collapse show" id="reviewCollapse">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush rounded-bottom">
                        @foreach($attempt->answers as $index => $answer)
                            <div class="list-group-item p-4" style="background: {{ $answer->is_correct ? 'rgba(16,185,129,0.05)' : 'rgba(239,68,68,0.05)' }}; border-color: rgba(255,255,255,0.05) !important;">
                                <div class="d-flex align-items-start mb-2">
                                    <div class="me-3 mt-1">
                                        @if($answer->is_correct)
                                            <i class="fas fa-check-circle text-success fa-2x"></i>
                                        @else
                                            <i class="fas fa-times-circle text-danger fa-2x"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-white" style="line-height: 1.5; font-family: 'Fira Code', monospace;"><span class="text-muted">{{ $index + 1 }}.</span> {{ $answer->question->question_text }}</h6>
                                        
                                        <div class="mt-3">
                                            <p class="mb-1 small">
                                                <span class="text-muted">Jawaban Anda:</span> 
                                                <strong class="{{ $answer->is_correct ? 'text-success' : 'text-danger' }}" style="font-family: 'Fira Code', monospace;">
                                                    {{ $answer->selected_option_key ?? 'Tidak Dijawab' }}
                                                </strong>
                                            </p>
                                            
                                            @if(!$answer->is_correct)
                                                <p class="mb-1 small">
                                                    <span class="text-muted">Kunci Jawaban:</span> 
                                                    <strong class="text-success" style="font-family: 'Fira Code', monospace;">{{ $answer->question->correct_option_key }}</strong>
                                                </p>
                                            @endif
                                        </div>
                                        
                                        @if($answer->question->explanation)
                                            <div class="alert border-0 p-3 mt-3 mb-0 small" style="background: rgba(56,189,248,0.1); border: 1px solid rgba(56,189,248,0.2) !important; color: #bae6fd; border-radius: 8px;">
                                                <strong><i class="fas fa-lightbulb text-warning me-1"></i> Penjelasan:</strong><br>
                                                <span style="color: #cbd5e1;">{{ $answer->question->explanation }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="card border-0 mb-4" style="background: var(--bg-card);">
            <div class="card-header p-4 border-bottom" style="border-color: rgba(255,255,255,0.1) !important; background: transparent;">
                <h5 class="fw-bold mb-0 text-white"><i class="fas fa-lock me-2 text-primary-custom"></i> Review Jawaban Terkunci</h5>
            </div>
            <div class="card-body p-5 text-center">
                <i class="fas fa-lock fa-3x text-muted mb-3" style="opacity: 0.5;"></i>
                <h5 class="fw-bold text-white mb-2">Review Jawaban Tidak Tersedia</h5>
                <p class="text-muted mb-0" style="max-width: 600px; margin: 0 auto;">Karena nilai Anda termasuk dalam kategori Tingkat Rendah (Low), fitur review jawaban dikunci. Silakan pelajari kembali materi pemula dan kerjakan ulang kuis ini sebagai remedial untuk dapat melihat review jawaban.</p>
            </div>
        </div>
        @endif

        <!-- KNN Details (Educational Display) -->
        <div class="card border-0 mb-5" style="background: var(--bg-card);">
            <div class="card-header p-4 d-flex justify-content-between align-items-center" style="background: rgba(15,23,42,0.8); border-bottom: 1px solid rgba(255,255,255,0.05); border-radius: 16px 16px 0 0;">
                <h5 class="fw-bold mb-0 text-white"><i class="fas fa-cogs me-2 text-info"></i> Proses Klasifikasi KNN</h5>
                <button class="btn btn-sm btn-outline-secondary rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#knnCollapse" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);">
                    Lihat Detail Perhitungan
                </button>
            </div>
            <div class="collapse" id="knnCollapse">
                <div class="card-body p-4" style="background: rgba(15,23,42,0.4);">
                    <p class="text-muted small mb-4">Sistem ini menggunakan algoritma K-Nearest Neighbors (K=3) dengan Min-Max Normalization dan Euclidean Distance untuk mengklasifikasikan kemampuan Anda secara cerdas.</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 class="fw-bold text-white mb-3"><span class="text-primary-custom">1.</span> Input Data Anda</h6>
                            <table class="table table-sm table-bordered" style="--bs-table-bg: transparent; --bs-table-border-color: rgba(255,255,255,0.1);">
                                <tr><th class="text-muted">Skor</th><td class="text-white fw-bold" style="font-family: 'Fira Code', monospace;">{{ $knnDetails['input']['score'] }}</td></tr>
                                <tr><th class="text-muted">Jawaban Salah</th><td class="text-white fw-bold" style="font-family: 'Fira Code', monospace;">{{ $knnDetails['input']['wrong_answer_count'] }}</td></tr>
                                <tr><th class="text-muted">Waktu (Detik)</th><td class="text-white fw-bold" style="font-family: 'Fira Code', monospace;">{{ $knnDetails['input']['duration_seconds'] }}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h6 class="fw-bold text-white mb-3"><span class="text-primary-custom">2.</span> Data Input Ternormalisasi (0-1)</h6>
                            <table class="table table-sm table-bordered" style="--bs-table-bg: transparent; --bs-table-border-color: rgba(255,255,255,0.1);">
                                <tr><th class="text-muted">Skor</th><td class="text-info fw-bold" style="font-family: 'Fira Code', monospace;">{{ round($knnDetails['normalized_input']['score'], 4) }}</td></tr>
                                <tr><th class="text-muted">Jawaban Salah</th><td class="text-info fw-bold" style="font-family: 'Fira Code', monospace;">{{ round($knnDetails['normalized_input']['wrong_answer_count'], 4) }}</td></tr>
                                <tr><th class="text-muted">Waktu (Detik)</th><td class="text-info fw-bold" style="font-family: 'Fira Code', monospace;">{{ round($knnDetails['normalized_input']['duration_seconds'], 4) }}</td></tr>
                            </table>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 text-white"><span class="text-primary-custom">3.</span> Tiga Tetangga Terdekat (K=3)</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered" style="--bs-table-bg: transparent; --bs-table-border-color: rgba(255,255,255,0.1);">
                            <thead style="background: rgba(255,255,255,0.05);">
                                <tr>
                                    <th class="text-muted">Rank</th>
                                    <th class="text-muted">Jarak Euclidean</th>
                                    <th class="text-muted">Kategori</th>
                                    <th class="text-muted">Skor Asli</th>
                                    <th class="text-muted">Salah Asli</th>
                                    <th class="text-muted">Waktu Asli</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($knnDetails['k_nearest'] as $index => $neighbor)
                                    <tr>
                                        <td class="text-center fw-bold text-white">{{ $index + 1 }}</td>
                                        <td class="text-danger fw-bold" style="font-family: 'Fira Code', monospace;">{{ round($neighbor['distance'], 4) }}</td>
                                        <td><span class="badge" style="background: rgba(255,255,255,0.1); color: #cbd5e1;">{{ $neighbor['category'] }}</span></td>
                                        <td class="text-white">{{ $neighbor['score'] }}</td>
                                        <td class="text-white">{{ $neighbor['wrong_answer_count'] }}</td>
                                        <td class="text-white">{{ $neighbor['duration_seconds'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="alert border-0 mt-3 mb-0" style="background: rgba(56,189,248,0.1); border-radius: 12px; border-left: 4px solid #38bdf8 !important;">
                        <strong class="text-info d-block mb-2"><span class="text-white">4.</span> Hasil Voting Mayoritas:</strong>
                        <div class="ps-3 mb-3" style="font-family: 'Fira Code', monospace; color: #cbd5e1;">
                            @foreach($knnDetails['votes'] as $cat => $votes)
                                <div class="mb-1"><i class="fas fa-vote-yea me-2 text-muted"></i> {{ $cat }}: <span class="text-white fw-bold">{{ $votes }}</span> suara</div>
                            @endforeach
                        </div>
                        <hr style="border-color: rgba(56,189,248,0.2);">
                        <div class="d-flex align-items-center mt-3">
                            <i class="fas fa-robot fa-2x text-info me-3"></i>
                            <span class="fw-bold fs-5 text-white">Kesimpulan Akhir: Kategori <span class="text-info text-uppercase">{{ $knnDetails['category'] }}</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
