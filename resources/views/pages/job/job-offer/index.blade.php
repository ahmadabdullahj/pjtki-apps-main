<x-app-layout title="Lowongan di {{ $countryTitle }}">
    <!-- Country Header -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-12 relative overflow-hidden">
        <div class="relative z-10">
            <!-- Back button (conditional) -->
            <div>
                <a href="{{ route('jobs.select-country') }}" class="inline-flex items-center text-sm text-blue-100 hover:text-white font-medium mb-6 transition-colors">
                    <i class="fas fa-arrow-left mr-2 text-sm"></i> Lihat Negara Lain
                </a>
            </div>
            
            <!-- Main title and description -->
            <div class="flex space-x-4">
                <h1 class="text-2xl md:text-4xl font-bold mb-4">
                    Peluang Kerja di {{ $countryTitle }}
                </h1>
                <div class="items-end w-12 h-8">
                    @if($countryCode === 'globe')
                        <i class="fas fa-globe text-blue-600 text-sm"></i>
                    @else
                        <img src="https://flagcdn.com/w40/{{ $countryCode }}.png" 
                            srcset="https://flagcdn.com/w80/{{ $countryCode }}.png 2x"
                            alt="{{ $countryTitle }}" 
                            class="w-full h-full object-cover">
                    @endif
                </div>
            </div>
            
            <p class="text-blue-100 text-base md:text-lg mb-6 max-w-2xl">
                Temukan lowongan kerja terbaru di {{ $countryTitle }} untuk pekerja internasional
            </p>
            
            <!-- Badges -->
            <div class="flex flex-wrap gap-3">
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-certificate text-green-300 mr-2"></i>
                    <span class="text-sm">Perusahaan Terverifikasi</span>
                </div>
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-user-shield text-purple-300 mr-2"></i>
                    <span class="text-sm">Proses Resmi BP2MI</span>
                </div>
            </div>
        </div>
        
        <!-- Decorative element -->
        <div class="absolute -right-20 -bottom-20 opacity-10">
            <i class="fas fa-globe text-[300px]"></i>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-lg p-5 mb-6 border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="w-full">
                <h3 class="text-sm font-medium text-gray-500 mb-3">Filter Lowongan</h3>
                <div class="flex flex-wrap gap-3">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        Semua
                    </button>
                    <!-- Future implementation: Dynamic filters based on available job types -->
                    <!--
                    <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200">
                        Full-time
                    </button>
                    <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200">
                        Kontrak
                    </button>
                    -->
                </div>
            </div>
            <div class="w-full md:w-64">
                <h3 class="text-sm font-medium text-gray-500 mb-3">Urutan</h3>
                <div class="relative">
                    <select id="sort" class="appearance-none rounded-lg border border-gray-300 py-2.5 pl-4 pr-10 bg-white focus:border-gray-400 focus:ring-gray-400 text-base w-full">
                        <option>Terbaru</option>
                        <option>Gaji Tertinggi</option>
                        <option>Gaji Terendah</option>
                        <option>Batas Pendaftaran</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Listings Section -->
    <div class="mb-10">
        <h2 class="font-medium text-gray-800 mb-3">Daftar Lowongan Tersedia</h2>
        
        @if($jobs->count() > 0)
            <div class="space-y-5">
                @foreach($jobs as $job)
                    <div class="group bg-white rounded-xl p-6 border border-gray-100 hover:border-gray-200 shadow hover:shadow-md transition-all">
                        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($job->image)
                                        <img src="{{ asset('storage/' . $job->image) }}" class="w-full h-full object-cover" alt="{{ $job->company }}">
                                    @else
                                        <div class="w-full h-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xl">
                                            {{ substr($job->company, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                        <a href="{{ route('jobs.show', $job->id) }}">
                                            {{ $job->title }}
                                        </a>
                                    </h3>
                                    <div class="text-gray-600 mb-2">{{ $job->company }}</div>
                                    
                                    <div class="flex flex-wrap gap-y-2 gap-x-4 text-sm text-gray-500">
                                        <div class="flex items-center">
                                            <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                                            {{ $job->country }}
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-briefcase mr-2 text-gray-400"></i>
                                            {{ $job->contract_type }}
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-money-bill-wave mr-2 text-gray-400"></i>
                                            {{ number_format($job->salary, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end space-y-2">
                                <a href="{{ route('jobs.show', $job->id) }}" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors w-full md:w-auto text-center">
                                    Lihat Detail
                                </a>
                                <span class="text-xs text-gray-400">
                                    Diposting {{ $job->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-50 flex justify-between items-center text-sm">
                            <div class="text-red-500 font-medium">
                                <i class="fas fa-clock mr-1"></i>
                                Ditutup {{ $job->deadline ? $job->deadline->format('d M Y') : 'Segera' }}
                            </div>
                            <div class="text-gray-500">
                                <i class="fas fa-users mr-1"></i>
                                {{ $job->quota ?? 'Banyak' }} kuota tersedia
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $jobs->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl p-12 text-center border border-gray-100">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada lowongan</h3>
                <p class="text-gray-500">Maaf, belum ada lowongan pekerjaan yang tersedia untuk saat ini.</p>
                <div class="mt-6">
                    <a href="{{ route('jobs.select-country') }}" class="text-blue-600 font-medium hover:underline">
                        Lihat negara lain
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>