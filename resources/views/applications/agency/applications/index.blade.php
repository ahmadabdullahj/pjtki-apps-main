@extends('layouts.landing')

@section('title', 'Daftar Pelamar')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
             <div class="card-body p-4">
                <h2 class="fw-bold mb-1">Daftar Pelamar</h2>
                <p class="mb-0 opacity-75">Kelola kandidat yang melamar ke agensi Anda.</p>
             </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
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
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(optional($app->user)->name ?? 'User') }}&background=random" class="rounded-circle me-3" width="40" height="40">
                                <div>
                                    <div class="fw-bold">{{ optional($app->user)->name ?? 'Nama Tidak Tersedia' }}</div>
                                    <div class="small text-muted">{{ optional($app->user)->email ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ optional($app->job)->title ?? 'Pekerjaan Dihapus' }}</td>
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
                            <a href="{{ route('agency.applications.show', $app->id) }}" class="btn btn-sm btn-primary">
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
</div>
@endsection
