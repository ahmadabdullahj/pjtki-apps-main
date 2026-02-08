@extends('layouts.app')
 
@section('title', 'Management User Pelatihan')
 
@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Management User Pelatihan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>
 
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Data User</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Permission</th>
                        <th>Aktivitas Login</th>
                        <th>Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        @php
                            $roleCode = $u->role;
                            $permissions = $rolePermissionsCounts[$roleCode] ?? 0;
                            $lastLogin = $loginActivities[$u->id] ?? '-';
                        @endphp
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $roleCode }}</td>
                            <td>{{ $permissions }}</td>
                            <td>{{ $lastLogin }}</td>
                            <td>
                                <span class="badge {{ $u->status === 'active' ? 'bg-success' : ($u->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">{{ $u->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada user</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection
