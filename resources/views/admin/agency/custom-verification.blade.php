@extends('layouts.app')

@section('title', 'Custom Verifikasi')

@section('content')
<div class="page-header">
    <h1>Pengaturan Verifikasi Agensi</h1>
    <p class="text-muted">Atur persyaratan dan langkah verifikasi untuk mitra agensi.</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-container">
            <form action="{{ route('admin.agency.custom-verification.update') }}" method="POST">
                @csrf
                <h5 class="mb-4">Persyaratan Dokumen</h5>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="require_license" name="settings[require_license]" checked>
                    <label class="form-check-label" for="require_license">Wajib Upload SIP3MI (Surat Izin)</label>
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="require_npwp" name="settings[require_npwp]" checked>
                    <label class="form-check-label" for="require_npwp">Wajib Upload NPWP Perusahaan</label>
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="require_akta" name="settings[require_akta]">
                    <label class="form-check-label" for="require_akta">Wajib Upload Akta Pendirian</label>
                </div>

                <hr class="my-4">
                
                <h5 class="mb-4">Proses Verifikasi</h5>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="auto_verify_email" name="settings[auto_verify_email]" checked>
                    <label class="form-check-label" for="auto_verify_email">Verifikasi Email Otomatis</label>
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="manual_approval" name="settings[manual_approval]" checked>
                    <label class="form-check-label" for="manual_approval">Persetujuan Manual oleh Admin</label>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
