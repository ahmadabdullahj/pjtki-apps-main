@extends('layouts.app')

@section('title', 'Manager Digital Marketing')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager Digital Marketing</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Digital Marketing</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

{{-- Navigation Tabs --}}
<ul class="nav nav-tabs mb-4" id="dmTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview & Reports</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="operators-tab" data-bs-toggle="tab" data-bs-target="#operators" type="button" role="tab">Operator & Akun</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="budget-tab" data-bs-toggle="tab" data-bs-target="#budget" type="button" role="tab">Budget & Finance</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="roas-tab" data-bs-toggle="tab" data-bs-target="#roas" type="button" role="tab">ROAS & Target</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="sosmed-tab" data-bs-toggle="tab" data-bs-target="#sosmed" type="button" role="tab">Social Media</button>
    </li>
</ul>

<div class="tab-content" id="dmTabsContent">

    {{-- TAB 1: OVERVIEW (Legacy Content + New Reports) --}}
    <div class="tab-pane fade show active" id="overview" role="tabpanel">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Campaign Aktif</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @forelse($campaigns as $c)
                                <li class="list-group-item">{{ $c['name'] }}</li>
                            @empty
                                <li class="list-group-item text-muted">Belum ada campaign aktif</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Leads Calon Peserta</h5>
                    </div>
                    <div class="card-body text-center">
                        <h2 class="fw-bold display-4 text-primary">{{ $leads }}</h2>
                        <p class="text-muted">Total Leads Masuk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Konversi Pendaftaran</h5>
                    </div>
                    <div class="card-body text-center">
                        <h2 class="fw-bold display-4 text-success">{{ $conversions }}</h2>
                        <p class="text-muted">Peserta Paid/Terdaftar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: OPERATOR & AKUN --}}
    <div class="tab-pane fade" id="operators" role="tabpanel">
        <div class="row g-4">
            {{-- Manage Operators --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Operator Digital Marketing</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addOperatorModal"><i class="fas fa-user-plus"></i> Tambah</button>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($operators as $op)
                                    <tr>
                                        <td>{{ $op->name }}</td>
                                        <td>{{ $op->email }}</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-light"><i class="fas fa-edit"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted text-center">Belum ada operator assigned.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Manage Accounts --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Akun Iklan (Ads Accounts)</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addDmAccountModal"><i class="fas fa-plus"></i> Tambah Akun</button>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Platform</th>
                                    <th>Nama Akun</th>
                                    <th>ID Akun</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dmAccounts as $acc)
                                    <tr>
                                        <td><i class="fab fa-{{ strtolower($acc->key) }}"></i> {{ $acc->key }}</td>
                                        <td>{{ $acc->value }}</td>
                                        <td>{{ $acc->description }}</td>
                                        <td><span class="badge bg-success">Connected</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted text-center">Belum ada akun iklan terhubung.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 3: BUDGET & FINANCE --}}
    <div class="tab-pane fade" id="budget" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Pengajuan Budget Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.training.dm.budget.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Platform</label>
                                    <select name="platform" class="form-select">
                                        <option value="Facebook Ads">Facebook Ads</option>
                                        <option value="Google Ads">Google Ads</option>
                                        <option value="TikTok Ads">TikTok Ads</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Nominal Request</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="amount" class="form-control" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" name="description" class="form-control" placeholder="Contoh: Iklan Jan-Feb">
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Kirim Permintaan ke Keuangan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Riwayat Budget & Approval</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Platform</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Approve Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($budgetRequests as $req)
                                    <tr>
                                        <td>{{ $req->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $req->key }}</td>
                                        <td>Rp {{ number_format($req->value) }}</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>-</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat pengajuan budget.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 4: ROAS & TARGET --}}
    <div class="tab-pane fade" id="roas" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Pencapaian ROAS (Return on Ad Spend)</h6>
                            <h2 class="mb-0 fw-bold">{{ $roasData['roas'] }}x</h2>
                        </div>
                        <div class="text-end">
                            <h6 class="mb-1">Target ROAS</h6>
                            <h3 class="mb-0">{{ $roasData['target_roas'] ?? 4.0 }}x</h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Setting Target ROAS</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.settings.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="group" value="dm_roas_settings">
                                <div class="mb-3">
                                    <label class="form-label">Target ROAS Minimum</label>
                                    <input type="number" step="0.1" name="target_roas" class="form-control" value="{{ $roasData['target_roas'] ?? 4.0 }}">
                                    <small class="text-muted">Target minimal pengembalian investasi iklan (misal: 4.0 berarti Revenue = 4x Cost)</small>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Target</button>
                            </form>
                        </div>
                    </div>
                </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Ringkasan Biaya vs Pendapatan</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Ad Spend (Budget Keluar)</span>
                                <span class="fw-bold text-danger">Rp {{ number_format($roasData['spent']) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Revenue (Pendapatan)</span>
                                <span class="fw-bold text-success">Rp {{ number_format($roasData['revenue']) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between bg-light">
                                <span>Net Profit Marketing</span>
                                <span class="fw-bold text-primary">Rp {{ number_format($roasData['revenue'] - $roasData['spent']) }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 5: SOCIAL MEDIA --}}
    <div class="tab-pane fade" id="sosmed" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Kelola Akun & User Sosmed</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSosmedAccountModal"><i class="fas fa-plus"></i> Tambah Akun</button>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Platform</th>
                                    <th>Nama Akun/Handle</th>
                                    <th>Followers</th>
                                    <th>PIC / User Sosmed</th>
                                    <th>Status</th>
                                    <th>Report</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($socialMediaAccounts as $soc)
                                    <tr>
                                        <td><i class="fab fa-{{ strtolower($soc->key) }} fa-lg"></i></td>
                                        <td>{{ $soc->value }}</td>
                                        <td>{{ number_format($soc->description ?? 0) }}</td>
                                        <td>User A</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td><button class="btn btn-sm btn-outline-info">View Report</button></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">Belum ada akun sosial media terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Laporan Progres Sosmed (Latest)</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Recent Progress Reports</h6>
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSosmedReportModal">Buat Laporan</button>
                        </div>
                        <div class="table-responsive">
                            <!-- Reports Table Placeholder -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah Operator -->
<div class="modal fade" id="addOperatorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Operator DM</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.training.dm.operator.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Default</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Akun Iklan -->
<div class="modal fade" id="addDmAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Akun Iklan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.training.dm.account.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Platform</label>
                        <select name="platform" class="form-select">
                            <option value="Facebook Ads">Facebook Ads</option>
                            <option value="Google Ads">Google Ads</option>
                            <option value="TikTok Ads">TikTok Ads</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Akun</label>
                        <input type="text" name="account_name" class="form-control" placeholder="Ex: Akun Iklan Utama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ID Akun</label>
                        <input type="text" name="account_id" class="form-control" placeholder="Ex: 123-456-7890" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Akun Sosmed -->
<div class="modal fade" id="addSosmedAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Akun Sosmed</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.training.dm.sosmed.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Platform</label>
                        <select name="platform" class="form-select">
                            <option value="Instagram">Instagram</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Tiktok">Tiktok</option>
                            <option value="Youtube">Youtube</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username / Handle</label>
                        <input type="text" name="handle" class="form-control" placeholder="@username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Followers Awal</label>
                        <input type="number" name="followers" class="form-control" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Tambah Laporan Sosmed -->
<div class="modal fade" id="addSosmedReportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buat Laporan Sosmed</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.training.dm.sosmed.report.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Platform</label>
                        <select name="platform" class="form-select">
                            <option value="Instagram">Instagram</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Tiktok">Tiktok</option>
                            <option value="Youtube">Youtube</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Aktivitas</label>
                        <input type="text" name="activity" class="form-control" placeholder="Contoh: Upload Reels, Reply Comments" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hasil / Capaian</label>
                        <textarea name="result" class="form-control" rows="3" placeholder="Contoh: +50 Followers, 1000 Views" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
