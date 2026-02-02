@extends('layouts.app')

@section('title', 'Manager Logistik')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager Logistik</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Logistik</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-truck fa-4x text-secondary mb-3"></i>
    <h3>Modul Manager Logistik</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Kelola Aset (Coming Soon)</button>
</div>
@endsection
