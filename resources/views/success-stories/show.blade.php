@extends('layouts.app')

@section('title', $successStory->name . ' - Kisah Sukses TKI')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-8 text-white">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/3 mb-6 md:mb-0">
                    <div class="w-48 h-48 mx-auto rounded-full overflow-hidden bg-white/20 border-4 border-white/30">
                        @if($successStory->photo)
                            <img src="{{ asset('storage/' . $successStory->photo) }}" 
                                 alt="{{ $successStory->name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-6xl font-bold text-white">
                                    {{ substr($successStory->name, 0, 1) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="md:w-2/3 md:pl-8">
                    <h1 class="text-3xl font-bold mb-2">{{ $successStory->name }}</h1>
                    <p class="text-xl mb-4">{{ $successStory->position }}</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                            {{ $successStory->location }}
                        </span>
                        <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                            {{ $successStory->duration }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-8">
            <div class="prose max-w-none">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Kisah Perjalanan</h2>
                <div class="bg-blue-50 p-6 rounded-lg mb-8 border-l-4 border-blue-500">
                    <blockquote class="text-lg italic text-gray-700">
                        "{{ $successStory->testimonial }}"
                    </blockquote>
                </div>

                <!-- Additional content can be added here -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Pesan untuk Calon TKI</h3>
                    <p class="text-gray-700">
                        {{ $successStory->name }} berpesan agar para calon TKI selalu memperhatikan legalitas, 
                        mempersiapkan diri dengan baik, dan tetap semangat dalam mengejar cita-cita bekerja di luar negeri.
                    </p>
                </div>
            </div>

            <!-- Back button -->
            <div class="mt-8 pt-8 border-t border-gray-200">
                <a href="{{ route('success-stories.index') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar Kisah Sukses
                </a>
            </div>
        </div>
    </div>
</div>
@endsection