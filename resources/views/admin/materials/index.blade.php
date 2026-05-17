@extends('layouts.app')

@section('title', 'Kelola Materi Belajar')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0">Materi Belajar</h3>
        <p class="text-muted">Kelola konten modul pembelajaran untuk siswa.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.materials.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Materi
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
                        <th>Judul Materi</th>
                        <th>Topik (Kategori)</th>
                        <th>Kesulitan</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $index => $material)
                        <tr>
                            <td class="ps-4">{{ $materials->firstItem() + $index }}</td>
                            <td class="fw-bold">{{ $material->title }}</td>
                            <td><span class="badge bg-secondary">{{ $material->topic_label }}</span></td>
                            <td><span class="badge bg-{{ $material->difficulty_color }}">{{ $material->difficulty_label }}</span></td>
                            <td>Modul #{{ $material->order }}</td>
                            <td>
                                @if($material->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.materials.edit', $material->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.materials.destroy', $material->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">Belum ada data materi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($materials->hasPages())
        <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
            {{ $materials->links() }}
        </div>
    @endif
</div>
@endsection
