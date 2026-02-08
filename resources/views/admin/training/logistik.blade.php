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

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Perlengkapan</h5></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($equipment as $e)
                        <li class="list-group-item">{{ $e['name'] }}</li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada data perlengkapan</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Pengiriman</h5></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($shipments as $s)
                        <li class="list-group-item">{{ $s['code'] }} • {{ $s['status'] }}</li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada data pengiriman</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Jadwal Keberangkatan</h5></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($schedules as $sc)
                        <li class="list-group-item">{{ $sc['date'] }} • {{ $sc['route'] }}</li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada jadwal</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
