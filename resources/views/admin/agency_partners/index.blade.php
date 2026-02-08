@extends('layouts.app')

@section('title', 'Mitra Agensi')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Mitra Agensi</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mitra Agensi</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

{{-- STATS ROW 1 --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-primary-light me-3"><i class="fas fa-users"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['total_participants'] }}</h5>
                </div>
                <p class="card-text text-muted small">Total Peserta Terdaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-success-light me-3"><i class="fas fa-plane-departure"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['process_flight'] }}</h5>
                </div>
                <p class="card-text text-muted small">Peserta Proses Terbang</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-warning-light me-3"><i class="fas fa-file-alt"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['process_admin'] }}</h5>
                </div>
                <p class="card-text text-muted small">Peserta Proses Administrasi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card secondary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-secondary-light me-3"><i class="fas fa-clock"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['pending'] }}</h5>
                </div>
                <p class="card-text text-muted small">Peserta Pending</p>
            </div>
        </div>
    </div>
</div>

{{-- STATS ROW 2 (FINANCIAL) --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-success-light me-3"><i class="fas fa-money-bill-wave"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Uang Masuk</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-info-light me-3"><i class="fas fa-chart-line"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_profit'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Profit</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-danger-light me-3"><i class="fas fa-hand-holding-usd"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_withdrawn'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Uang Ditarik</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-primary-light me-3"><i class="fas fa-wallet"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_remaining'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Sisa Uang</p>
            </div>
        </div>
    </div>
</div>

{{-- CHART --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Statistik Peserta Baru</h5>
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-secondary" onclick="updateChart(1)">1 Bulan</button>
            <button type="button" class="btn btn-outline-secondary" onclick="updateChart(3)">3 Bulan</button>
            <button type="button" class="btn btn-outline-secondary" onclick="updateChart(6)">6 Bulan</button>
            <button type="button" class="btn btn-outline-primary active" onclick="updateChart(12)">1 Tahun</button>
        </div>
    </div>
    <div class="card-body">
        <canvas id="agencyChart" style="height: 300px; width: 100%;"></canvas>
    </div>
</div>

{{-- TABLE --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mitra Agensi</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Nama Agensi / Perusahaan</th>
                    <th>No. Izin</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($partners as $partner)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $partner->company_name ?? $partner->user?->name ?? '-' }}</div>
                        <small class="text-muted">{{ $partner->user?->email ?? '-' }}</small>
                    </td>
                    <td>{{ $partner->license_number ?? '-' }}</td>
                    <td>{{ Str::limit($partner->address, 30) }}</td>
                    <td>
                        @if($partner->status == 'verified' || $partner->status == 'active')
                            <span class="badge bg-success">Verified</span>
                        @elseif($partner->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-danger">{{ ucfirst($partner->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-light border details-toggle" type="button" data-id="{{ $partner->id }}">
                            <i class="fas fa-chevron-down"></i> Detail
                        </button>
                    </td>
                </tr>
                <tr id="details-{{ $partner->id }}" class="details-row bg-light" style="display:none;">
                    <td colspan="5">
                        <div class="p-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3">Informasi Agensi</h6>
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Alamat Lengkap</small>
                                        <span>{{ $partner->address ?? '-' }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Deskripsi</small>
                                        <span>{{ $partner->description ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3">Statistik Agensi</h6>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="p-2 border rounded bg-white text-center">
                                                <small class="text-muted d-block">Total Profit</small>
                                                <span class="fw-bold text-success">Rp {{ number_format($partner->total_profit, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 border rounded bg-white text-center">
                                                <small class="text-muted d-block">Pekerjaan Aktif</small>
                                                <span class="fw-bold">{{ $partner->jobs->where('status', 'active')->count() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3">Lainnya</h6>
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Bergabung Sejak</small>
                                        <span>{{ $partner->created_at->format('d M Y') }}</span>
                                    </div>
                                    @if($partner->documents)
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Dokumen</small>
                                        <span class="badge bg-secondary">{{ count($partner->documents) }} File</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Belum ada data mitra agensi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let agencyChart;
const fullLabels = {!! json_encode($chartData['labels']) !!};
const fullValues = {!! json_encode($chartData['values']) !!};

function updateChart(months) {
    const start = fullLabels.length - months;
    const labels = fullLabels.slice(start);
    const values = fullValues.slice(start);
    
    agencyChart.data.labels = labels;
    agencyChart.data.datasets[0].data = values;
    agencyChart.update();

    // Update buttons
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('active', 'btn-outline-primary');
        btn.classList.add('btn-outline-secondary');
    });
    const activeBtn = document.querySelector(`.btn-group .btn[onclick="updateChart(${months})"]`);
    if(activeBtn) {
        activeBtn.classList.remove('btn-outline-secondary');
        activeBtn.classList.add('active', 'btn-outline-primary');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Dropdown Details Toggle
    const toggles = document.querySelectorAll('.details-toggle');
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const row = document.getElementById('details-' + id);
            const icon = this.querySelector('i');
            
            if (row.style.display === 'none') {
                row.style.display = 'table-row';
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                row.style.display = 'none';
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        });
    });

    // Chart
    const ctx = document.getElementById('agencyChart').getContext('2d');
    agencyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: fullLabels,
            datasets: [{
                label: 'Peserta Baru',
                data: fullValues,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [2, 4]
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
