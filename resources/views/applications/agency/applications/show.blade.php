@extends('layouts.landing')

@section('title', 'Proses Kandidat')

@section('content')
<div class="row mb-4">
    <div class="col-12">
         <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Proses Kandidat: {{ $application->user->name }}</h2>
                    <p class="text-muted mb-0">Posisi: {{ $application->job->title }}</p>
                </div>
                <a href="{{ route('agency.applications.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
         </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3 fw-bold">Informasi Kandidat</h5>
                <div class="text-center mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($application->user->name) }}&size=128" class="rounded-circle mb-3" width="100">
                    <h5>{{ $application->user->name }}</h5>
                    <p class="text-muted">{{ $application->user->email }}</p>
                    <div class="badge bg-primary">{{ strtoupper($application->user->role) }}</div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Telepon:</strong> {{ $application->user->profile->phone ?? '-' }}</li>
                    <li class="list-group-item"><strong>Alamat:</strong> {{ $application->user->profile->address ?? '-' }}</li>
                    <li class="list-group-item"><strong>Tanggal Lahir:</strong> {{ optional($application->user->participant)->birth_date ? \Carbon\Carbon::parse($application->user->participant->birth_date)->format('d M Y') : '-' }}</li>
                    <li class="list-group-item"><strong>Status Saat Ini:</strong> <span class="badge bg-info">{{ strtoupper(str_replace('_', ' ', $application->agencyProcess->stage ?? 'Applied')) }}</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="mb-4 fw-bold">Alur Proses Pemberangkatan</h5>
                
                @php
                    $stages = [
                        'applied' => 'Melamar',
                        'acc' => 'Diterima (ACC)',
                        'interview' => 'Wawancara',
                        'document_processing' => 'Pemberkasan',
                        'medical_checkup' => 'Medical Checkup',
                        'visa_process' => 'Proses Visa',
                        'epmi_process' => 'Proses E-PMI',
                        'flight_preparation' => 'Persiapan Terbang',
                        'ticketing' => 'Tiket Penerbangan',
                        'departure' => 'Keberangkatan',
                        'finished' => 'Selesai'
                    ];
                    
                    $currentStage = $application->agencyProcess->stage ?? 'applied';
                    $currentStatus = $application->agencyProcess->status ?? 'pending';
                    $processId = $application->agencyProcess->id ?? 0;
                    
                    // Helper to find next stage
                    $keys = array_keys($stages);
                    $currentIndex = array_search($currentStage, $keys);
                    $nextStage = ($currentIndex !== false && isset($keys[$currentIndex + 1])) ? $keys[$currentIndex + 1] : null;
                @endphp

                <div class="timeline">
                    @foreach($stages as $key => $label)
                        <div class="timeline-item {{ $key == $currentStage ? 'active' : '' }} {{ array_search($key, $keys) < $currentIndex ? 'completed' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">{{ $label }}</h6>
                                @if($key == $currentStage)
                                    <div class="mt-2 p-3 bg-light rounded border">
                                        <p class="small text-muted mb-2">Status: <strong>{{ ucfirst($currentStatus) }}</strong></p>
                                        
                                        @if($processId)
                                            <form action="{{ route('agency.applications.update', $processId) }}" method="POST">
                                                @csrf
                                                <div class="mb-2">
                                                    <textarea name="notes" class="form-control form-control-sm" placeholder="Catatan proses (opsional)..."></textarea>
                                                </div>
                                                
                                                <div class="d-flex gap-2">
                                                    @if($key == 'visa_process' && $currentStatus == 'rejected')
                                                        <button type="submit" name="stage" value="visa_process" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-redo me-1"></i> Proses Ulang Visa
                                                        </button>
                                                        <input type="hidden" name="status" value="pending">
                                                    @elseif($nextStage)
                                                        <button type="submit" name="stage" value="{{ $nextStage }}" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-check me-1"></i> Selesai & Lanjut
                                                        </button>
                                                        <input type="hidden" name="status" value="approved">
                                                        
                                                        @if($key != 'applied') 
                                                            {{-- Reject button for stages other than initial application (which implies acceptance to start) --}}
                                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.form.status.value='rejected'; this.form.stage.value='{{ $key }}'; this.form.submit();">
                                                                <i class="fas fa-times me-1"></i> Tolak/Gagal
                                                            </button>
                                                        @endif
                                                    @else
                                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i> Proses Selesai</span>
                                                    @endif
                                                </div>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
        border-left: 2px solid #e9ecef;
        padding-left: 20px;
    }
    .timeline-item:last-child {
        border-left: none;
    }
    .timeline-marker {
        position: absolute;
        left: -6px;
        top: 0;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #e9ecef;
    }
    .timeline-item.active .timeline-marker {
        background: var(--bs-primary);
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.2);
    }
    .timeline-item.completed .timeline-marker {
        background: var(--bs-success);
    }
    .timeline-item.completed {
        border-left-color: var(--bs-success);
    }
</style>
@endpush
@endsection
