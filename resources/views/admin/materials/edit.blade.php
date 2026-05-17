@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-0">Edit Materi</h3>
        <p class="text-muted">Perbarui modul pembelajaran.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.materials.update', $material->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Materi</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $material->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="topic" class="form-label fw-semibold">Topik</label>
                    <select class="form-select @error('topic') is-invalid @enderror" id="topic" name="topic" required>
                        <option value="">-- Pilih Topik --</option>
                        @foreach($topics as $key => $label)
                            <option value="{{ $key }}" {{ old('topic', $material->topic) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('topic')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="difficulty_level" class="form-label fw-semibold">Tingkat Kesulitan</label>
                    <select class="form-select @error('difficulty_level') is-invalid @enderror" id="difficulty_level" name="difficulty_level" required>
                        <option value="rendah" {{ old('difficulty_level', $material->difficulty_level) == 'rendah' ? 'selected' : '' }}>Pemula (Rendah)</option>
                        <option value="sedang" {{ old('difficulty_level', $material->difficulty_level) == 'sedang' ? 'selected' : '' }}>Menengah (Sedang)</option>
                        <option value="tinggi" {{ old('difficulty_level', $material->difficulty_level) == 'tinggi' ? 'selected' : '' }}>Mahir (Tinggi)</option>
                    </select>
                    @error('difficulty_level')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Deskripsi Singkat</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="2">{{ old('description', $material->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="form-label fw-semibold">Isi Materi (HTML diizinkan)</label>
                <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="10" required>{{ old('content', $material->content) }}</textarea>
                <small class="text-muted">Gunakan tag HTML dasar seperti &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, dan &lt;strong&gt; untuk memformat teks.</small>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="order" class="form-label fw-semibold">Urutan Modul</label>
                    <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $material->order) }}" min="1" required>
                    @error('order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $material->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">Materi Aktif (Bisa dilihat siswa)</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 border-top pt-4">
                <a href="{{ route('admin.materials.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#content',
        height: 400,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
        'bold italic backcolor | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'removeformat | help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
    });
</script>
@endpush
