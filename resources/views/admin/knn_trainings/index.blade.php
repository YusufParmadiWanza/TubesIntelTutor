@extends('layouts.app')

@section('title', 'Data Training KNN')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0">Manajemen Data Latih KNN</h3>
        <p class="text-muted">Kelola dataset untuk algoritma rekomendasi K-Nearest Neighbors.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.knn-trainings.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Data Latih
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
                        <th>Label Siswa</th>
                        <th>Skor</th>
                        <th>Salah</th>
                        <th>Durasi (Detik)</th>
                        <th>Kategori Kelas</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainings as $index => $training)
                        <tr>
                            <td class="ps-4">{{ $trainings->firstItem() + $index }}</td>
                            <td class="fw-medium">{{ $training->label ?? 'Anonim' }}</td>
                            <td>{{ $training->score }}</td>
                            <td>{{ $training->wrong_answer_count }}</td>
                            <td>{{ $training->duration_seconds }}s</td>
                            <td>
                                @php
                                    $badgeColor = match($training->category) {
                                        'High' => 'success',
                                        'Medium' => 'warning',
                                        'Low' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">{{ $training->category }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.knn-trainings.edit', $training->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.knn-trainings.destroy', $training->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">Belum ada data training KNN.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($trainings->hasPages())
        <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
            {{ $trainings->links() }}
        </div>
    @endif
</div>
@endsection
