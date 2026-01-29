@extends('layouts.app')

@section('title', 'Kelola Pelatihan')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Kelola Pelatihan</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pelatihan</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary"><i class="fas fa-plus me-2"></i> Tambah Pelatihan</button>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-graduation-cap"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['total'] }}</h5>
                    <p class="card-text text-muted small">Total Program</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3"><i class="fas fa-check-circle"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['active'] }}</h5>
                    <p class="card-text text-muted small">Program Aktif</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info-light me-3"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['upcoming'] }}</h5>
                    <p class="card-text text-muted small">Akan Datang</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning-light me-3"><i class="fas fa-history"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['completed'] }}</h5>
                    <p class="card-text text-muted small">Selesai</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card-container">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Pelatihan</h5>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari Pelatihan...">
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Program</th>
                        <th>LPK / Penyelenggara</th>
                        <th>Jadwal</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainings as $training)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $training->title }}</div>
                            <small class="text-muted">{{ $training->category ?? 'Umum' }}</small>
                        </td>
                        <td>{{ $training->trainingCenter->name ?? '-' }}</td>
                        <td>
                            @if($training->start_date)
                                {{ \Carbon\Carbon::parse($training->start_date)->format('d M Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>Rp {{ number_format($training->price, 0, ',', '.') }}</td>
                        <td>
                            @if($training->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-eye me-2"></i> Detail</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i> Hapus</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Tidak ada data pelatihan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $trainings->links() }}
        </div>
    </div>
</div>
@endsection
