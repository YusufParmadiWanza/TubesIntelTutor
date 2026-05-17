@extends('layouts.app')

@section('title', 'Hasil Kuis Siswa')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0">Hasil Evaluasi Siswa</h3>
        <p class="text-muted">Pantau nilai dan rekomendasi KNN untuk setiap siswa.</p>
    </div>
</div>

<!-- Filter Box -->
<div class="card border-0 shadow-sm mb-4 bg-light">
    <div class="card-body p-3">
        <form action="{{ route('admin.results.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="user_id" class="form-select">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('user_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">-- Semua Kategori KNN --</option>
                    <option value="High" {{ request('category') == 'High' ? 'selected' : '' }}>High</option>
                    <option value="Medium" {{ request('category') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Low" {{ request('category') == 'Low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.results.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Siswa</th>
                        <th>Kuis</th>
                        <th>Skor</th>
                        <th>Waktu</th>
                        <th>Kategori KNN</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $attempt->created_at->format('d M Y, H:i') }}</td>
                            <td class="fw-bold">{{ $attempt->user->name }}</td>
                            <td>{{ Str::limit($attempt->quiz->title, 30) }}</td>
                            <td>
                                <span class="badge bg-{{ $attempt->score >= $attempt->quiz->passing_score ? 'success' : 'danger' }}">
                                    {{ number_format($attempt->score, 1) }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ floor($attempt->duration_seconds / 60) }}m {{ $attempt->duration_seconds % 60 }}s</td>
                            <td>
                                <span class="badge bg-{{ $attempt->category_badge }}">
                                    {{ $attempt->knn_category ?? '-' }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.results.show', $attempt->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                    <i class="fas fa-search me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat kuis yang diselesaikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($attempts->hasPages())
        <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
            {{ $attempts->links() }}
        </div>
    @endif
</div>
@endsection
