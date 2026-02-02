@extends('layouts.app')

@section('title', 'Detail Mitra Agensi')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Detail Mitra Agensi: {{ $agency->company_name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.agencies.index') }}">Mitra Agensi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.agencies.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card-container text-center">
            <div class="mb-3">
                <i class="fas fa-building fa-4x text-muted"></i>
            </div>
            <h4>{{ $agency->company_name }}</h4>
            <p class="text-muted mb-2">License: {{ $agency->license_number }}</p>
            <div class="mb-3">
                @if($agency->status == 'verified')
                    <span class="badge bg-success">Verified</span>
                @elseif($agency->status == 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-danger">{{ ucfirst($agency->status) }}</span>
                @endif
            </div>
            <a href="{{ route('admin.agencies.edit', $agency->id) }}" class="btn btn-primary w-100 mb-2"><i class="fas fa-edit me-2"></i> Edit Profil</a>
            
            <form action="{{ route('admin.agencies.destroy', $agency->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agensi ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger w-100"><i class="fas fa-trash me-2"></i> Hapus Agensi</button>
            </form>
        </div>

        <div class="card-container mt-4">
            <h5 class="mb-3">Penanggung Jawab</h5>
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($agency->user->name ?? 'User') }}" class="rounded-circle me-3" width="48" height="48">
                <div>
                    <h6 class="mb-0">{{ $agency->user->name ?? 'User Not Found' }}</h6>
                    <small class="text-muted">{{ $agency->user->email ?? '-' }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-container mb-4">
            <h5 class="mb-3">Informasi Perusahaan</h5>
            <table class="table table-borderless">
                <tr>
                    <th width="30%">Alamat</th>
                    <td>{{ $agency->address }}</td>
                </tr>
                <tr>
                    <th>Bergabung Sejak</th>
                    <td>{{ $agency->created_at->format('d M Y') }}</td>
                </tr>
                <tr>
                    <th>Total Profit</th>
                    <td>Rp {{ number_format($agency->total_profit, 0, ',', '.') }}</td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4">Deskripsi</h5>
            <p>{!! nl2br(e($agency->description)) !!}</p>
        </div>

        <div class="card-container">
            <h5 class="mb-3">Lowongan Aktif</h5>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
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
@endsection
