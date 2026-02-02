@extends('layouts.app')

@section('title', 'Tax Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Tax / Pajak</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.finance.dashboard') }}">Finance Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tax</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-file-contract fa-4x text-secondary mb-3"></i>
    <h3>Modul Manajemen Pajak</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Kelola Pajak (Coming Soon)</button>
</div>
@endsection
