@extends('layouts.app')

@section('title', 'Kisah Sukses TKI')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Kisah Sukses TKI</h1>
        <p class="text-gray-600">Inspirasi dari para tenaga kerja Indonesia yang sukses bekerja di luar negeri.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($successStories as $story)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 rounded-full overflow-hidden bg-blue-100 flex items-center justify-center mr-4">
                        @if($story->photo)
                            <img src="{{ asset('storage/' . $story->photo) }}" 
                                 alt="{{ $story->name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="text-blue-600 text-2xl font-bold">
                                {{ substr($story->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">{{ $story->name }}</h3>
                        <p class="text-gray-700">{{ $story->position }}</p>
                        <p class="text-gray-600 text-sm">{{ $story->location }} • {{ $story->duration }}</p>
                    </div>
                </div>
                
                <blockquote class="text-gray-700 italic border-l-4 border-blue-500 pl-4 py-2 mb-4">
                    "{{ Str::limit($story->testimonial, 150) }}"
                </blockquote>
                
                <a href="{{ route('success-stories.show', $story) }}" 
                   class="inline-block text-blue-600 font-medium hover:text-blue-800 transition duration-300">
                    Baca Kisah Lengkap →
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">Belum ada kisah sukses yang ditampilkan.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection