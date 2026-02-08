@extends('layouts.app')

@section('title', 'Finance Dashboard')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Dashboard Finance Manager</h1>
            <p class="text-muted">Kelola Keuangan, Pajak, dan Biaya Operasional</p>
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
    <div class="col-md-3">
        <div class="card stat-card primary h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-wallet"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3"><i class="fas fa-chart-line"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['profit'], 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Profit</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger-light me-3"><i class="fas fa-money-bill-wave"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['cost'], 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Cost</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning-light me-3"><i class="fas fa-file-invoice-dollar"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($stats['tax'], 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Tax</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 mb-4">
    <div class="col-md-12">
        <div class="card-container">
            <h5 class="mb-4">Menu Keuangan</h5>
            <div class="row g-3">
                @foreach(($menuItems ?? []) as $item)
                <div class="col-md-3">
                    @php
                        $key = $item['key'];
                        $colors = ['revenue'=>'text-success','profit'=>'text-primary','transactions'=>'text-info','cost'=>'text-danger','tax'=>'text-secondary','payout'=>'text-warning','custom-cost'=>'text-dark','custom-fee'=>'text-dark'];
                        $borders = ['revenue'=>'border-success','profit'=>'border-primary','transactions'=>'border-info','cost'=>'border-danger','tax'=>'border-secondary','payout'=>'border-warning','custom-cost'=>'border-dark','custom-fee'=>'border-dark'];
                        $color = $colors[$key] ?? 'text-secondary';
                        $highlight = (isset($activeSection) && $activeSection === $key) ? (($borders[$key] ?? '') . ' bg-light') : '';
                    @endphp
                    <a href="{{ route($item['route']) }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow {{ $highlight }}">
                        <div class="card-body text-center">
                            <i class="{{ $item['icon'] }} fs-3 {{ $color }} mb-3"></i>
                            <h6>{{ $item['title'] }}</h6>
                        </div>
                    </a>
                </div>
                @endforeach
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
<div class="card border-0 shadow-sm mb-5">
    <div class="card-header bg-white p-0 border-bottom-0">
        <ul class="nav nav-tabs card-header-tabs m-0 px-3" id="financeTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ in_array($activeSection, ['custom-cost', 'custom-fee']) ? '' : 'active' }} py-3" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button" role="tab">Daftar Transaksi</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ in_array($activeSection, ['custom-cost', 'custom-fee']) ? 'active' : '' }} py-3" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Pengaturan Cost & Fee</button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="financeTabsContent">
            {{-- TRANSACTIONS TAB --}}
            <div class="tab-pane fade {{ in_array($activeSection, ['custom-cost', 'custom-fee']) ? '' : 'show active' }}" id="transactions" role="tabpanel">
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
            <div class="tab-pane fade {{ in_array($activeSection, ['custom-cost', 'custom-fee']) ? 'show active' : '' }}" id="settings" role="tabpanel">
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
                <hr class="my-4">
                <h5 class="mb-3">Kelola Menu Finance</h5>
                <div class="table-responsive mb-3">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Judul</th>
                                <th>Route</th>
                                <th>Icon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($menuItems ?? []) as $item)
                            <tr>
                                <form action="{{ route('admin.finance.menu.update') }}" method="POST" class="d-flex w-100">
                                    @csrf
                                    <td style="width:140px">
                                        <input type="text" name="key" class="form-control form-control-sm" value="{{ $item['key'] }}" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $item['title'] }}">
                                    </td>
                                    <td>
                                        <input type="text" name="route" class="form-control form-control-sm" value="{{ $item['route'] }}">
                                    </td>
                                    <td style="width:220px">
                                        <input type="text" name="icon" class="form-control form-control-sm" value="{{ $item['icon'] }}">
                                    </td>
                                    <td style="width:220px" class="text-nowrap">
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                                        <form action="{{ route('admin.finance.menu.delete') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="key" value="{{ $item['key'] }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <h6 class="mb-2">Tambah Menu Baru</h6>
                <form action="{{ route('admin.finance.menu.add') }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-md-2">
                        <input type="text" name="key" class="form-control form-control-sm" placeholder="key" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="judul" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="route" class="form-control form-control-sm" placeholder="route name" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="icon" class="form-control form-control-sm" placeholder="icon class">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-success">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    transition: all .2s;
}
</style>
@endsection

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
    const chartData = {!! json_encode($chartData) !!}; // Use the whole object passed from controller

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: chartData.datasets // Use datasets directly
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
