@extends('layouts.app')

@section('title', 'Kelola Mitra Agensi')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Kelola Mitra Agensi</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mitra Agensi</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('admin.agencies.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Tambah Mitra</a>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-building"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['total'] }}</h5>
                    <p class="card-text text-muted small">Total Mitra</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-light me-3"><i class="fas fa-check-circle"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['verified'] }}</h5>
                    <p class="card-text text-muted small">Terverifikasi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning-light me-3"><i class="fas fa-clock"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['pending'] }}</h5>
                    <p class="card-text text-muted small">Menunggu Verifikasi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger-light me-3"><i class="fas fa-times-circle"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['rejected'] }}</h5>
                    <p class="card-text text-muted small">Ditolak</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card-container">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Mitra Agensi</h5>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari Agensi...">
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Agensi</th>
                        <th>Penanggung Jawab</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Negara Tujuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agencies as $agency)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $agency->name }}</div>
                            <small class="text-muted">License: {{ $agency->license_number ?? '-' }}</small>
                        </td>
                        <td>{{ $agency->user->name ?? '-' }}</td>
                        <td>
                            <div><i class="fas fa-phone small me-1"></i> {{ $agency->phone ?? '-' }}</div>
                            <div><i class="fas fa-envelope small me-1"></i> {{ $agency->email ?? '-' }}</div>
                        </td>
                        <td>
                            @if($agency->status == 'verified')
                                <span class="badge bg-success">Verified</span>
                            @elseif($agency->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-danger">{{ ucfirst($agency->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">Multiple</span> 
                            {{-- Or loop through countries if relation exists --}}
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item details-toggle" 
                                            data-id="{{ $agency->id }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </button>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin.agencies.edit', $agency->id) }}"><i class="fas fa-edit me-2"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.agencies.destroy', $agency->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agensi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="fas fa-trash me-2"></i> Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr id="agency-details-{{ $agency->id }}" class="details-row" style="display:none;">
                        <td colspan="6">
                            <div class="p-3 rounded border bg-light">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-building fa-2x text-muted me-2"></i>
                                            <div>
                                                <div class="fw-bold">{{ $agency->company_name ?? $agency->name }}</div>
                                                <small class="text-muted">License: {{ $agency->license_number ?? '-' }}</small>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            @if($agency->status == 'verified')
                                                <span class="badge bg-success">Verified</span>
                                            @elseif($agency->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($agency->status) }}</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted">Penanggung Jawab</div>
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($agency->user->name ?? 'User') }}" class="rounded-circle me-2" width="32" height="32" alt="PJ">
                                            <div>
                                                <div class="fw-semibold">{{ $agency->user->name ?? '-' }}</div>
                                                <small class="text-muted">{{ $agency->user->email ?? '-' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Informasi Perusahaan</h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="small text-muted">Alamat</div>
                                                    <div class="fw-semibold">{{ $agency->address }}</div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="small text-muted">Bergabung Sejak</div>
                                                    <div class="fw-semibold">{{ $agency->created_at->format('d M Y') }}</div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="small text-muted">Total Profit</div>
                                                    <div class="fw-semibold">Rp {{ number_format($agency->total_profit, 0, ',', '.') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Deskripsi</h6>
                                            <div class="text-muted">{!! nl2br(e($agency->description)) !!}</div>
                                        </div>
                                        <div class="card-container">
                                            <h6 class="mb-2">Lowongan Aktif</h6>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Judul</th>
                                                            <th>Negara</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($agency->jobs as $job)
                                                        <tr>
                                                            <td>{{ $job->title }}</td>
                                                            <td>{{ $job->countryRef->name ?? $job->country ?? '-' }}</td>
                                                            <td>
                                                                @if($job->is_active)
                                                                    <span class="badge bg-success">Aktif</span>
                                                                @else
                                                                    <span class="badge bg-secondary">Inactive</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted">Belum ada lowongan.</td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Tidak ada data mitra agensi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $agencies->links() }}
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.details-toggle').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const row = document.getElementById('agency-details-' + id);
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
