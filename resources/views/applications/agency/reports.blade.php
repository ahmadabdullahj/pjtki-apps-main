@extends('layouts.landing')

@section('title', 'Laporan Peserta Agency')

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
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3 active">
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
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-chart-line me-2"></i> Laporan Peserta</h5>
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-print me-2"></i> Cetak / PDF
                </button>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form action="{{ route('agency.reports') }}" method="GET" class="row g-3 mb-4 no-print">
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="register" {{ request('status') == 'register' ? 'selected' : '' }}>Register</option>
                            <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="training" {{ request('status') == 'training' ? 'selected' : '' }}>Training</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="flown" {{ request('status') == 'flown' ? 'selected' : '' }}>Terbang</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-filter me-2"></i> Terapkan Filter
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal Daftar</th>
                                <th>Nama Peserta</th>
                                <th>Negara Tujuan</th>
                                <th>Pekerjaan</th>
                                <th>Status</th>
                                <th>Fee (Est)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($participants as $participant)
                            @php
                                $statusClass = match($participant->status) {
                                    'register' => 'secondary',
                                    'proses' => 'info',
                                    'training' => 'primary',
                                    'pending' => 'warning',
                                    'flown', 'berangkat', 'terbang' => 'success',
                                    default => 'light'
                                };
                            @endphp
                            <tr>
                                <td>{{ $participant->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="fw-bold">{{ $participant->name }}</div>
                                    <div class="small text-muted">{{ $participant->email }}</div>
                                </td>
                                <td>{{ $participant->country->name ?? '-' }}</td>
                                <td>{{ $participant->job->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($participant->status) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        // Estimate fee based on agency fee for country
                                        $fee = \Illuminate\Support\Facades\DB::table('agency_fees')
                                            ->where('agency_id', Auth::user()->agency->id)
                                            ->where('country_id', $participant->country_id)
                                            ->value('fee_amount') ?? 0;
                                    @endphp
                                    Rp {{ number_format($fee, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i>
                                    <p class="mb-0">Tidak ada data laporan ditemukan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print, .sticky-top {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .col-lg-9 {
            width: 100% !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }
    }
</style>
@endsection
