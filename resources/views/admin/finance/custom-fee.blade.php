@extends('layouts.app')

@section('title', 'Custom Fee Divisi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Custom Fee Divisi Setting</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.finance.custom-fee.update') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Sales Division Fee (%)</label>
                <input type="number" name="settings[sales_fee_percent]" class="form-control" step="0.01" value="{{ \App\Models\SystemSetting::where('group', 'finance_fee')->where('key', 'sales_fee_percent')->value('value') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Agency Division Fee (%)</label>
                <input type="number" name="settings[agency_fee_percent]" class="form-control" step="0.01" value="{{ \App\Models\SystemSetting::where('group', 'finance_fee')->where('key', 'agency_fee_percent')->value('value') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Training Division Fee (%)</label>
                <input type="number" name="settings[training_fee_percent]" class="form-control" step="0.01" value="{{ \App\Models\SystemSetting::where('group', 'finance_fee')->where('key', 'training_fee_percent')->value('value') }}">
            </div>

            <hr class="my-4">
            <h5 class="mb-3">Voucher & Referral Settings</h5>

            <div class="mb-3">
                <label class="form-label">Reward Klaim Referral (Voucher)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="settings[referral_claim_reward]" class="form-control" 
                        value="{{ \App\Models\SystemSetting::where('group', 'finance_fee')->where('key', 'referral_claim_reward')->value('value') ?? '100000' }}">
                </div>
                <small class="text-muted">Nominal voucher/fee yang didapat saat klaim referral disetujui.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Max Referral Fee Override</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="settings[max_referral_fee]" class="form-control" 
                        value="{{ \App\Models\SystemSetting::where('group', 'finance_fee')->where('key', 'max_referral_fee')->value('value') ?? '1000000' }}">
                </div>
                <small class="text-muted">Batas maksimum fee yang bisa diatur oleh referrer untuk downline.</small>
            </div>

            <hr class="my-4">
            <h5 class="mb-3">Agency Flight Fee Defaults</h5>
            
            <div class="mb-3">
                <label class="form-label">Default Flight Fee (Global)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="settings[default_flight_fee]" class="form-control" 
                        value="{{ \App\Models\SystemSetting::where('group', 'finance_fee')->where('key', 'default_flight_fee')->value('value') ?? '5000000' }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Save Fee Settings</button>
        </form>
    </div>
</div>
@endsection
