@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fas fa-tools fa-3x text-secondary mb-3"></i>
            <h4 class="card-title fw-bold">Halaman Dalam Pengembangan</h4>
            <p class="text-muted">Fitur ini akan segera tersedia.</p>
            <a href="{{ url()->previous() }}" class="btn btn-primary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
