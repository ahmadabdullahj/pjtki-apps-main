@extends('layouts.app')

@section('title', 'Custom Cost Setting')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Custom Cost Setting</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.finance.dashboard') }}">Finance Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Custom Cost</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card-container text-center py-5">
    <i class="fas fa-cog fa-4x text-dark mb-3"></i>
    <h3>Modul Custom Cost</h3>
    <p class="text-muted">Fitur ini sedang dalam pengembangan.</p>
    <button class="btn btn-primary mt-3" disabled>Atur Custom Cost (Coming Soon)</button>
</div>
@endsection
