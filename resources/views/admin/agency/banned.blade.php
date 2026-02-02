@extends('layouts.app')

@section('title', 'Banned Agency')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Banned Agency / Custom Banned</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.agency.dashboard') }}">Agency Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Banned</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.agency.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-ban fa-4x text-danger mb-3"></i>
    <h3>Modul Banned & Pembatasan</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Kelola Pembatasan (Coming Soon)</button>
</div>
@endsection
