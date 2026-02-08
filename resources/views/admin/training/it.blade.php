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

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Log Sistem</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($logs as $log)
                        <li class="list-group-item">{{ $log->stage_name }} • {{ $log->status }} • {{ \Carbon\Carbon::parse($log->processed_at)->format('d/m/Y H:i') }}</li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada log</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Backup Database</h5>
            </div>
            <div class="card-body">
                <p class="mb-1">Status: {{ $backupStatus['status'] }}</p>
                <p class="mb-0">Terakhir: {{ $backupStatus['last_backup_at'] ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">API Management</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($apiEndpoints as $api)
                        <li class="list-group-item">{{ $api->key }} • {{ $api->value }}</li>
                    @empty
                        <li class="list-group-item text-muted">Tidak ada API terdaftar</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Monitoring Server</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between"><span>CPU</span><span>{{ $serverMetrics['cpu'] ?? '-' }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Memory</span><span>{{ $serverMetrics['memory'] ?? '-' }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Disk</span><span>{{ $serverMetrics['disk'] ?? '-' }}</span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
