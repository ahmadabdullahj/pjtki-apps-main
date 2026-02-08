@extends('layouts.app')

@section('title', 'Manager Sosmed')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager Sosmed</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sosmed</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Postingan</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($posts as $post)
                        <li class="list-group-item">{{ $post['title'] }}</li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada postingan</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Jadwal Konten</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($schedule as $item)
                        <li class="list-group-item">{{ $item['date'] }} • {{ $item['title'] }}</li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada jadwal</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Statistik Engagement</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between"><span>Impressions</span><span>{{ $engagement['impressions'] }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Reach</span><span>{{ $engagement['reach'] }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Likes</span><span>{{ $engagement['likes'] }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Comments</span><span>{{ $engagement['comments'] }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Shares</span><span>{{ $engagement['shares'] }}</span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
