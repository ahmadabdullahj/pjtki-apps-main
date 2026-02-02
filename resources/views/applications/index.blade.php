@extends('layouts.landing')

@section('title', 'Lamaran Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
            <h2 class="text-2xl font-bold text-gray-900">Lamaran Saya</h2>
            <p class="text-gray-600">Lihat status lamaran kerja Anda</p>
        </div>
        
        <div class="p-6">
            <!-- Applications will be displayed here -->
            <div class="text-center">
                <p class="text-gray-600">Daftar lamaran akan ditampilkan di sini</p>
            </div>
        </div>
    </div>
</div>
@endsection