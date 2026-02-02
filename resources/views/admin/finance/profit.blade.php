@extends('layouts.app')

@section('title', 'Profit Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Profit Report</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Total Profit</h5>
                <h2>Rp {{ number_format($profit, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Monthly Profit Breakdown</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monthlyProfits as $monthly)
                    <tr>
                        <td>{{ date("F", mktime(0, 0, 0, $monthly->month, 10)) }}</td>
                        <td class="{{ $monthly->profit >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($monthly->profit, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="text-center">No profit data available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
