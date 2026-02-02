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

            <button type="submit" class="btn btn-primary">Save Fee Settings</button>
        </form>
    </div>
</div>
@endsection
