@extends('layouts.app')

@section('title', 'Daftar Pelamar')

@section('content')
<div class="page-header">
    <h1>Daftar Pelamar</h1>
    <p class="text-muted">Kelola kandidat yang melamar ke agensi Anda.</p>
</div>

<div class="card-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kandidat</th>
                    <th>Posisi</th>
                    <th>Tanggal Melamar</th>
                    <th>Status</th>
                    <th>Proses Saat Ini</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($app->user->name) }}&background=random" class="rounded-circle me-3" width="40" height="40">
                            <div>
                                <div class="fw-bold">{{ $app->user->name }}</div>
                                <div class="small text-muted">{{ $app->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $app->job->title }}</td>
                    <td>{{ $app->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status == 'applied' ? 'secondary' : ($app->status == 'acc' ? 'success' : 'primary') }}">
                            {{ strtoupper(str_replace('_', ' ', $app->status)) }}
                        </span>
                    </td>
                    <td>
                        {{ $app->agencyProcess ? strtoupper(str_replace('_', ' ', $app->agencyProcess->stage)) : 'Belum Diproses' }}
                    </td>
                    <td>
                        <a href="{{ route('agency.partner.applications.show', $app->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye me-1"></i> Proses
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada pelamar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $applications->links() }}
    </div>
</div>
@endsection
