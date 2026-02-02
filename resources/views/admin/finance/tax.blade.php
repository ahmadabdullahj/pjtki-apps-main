@extends('layouts.app')

@section('title', 'Tax Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Tax / Pajak Management</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Total Tax Collected</h5>
                <h2>Rp {{ number_format($tax_collected, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Tax Transactions</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Transaction ID</th>
                        <th>Tax Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tax_transactions as $tx)
                    <tr>
                        <td>{{ $tx->created_at->format('d M Y') }}</td>
                        <td>#{{ $tx->id }}</td>
                        <td>Rp {{ number_format($tx->tax, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">No tax records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tax_transactions->links() }}
    </div>
</div>
@endsection
