@extends('layouts.app')

@section('title', $material->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb p-3 rounded shadow-sm" style="background: rgba(15,23,42,0.6); border: 1px solid rgba(255,255,255,0.05);">
                <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}" class="text-decoration-none text-primary-custom"><i class="fas fa-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('student.materials.index') }}" class="text-decoration-none text-muted">Materi</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($material->title, 30) }}</li>
            </ol>
        </nav>

        <!-- Material Content -->
        <div class="card border-0 mb-4" style="background: var(--bg-card);">
            <div class="card-header p-4 border-bottom" style="border-color: rgba(255,255,255,0.1) !important; background: transparent;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 border border-primary-subtle" style="font-family: 'Fira Code', monospace;">
                            Topik: {{ $material->topic_label }}
                        </span>
                        <h2 class="fw-bold mb-0 text-white" style="font-family: 'Fira Code', monospace;">{{ $material->title }}</h2>
                    </div>
                    <div class="text-muted text-end d-none d-md-block" style="font-family: 'Fira Code', monospace;">
                        <small>Modul #{{ $material->order }}</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5 fs-5 lh-lg" style="color: #cbd5e1; background: rgba(15,23,42,0.3);">
                <!-- Konten materi (bisa berupa teks panjang atau HTML) -->
                <div class="material-content">
                    {!! $material->content !!}
                </div>
            </div>
            
            <div class="card-footer p-4 border-top" style="border-color: rgba(255,255,255,0.1) !important; background: transparent;">
                <div class="d-flex justify-content-between">
                    @if($previous)
                        <a href="{{ route('student.materials.show', $previous->slug) }}" class="btn btn-outline-secondary rounded-pill px-4" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);">
                            <i class="fas fa-arrow-left me-2"></i> Sebelumnya
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if($next)
                        <a href="{{ route('student.materials.show', $next->slug) }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow">
                            Selanjutnya <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    @else
                        <div></div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Associated Quizzes -->
        @if($material->quizzes->count() > 0)
            <div class="card border-0 border-start border-warning border-4 mb-5" style="background: rgba(15,23,42,0.5);">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3 text-white"><i class="fas fa-tasks text-warning me-2"></i> Uji Pemahamanmu</h4>
                    <p class="text-muted mb-4">Kerjakan kuis berikut untuk menguji pemahaman Anda tentang materi ini. Sistem cerdas kami akan menganalisis hasil dan memberikan rekomendasi yang sesuai.</p>
                    
                    <div class="list-group list-group-flush rounded border" style="border-color: rgba(255,255,255,0.1) !important;">
                        @foreach($material->quizzes as $quiz)
                            <div class="list-group-item d-flex justify-content-between align-items-center p-3" style="background: transparent; border-color: rgba(255,255,255,0.1) !important;">
                                <div>
                                    <h6 class="mb-1 fw-bold text-white" style="font-family: 'Fira Code', monospace;">{{ $quiz->title }}</h6>
                                    <small class="text-muted" style="font-family: 'Fira Code', monospace;"><i class="far fa-clock me-1 text-primary-custom"></i> Waktu: {{ $quiz->duration_minutes }} Menit &bull; <i class="fas fa-check-double me-1 text-success"></i> KKM: {{ $quiz->passing_score }}</small>
                                </div>
                                <a href="{{ route('student.quizzes.show', $quiz->id) }}" class="btn btn-warning rounded-pill text-dark fw-bold px-4 shadow-sm">
                                    Mulai Kuis <i class="fas fa-play-circle ms-1"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

@push('styles')
<style>
    /* Styling khusus untuk format teks dari WYSIWYG editor di mode gelap */
    .material-content h1, .material-content h2, .material-content h3 { color: white; margin-top: 1.5rem; margin-bottom: 1rem; font-family: 'Fira Code', monospace; }
    .material-content p { color: #cbd5e1; line-height: 1.7; margin-bottom: 1rem; }
    .material-content pre { background: rgba(0,0,0,0.3) !important; color: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); }
    .material-content code { color: var(--primary); font-family: 'Fira Code', monospace; background: rgba(249,115,22,0.1); padding: 0.2rem 0.4rem; border-radius: 4px; }
    .material-content a { color: var(--primary); text-decoration: none; border-bottom: 1px dashed var(--primary); }
</style>
@endpush
@endsection
