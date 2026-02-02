@extends('layouts.app')

@section('title', 'Daftar Mitra Agensi')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Daftar Mitra Agensi</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mitra Agensi</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.agencies.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Tambah Mitra</a>
</div>

<div class="card-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama Agensi</th>
                    <th>Penanggung Jawab</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agencies as $agency)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $agency->company_name }}</div>
                        <small class="text-muted">{{ $agency->license_number }}</small>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $agency->user->name ?? 'User Deleted' }}</div>
                        <small class="text-muted">{{ $agency->user->email ?? '-' }}</small>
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
                    <td>{{ $agency->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.agencies.show', $agency->id) }}" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.agencies.edit', $agency->id) }}" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Belum ada data agensi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $agencies->links() }}
    </div>
</div>
@endsection
