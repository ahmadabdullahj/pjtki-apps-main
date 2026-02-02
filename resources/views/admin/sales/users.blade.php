@extends('layouts.app')

@section('title', 'Manajemen Sales Partner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Manajemen Sales Partner</h1>
    <a href="{{ route('admin.sales.users.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Sales Partner
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->salesPartner->company_name ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $user->status == 'active' ? 'success' : ($user->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.sales.users.edit', $user->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.sales.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus Sales Partner ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection
