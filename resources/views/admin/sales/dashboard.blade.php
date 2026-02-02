@extends('layouts.app')

@section('title', 'Sales Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard Sales Manager</h1>
    <p class="text-muted">Kelola Tim Sales, Fee, dan Pembayaran</p>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-users"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $total_sales_users }}</h5>
                    <p class="card-text text-muted small">Total Sales</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning-light me-3"><i class="fas fa-clock"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $pending_verifications }}</h5>
                    <p class="card-text text-muted small">Butuh Verifikasi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3"><i class="fas fa-money-bill-wave"></i></div>
                <div>
                    <h5 class="card-title mb-0">Rp {{ number_format($total_commission_paid, 0, ',', '.') }}</h5>
                    <p class="card-text text-muted small">Fee Terbayar</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info-light me-3"><i class="fas fa-file-invoice"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $pending_payouts }}</h5>
                    <p class="card-text text-muted small">Permintaan Payout</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card-container">
            <h5 class="mb-4">Menu Sales Management</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('admin.sales.users') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-user-friends fs-3 text-primary mb-3"></i>
                            <h6>Management Sales</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.sales.verification') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-user-check fs-3 text-warning mb-3"></i>
                            <h6>Verifikasi Sales</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.sales.banned') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-user-slash fs-3 text-danger mb-3"></i>
                            <h6>Sales Banned</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.sales.fee') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-hand-holding-usd fs-3 text-success mb-3"></i>
                            <h6>Fee Sales</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.sales.requirements') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks fs-3 text-info mb-3"></i>
                            <h6>Custom Persyaratan Sales</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.sales.payout') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-file-invoice-dollar fs-3 text-secondary mb-3"></i>
                            <h6>Sistem Payment Sales</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-12">
                    <a href="{{ route('admin.sales.custom-payout') }}" class="card h-100 border shadow-sm text-decoration-none text-dark hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-alt fs-3 text-dark mb-3"></i>
                            <h6>Custom Penarikan Harian Sales</h6>
                        </div>
                    </a>
                </div>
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
