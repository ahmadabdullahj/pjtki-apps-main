@extends('layouts.app')

@section('title', 'Sales Banned')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Sales Banned</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.sales.dashboard') }}">Sales Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Banned</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.sales.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-user-slash fa-4x text-danger mb-3"></i>
    <h3>Daftar Sales Dibanned</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Kelola Banned (Coming Soon)</button>
</div>
@endsection
