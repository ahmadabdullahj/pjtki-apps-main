@extends('layouts.app')

@section('title', 'Custom Verification')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Custom Verification</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.agency.dashboard') }}">Agency Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Custom Verification</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.agency.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-user-check fa-4x text-info mb-3"></i>
    <h3>Modul Custom Verification</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Atur Syarat Verifikasi (Coming Soon)</button>
</div>
@endsection
