@extends('layouts.app')

@section('title', 'Kelola Lowongan Pekerjaan')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Kelola Lowongan Pekerjaan</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Jobs</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Tambah Job Baru</a>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-briefcase"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['total'] }}</h5>
                    <p class="card-text text-muted small">Total Jobs</p>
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
                    <p class="card-text text-muted small">Job Aktif</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning-light me-3"><i class="fas fa-clock"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['filled'] }}</h5>
                    <p class="card-text text-muted small">Terisi Penuh</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger-light me-3"><i class="fas fa-times-circle"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['inactive'] }}</h5>
                    <p class="card-text text-muted small">Tidak Aktif</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card-container">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Lowongan</h5>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari Job...">
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Judul Pekerjaan</th>
                        <th>Agensi</th>
                        <th>Negara</th>
                        <th>Gaji</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $job->title }}</div>
                            <small class="text-muted">{{ $job->company ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $job->agency->name ?? '-' }}</td>
                        <td>{{ $job->country ?? (optional($job->countryRef)->name ?? '-') }}</td>
                        <td>Rp {{ number_format($job->salary, 0, ',', '.') }}</td>
                        <td>
                            @if($job->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item details-toggle" 
                                            data-id="{{ $job->id }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </button>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin.jobs.edit', $job->id) }}"><i class="fas fa-edit me-2"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="fas fa-trash me-2"></i> Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr id="job-details-{{ $job->id }}" class="details-row" style="display:none;">
                        <td colspan="6">
                            <div class="p-3 rounded border bg-light">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Informasi Pekerjaan</h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="small text-muted">Perusahaan</div>
                                                    <div class="fw-semibold">{{ $job->company }}</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="small text-muted">Agensi Penyalur</div>
                                                    <div class="fw-semibold">{{ $job->agency->company_name ?? $job->agency->name ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Negara Tujuan</div>
                                                    <div class="fw-semibold">{{ $job->countryRef->name ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Gaji</div>
                                                    <div class="fw-semibold">Rp {{ number_format($job->salary, 0, ',', '.') }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Tipe Kontrak</div>
                                                    <div class="fw-semibold">{{ $job->contract_type }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Batas Lamaran</div>
                                                    <div class="fw-semibold">{{ $job->deadline ? $job->deadline->format('d M Y') : '-' }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Kuota</div>
                                                    <div class="fw-semibold">{{ $job->quota }} Orang</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Biaya Penerbangan</div>
                                                    <div class="fw-semibold">Rp {{ number_format($job->flight_fee, 0, ',', '.') }}</div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="small text-muted">Status</div>
                                                    @if($job->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Deskripsi</h6>
                                            <div class="text-muted">{!! nl2br(e($job->description)) !!}</div>
                                        </div>
                                        <div class="card-container">
                                            <h6 class="mb-2">Persyaratan</h6>
                                            <div class="text-muted">{!! nl2br(e($job->requirements)) !!}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card-container">
                                            <h6 class="mb-2">Statistik Pelamar</h6>
                                            <div class="d-flex align-items-center">
                                                <div class="stat-icon bg-info-light me-2"><i class="fas fa-users"></i></div>
                                                <div>
                                                    <div class="fw-bold">{{ $job->applications->count() }}</div>
                                                    <small class="text-muted">Total Pelamar</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Tidak ada data lowongan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $jobs->links() }}
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.details-toggle').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const row = document.getElementById('job-details-' + id);
            const table = this.closest('table');
            table.querySelectorAll('.details-row').forEach(function(r) {
                if (r !== row) r.style.display = 'none';
            });
            row.style.display = (row.style.display === 'none' || row.style.display === '') ? '' : 'none';
        });
    });
});
</script>
@endsection
