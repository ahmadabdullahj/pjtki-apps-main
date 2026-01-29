@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Dashboard</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <span class="text-muted">Terakhir login: {{ now()->format('d M Y H:i') }}</span>
        </div>
    </div>
</div>

{{-- WELCOME CARD --}}
<div class="card-container mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 class="mb-2">Selamat Datang, {{ $user->name }}!</h4>
            <p class="text-muted mb-0">Anda login sebagai <span class="badge bg-primary">{{ strtoupper(str_replace('_', ' ', $user->role)) }}</span>. Berikut adalah ringkasan aktivitas Anda hari ini.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <button class="btn btn-primary"><i class="fas fa-sync-alt me-2"></i> Refresh Data</button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-container">
            <h5 class="mb-4 border-bottom pb-2">Status Lamaran Terbaru</h5>
            @if(isset($applications) && count($applications) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pekerjaan</th>
                                <th>Perusahaan</th>
                                <th>Tanggal Apply</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                                <tr>
                                    <td><strong>{{ $app->job->title }}</strong></td>
                                    <td>{{ $app->job->company }}</td>
                                    <td>{{ $app->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if($app->status == 'applied')
                                            <span class="badge badge-processing">Diproses</span>
                                        @elseif($app->status == 'accepted')
                                            <span class="badge badge-approved">Diterima</span>
                                        @else
                                            <span class="badge badge-pending">{{ ucfirst($app->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <img src="https://illustrations.popsy.co/gray/document.svg" alt="Empty" style="width: 150px; opacity: 0.5">
                    <p class="text-muted mt-3">Belum ada lamaran aktif.</p>
                    <a href="{{ route('jobs.index') }}" class="btn btn-primary mt-2">Cari Lowongan</a>
                </div>
            @endif
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-container">
            <h5 class="mb-4 border-bottom pb-2">Progress Profil</h5>
            <div class="text-center mb-4">
                <div class="position-relative d-inline-block mb-3">
                    <div class="stat-icon bg-info-light rounded-circle" style="width: 80px; height: 80px; font-size: 30px;">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="notification-badge" style="top: 0; right: 0; width: 25px; height: 25px;">70%</span>
                </div>
                <h6>{{ $user->name }}</h6>
                <p class="text-muted small">{{ $user->email }}</p>
            </div>
            
            <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                    <span>Kelengkapan Data</span>
                    <span class="text-primary">70%</span>
                </div>
                <div class="progress progress-sm">
                    <div class="progress-bar" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fas fa-check-circle text-success me-2"></i> Verifikasi Email</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fas fa-check-circle text-success me-2"></i> Data Diri</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fas fa-exclamation-circle text-warning me-2"></i> Upload CV</span>
                    <a href="#" class="text-decoration-none">Upload</a>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
