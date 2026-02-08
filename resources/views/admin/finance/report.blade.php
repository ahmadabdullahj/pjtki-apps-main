@extends('layouts.app')

@section('title', 'Keuangan')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Menu Keuangan</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Keuangan</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-end">
            <form action="{{ route('admin.finance.index') }}" method="GET" class="d-inline-flex gap-2">
                <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>
    </div>
</div>

{{-- STATS ROW --}}
<div class="row g-3 mb-4">
    <div class="col-md-2"> {{-- 5 cols fit best in 12 grid? No, use auto or specific widths. Let's try 5 cols logic or wrap --}}
        <div class="card stat-card success h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-success-light me-2"><i class="fas fa-arrow-down"></i></div>
                    <h6 class="card-title mb-0 small">Revenue</h6>
                </div>
                <h5 class="mb-0">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card danger h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-danger-light me-2"><i class="fas fa-arrow-up"></i></div>
                    <h6 class="card-title mb-0 small">Cost / Pengeluaran</h6>
                </div>
                <h5 class="mb-0">Rp {{ number_format($stats['cost'], 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card primary h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-primary-light me-2"><i class="fas fa-chart-line"></i></div>
                    <h6 class="card-title mb-0 small">Total Profit</h6>
                </div>
                <h5 class="mb-0">Rp {{ number_format($stats['profit'], 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-warning-light me-2"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h6 class="card-title mb-0 small">Tax / Pajak</h6>
                </div>
                <h5 class="mb-0">Rp {{ number_format($stats['tax'], 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-info-light me-2"><i class="fas fa-server"></i></div>
                    <h6 class="card-title mb-0 small">System Payment</h6>
                </div>
                <h5 class="mb-0">Rp {{ number_format($stats['system_payment'], 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
</div>

{{-- CHART --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0">Grafik Keuangan ({{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }})</h5>
    </div>
    <div class="card-body">
        <canvas id="financeChart" style="height: 350px; width: 100%;"></canvas>
    </div>
</div>

{{-- TABS FOR TRANSACTIONS & SETTINGS --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white p-0 border-bottom-0">
        <ul class="nav nav-tabs card-header-tabs m-0 px-3" id="financeTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button" role="tab">Daftar Transaksi</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Pengaturan Cost & Fee</button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="financeTabsContent">
            {{-- TRANSACTIONS TAB --}}
            <div class="tab-pane fade show active" id="transactions" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>Tipe</th>
                                <th>Divisi/Ref</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-bold">{{ Str::limit($trx->description ?? 'Transaksi', 40) }}</div>
                                    <small class="text-muted">{{ $trx->payer->name ?? 'System' }} -> {{ $trx->recipient->name ?? 'System' }}</small>
                                </td>
                                <td>
                                    @if($trx->type == 'income')
                                        <span class="badge bg-success-light text-success">Income</span>
                                    @elseif($trx->type == 'expense')
                                        <span class="badge bg-danger-light text-danger">Expense</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($trx->type) }}</span>
                                    @endif
                                </td>
                                <td>{{ ucfirst($trx->reference_type ?? 'General') }}</td>
                                <td class="fw-bold {{ $trx->type == 'income' ? 'text-success' : 'text-danger' }}">
                                    {{ $trx->type == 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-light border details-toggle" type="button" data-id="{{ $trx->id }}">
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr id="details-{{ $trx->id }}" class="details-row bg-light" style="display:none;">
                                <td colspan="6">
                                    <div class="p-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Detail Transaksi</h6>
                                                <table class="table table-sm table-borderless">
                                                    <tr>
                                                        <td width="150">ID Transaksi</td>
                                                        <td>: #{{ $trx->id }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Status</td>
                                                        <td>: {{ ucfirst($trx->status) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Pajak (Tax)</td>
                                                        <td>: Rp {{ number_format($trx->tax, 0, ',', '.') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Admin Fee</td>
                                                        <td>: Rp {{ number_format($trx->admin_fee, 0, ',', '.') }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Keterangan Tambahan</h6>
                                                <p class="text-muted small">{{ $trx->notes ?? 'Tidak ada catatan tambahan.' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Tidak ada transaksi pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- SETTINGS TAB --}}
            <div class="tab-pane fade" id="settings" role="tabpanel">
                <form action="{{ route('admin.finance.settings.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-3">Custom Cost Setting</h5>
                            <div class="mb-3">
                                <label class="form-label">Default Admin Fee (Rp)</label>
                                <input type="number" name="settings[default_admin_fee]" class="form-control" value="{{ optional($settings->where('key', 'default_admin_fee')->first())->value ?? 0 }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tax Rate (%)</label>
                                <input type="number" step="0.01" name="settings[tax_rate]" class="form-control" value="{{ optional($settings->where('key', 'tax_rate')->first())->value ?? 0 }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-3">Custom Fee Divisi</h5>
                            <div class="mb-3">
                                <label class="form-label">Fee Mitra Agensi (%)</label>
                                <input type="number" step="0.01" name="settings[agency_fee_percent]" class="form-control" value="{{ optional($settings->where('key', 'agency_fee_percent')->first())->value ?? 0 }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fee Mitra Sales (%)</label>
                                <input type="number" step="0.01" name="settings[sales_fee_percent]" class="form-control" value="{{ optional($settings->where('key', 'sales_fee_percent')->first())->value ?? 0 }}">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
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
    const ctx = document.getElementById('financeChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [
                {
                    label: 'Revenue (Income)',
                    data: {!! json_encode($chartData['income']) !!},
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Cost (Expense)',
                    data: {!! json_encode($chartData['expense']) !!},
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Profit',
                    data: {!! json_encode($chartData['profit']) !!},
                    borderColor: '#3498db',
                    borderDash: [5, 5],
                    tension: 0.3,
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
});
</script>
@endpush
@endsection
