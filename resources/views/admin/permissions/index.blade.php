@extends('layouts.app')

@section('title', 'Kelola Permissions')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Kelola Permissions</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Permissions</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Tambah Permission</a>
        </div>
    </div>
</div>

<div class="card-container">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Permission</h5>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.permissions.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Permission..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Permission</th>
                        <th>Slug</th>
                        <th>Group</th>
                        <th>Roles</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $permission)
                    <tr>
                        <td>{{ $permission->name }}</td>
                        <td><code>{{ $permission->slug }}</code></td>
                        <td><span class="badge bg-light text-dark border">{{ $permission->group ?? 'General' }}</span></td>
                        <td>
                            @foreach($permission->roles as $role)
                                <span class="badge bg-info text-dark mb-1">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST" onsubmit="return confirm('Hapus permission ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada permission.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $permissions->links() }}
        </div>
    </div>
</div>
@endsection
