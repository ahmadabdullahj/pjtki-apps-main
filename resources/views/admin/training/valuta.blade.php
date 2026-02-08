@extends('layouts.app')

@section('title', 'Manager Valuta Asing')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1>Manager Valuta Asing</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.training.dashboard') }}">Training Manager</a></li>
                <li class="breadcrumb-item active" aria-current="page">Valuta Asing</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.training.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

{{-- Navigation Tabs --}}
<ul class="nav nav-tabs mb-4" id="valutaTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button" role="tab">Dashboard & Kurs</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="countries-tab" data-bs-toggle="tab" data-bs-target="#countries" type="button" role="tab">Negara Tujuan</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Pengaturan Kurs & Margin</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="confirmations-tab" data-bs-toggle="tab" data-bs-target="#confirmations" type="button" role="tab">Konfirmasi Transaksi</button>
    </li>
</ul>

<div class="tab-content" id="valutaTabsContent">
    
    {{-- TAB 1: DASHBOARD & KURS (Legacy Content) --}}
    <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Kurs Mata Uang Saat Ini</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Mata Uang</th>
                                    <th>Kurs</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($currencyRates as $rate)
                                    <tr>
                                        <td>{{ $rate->key }}</td>
                                        <td>{{ $rate->value }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-muted">Belum ada data kurs</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Ringkasan Keuangan</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total Pemasukan
                                <span class="badge bg-success">{{ number_format($financeSummary['income'], 2) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total Pengeluaran
                                <span class="badge bg-danger">{{ number_format($financeSummary['expense'], 2) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Laba
                                <span class="badge bg-primary">{{ number_format($financeSummary['profit'], 2) }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Riwayat Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paymentHistory as $t)
                                    <tr>
                                        <td>{{ $t->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $t->type }}</td>
                                        <td>{{ number_format($t->amount, 2) }}</td>
                                        <td>{{ $t->description }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted">Belum ada transaksi</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: KELOLA NEGARA TUJUAN --}}
    <div class="tab-pane fade" id="countries" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Negara Tujuan</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCountryModal">
                    <i class="fas fa-plus"></i> Tambah Negara
                </button>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode Negara</th>
                            <th>Nama Negara</th>
                            <th>Mata Uang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($destinationCountries as $country)
                            <tr>
                                <td>{{ $country->key }}</td>
                                <td>{{ $country->value }}</td>
                                <td>{{ $country->description ?? '-' }}</td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4">Belum ada negara tujuan dikonfigurasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 3: PENGATURAN KURS & MARGIN --}}
    <div class="tab-pane fade" id="settings" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Konfigurasi Kurs Otomatis</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="group" value="auto_rate_settings">
                    
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="autoRateToggle" name="auto_rate_enabled" {{ optional($autoRateSettings)->value == '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="autoRateToggle">Aktifkan Update Kurs Otomatis</label>
                        </div>
                        <small class="text-muted">Jika aktif, sistem akan mengambil data kurs dari API bank sentral setiap hari.</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Margin Keuntungan (%)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" name="margin_percent" value="{{ optional($autoRateSettings)->description ?? 2.5 }}">
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Margin yang ditambahkan ke kurs beli/jual dasar.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Provider API</label>
                            <select class="form-select" name="api_provider">
                                <option value="bi">Bank Indonesia</option>
                                <option value="ecb">European Central Bank</option>
                                <option value="fixer">Fixer.io</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- TAB 4: KONFIRMASI TRANSAKSI BESAR --}}
    <div class="tab-pane fade" id="confirmations" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Menunggu Konfirmasi (Transaksi > 10 Juta)</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>User/Partner</th>
                            <th>Jumlah</th>
                            <th>Tipe</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingLargeTransactions as $trx)
                            <tr>
                                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $trx->user->name ?? 'Unknown' }}</td>
                                <td class="fw-bold">Rp {{ number_format($trx->amount, 0) }}</td>
                                <td><span class="badge bg-warning text-dark">{{ ucfirst($trx->type) }}</span></td>
                                <td>{{ $trx->description }}</td>
                                <td>
                                    <a href="{{ route('admin.training.valuta.transaction.confirm', [$trx->id, 'approve']) }}" class="btn btn-sm btn-success me-1" title="Setujui" onclick="return confirm('Setujui transaksi ini?')"><i class="fas fa-check"></i></a>
                                    <a href="{{ route('admin.training.valuta.transaction.confirm', [$trx->id, 'reject']) }}" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak transaksi ini?')"><i class="fas fa-times"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi besar yang menunggu konfirmasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Negara -->
<div class="modal fade" id="addCountryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Negara Tujuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.training.valuta.country.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Negara</label>
                        <input type="text" name="country_name" class="form-control" placeholder="Contoh: Taiwan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Negara (ISO)</label>
                        <input type="text" name="country_code" class="form-control" placeholder="Contoh: TW" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mata Uang Utama</label>
                        <input type="text" name="currency_code" class="form-control" placeholder="Contoh: TWD" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
