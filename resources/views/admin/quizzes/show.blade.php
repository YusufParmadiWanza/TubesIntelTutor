@extends('layouts.app')

@section('title', 'Detail Kuis: ' . $quiz->title)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0">Manajemen Soal Kuis</h3>
        <p class="text-muted">Kuis: {{ $quiz->title }}</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.quizzes.index') }}" class="btn btn-light border rounded-pill px-3 shadow-sm me-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('admin.questions.create', ['quiz_id' => $quiz->id]) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Soal
        </a>
    </div>
</div>

<!-- Info Kuis -->
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card bg-white border-0 shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Materi Terkait</div>
                <div class="fs-5 fw-semibold mt-1 text-truncate">{{ $quiz->material->title }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card bg-white border-0 shadow-sm border-start border-warning border-4">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Durasi / Passing Score</div>
                <div class="fs-5 fw-semibold mt-1">{{ $quiz->duration_minutes }} Menit / {{ $quiz->passing_score }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white border-0 shadow-sm border-start border-info border-4">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Total Soal</div>
                <div class="fs-5 fw-semibold mt-1">{{ $quiz->questions->count() }} Soal</div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Soal -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white pt-4 pb-2 border-bottom">
        <h5 class="fw-bold"><i class="fas fa-list-ol text-primary me-2"></i> Daftar Pertanyaan</h5>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($quiz->questions as $index => $question)
                <div class="list-group-item p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 35px; height: 35px; flex-shrink: 0;">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <h6 class="fw-bold mb-2 lh-base" style="font-size: 1.1rem;">{!! nl2br(e($question->question_text)) !!}</h6>
                                <div class="badge bg-light text-dark border">Urutan: {{ $question->order }}</div>
                            </div>
                        </div>
                        <div class="ms-3 d-flex flex-shrink-0">
                            <a href="{{ route('admin.questions.edit', $question->id) }}" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.questions.destroy', $question->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="row ps-5 ms-2 mt-3">
                        @foreach($question->options as $option)
                            <div class="col-md-6 mb-2">
                                <div class="p-2 border rounded {{ $option->option_key == $question->correct_option_key ? 'bg-success bg-opacity-10 border-success' : 'bg-light' }}">
                                    <span class="fw-bold me-2 {{ $option->option_key == $question->correct_option_key ? 'text-success' : '' }}">{{ $option->option_key }}.</span> 
                                    {{ $option->option_text }}
                                    
                                    @if($option->option_key == $question->correct_option_key)
                                        <i class="fas fa-check-circle text-success ms-2" title="Jawaban Benar"></i>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($question->explanation)
                        <div class="ps-5 ms-2 mt-3">
                            <div class="alert alert-info border-0 py-2 px-3 small mb-0">
                                <i class="fas fa-info-circle me-1"></i> <strong>Penjelasan:</strong> {{ $question->explanation }}
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-5 text-center text-muted">
                    <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                    <h5>Belum Ada Soal</h5>
                    <p>Kuis ini belum memiliki soal. Silakan tambahkan soal baru.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
