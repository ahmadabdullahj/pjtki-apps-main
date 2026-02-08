@extends('layouts.landing')

@section('title', 'Data Kandidat')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu LPK
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('training.programs') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.programs*') ? 'active' : '' }}">
                        <i class="fas fa-book me-2"></i> Program Pelatihan
                    </a>
                    <a href="{{ route('training.candidates.index') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.index') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Data Peserta
                    </a>
                    <a href="{{ route('training.candidates.training') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.training') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher me-2"></i> Progres Pelatihan
                    </a>
                    <a href="{{ route('training.candidates.flown') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.candidates.flown') ? 'active' : '' }}">
                        <i class="fas fa-plane me-2"></i> Peserta Lolos
                    </a>
                    <a href="{{ route('training.finance') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.finance') ? 'active' : '' }}">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('training.reports') }}" class="list-group-item list-group-item-action py-3 {{ request()->routeIs('training.reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Data Kandidat</h4>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> Kelola data peserta pelatihan Anda di sini (Jadwal, Interview, Status).
                </div>
                <!-- Table Placeholder -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kandidat</th>
                                <th>Program Pelatihan</th>
                                <th>Status</th>
                                <th>Jadwal</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($candidates as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration + ($candidates->currentPage() - 1) * $candidates->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 50%;">
                                            {{ strtoupper(substr(optional($enrollment->candidate)->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ optional($enrollment->candidate)->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">{{ optional($enrollment->candidate)->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold">{{ optional($enrollment->training)->title ?? 'N/A' }}</h6>
                                    <div class="small text-muted mt-1">
                                        <i class="fas fa-layer-group me-1"></i> {{ isset($enrollment->training->level) ? 'Level ' . $enrollment->training->level : '-' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $badges = [
                                            'daftar_pelatihan' => ['warning', 'Daftar'],
                                            'proses' => ['info', 'Proses'],
                                            'training' => ['primary', 'Training'],
                                            'lolos' => ['success', 'Lolos'],
                                            'tidak_lolos' => ['danger', 'Tidak Lolos'],
                                            'pending' => ['secondary', 'Pending'],
                                            'active' => ['info', 'Aktif'],
                                            'completed' => ['success', 'Selesai'],
                                            'dropped' => ['danger', 'Dropped']
                                        ];
                                        $status = $enrollment->status;
                                        $badge = $badges[$status] ?? ['secondary', $status];
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }}">{{ ucfirst($badge[1]) }}</span>
                                    @if($status == 'training')
                                        <div class="small mt-1 text-primary">{{ $enrollment->current_progress }}%</div>
                                    @endif
                                </td>
                                <td>
                                    @if($enrollment->schedule_date)
                                        <div class="small"><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($enrollment->schedule_date)->format('d M Y') }}</div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                    @if($enrollment->interview_date)
                                        <div class="small text-danger mt-1" title="Jadwal Interview"><i class="fas fa-user-tie me-1"></i> {{ \Carbon\Carbon::parse($enrollment->interview_date)->format('d M H:i') }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($enrollment->payment_status == 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($enrollment->payment_status == 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger">Belum Lunas</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v text-muted"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                            <li>
                                                <button class="dropdown-item" onclick="editEnrollment({{ $enrollment->id }}, '{{ $enrollment->status }}', {{ $enrollment->current_progress ?? 0 }}, '{{ $enrollment->payment_status }}', '{{ $enrollment->schedule_date }}', '{{ $enrollment->interview_date }}', '{{ $enrollment->interview_location }}', '{{ $enrollment->interview_result }}')">
                                                    <i class="fas fa-cog me-2 text-primary"></i> Kelola / Detail
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('training.candidates.destroy', $enrollment->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus peserta ini? Data progres akan hilang.')">
                                                        <i class="fas fa-trash-alt me-2"></i> Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada kandidat yang mengikuti pelatihan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $candidates->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editEnrollmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Kelola Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editEnrollmentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">Status & Pembayaran</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule" type="button" role="tab">Jadwal Pelatihan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="interview-tab" data-bs-toggle="tab" data-bs-target="#interview" type="button" role="tab">Interview</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <!-- Status Tab -->
                        <div class="tab-pane fade show active" id="status" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Status Pelatihan</label>
                                    <select class="form-select" name="status" id="modalStatus">
                                        <option value="daftar_pelatihan">Daftar Pelatihan</option>
                                        <option value="proses">Proses (ACC)</option>
                                        <option value="training">Training (Sedang Berjalan)</option>
                                        <option value="lolos">Lolos (Passed)</option>
                                        <option value="tidak_lolos">Tidak Lolos (Failed)</option>
                                        <option value="pending">Pending</option>
                                        <option value="dropped">Dropped (Putus)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Progres (%)</label>
                                    <input type="number" class="form-control" name="current_progress" id="modalProgress" min="0" max="100">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Status Pembayaran</label>
                                    <select class="form-select" name="payment_status" id="modalPayment">
                                        <option value="paid">Lunas</option>
                                        <option value="pending">Menunggu</option>
                                        <option value="partial">Cicilan</option>
                                        <option value="unpaid">Belum Bayar</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Schedule Tab -->
                        <div class="tab-pane fade" id="schedule" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Mulai Pelatihan</label>
                                <input type="date" class="form-control" name="schedule_date" id="modalScheduleDate">
                                <div class="form-text">Tentukan jadwal pelatihan untuk peserta ini.</div>
                            </div>
                        </div>
                        <!-- Interview Tab -->
                        <div class="tab-pane fade" id="interview" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Interview</label>
                                    <input type="datetime-local" class="form-control" name="interview_date" id="modalInterviewDate">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Lokasi / Link Interview</label>
                                    <input type="text" class="form-control" name="interview_location" id="modalInterviewLocation" placeholder="cth: Zoom Meeting / Ruang A">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Hasil Interview</label>
                                    <textarea class="form-control" name="interview_result" id="modalInterviewResult" rows="2" placeholder="Catatan hasil interview..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editEnrollment(id, status, progress, payment, schedule, interview, location, result) {
        let form = document.getElementById('editEnrollmentForm');
        form.action = "{{ url('training-partner/candidates') }}/" + id;
        
        document.getElementById('modalStatus').value = status;
        document.getElementById('modalProgress').value = progress;
        document.getElementById('modalPayment').value = payment;
        
        document.getElementById('modalScheduleDate').value = schedule || '';
        document.getElementById('modalInterviewDate').value = interview ? interview.replace(' ', 'T') : '';
        document.getElementById('modalInterviewLocation').value = location || '';
        document.getElementById('modalInterviewResult').value = result || '';

        var myModal = new bootstrap.Modal(document.getElementById('editEnrollmentModal'));
        myModal.show();
    }
</script>
@endpush
@endsection
