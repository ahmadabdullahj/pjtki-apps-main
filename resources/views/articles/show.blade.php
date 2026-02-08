@extends('layouts.landing')

@section('title', $article->title)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($article->title, 20) }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <span class="badge bg-primary mb-2">{{ $article->category }}</span>
                <h1 class="fw-bold mb-3">{{ $article->title }}</h1>
                <div class="d-flex align-items-center text-muted small">
                    <div class="me-3">
                        <i class="far fa-calendar-alt me-1"></i> {{ $article->created_at->format('d M Y') }}
                    </div>
                    <div>
                        <i class="far fa-clock me-1"></i> {{ $article->created_at->format('H:i') }} WIB
                    </div>
                </div>
            </div>

            @if($article->image)
                <div class="mb-5 rounded-4 overflow-hidden shadow-sm">
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-100 object-fit-cover" style="max-height: 500px;">
                </div>
            @endif

            <div class="article-content fs-5 lh-lg text-dark mb-5">
                {!! nl2br(e($article->content)) !!}
            </div>

            <hr class="my-5">

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Artikel
                </a>
                
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-light rounded-circle text-primary" title="Share to Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-light rounded-circle text-info" title="Share to Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-light rounded-circle text-success" title="Share to WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
