@extends('layouts.app')

@section('title', 'Manager Valuta Asing')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager Valuta Asing</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Valuta Asing</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-exchange-alt fa-4x text-success mb-3"></i>
    <h3>Modul Manager Valuta Asing</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Kelola Kurs (Coming Soon)</button>
</div>
@endsection
