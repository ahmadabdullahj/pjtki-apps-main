@extends('layouts.app')

@section('title', 'Manager IT')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager IT</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">IT</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-laptop-code fa-4x text-dark mb-3"></i>
    <h3>Modul Manager IT</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Kelola Sistem (Coming Soon)</button>
</div>
@endsection
