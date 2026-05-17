@extends('layouts.app')

@section('title', 'Rekomendasi Adaptif (ITS)')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold mb-0"><i class="fas fa-brain text-primary-custom me-2"></i> Rekomendasi Adaptif (ITS)</h3>
        <p class="text-muted">Sistem Tutor Cerdas - Monitoring klasifikasi kemampuan dan rekomendasi siswa.</p>
    </div>
</div>

<!-- Level Distribution Cards -->
<div class="row mb-4">
    @foreach([
        ['level' => 'tinggi', 'title' => 'Level Mahir (Tinggi)', 'color' => 'success', 'icon' => 'fa-star'],
        ['level' => 'sedang', 'title' => 'Level Menengah (Sedang)', 'color' => 'warning', 'icon' => 'fa-chart-line'],
        ['level' => 'rendah', 'title' => 'Level Pemula (Rendah)', 'color' => 'danger', 'icon' => 'fa-seedling']
    ] as $stat)
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid var(--bs-{{ $stat['color'] }}) !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle p-3 bg-{{ $stat['color'] }} bg-opacity-10 text-{{ $stat['color'] }}">
                                <i class="fas {{ $stat['icon'] }} fa-2x"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-muted mb-0 small text-uppercase fw-semibold">{{ $stat['title'] }}</p>
                            <h3 class="mb-0 fw-bold" style="font-family: 'Fira Code', monospace;">{{ $levelDistribution[$stat['level']] ?? 0 }} <span class="fs-6 text-muted">Siswa</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <!-- Adaptive Rules Panel -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header pt-4 pb-0 bg-transparent border-bottom-0">
                <h5 class="fw-bold"><i class="fas fa-cogs text-secondary me-2"></i> Logika Adaptive Learning Rule-Based</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($adaptiveRules as $key => $rule)
                    <div class="col-md-4 mb-3">
                        <div class="p-3 rounded border border-{{ $rule['color'] }}-subtle bg-{{ $rule['color'] }} bg-opacity-10">
                            <h6 class="fw-bold text-{{ $rule['color'] }}"><i class="{{ $rule['icon'] }} me-2"></i> {{ $rule['condition'] }}</h6>
                            <hr class="my-2 border-{{ $rule['color'] }} opacity-25">
                            <div class="fw-semibold mb-1">Tindakan Sistem:</div>
                            <div class="small fw-bold text-white mb-2">{{ $rule['action'] }}</div>
                            <div class="small text-muted">{{ $rule['description'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Latest Recommendations Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header pt-4 pb-2 bg-transparent">
                <h5 class="fw-bold"><i class="fas fa-history text-secondary me-2"></i> Riwayat Rekomendasi Siswa</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Siswa</th>
                                <th>Kuis</th>
                                <th>Kategori KNN</th>
                                <th>Status ITS</th>
                                <th>Tanggal</th>
                                <th class="pe-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recommendations as $rec)
                                @php 
                                    $catInfo = $categoryInfoMap[$rec->category] ?? null;
                                @endphp
                                <tr>
                                    <td class="ps-4 fw-bold">{{ $rec->user->name }}</td>
                                    <td>{{ $rec->quizAttempt->quiz->title ?? 'N/A' }} <br><small class="text-muted">Skor: {{ $rec->quizAttempt->score ?? 'N/A' }}</small></td>
                                    <td>
                                        <span class="badge bg-{{ $catInfo['color'] ?? 'secondary' }} text-uppercase">
                                            {{ $rec->category }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-{{ $catInfo['color'] ?? 'secondary' }} small fw-semibold">
                                            <i class="{{ $catInfo['icon'] ?? 'fas fa-info-circle' }} me-1"></i> {{ $catInfo['label'] ?? 'Unknown' }}
                                        </span>
                                    </td>
                                    <td>{{ $rec->created_at->format('d M Y H:i') }}</td>
                                    <td class="pe-4 text-end">
                                        <a href="{{ route('admin.recommendations.show', $rec->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-search"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data rekomendasi yang dihasilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($recommendations->hasPages())
                <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
                    {{ $recommendations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
