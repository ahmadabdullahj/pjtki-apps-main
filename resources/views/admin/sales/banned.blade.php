@extends('layouts.app')

@section('title', 'Sales Partner Banned')

@section('content')
<h1 class="mb-4">Sales Partner Banned</h1>

<div class="card">
    <div class="card-body">
        @if($users->isEmpty())
            <div class="alert alert-info">Tidak ada sales partner yang dibanned.</div>
        @else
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
                            <td><span class="badge bg-danger">Banned</span></td>
                            <td>
                                <form action="{{ route('admin.sales.banned.restore', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-warning">Pulihkan Akun</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
