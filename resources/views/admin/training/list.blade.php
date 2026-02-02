@extends('layouts.app')

@section('title', 'Daftar Mitra LPK')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Daftar Mitra LPK</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mitra LPK</li>
            </ol>
        </nav>
    </div>
    <!-- Add Create Button if needed, currently usually created via Registration -->
</div>

<div class="card">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>LPK / Institusi</th>
                        <th>Penanggung Jawab</th>
                        <th>Akreditasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lpks as $lpk)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($lpk->logo)
                                        <img src="{{ asset('storage/' . $lpk->logo) }}" alt="Logo" class="rounded me-2" width="40" height="40" style="object-fit: cover;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                            <i class="fas fa-school text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold">{{ $lpk->institution_name }}</div>
                                        <div class="small text-muted">{{ $lpk->address }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $lpk->user->name ?? '-' }}</div>
                                <div class="small text-muted">{{ $lpk->user->email ?? '-' }}</div>
                            </td>
                            <td>{{ $lpk->accreditation ?? '-' }}</td>
                            <td>
                                @if($lpk->status == 'verified' || $lpk->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($lpk->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.training.edit', $lpk->id) }}" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i> Edit</a>
                                <!-- Add Delete if needed -->
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada data Mitra LPK.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $lpks->links() }}
        </div>
    </div>
</div>
@endsection
