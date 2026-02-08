@extends('layouts.app')

@section('title', 'Kelola Peserta')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Kelola Peserta</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Peserta</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('admin.candidates.index') }}?create=true" class="btn btn-primary" onclick="event.preventDefault(); document.getElementById('createCandidateModal').classList.add('show'); document.getElementById('createCandidateModal').style.display='block';"><i class="fas fa-plus me-2"></i> Tambah Peserta</a>
            {{-- Note: For better UX, we'll implement a dedicated create page or modal. I'll link to a create page for now --}}
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-light me-3"><i class="fas fa-users"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['total'] }}</h5>
                    <p class="card-text text-muted small">Total Peserta</p>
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
                    <p class="card-text text-muted small">Peserta Aktif</p>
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
                <div class="stat-icon bg-danger-light me-3"><i class="fas fa-ban"></i></div>
                <div>
                    <h5 class="card-title mb-0">{{ $stats['banned'] }}</h5>
                    <p class="card-text text-muted small">Dibanned</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card-container">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Peserta</h5>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari Peserta...">
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $candidate)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($candidate->name) }}" class="user-avatar me-2" alt="Avatar">
                                <div>
                                    <div class="fw-bold">{{ $candidate->name }}</div>
                                    <small class="text-muted">ID: #{{ $candidate->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $candidate->email }}</td>
                        <td>{{ $candidate->profile->phone ?? '-' }}</td>
                        <td>
                            @if($candidate->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($candidate->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($candidate->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $candidate->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item details-toggle" 
                                            data-id="{{ $candidate->id }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </button>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin.candidates.edit', $candidate->id) }}"><i class="fas fa-edit me-2"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.candidates.destroy', $candidate->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="fas fa-trash me-2"></i> Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr id="candidate-details-{{ $candidate->id }}" class="details-row" style="display:none;">
                        <td colspan="6">
                            <div class="p-3 rounded border bg-light">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($candidate->name) }}&size=64" class="rounded-circle me-2" alt="Avatar">
                                            <div>
                                                <div class="fw-bold">{{ $candidate->name }}</div>
                                                <small class="text-muted">{{ $candidate->email }}</small>
                                            </div>
                                        </div>
                                        <div class="small text-muted mb-1">Status</div>
                                        <div>
                                            @if($candidate->status == 'active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($candidate->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($candidate->status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-container mb-3">
                                            <h6 class="mb-2">Informasi Pribadi</h6>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="small text-muted">ID User</div>
                                                    <div class="fw-semibold">#{{ $candidate->id }}</div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="small text-muted">Telepon</div>
                                                    <div class="fw-semibold">{{ $candidate->profile->phone ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="small text-muted">Alamat</div>
                                                    <div class="fw-semibold">{{ $candidate->profile->address ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <div class="small text-muted">Tanggal Lahir</div>
                                                    <div class="fw-semibold">{{ optional(optional($candidate->participant)->birth_date)->format('d M Y') ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <div class="small text-muted">Jenis Kelamin</div>
                                                    <div class="fw-semibold">{{ optional($candidate->participant)->gender ? ucfirst($candidate->participant->gender) : '-' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-container">
                                            <h6 class="mb-2">Informasi Tambahan</h6>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="small text-muted">Negara Tujuan</div>
                                                    <div class="fw-semibold">{{ $candidate->candidateDetail->preferred_countries[0] ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="small text-muted">Keahlian</div>
                                                    <div>
                                                        @if(isset($candidate->candidateDetail->skills) && is_array($candidate->candidateDetail->skills))
                                                            @foreach($candidate->candidateDetail->skills as $skill)
                                                                <span class="badge bg-info text-dark me-1 mb-1">{{ $skill }}</span>
                                                            @endforeach
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </div>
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
                        <td colspan="6" class="text-center py-4">Tidak ada data peserta.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $candidates->links() }}
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.details-toggle').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const row = document.getElementById('candidate-details-' + id);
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
