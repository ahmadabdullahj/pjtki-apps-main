@extends('layouts.landing')

@section('title', 'Data Kandidat Agency')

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
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.index') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-users me-2"></i> Data Kandidat</span>
                        <span class="badge bg-primary rounded-pill">{{ $stats['process'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('agency.candidates.training') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.training') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-graduation-cap me-2"></i> Proses Pelatihan</span>
                        <span class="badge bg-info rounded-pill">{{ $stats['training'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('agency.candidates.flown') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.candidates.flown') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-plane me-2"></i> Sudah Terbang</span>
                        <span class="badge bg-success rounded-pill">{{ $stats['flown'] ?? 0 }}</span>
                    </a>
                    
                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Manajemen
                    </div>
                    <a href="{{ route('agency.jobs.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.jobs.*') ? 'active' : '' }}">
                        <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
                    </a>
                    <a href="{{ route('agency.fees.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.fees.*') ? 'active' : '' }}">
                        <i class="fas fa-tags me-2"></i> Fee Negara
                    </a>
                    <a href="{{ route('agency.countries.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.countries.*') ? 'active' : '' }}">
                        <i class="fas fa-globe-asia me-2"></i> Negara Tujuan
                    </a>

                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Keuangan & Laporan
                    </div>
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('agency.reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-users me-2"></i> Data Kandidat (Proses)</h5>
                <button class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="fas fa-plus me-1"></i> Tambah Kandidat
                </button>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="border-0 ps-4 rounded-start">Kandidat</th>
                                <th class="border-0">Kontak</th>
                                <th class="border-0">Tanggal Daftar</th>
                                <th class="border-0">Status</th>
                                <th class="border-0 text-end rounded-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($candidates as $participant)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-3 text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            @if(optional($participant->user)->avatar)
                                                <img src="{{ asset('storage/' . $participant->user->avatar) }}" alt="Avatar" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <i class="fas fa-user"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $participant->name }}</h6>
                                            <small class="text-muted">ID: #{{ $participant->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small"><i class="fas fa-envelope me-1 text-muted"></i> {{ $participant->email ?? '-' }}</div>
                                    <div class="small"><i class="fas fa-phone me-1 text-muted"></i> {{ $participant->phone ?? '-' }}</div>
                                </td>
                                <td>{{ $participant->created_at->format('d M Y') }}</td>
                                <td>
                                    @php
                                        $statusClass = match($participant->status) {
                                            'register' => 'secondary',
                                            'verifikasi' => 'warning',
                                            'proses' => 'info',
                                            'training' => 'primary',
                                            'flown', 'berangkat', 'terbang' => 'success',
                                            default => 'light'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }} rounded-pill px-3">
                                        {{ ucfirst($participant->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="#" class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="visually-hidden">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-check text-success me-2"></i> Terima / Proses</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-calendar-alt text-info me-2"></i> Jadwal Interview</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-times me-2"></i> Tolak</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" alt="Empty" style="width: 64px; opacity: 0.5;" class="mb-3">
                                    <p class="mb-0">Belum ada kandidat baru.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-end mt-4">
                    {{ $candidates->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
