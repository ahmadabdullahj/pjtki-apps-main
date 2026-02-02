@extends('layouts.app')

@section('title', 'Finance Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard Finance Manager</h1>
    <p class="text-muted">Kelola Keuangan, Pajak, dan Biaya Operasional</p>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-wallet"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($total_revenue, 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3"><i class="fas fa-chart-line"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($total_profit, 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Profit</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger-light me-3"><i class="fas fa-money-bill-wave"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($total_cost, 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Total Cost</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card-container">
            <h5 class="mb-4">Menu Keuangan</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('admin.finance.revenue') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-hand-holding-usd fs-3 text-success mb-3"></i>
                            <h6>Revenue</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.finance.profit') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-percentage fs-3 text-primary mb-3"></i>
                            <h6>Profit</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.finance.transactions') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-list-alt fs-3 text-info mb-3"></i>
                            <h6>Transaksi Divisi</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.finance.cost') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-file-invoice-dollar fs-3 text-danger mb-3"></i>
                            <h6>Cost / Pengeluaran</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.finance.tax') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-file-contract fs-3 text-secondary mb-3"></i>
                            <h6>Tax / Pajak</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.finance.payout') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-university fs-3 text-warning mb-3"></i>
                            <h6>Sistem Payout</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('admin.finance.custom-cost') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-cog fs-3 text-dark mb-3"></i>
                            <h6>Custom Cost Setting</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('admin.finance.custom-fee') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-sliders-h fs-3 text-dark mb-3"></i>
                            <h6>Custom Fee Divisi</h6>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-container">
            <h5 class="mb-3">Transaksi Terbaru</h5>
            <ul class="list-group list-group-flush">
                @forelse($recent_transactions as $transaction)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $transaction->description }}</div>
                            <small class="text-muted">{{ $transaction->created_at->diffForHumans() }}</small>
                        </div>
                        <span class="badge {{ $transaction->type == 'income' ? 'bg-success' : 'bg-danger' }}">
                            {{ number_format($transaction->amount, 0, ',', '.') }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada transaksi.</li>
                @endforelse
            </ul>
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
