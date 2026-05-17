@extends('layouts.app')

@section('title', 'Kelola Kuis')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0">Manajemen Kuis</h3>
        <p class="text-muted">Kelola kuis dan soal untuk setiap materi.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Kuis
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Kuis</th>
                        <th>Materi Terkait</th>
                        <th>Waktu</th>
                        <th>Batas Lulus</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quizzes as $index => $quiz)
                        <tr>
                            <td class="ps-4">{{ $quizzes->firstItem() + $index }}</td>
                            <td class="fw-bold text-primary">{{ $quiz->title }}</td>
                            <td>{{ $quiz->material->title }}</td>
                            <td><i class="far fa-clock text-muted me-1"></i> {{ $quiz->duration_minutes }} Menit</td>
                            <td><span class="badge bg-secondary">{{ $quiz->passing_score }}</span></td>
                            <td>
                                @if($quiz->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.quizzes.show', $quiz->id) }}" class="btn btn-sm btn-outline-info" title="Kelola Soal"><i class="fas fa-eye"></i> Soal</a>
                                <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.quizzes.destroy', $quiz->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kuis ini? Semua soal di dalamnya juga akan terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">Belum ada data kuis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($quizzes->hasPages())
        <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
            {{ $quizzes->links() }}
        </div>
    @endif
</div>
@endsection
