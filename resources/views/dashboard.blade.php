@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Dashboard</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <span class="text-muted">Terakhir login: {{ now()->format('d M Y H:i') }}</span>
        </div>
    </div>
</div>

{{-- WELCOME CARD --}}
<div class="card-container mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 class="mb-2">Selamat Datang, {{ $user->name }}!</h4>
            <p class="text-muted mb-0">Anda login sebagai <span class="badge bg-primary">{{ strtoupper(str_replace('_', ' ', $user->role)) }}</span>. Berikut adalah ringkasan aktivitas Anda hari ini.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <button class="btn btn-primary"><i class="fas fa-sync-alt me-2"></i> Refresh Data</button>
        </div>
    </div>
</div>

{{-- 1. ADMIN DASHBOARD (SUPER ADMIN) --}}
@if($user->role == 'admin')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card primary">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-primary-light me-3"><i class="fas fa-users"></i></div>
                    <div><h5 class="card-title mb-0">{{ \App\Models\User::count() }}</h5><p class="card-text text-muted small">Total Users</p></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card success">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-success-light me-3"><i class="fas fa-briefcase"></i></div>
                    <div><h5 class="card-title mb-0">{{ \App\Models\Job::count() }}</h5><p class="card-text text-muted small">Total Jobs</p></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card info">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-info-light me-3"><i class="fas fa-graduation-cap"></i></div>
                    <div><h5 class="card-title mb-0">{{ \App\Models\Training::count() }}</h5><p class="card-text text-muted small">Pelatihan</p></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card warning">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-warning-light me-3"><i class="fas fa-building"></i></div>
                    <div><h5 class="card-title mb-0">{{ \App\Models\Agency::count() }}</h5><p class="card-text text-muted small">Mitra Agensi</p></div>
                </div>
            </div>
        </div>
    </div>

    {{-- DASHBOARD OVERVIEW --}}
    <div class="row">
        <div class="col-md-8">
            <div class="card-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Aktivitas Terbaru</h5>
                    <button class="btn btn-sm btn-outline-secondary">Lihat Semua</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Peserta</th>
                                <th>Aktivitas</th>
                                <th>Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:30px;height:30px">A</div>
                                        <span>Ahmad (Kandidat)</span>
                                    </div>
                                </td>
                                <td>Mendaftar Job: Operator Pabrik</td>
                                <td>2 jam yang lalu</td>
                                <td><span class="badge bg-warning text-dark">Pending</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:30px;height:30px">P</div>
                                        <span>MUhammad Khotibul Umam</span>
                                    </div>
                                </td>
                                <td>Posting Job Baru</td>
                                <td>5 jam yang lalu</td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-container">
                <div class="d-grid gap-2">
                    {{-- Main Menu --}}
                    <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-users me-2"></i> Total Peserta</span>
                        <span class="badge bg-secondary rounded-pill">{{ \App\Models\User::where('role', 'candidate')->count() }}</span>
                    </a>
                    <a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-briefcase me-2"></i> Total Jobs</span>
                        <span class="badge bg-secondary rounded-pill">{{ \App\Models\Job::count() }}</span>
                    </a>
                    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-graduation-cap me-2"></i> Pelatihan</span>
                        <span class="badge bg-secondary rounded-pill">{{ \App\Models\Training::count() }}</span>
                    </a>
                    <a href="{{ route('admin.agencies.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-building me-2"></i> Mitra Agensi</span>
                        <span class="badge bg-secondary rounded-pill">{{ \App\Models\Agency::count() }}</span>
                    </a>
                    <a href="{{ route('admin.custom-users.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-user-cog me-2"></i> Manajemen User</span>
                        <span class="badge bg-secondary rounded-pill">{{ \App\Models\User::count() }}</span>
                    </a>

                    <hr class="my-2">

                    {{-- Managers --}}
                    <a href="{{ route('admin.sales.users') }}" class="btn btn-outline-primary text-start">
                        <i class="fas fa-bullhorn me-2"></i> Manager Sales
                    </a>
                    <a href="{{ route('admin.finance.revenue') }}" class="btn btn-outline-success text-start">
                        <i class="fas fa-money-bill-wave me-2"></i> Manager Keuangan
                    </a>
                    <a href="{{ route('admin.agencies.index') }}" class="btn btn-outline-warning text-start">
                        <i class="fas fa-building me-2"></i> Manager Agensi
                    </a>
                    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-info text-start">
                        <i class="fas fa-graduation-cap me-2"></i> Manager LPK
                    </a>
                </div>
            </div>
        </div>
    </div>

