@extends('layouts.landing')

@section('title', 'Keuangan Agency')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Agency
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-users me-2"></i> Data Kandidat</span>
                            <span class="badge bg-primary rounded-pill">{{ $stats['process'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.training') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-graduation-cap me-2"></i> Proses Pelatihan</span>
                            <span class="badge bg-info rounded-pill">{{ $stats['training'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.flown') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-plane me-2"></i> Sudah Terbang</span>
                            <span class="badge bg-success rounded-pill">{{ $stats['flown'] ?? 0 }}</span>
                        </span>
                    </a>
                    
                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Manajemen
                    </div>
                    <a href="{{ route('agency.jobs.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
                    </a>
                    <a href="{{ route('agency.fees.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-tags me-2"></i> Fee Negara
                    </a>
                    <a href="{{ route('agency.countries.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-globe-asia me-2"></i> Negara Tujuan
                    </a>

                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Keuangan & Laporan
                    </div>
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-wallet me-2"></i> Ringkasan Keuangan</h5>
                <form action="{{ route('agency.finance') }}" method="GET" class="d-flex gap-2">
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                    <span class="align-self-center">-</span>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i></button>
                </form>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <h6 class="card-title text-uppercase small opacity-75">Uang Masuk</h6>
                                <h4 class="fw-bold mb-0">Rp {{ number_format($income, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body">
                                <h6 class="card-title text-uppercase small opacity-75">Uang Profit</h6>
                                <h4 class="fw-bold mb-0">Rp {{ number_format($profit, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark h-100">
                            <div class="card-body">
                                <h6 class="card-title text-uppercase small opacity-75">Uang Tarik</h6>
                                <h4 class="fw-bold mb-0">Rp {{ number_format($withdrawal, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body">
                                <h6 class="card-title text-uppercase small opacity-75">Sisa Uang (Balance)</h6>
                                <h4 class="fw-bold mb-0">Rp {{ number_format($balance, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Grafik Keuangan ({{ \Carbon\Carbon::parse($startDate)->format('d M') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})</h6>
                        <div style="height: 300px;">
                            <canvas id="financeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financeChart').getContext('2d');
    
    // Process data from backend
    const rawData = @json($graphData);
    const dates = [...new Set(rawData.map(item => item.date))].sort();
    
    const incomeData = dates.map(date => {
        const item = rawData.find(d => d.date === date && d.type === 'income');
        return item ? item.total : 0;
    });

    const withdrawalData = dates.map(date => {
        const item = rawData.find(d => d.date === date && d.type === 'withdrawal');
        return item ? item.total : 0;
    });

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [
                {
                    label: 'Uang Masuk',
                    data: incomeData,
                    borderColor: '#198754', // success
                    tension: 0.1,
                    fill: false
                },
                {
                    label: 'Uang Tarik',
                    data: withdrawalData,
                    borderColor: '#ffc107', // warning
                    tension: 0.1,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
@endsection
