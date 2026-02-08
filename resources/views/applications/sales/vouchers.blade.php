@extends('layouts.landing')

@section('title', 'Voucher & Referral')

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
                    <a href="{{ route('sales.candidates.index') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.index') ? 'active' : '' }}">
                        <small>Peserta Masuk</small>
                    </a>
                    <a href="{{ route('sales.candidates.training') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.training') ? 'active' : '' }}">
                        <small>Peserta Training</small>
                    </a>
                    <a href="{{ route('sales.candidates.flown') }}" class="list-group-item list-group-item-action ps-5 py-2 {{ request()->routeIs('sales.candidates.flown') ? 'active' : '' }}">
                        <small>Peserta Terbang</small>
                    </a>

                    <a href="{{ route('sales.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('sales.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('sales.reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                    <a href="{{ route('sales.vouchers') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-ticket-alt me-2"></i> Voucher & Referral
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <!-- My Vouchers Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-success text-white py-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-ticket-alt me-2"></i> Voucher Saya</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Keterangan</th>
                                <th>Nilai Voucher</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myVouchers ?? [] as $voucher)
                            <tr>
                                <td class="ps-4">{{ $voucher->created_at->format('d M Y') }}</td>
                                <td>{{ $voucher->description }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($voucher->amount) }}</td>
                                <td>
                                    @if($voucher->status == 'approved')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($voucher->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Anda belum memiliki voucher. Klaim kode referral untuk mendapatkan voucher!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Referral Code Card -->
        <div class="card border-0 shadow-sm mb-4 bg-primary text-white overflow-hidden position-relative">
            <div class="card-body p-4 position-relative z-1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold text-white-50 mb-1">Kode Referral Anda</h5>
                        <h2 class="fw-bold mb-3 display-5">{{ $code ?? 'BELUM ADA KODE' }}</h2>
                        <p class="mb-0 text-white-50">Bagikan kode ini kepada calon kandidat. Setiap kandidat yang mendaftar menggunakan kode ini akan tercatat sebagai peserta Anda.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    @if(isset($code) && $code)
                        <button class="btn btn-light text-primary fw-bold btn-lg w-100" onclick="navigator.clipboard.writeText('{{ $code }}'); alert('Kode berhasil disalin!');">
                            {{ $code }} <i class="fas fa-copy ms-2"></i>
                        </button>
                    @else
                        <button class="btn btn-light text-secondary fw-bold btn-lg w-100" disabled>
                            Kode Belum Tersedia
                        </button>
                    @endif
                    </div>
                </div>
            </div>
            <i class="fas fa-ticket-alt position-absolute text-white opacity-10" style="font-size: 10rem; right: -2rem; bottom: -3rem;"></i>
        </div>

        <!-- Participants List -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Riwayat Penggunaan Kode</h5>
                <span class="badge bg-light text-primary">{{ $participants instanceof \Illuminate\Pagination\LengthAwarePaginator ? $participants->total() : count($participants) }} Penggunaan</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal Daftar</th>
                                <th>Nama Peserta</th>
                                <th>Status</th>
                                <th>Fee Referral</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($participants as $participant)
                            <tr>
                                <td class="ps-4">{{ $participant->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-bold">{{ $participant->name }}</div>
                                    <small class="text-muted">{{ $participant->user->email ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($participant->status == 'flown')
                                        <span class="badge bg-success">Terbang</span>
                                    @elseif($participant->status == 'training')
                                        <span class="badge bg-warning text-dark">Training</span>
                                    @elseif($participant->status == 'process')
                                        <span class="badge bg-info text-dark">Proses</span>
                                    @else
                                        <span class="badge bg-secondary">Register</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-success fw-bold">Rp 0</span>
                                    <small class="d-block text-muted">Estimasi</small>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-users-slash fs-1 mb-3 d-block opacity-25"></i>
                                    Belum ada peserta yang menggunakan kode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($participants instanceof \Illuminate\Pagination\LengthAwarePaginator && $participants->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $participants->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
