@extends('layouts.app')

@section('title', 'Tambah Sales Partner')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.sales.users') }}" class="text-decoration-none"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Tambah Sales Partner Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.sales.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Avatar User</label>
                    <input type="file" class="form-control" name="avatar" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Logo Perusahaan</label>
                    <input type="file" class="form-control" name="logo" accept="image/*">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Perusahaan (Opsional)</label>
                <input type="text" name="company_name" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.sales.users') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
