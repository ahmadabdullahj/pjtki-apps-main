<x-app-layout title="{{ $job->title }}">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 text-white rounded-b-3xl md:rounded-3xl relative overflow-hidden mb-8">
        <div class="absolute inset-0 bg-pattern opacity-10"></div>
        <div class="relative z-10 px-6 py-10 md:py-16 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <div class="w-20 h-20 md:w-24 md:h-24 bg-white rounded-2xl flex items-center justify-center text-blue-600 font-bold text-3xl shadow-lg shrink-0 overflow-hidden">
                    @if($job->image)
                        <img src="{{ asset('storage/' . $job->image) }}" class="w-full h-full object-cover" alt="{{ $job->company }}">
                    @else
                        {{ substr($job->company, 0, 1) }}
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <span class="bg-blue-600/50 backdrop-blur-sm border border-blue-400/30 text-white px-3 py-1 rounded-full text-sm font-medium">
                            {{ $job->contract_type }}
                        </span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-medium flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i> {{ $job->location ?? $job->country }}
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $job->title }}</h1>
                    <div class="text-xl text-blue-100 mb-6">{{ $job->company }}</div>
                    
                    <div class="flex flex-wrap gap-4 md:gap-8 border-t border-white/10 pt-6 mt-2">
                        <div>
                            <div class="text-blue-200 text-sm mb-1">Gaji Ditawarkan</div>
                            <div class="font-bold text-lg md:text-xl">
                                {{ number_format($job->salary, 0, ',', '.') }} <span class="text-sm font-normal text-blue-200">/bulan</span>
                            </div>
                        </div>
                        <div>
                            <div class="text-blue-200 text-sm mb-1">Batas Pendaftaran</div>
                            <div class="font-bold text-lg md:text-xl">
                                {{ $job->deadline ? $job->deadline->format('d M Y') : 'Segera' }}
                            </div>
                        </div>
                        <div>
                            <div class="text-blue-200 text-sm mb-1">Kuota Tersedia</div>
                            <div class="font-bold text-lg md:text-xl">{{ $job->quota ?? 'Banyak' }} Orang</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Decorative blob -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-600/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-purple-600/30 rounded-full blur-3xl"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Deskripsi Pekerjaan -->
            <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-alt text-blue-600 mr-3"></i> Deskripsi Pekerjaan
                </h2>
                <div class="prose max-w-none text-gray-600">
                    {!! $job->description !!}
                </div>
            </div>

            <!-- Persyaratan -->
            <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-list-check text-blue-600 mr-3"></i> Persyaratan & Kualifikasi
                </h2>
                <div class="prose max-w-none text-gray-600">
                    {!! $job->requirements !!}
                </div>
            </div>

            <!-- Application Button Mobile -->
            <div class="block lg:hidden sticky bottom-4 z-20">
                <a href="{{ route('login') }}" class="block w-full bg-blue-600 text-white text-center font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition-all">
                    Lamar Sekarang
                </a>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Job Overview Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-4">Informasi Tambahan</h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="w-8 mt-1 text-gray-400"><i class="fas fa-briefcase"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold">Tipe Kontrak</div>
                            <div class="text-gray-800 font-medium">{{ $job->contract_type }}</div>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 mt-1 text-gray-400"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold">Jam Kerja</div>
                            <div class="text-gray-800 font-medium">{{ $job->working_hours ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 mt-1 text-gray-400"><i class="fas fa-calendar-alt"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold">Diposting</div>
                            <div class="text-gray-800 font-medium">{{ $job->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 mt-1 text-gray-400"><i class="fas fa-plane"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold">Biaya Penerbangan</div>
                            <div class="text-gray-800 font-medium">
                                @if($job->flight_fee)
                                    Ditanggung ({{ number_format($job->flight_fee, 0, ',', '.') }})
                                @else
                                    Hubungi Agen
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    @auth
                        <form action="{{ route('jobs.apply', $job->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="block w-full bg-blue-600 text-white text-center font-bold py-3 rounded-xl shadow-md hover:bg-blue-700 transition-all transform hover:-translate-y-1" onclick="return confirm('Apakah Anda yakin ingin melamar pekerjaan ini?')">
                                Lamar Pekerjaan Ini
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block w-full bg-blue-600 text-white text-center font-bold py-3 rounded-xl shadow-md hover:bg-blue-700 transition-all transform hover:-translate-y-1">
                            Lamar Pekerjaan Ini
                        </a>
                        <p class="text-xs text-center text-gray-500 mt-3">
                            Anda perlu login untuk melamar
                        </p>
                    @endauth
                </div>
            </div>

            <!-- Company Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-4">Tentang Perusahaan</h3>
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500 font-bold mr-3">
                         {{ substr($job->company, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">{{ $job->company }}</div>
                        <div class="text-xs text-green-600 flex items-center">
                            <i class="fas fa-check-circle mr-1"></i> Terverifikasi
                        </div>
                    </div>
                </div>
                
                @if($job->agency)
                    <div class="space-y-3 text-sm text-gray-600 mb-4">
                        @if($job->agency->address)
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 w-5 text-gray-400"></i>
                            <span>{{ $job->agency->address }}</span>
                        </div>
                        @endif
                        @if($job->agency->user && $job->agency->user->email)
                        <div class="flex items-center">
                            <i class="fas fa-envelope w-5 text-gray-400"></i>
                            <a href="mailto:{{ $job->agency->user->email }}" class="text-blue-600 hover:underline">
                                {{ $job->agency->user->email }}
                            </a>
                        </div>
                        @endif
                        @if($job->agency->user && $job->agency->user->phone_number)
                        <div class="flex items-center">
                            <i class="fas fa-phone w-5 text-gray-400"></i>
                            <span>{{ $job->agency->user->phone_number }}</span>
                        </div>
                        @endif
                    </div>
                    
                    <a href="#" class="block w-full border border-gray-200 text-gray-700 text-center font-medium py-2 rounded-lg hover:bg-gray-50 transition-colors">
                        Lihat Profil Perusahaan
                    </a>
                @endif
            </div>
            
            <!-- Share -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-4">Bagikan Lowongan</h3>
                <div class="flex gap-2">
                    <button class="flex-1 bg-blue-100 text-blue-600 py-2 rounded-lg hover:bg-blue-200 transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                    <button class="flex-1 bg-green-100 text-green-600 py-2 rounded-lg hover:bg-green-200 transition-colors">
                        <i class="fab fa-whatsapp"></i>
                    </button>
                    <button class="flex-1 bg-blue-50 text-blue-400 py-2 rounded-lg hover:bg-blue-100 transition-colors">
                        <i class="fab fa-twitter"></i>
                    </button>
                    <button class="flex-1 bg-gray-100 text-gray-600 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>