@extends('layouts.landing')

@section('title', 'Status Lamaran')

@section('content')
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <h5 class="fw-bold mb-3">Status Lamaran</h5>
            <div class="list-group shadow-sm rounded-3 border-0 overflow-hidden">
                <a href="{{ route('candidate.applications', ['status' => 'all']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'all' || !$status ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-layer-group me-2"></i> Semua Lamaran</span>
                    <span class="badge {{ $status == 'all' || !$status ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ route('candidate.applications', ['status' => 'applied']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'applied' ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-paper-plane me-2"></i> Terkirim</span>
                    <span class="badge {{ $status == 'applied' ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['applied'] }}</span>
                </a>
                <a href="{{ route('candidate.applications', ['status' => 'review']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'review' ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-search me-2"></i> Dalam Review</span>
                    <span class="badge {{ $status == 'review' ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['review'] }}</span>
                </a>
                <a href="{{ route('candidate.applications', ['status' => 'interview']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'interview' ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-user-friends me-2"></i> Wawancara</span>
                    <span class="badge {{ $status == 'interview' ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['interview'] }}</span>
                </a>
                <a href="{{ route('candidate.applications', ['status' => 'offering']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'offering' ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-file-contract me-2"></i> Penawaran</span>
                    <span class="badge {{ $status == 'offering' ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['offering'] }}</span>
                </a>
                <a href="{{ route('candidate.applications', ['status' => 'hired']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'hired' ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-check-circle me-2"></i> Diterima</span>
                    <span class="badge {{ $status == 'hired' ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['hired'] }}</span>
                </a>
                <a href="{{ route('candidate.applications', ['status' => 'rejected']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $status == 'rejected' ? 'bg-primary text-white active-filter' : '' }}">
                    <span><i class="fas fa-times-circle me-2"></i> Ditolak</span>
                    <span class="badge {{ $status == 'rejected' ? 'bg-white text-primary' : 'bg-light text-dark' }} rounded-pill">{{ $counts['rejected'] }}</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Daftar Lamaran Kerja</h4>
                <a href="{{ route('candidate.jobs') }}" class="btn btn-primary rounded-pill px-4">Cari Lowongan</a>
            </div>

            @if($applications->count() > 0)
                <div class="d-flex flex-column gap-3">
                    @foreach($applications as $app)
                        <div class="card border-0 shadow-sm hover-shadow transition-all">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8 mb-3 mb-md-0">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge 
                                                @if($app->status == 'applied') bg-secondary
                                                @elseif($app->status == 'review') bg-info
                                                @elseif($app->status == 'interview') bg-warning text-dark
                                                @elseif($app->status == 'hired') bg-success
                                                @elseif($app->status == 'rejected') bg-danger
                                                @else bg-primary @endif
                                                me-2">
                                                {{ ucfirst($app->status) }}
                                            </span>
                                            <span class="text-muted small"><i class="far fa-clock me-1"></i> Dilamar pada {{ $app->created_at->format('d M Y') }}</span>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">
                                            <a href="#" class="text-decoration-none text-dark">{{ $app->job->title }}</a>
                                        </h5>
                                        <p class="text-muted mb-2">{{ $app->job->company ?? 'Perusahaan' }} <span class="mx-1">•</span> {{ $app->job->countryRef->name ?? ($app->job->country ?? 'Luar Negeri') }}</p>
                                        
                                        @if($app->interview_date)
                                            <div class="alert alert-warning py-2 px-3 d-inline-block mb-0 mt-2 border-0">
                                                <i class="fas fa-calendar-alt me-2"></i> Jadwal Interview: <strong>{{ $app->interview_date->format('d M Y, H:i') }}</strong>
                                            </div>
                                        @endif

                                        @php
                                            // Mock logic: Show upskill for statuses that imply potential skill gap or need for improvement
                                            $showUpskill = in_array($app->status, ['applied', 'rejected', 'review']);
                                        @endphp
                                        @if($showUpskill)
                                            <div class="mt-3">
                                                <div class="d-flex align-items-center p-2 bg-light rounded border border-warning border-opacity-25">
                                                    <i class="fas fa-lightbulb text-warning fa-lg me-3 ms-2"></i>
                                                    <div class="flex-grow-1">
                                                        <small class="text-muted d-block lh-1">Rekomendasi Karir</small>
                                                        <span class="fw-medium small text-dark">Tingkatkan peluang diterima dengan sertifikasi tambahan.</span>
                                                    </div>
                                                    <a href="{{ route('candidate.upskill.search', ['job_id' => $app->job_id]) }}" class="btn btn-sm btn-warning text-dark fw-bold ms-2">
                                                        Upskill <i class="fas fa-arrow-right ms-1"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <button class="btn btn-outline-primary mb-2 mb-md-0 w-100 w-md-auto">Lihat Detail</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $applications->appends(['status' => $status])->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" alt="Empty" width="120" class="opacity-25 mb-4">
                    <h5 class="text-muted fw-bold">Belum ada lamaran ditemukan</h5>
                    <p class="text-secondary">Anda belum melamar pekerjaan atau tidak ada lamaran dengan status ini.</p>
                    <a href="{{ route('candidate.jobs') }}" class="btn btn-primary mt-3 px-4 rounded-pill">Cari Lowongan</a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .active-filter {
        border-left: 4px solid #0d6efd !important;
    }
    .hover-shadow:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endpush