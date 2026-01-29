@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-10">

    <h2 class="text-xl font-semibold mb-6">
        Hasil pencarian: "{{ $keyword }}"
    </h2>

    {{-- JOBS --}}
    <h3 class="font-bold text-lg mb-2">Lowongan Pekerjaan</h3>

    @forelse ($jobs as $job)
        <div class="p-4 bg-white rounded-lg shadow mb-3">
            <a href="{{ route('jobs.show',$job->id) }}" class="font-semibold text-indigo-600">
                {{ $job->title }}
            </a>
        </div>
    @empty
        <p class="text-gray-500">Tidak ada lowongan ditemukan.</p>
    @endforelse


    {{-- TRAININGS --}}
    <h3 class="font-bold text-lg mt-8 mb-2">Pelatihan</h3>

    @forelse ($trainings as $training)
        <div class="p-4 bg-white rounded-lg shadow mb-3">
            <a href="{{ route('trainings.show',$training->id) }}" class="font-semibold text-indigo-600">
                {{ $training->title }}
            </a>
        </div>
    @empty
        <p class="text-gray-500">Tidak ada pelatihan ditemukan.</p>
    @endforelse


    {{-- ARTICLES --}}
    <h3 class="font-bold text-lg mt-8 mb-2">Artikel</h3>

    @forelse ($articles as $article)
        <div class="p-4 bg-white rounded-lg shadow mb-3">
            <a href="{{ route('articles.show',$article->id) }}" class="font-semibold text-indigo-600">
                {{ $article->title }}
            </a>
        </div>
    @empty
        <p class="text-gray-500">Tidak ada artikel ditemukan.</p>
    @endforelse

</div>

@endsection