{{-- 2. SALES MANAGER DASHBOARD --}}
@elseif($user->role == 'sales')
    {{-- ... Same as before ... --}}
    @include('dashboard.sales_content') 
    
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6"><div class="card stat-card primary"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary-light me-3"><i class="fas fa-user-plus"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Masuk</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card success"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success-light me-3"><i class="fas fa-plane-departure"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Terbang</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card warning"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-warning-light me-3"><i class="fas fa-handshake"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Mitra Bergabung</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card info"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-info-light me-3"><i class="fas fa-wallet"></i></div><div><h5 class="card-title mb-0">Rp 0</h5><p class="card-text text-muted small">Total Profit</p></div></div></div></div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card-container">
                <h5 class="mb-3">Grafik Bulanan</h5>
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-container">
                <h5 class="mb-3">Quick Actions</h5>
                <button class="btn btn-outline-primary w-100 mb-2"><i class="fas fa-ticket-alt me-2"></i> Buat Voucher Sales</button>
                <button class="btn btn-outline-primary w-100 mb-2"><i class="fas fa-ticket-alt me-2"></i> Voucher Mitra Agensi</button>
                <button class="btn btn-outline-primary w-100 mb-2"><i class="fas fa-ticket-alt me-2"></i> Voucher Mitra LPK</button>
                <button class="btn btn-warning w-100 mt-2"><i class="fas fa-wallet me-2"></i> Request Payout</button>
            </div>
        </div>
    </div>

{{-- 3. FINANCE MANAGER DASHBOARD --}}
@elseif($user->role == 'finance')
    <div class="row mb-4">
        <div class="col-md-4"><div class="card stat-card success"><div class="card-body"><h6 class="text-muted mb-2">Total Revenue</h6><h3 class="mb-0">Rp 0</h3><div class="mt-2 text-success small"><i class="fas fa-arrow-up"></i> 0% dari bulan lalu</div></div></div></div>
        <div class="col-md-4"><div class="card stat-card info"><div class="card-body"><h6 class="text-muted mb-2">Net Profit</h6><h3 class="mb-0">Rp 0</h3><div class="mt-2 text-info small"><i class="fas fa-chart-line"></i> Margin: 0%</div></div></div></div>
        <div class="col-md-4"><div class="card stat-card danger"><div class="card-body"><h6 class="text-muted mb-2">Pending Payouts</h6><h3 class="mb-0">0</h3><div class="mt-2 text-danger small"><i class="fas fa-exclamation-circle"></i> Butuh persetujuan</div></div></div></div>
    </div>

{{-- 3.5. AGENCY MANAGER DASHBOARD (INTERNAL) --}}
@elseif($user->role == 'agency')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6"><div class="card stat-card primary"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary-light me-3"><i class="fas fa-building"></i></div><div><h5 class="card-title mb-0">{{ \App\Models\Agency::count() }}</h5><p class="card-text text-muted small">Total Mitra Agensi</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card success"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success-light me-3"><i class="fas fa-check-circle"></i></div><div><h5 class="card-title mb-0">{{ \App\Models\Agency::where('status', 'verified')->count() }}</h5><p class="card-text text-muted small">Verified</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card warning"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-warning-light me-3"><i class="fas fa-clock"></i></div><div><h5 class="card-title mb-0">{{ \App\Models\Agency::where('status', 'pending')->count() }}</h5><p class="card-text text-muted small">Pending</p></div></div></div></div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card-container">
                <h5 class="mb-3">Kelola Mitra Agensi</h5>
                <a href="{{ route('admin.agencies.index') }}" class="btn btn-primary"><i class="fas fa-list me-2"></i> Daftar Agensi</a>
                <button class="btn btn-outline-primary ms-2"><i class="fas fa-check me-2"></i> Verifikasi Agensi</button>
            </div>
        </div>
    </div>

