@extends('layouts.app')

@section('title', 'Transaction History')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Transaction History (Per Division)</h1>
    <a href="{{ route('admin.finance.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.finance.transactions') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="division" class="form-select">
                    <option value="">All Divisions</option>
                    <option value="sales" {{ request('division') == 'sales' ? 'selected' : '' }}>Sales</option>
                    <option value="agency" {{ request('division') == 'agency' ? 'selected' : '' }}>Agency</option>
                    <option value="training" {{ request('division') == 'training' ? 'selected' : '' }}>Training</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>#{{ $transaction->id }}</td>
                        <td>{{ $transaction->created_at->format('d M Y') }}</td>
                        <td>{{ $transaction->payer->name ?? 'System' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $transaction->type }}</span>
                        </td>
                        <td class="{{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </td>
                        <td>{{ ucfirst($transaction->status) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $transactions->links() }}
    </div>
</div>
@endsection
