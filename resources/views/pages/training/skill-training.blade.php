<x-app-layout title="Skills Training">
    <div class="container mx-auto">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-12 relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mr-4">
                        <i class="fas fa-tools text-white text-xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold">Program Pelatihan Keterampilan</h1>
                </div>
                <p class="text-blue-100 text-lg mb-6 max-w-2xl">
                    Persiapkan diri Anda dengan keterampilan praktis untuk dunia kerja internasional melalui pelatihan kami yang terstruktur dan aplikatif.
                </p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-chalkboard-teacher text-yellow-300 mr-2"></i>
                        <span class="text-sm">Pelatihan Berbasis Praktik</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-clipboard-check text-green-300 mr-2"></i>
                        <span class="text-sm">Sertifikasi Kompetensi</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-hands-helping text-pink-300 mr-2"></i>
                        <span class="text-sm">Pendampingan Karir</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 opacity-10">
                <i class="fas fa-cogs text-[300px]"></i>
            </div>
        </div>

        <!-- Recommended Section -->
        @if(isset($recommendedTrainings) && $recommendedTrainings->count() > 0)
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6 flex items-center text-gray-800">
                <i class="fas fa-star text-yellow-400 mr-3"></i> Rekomendasi Untuk Anda
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($recommendedTrainings as $training)
                <div class="bg-gradient-to-br from-yellow-50 to-white rounded-2xl shadow-md border border-yellow-200 overflow-hidden hover:shadow-lg transition-shadow relative">
                    <div class="absolute top-4 right-4 bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                        Rekomendasi
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-xl bg-yellow-100 text-yellow-700 flex items-center justify-center mr-4">
                                <i class="fas fa-medal"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-900">{{ $training->title }}</h3>
                                <p class="text-sm text-gray-500">{{ $training->duration }} • Rp {{ number_format($training->fee, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-5 text-sm">{{ Str::limit($training->description, 100) }}</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-users text-gray-400 mr-2 text-sm"></i>
                                <span class="text-xs text-gray-500">Level {{ $training->level }}</span>
                            </div>
                            <div class="flex gap-2">
                                <form action="{{ route('candidate.trainings.buy', $training->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-lg transition-colors">
                                        Daftar
                                    </button>
                                </form>
                                <a href="{{ route('trainings.show', $training->id) }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm flex items-center bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-colors">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Skills Training Programs -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($trainings as $training)
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mr-4">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">{{ $training->title }}</h3>
                            <p class="text-sm text-gray-500">{{ $training->duration }} • Rp {{ number_format($training->fee, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-5">{{ Str::limit($training->description, 100) }}</p>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-users text-gray-400 mr-2 text-sm"></i>
                            <span class="text-xs text-gray-500">Level {{ $training->level }}</span>
                        </div>
                        <a href="{{ route('trainings.show', $training->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center">
                            Detail <i class="fas fa-chevron-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="inline-block p-4 rounded-full bg-blue-50 text-blue-500 mb-4">
                    <i class="fas fa-inbox text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Belum ada program pelatihan</h3>
                <p class="text-gray-500">Saat ini belum ada program pelatihan yang tersedia.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $trainings->links() }}
        </div>
    </div>
</x-app-layout>