{{-- 3.6. TRAINING MANAGER DASHBOARD (INTERNAL) --}}
@elseif($user->role == 'training')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6"><div class="card stat-card primary"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary-light me-3"><i class="fas fa-school"></i></div><div><h5 class="card-title mb-0">{{ \App\Models\TrainingCenter::count() }}</h5><p class="card-text text-muted small">Total Mitra LPK</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card success"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success-light me-3"><i class="fas fa-check-circle"></i></div><div><h5 class="card-title mb-0">{{ \App\Models\TrainingCenter::where('status', 'verified')->count() }}</h5><p class="card-text text-muted small">Verified</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card warning"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-warning-light me-3"><i class="fas fa-clock"></i></div><div><h5 class="card-title mb-0">{{ \App\Models\TrainingCenter::where('status', 'pending')->count() }}</h5><p class="card-text text-muted small">Pending</p></div></div></div></div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card-container">
                <h5 class="mb-3">Kelola Mitra LPK</h5>
                <a href="{{ route('admin.trainings.index') }}" class="btn btn-primary"><i class="fas fa-list me-2"></i> Daftar LPK</a>
                <button class="btn btn-outline-primary ms-2"><i class="fas fa-check me-2"></i> Verifikasi LPK</button>
            </div>
        </div>
    </div>

{{-- 4. AGENCY PARTNER DASHBOARD --}}
@elseif($user->role == 'agency_partner')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6"><div class="card stat-card primary"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary-light me-3"><i class="fas fa-user-plus"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Masuk</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card success"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success-light me-3"><i class="fas fa-plane"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Terbang</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card info"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-info-light me-3"><i class="fas fa-tasks"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Proses</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card warning"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-warning-light me-3"><i class="fas fa-user-clock"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Pending</p></div></div></div></div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6"><div class="card stat-card success"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success-light me-3"><i class="fas fa-money-bill-wave"></i></div><div><h5 class="card-title mb-0">Rp 0</h5><p class="card-text text-muted small">Total Uang Masuk</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card primary"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary-light me-3"><i class="fas fa-wallet"></i></div><div><h5 class="card-title mb-0">Rp 0</h5><p class="card-text text-muted small">Total Profit</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card danger"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-danger-light me-3"><i class="fas fa-hand-holding-usd"></i></div><div><h5 class="card-title mb-0">Rp 0</h5><p class="card-text text-muted small">Total Ditarik</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card info"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-info-light me-3"><i class="fas fa-piggy-bank"></i></div><div><h5 class="card-title mb-0">Rp 0</h5><p class="card-text text-muted small">Sisa Uang</p></div></div></div></div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card-container">
                <h5 class="mb-3">Grafik Statistik Peserta</h5>
                <canvas id="agencyChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-container">
                <h5 class="mb-3">Menu Agensi</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary text-start"><i class="fas fa-plus-circle me-2"></i> Tambah Job Baru</a>
                    <button class="btn btn-outline-primary text-start"><i class="fas fa-globe-asia me-2"></i> Atur Negara & Fee</button>
                    <button class="btn btn-outline-primary text-start"><i class="fas fa-users me-2"></i> Kelola Peserta</button>
                    <button class="btn btn-warning mt-2"><i class="fas fa-wallet me-2"></i> Withdraw Saldo</button>
                </div>
            </div>
        </div>
    </div>

{{-- 5. TRAINING PARTNER DASHBOARD --}}
@elseif($user->role == 'training_partner')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6"><div class="card stat-card primary"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary-light me-3"><i class="fas fa-user-plus"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Masuk</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card success"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success-light me-3"><i class="fas fa-check-circle"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Lolos</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card info"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-info-light me-3"><i class="fas fa-tasks"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Proses</p></div></div></div></div>
        <div class="col-md-3 col-sm-6"><div class="card stat-card warning"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-warning-light me-3"><i class="fas fa-user-clock"></i></div><div><h5 class="card-title mb-0">0</h5><p class="card-text text-muted small">Peserta Pending</p></div></div></div></div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card-container">
                <h5 class="mb-3">Grafik Statistik Pelatihan</h5>
                <canvas id="trainingChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-container">
                <h5 class="mb-3">Menu LPK</h5>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary text-start"><i class="fas fa-book me-2"></i> Atur Program Modul</button>
                    <button class="btn btn-outline-primary text-start"><i class="fas fa-users me-2"></i> Kelola Peserta</button>
                    <button class="btn btn-warning mt-2"><i class="fas fa-wallet me-2"></i> Withdraw Saldo</button>
                </div>
            </div>
        </div>
    </div>

{{-- 6. CANDIDATE DASHBOARD --}}
@elseif($user->role == 'candidate')
    <div class="alert alert-info">
        Mengalihkan ke dashboard kandidat...
        <script>window.location.href = "{{ route('dashboard') }}";</script>
    </div>
@endif

@endsection

@push('scripts')
<script>
    // Placeholder for Charts
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Peserta Masuk',
                    data: [12, 19, 3, 5, 2, 3],
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            }
        });
    }
</script>
@endpush
