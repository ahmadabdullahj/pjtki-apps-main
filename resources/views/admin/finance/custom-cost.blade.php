@extends('layouts.app')

@section('title', 'Custom Cost Setting')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Custom Cost Setting</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.finance.custom-cost.update') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Operational Cost Limit (Monthly)</label>
                <input type="number" name="settings[operational_limit]" class="form-control" value="{{ \App\Models\SystemSetting::where('group', 'finance_cost')->where('key', 'operational_limit')->value('value') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Default Cost Category</label>
                <input type="text" name="settings[default_category]" class="form-control" value="{{ \App\Models\SystemSetting::where('group', 'finance_cost')->where('key', 'default_category')->value('value') }}">
            </div>

            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection
