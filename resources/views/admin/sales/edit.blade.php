@extends('layouts.app')

@section('title', 'Edit Sales Partner')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.sales.users') }}" class="text-decoration-none"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Sales Partner: {{ $user->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.sales.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row mb-4">
                <div class="col-md-6 text-center">
                    <label class="form-label d-block fw-bold">Avatar User</label>
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle mb-2" width="100" height="100" style="object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center text-white mb-2" style="width: 100px; height: 100px; font-size: 30px;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                    <input type="file" class="form-control mt-2" name="avatar" accept="image/*">
                </div>
                <div class="col-md-6 text-center">
                    <label class="form-label d-block fw-bold">Logo Perusahaan</label>
                    @if($user->salesPartner && $user->salesPartner->logo)
                        <img src="{{ asset('storage/' . $user->salesPartner->logo) }}" alt="Logo" class="rounded-circle mb-2" width="100" height="100" style="object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center text-muted mb-2" style="width: 100px; height: 100px;">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                    @endif
                    <input type="file" class="form-control mt-2" name="logo" accept="image/*">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Perusahaan (Opsional)</label>
                <input type="text" name="company_name" class="form-control" value="{{ $user->salesPartner->company_name ?? '' }}">
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ $user->salesPartner->phone ?? '' }}">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.sales.users') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
