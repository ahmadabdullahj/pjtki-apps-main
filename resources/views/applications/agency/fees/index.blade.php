@extends('layouts.landing')

@section('title', 'Manajemen Fee Agency')

@section('content')
<div class="row">
    <!-- Sidebar (Sticky) -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-3">
                    <div class="list-group-item bg-primary text-white fw-bold py-3">
                        <i class="fas fa-bars me-2"></i> Menu Agency
                    </div>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('agency.candidates.index') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-users me-2"></i> Data Kandidat</span>
                            <span class="badge bg-primary rounded-pill">{{ $stats['process'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.training') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-graduation-cap me-2"></i> Proses Pelatihan</span>
                            <span class="badge bg-info rounded-pill">{{ $stats['training'] ?? 0 }}</span>
                        </span>
                    </a>
                    <a href="{{ route('agency.candidates.flown') }}" class="list-group-item list-group-item-action py-3">
                        <span class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-plane me-2"></i> Sudah Terbang</span>
                            <span class="badge bg-success rounded-pill">{{ $stats['flown'] ?? 0 }}</span>
                        </span>
                    </a>
                    
                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Manajemen
                    </div>
                    <a href="{{ route('agency.jobs.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
                    </a>
                    <a href="{{ route('agency.fees.index') }}" class="list-group-item list-group-item-action py-3 active">
                        <i class="fas fa-tags me-2"></i> Fee Negara
                    </a>
                    <a href="{{ route('agency.countries.index') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-globe-asia me-2"></i> Negara Tujuan
                    </a>

                    <div class="list-group-item bg-light fw-bold py-2 mt-2 text-muted small text-uppercase">
                        Keuangan & Laporan
                    </div>
                    <a href="{{ route('agency.finance') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-wallet me-2"></i> Keuangan
                    </a>
                    <a href="{{ route('agency.reports') }}" class="list-group-item list-group-item-action py-3">
                        <i class="fas fa-chart-line me-2"></i> Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-tags me-2"></i> Manajemen Fee Negara</h5>
            </div>
            <div class="card-body">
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

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light border-0 h-100">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Tambah Fee Baru</h6>
                                <form action="{{ route('agency.fees.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="country_id" class="form-label">Negara Tujuan</label>
                                        <select name="country_id" id="country_id" class="form-select" required>
                                            <option value="">Pilih Negara</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="type" class="form-label">Jenis Fee</label>
                                        <select name="type" id="type" class="form-select" required>
                                            <option value="flight">Biaya Penerbangan</option>
                                            <option value="placement">Biaya Penempatan</option>
                                            <option value="processing">Biaya Proses</option>
                                            <option value="other">Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="fee" class="form-label">Nominal Fee (Rp)</label>
                                        <input type="number" name="fee" id="fee" class="form-control" min="0" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-plus me-2"></i> Simpan Fee
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info border-0 d-flex align-items-center h-100">
                            <div>
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                <div>
                                    <strong>Informasi Fee</strong>
                                    <p class="mb-0 text-muted small mt-1">
                                        Atur besaran fee yang akan diterima atau dibayarkan untuk setiap kandidat yang berhasil terbang ke negara tujuan tertentu.
                                        Anda dapat menentukan jenis fee (Penerbangan, Penempatan, dll).
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Negara</th>
                                <th>Jenis Fee</th>
                                <th>Nominal Fee</th>
                                <th>Terakhir Update</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fees as $fee)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            {{ substr($fee->country_name, 0, 1) }}
                                        </div>
                                        <span class="fw-bold">{{ $fee->country_name }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($fee->type == 'flight')
                                        <span class="badge bg-info">Penerbangan</span>
                                    @elseif($fee->type == 'placement')
                                        <span class="badge bg-success">Penempatan</span>
                                    @elseif($fee->type == 'processing')
                                        <span class="badge bg-warning text-dark">Proses</span>
                                    @else
                                        <span class="badge bg-secondary">Lainnya</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($fee->fee, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($fee->updated_at)->format('d M Y') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('agency.fees.destroy', $fee->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus fee ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25"></i>
                                    Belum ada data fee negara.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $fees->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
