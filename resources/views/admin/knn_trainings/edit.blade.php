@extends('layouts.app')

@section('title', 'Edit Data Training KNN')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-0">Edit Data Latih KNN</h3>
        <p class="text-muted">Perbarui profil kemampuan siswa acuan.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.knn-trainings.update', $knnTraining->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="label" class="form-label fw-semibold">Label Identitas (Opsional)</label>
                    <input type="text" class="form-control @error('label') is-invalid @enderror" id="label" name="label" value="{{ old('label', $knnTraining->label) }}" placeholder="Contoh: Siswa A">
                    @error('label')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="category" class="form-label fw-semibold">Kategori Klasifikasi</label>
                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="High" {{ old('category', $knnTraining->category) == 'High' ? 'selected' : '' }}>High (Sangat Baik)</option>
                        <option value="Medium" {{ old('category', $knnTraining->category) == 'Medium' ? 'selected' : '' }}>Medium (Cukup Baik)</option>
                        <option value="Low" {{ old('category', $knnTraining->category) == 'Low' ? 'selected' : '' }}>Low (Kurang)</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="score" class="form-label fw-semibold">Nilai Ujian (0-100)</label>
                    <input type="number" step="0.01" class="form-control @error('score') is-invalid @enderror" id="score" name="score" value="{{ old('score', $knnTraining->score) }}" min="0" max="100" required>
                    @error('score')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="wrong_answer_count" class="form-label fw-semibold">Jumlah Jawaban Salah</label>
                    <input type="number" class="form-control @error('wrong_answer_count') is-invalid @enderror" id="wrong_answer_count" name="wrong_answer_count" value="{{ old('wrong_answer_count', $knnTraining->wrong_answer_count) }}" min="0" required>
                    @error('wrong_answer_count')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="duration_seconds" class="form-label fw-semibold">Durasi Pengerjaan (Detik)</label>
                    <input type="number" class="form-control @error('duration_seconds') is-invalid @enderror" id="duration_seconds" name="duration_seconds" value="{{ old('duration_seconds', $knnTraining->duration_seconds) }}" min="1" required>
                    @error('duration_seconds')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 border-top pt-4">
                <a href="{{ route('admin.knn-trainings.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
