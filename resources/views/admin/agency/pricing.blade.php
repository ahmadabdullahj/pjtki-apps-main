@extends('layouts.app')

@section('title', 'Atur Harga Layanan')

@section('content')
<div class="page-header">
    <h1>Pengaturan Harga Layanan</h1>
    <p class="text-muted">Atur biaya layanan untuk mitra agensi.</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-container">
            <form action="{{ route('admin.agency.pricing.update') }}" method="POST">
                @csrf
                
                <h5 class="mb-4">Biaya Keanggotaan</h5>
                
                <div class="mb-3">
                    <label class="form-label">Biaya Pendaftaran (Registration Fee)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" name="settings[registration_fee]" value="5000000">
                    </div>
                    <div class="form-text">Biaya satu kali saat pendaftaran awal.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Iuran Tahunan (Annual Fee)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" name="settings[annual_fee]" value="2500000">
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-4">Biaya Transaksi</h5>

                <div class="mb-3">
                    <label class="form-label">Komisi Platform per Kandidat</label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="settings[commission_percent]" value="5" step="0.1">
                        <span class="input-group-text">%</span>
                    </div>
                    <div class="form-text">Persentase dari gaji pertama kandidat.</div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Update Harga</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
