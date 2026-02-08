@extends('layouts.landing')

@section('title', 'Artikel & Berita')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-3">Artikel & Berita Terkini</h1>
        <p class="text-muted">Dapatkan informasi terbaru seputar dunia kerja luar negeri, tips, dan kisah sukses.</p>
    </div>

    <div class="row g-4">
        @forelse($articles as $article)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition overflow-hidden">
                <div class="position-relative" style="height: 200px;">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-newspaper fa-3x text-secondary opacity-50"></i>
                        </div>
                    @endif
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-primary shadow-sm">{{ $article->category }}</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="mb-2 text-muted small">
                        <i class="far fa-calendar-alt me-1"></i> {{ $article->created_at->format('d M Y') }}
                    </div>
                    <h5 class="card-title fw-bold mb-3">
                        <a href="{{ route('articles.show', $article->id) }}" class="text-dark text-decoration-none stretched-link">
                            {{ Str::limit($article->title, 60) }}
                        </a>
                    </h5>
                    <p class="card-text text-muted mb-0">
                        {{ Str::limit($article->excerpt, 100) }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/gray/surr-searching.svg" alt="Empty" style="width: 200px; opacity: 0.8;" class="mb-4">
            <h4 class="text-muted">Belum ada artikel yang diterbitkan.</h4>
            <p class="text-secondary">Silakan kembali lagi nanti.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $articles->links() }}
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
    .transition {
        transition: all .3s ease;
    }
    .object-fit-cover {
        object-fit: cover;
    }
</style>
@endsection
