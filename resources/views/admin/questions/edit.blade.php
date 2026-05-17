@extends('layouts.app')

@section('title', 'Edit Soal')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-0">Edit Soal</h3>
        <p class="text-muted">Untuk Kuis: {{ $question->quiz->title }}</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.questions.update', $question->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="question_text" class="form-label fw-semibold">Teks Pertanyaan</label>
                <textarea class="form-control @error('question_text') is-invalid @enderror" id="question_text" name="question_text" rows="3" required>{{ old('question_text', $question->question_text) }}</textarea>
                @error('question_text')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <h5 class="fw-bold mb-3 border-bottom pb-2">Pilihan Jawaban</h5>
            
            <div class="row g-3 mb-4">
                @foreach(['A', 'B', 'C', 'D'] as $key)
                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body p-3">
                                <label for="options_{{ $key }}" class="form-label fw-bold">Pilihan {{ $key }}</label>
                                <textarea class="form-control @error('options.'.$key) is-invalid @enderror" id="options_{{ $key }}" name="options[{{ $key }}]" rows="2" required>{{ old('options.'.$key, $options[$key] ?? '') }}</textarea>
                                @error('options.'.$key)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="correct_option_key" class="form-label fw-bold text-success"><i class="fas fa-check-circle me-1"></i> Kunci Jawaban Benar</label>
                    <select class="form-select @error('correct_option_key') is-invalid @enderror border-success" id="correct_option_key" name="correct_option_key" required>
                        <option value="">-- Pilih Jawaban Benar --</option>
                        @foreach(['A', 'B', 'C', 'D'] as $key)
                            <option value="{{ $key }}" {{ old('correct_option_key', $question->correct_option_key) == $key ? 'selected' : '' }}>Pilihan {{ $key }}</option>
                        @endforeach
                    </select>
                    @error('correct_option_key')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-2 mb-3 mb-md-0">
                    <label for="order" class="form-label fw-semibold">Urutan</label>
                    <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $question->order) }}" min="1" required>
                    @error('order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="explanation" class="form-label fw-semibold text-info"><i class="fas fa-info-circle me-1"></i> Penjelasan (Opsional)</label>
                    <textarea class="form-control @error('explanation') is-invalid @enderror border-info" id="explanation" name="explanation" rows="2">{{ old('explanation', $question->explanation) }}</textarea>
                    @error('explanation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 border-top pt-4">
                <a href="{{ route('admin.quizzes.show', $question->quiz_id) }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
