@extends('layouts.landing')

@section('title', 'Keuangan Sales')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    
                    <div class="list-group-item py-3 bg-light fw-bold">
                        <i class="fas fa-users me-2"></i> Data Kandidat
                    </div>
                    <a href="{{ route('sales.candidates.index') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.index') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <small>Peserta Masuk</small>
                        <span class="badge bg-primary rounded-pill">{{ $sales_stats['verifikasi'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('sales.candidates.training') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.training') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <small>Peserta Training</small>
                        <span class="badge bg-warning text-dark rounded-pill">{{ $sales_stats['training'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('sales.candidates.flown') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.flown') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <small>Peserta Terbang</small>
                        <span class="badge bg-success rounded-pill">{{ $sales_stats['flown'] ?? 0 }}</span>
                    </a>

                    <a href="{{ route('sales.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('sales.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                    <a href="{{ route('sales.vouchers') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.vouchers') ? 'active' : '' }}">
                        <i class="fas fa-ticket-alt me-2"></i> Voucher & Referral
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <!-- Hero Section -->
        <div class="card border-0 shadow-sm mb-4 bg-primary text-white overflow-hidden position-relative">
            <div class="card-body p-5 position-relative z-10">
                <h1 class="display-6 fw-bold mb-3">Laporan Keuangan</h1>
                <p class="lead mb-4 text-white-50">
                    Pantau komisi, bonus, dan pendapatan dari aktivitas sales Anda.
                </p>
                <div class="d-flex gap-2">
                    <div class="badge bg-white bg-opacity-10 backdrop-blur-sm px-3 py-2 rounded-pill d-flex align-items-center">
                        <i class="fas fa-wallet text-warning me-2"></i>
                        <span>Komisi Cair</span>
                    </div>
                    <div class="badge bg-white bg-opacity-10 backdrop-blur-sm px-3 py-2 rounded-pill d-flex align-items-center">
                        <i class="fas fa-chart-line text-info me-2"></i>
                        <span>Performa</span>
                    </div>
                </div>
            </div>
            <div class="position-absolute" style="right: -20px; bottom: -40px; opacity: 0.1;">
                <i class="fas fa-coins" style="font-size: 200px;"></i>
            </div>
        </div>

        <!-- Klaim Fee Section -->
        @if(count($potential_claims) > 0)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-hand-holding-usd me-2"></i>Klaim Fee Tersedia</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nama User</th>
                                <th>Role</th>
                                <th>Tanggal Daftar</th>
                                <th>Potensi Fee</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($potential_claims as $p_user)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $p_user->name }}</div>
                                    <small class="text-muted">{{ $p_user->email }}</small>
                                </td>
                                <td>
                                    @if($p_user->role == 'candidate') <span class="badge bg-primary">Kandidat</span>
                                    @elseif($p_user->role == 'agency_partner') <span class="badge bg-info text-dark">Agensi</span>
                                    @elseif($p_user->role == 'training_partner') <span class="badge bg-success">LPK</span>
                                    @elseif($p_user->role == 'sales_partner') <span class="badge bg-warning text-dark">Sales</span>
                                    @endif
                                </td>
                                <td>{{ $p_user->created_at->format('d M Y') }}</td>
                                <td class="fw-bold text-success">Rp 100.000</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('mitra.claim-fee') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="source_user_id" value="{{ $p_user->id }}">
                                        <input type="hidden" name="type" value="registration">
                                        <button type="submit" class="btn btn-sm btn-success text-white">
                                            <i class="fas fa-check-circle me-1"></i> Klaim
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Riwayat Klaim -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-secondary"><i class="fas fa-history me-2"></i>Riwayat Klaim Fee</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal Klaim</th>
                                <th>Deskripsi</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($claims as $claim)
                            <tr>
                                <td class="ps-4">{{ $claim->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-bold">{{ $claim->description }}</div>
                                    <small class="text-muted">{{ $claim->type }}</small>
                                </td>
                                <td class="fw-bold">Rp {{ number_format($claim->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($claim->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($claim->status == 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($claim->status == 'paid')
                                        <span class="badge bg-primary">Dibayar</span>
                                    @elseif($claim->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-muted small">
                                    {{ $claim->status == 'pending' ? 'Menunggu verifikasi admin' : '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-file-invoice-dollar fs-1 mb-3 d-block opacity-25"></i>
                                    Belum ada riwayat klaim fee.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end p-3">
                    {{ $claims->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection