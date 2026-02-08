@extends('layouts.app')

@section('title', 'Mitra Sales')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Mitra Sales</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mitra Sales</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-primary-light me-3"><i class="fas fa-users"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['total_participants'] }}</h5>
                </div>
                <p class="card-text text-muted small">Total Peserta Masuk</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-warning-light me-3"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['process_training'] }}</h5>
                </div>
                <p class="card-text text-muted small">Peserta Proses Training</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-success-light me-3"><i class="fas fa-plane-departure"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['flown'] }}</h5>
                </div>
                <p class="card-text text-muted small">Peserta Terbang</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-info-light me-3"><i class="fas fa-handshake"></i></div>
                    <h5 class="card-title mb-0">{{ $stats['total_partners'] }}</h5>
                </div>
                <p class="card-text text-muted small">Total Mitra Bergabung</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-success-light me-3"><i class="fas fa-money-bill-wave"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Uang Masuk (Earned)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-primary-light me-3"><i class="fas fa-chart-line"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_profit'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Profit (Est)</p>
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
        <div class="card stat-card info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-info-light me-3"><i class="fas fa-wallet"></i></div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['total_remaining'], 0, ',', '.') }}</h5>
                </div>
                <p class="card-text text-muted small">Total Sisa Uang</p>
            </div>
        </div>
    </div>
</div>

{{-- CHART --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0">Statistik Peserta via Sales (1 Tahun Terakhir)</h5>
    </div>
    <div class="card-body">
        <canvas id="salesChart" style="height: 300px; width: 100%;"></canvas>
    </div>
</div>

{{-- TABLE --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mitra Sales</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Nama Sales / Perusahaan</th>
                    <th>Kode Referral</th>
                    <th>Wilayah</th>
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
                    <td><span class="badge bg-light text-dark border">{{ $partner->code ?? '-' }}</span></td>
                    <td>{{ $partner->region ?? '-' }}</td>
                    <td>
                        @if($partner->status == 'verified' || $partner->status == 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ ucfirst($partner->status) }}</span>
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
                                    <h6 class="fw-bold mb-3">Informasi Sales</h6>
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Alamat</small>
                                        <span>{{ $partner->address }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Kontak</small>
                                        <span>{{ $partner->phone }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3">Statistik Sales</h6>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="p-2 border rounded bg-white text-center">
                                                <small class="text-muted d-block">Total Earned</small>
                                                <span class="fw-bold text-success">Rp {{ number_format($partner->total_earned, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 border rounded bg-white text-center">
                                                <small class="text-muted d-block">Komisi</small>
                                                <span class="fw-bold">{{ $partner->commission_rate }}%</span>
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
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada mitra sales.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Toggle Details
    document.addEventListener('DOMContentLoaded', function() {
        const toggles = document.querySelectorAll('.details-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const row = document.getElementById('details-' + id);
                if (row.style.display === 'none') {
                    row.style.display = 'table-row';
                    this.innerHTML = '<i class="fas fa-chevron-up"></i> Tutup';
                } else {
                    row.style.display = 'none';
                    this.innerHTML = '<i class="fas fa-chevron-down"></i> Detail';
                }
            });
        });

        // Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'Peserta Masuk',
                    data: @json($chartData['values']),
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.05)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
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
                            borderDash: [2, 2]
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
