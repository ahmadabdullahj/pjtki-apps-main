<x-app-layout title="Daftar Pelatihan">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-8 relative overflow-hidden shadow-xl">
            <div class="relative z-10 max-w-2xl">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mr-4 backdrop-blur-sm border border-white/30">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold">Program Pelatihan</h1>
                </div>
                <p class="text-blue-100 text-base md:text-lg mb-6 leading-relaxed">
                    Tingkatkan kompetensi dan peluang karir Anda dengan mengikuti pelatihan profesional bersertifikat.
                </p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center border border-white/20">
                        <i class="fas fa-certificate text-yellow-300 mr-2"></i>
                        <span class="text-sm font-medium">Sertifikat Resmi</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center border border-white/20">
                        <i class="fas fa-briefcase text-green-300 mr-2"></i>
                        <span class="text-sm font-medium">Siap Kerja</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center border border-white/20">
                        <i class="fas fa-globe text-cyan-300 mr-2"></i>
                        <span class="text-sm font-medium">Standar Internasional</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 opacity-10 transform rotate-12">
                <i class="fas fa-book-reader text-[300px]"></i>
            </div>
            
            <!-- Decorative circles -->
            <div class="absolute top-10 right-10 w-32 h-32 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute bottom-10 right-40 w-32 h-32 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8 sticky top-20 z-20">
            <form action="{{ route('trainings.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <!-- Search Input -->
                    <div class="md:col-span-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari Pelatihan</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg leading-5 bg-gray-50 placeholder-gray-500 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm" 
                                placeholder="Nama pelatihan, keahlian, atau kata kunci...">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="md:col-span-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-tags text-gray-400"></i>
                            </span>
                            <select name="category" 
                                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg leading-5 bg-gray-50 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm appearance-none">
                                <option value="">Semua Kategori</option>
                                <option value="Bahasa" {{ request('category') == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                                <option value="Skill" {{ request('category') == 'Skill' ? 'selected' : '' }}>Skill / Teknis</option>
                                <option value="Fisik" {{ request('category') == 'Fisik' ? 'selected' : '' }}>Fisik & Mental</option>
                                <option value="Manufaktur" {{ request('category') == 'Manufaktur' ? 'selected' : '' }}>Manufaktur</option>
                                <option value="Konstruksi" {{ request('category') == 'Konstruksi' ? 'selected' : '' }}>Konstruksi</option>
                                <option value="Perawat" {{ request('category') == 'Perawat' ? 'selected' : '' }}>Perawat / Caregiver</option>
                                <option value="Pertanian" {{ request('category') == 'Pertanian' ? 'selected' : '' }}>Pertanian</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Filter Button -->
                    <div class="md:col-span-3">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-filter"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Trainings Grid -->
        <div class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-th-large text-blue-600 mr-2"></i> Daftar Pelatihan Tersedia
                </h2>
                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    Total: {{ $trainings->total() }} Program
                </span>
            </div>
            
            @if($trainings->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($trainings as $training)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full">
                        <!-- Card Header / Image -->
                        <div class="h-48 bg-gray-100 relative overflow-hidden group">
                            @if($training->image)
                                <img src="{{ asset('storage/' . $training->image) }}" alt="{{ $training->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-50">
                                    <i class="fas fa-chalkboard-teacher text-blue-200 text-6xl group-hover:scale-110 transition-transform duration-300"></i>
                                </div>
                            @endif
                            
                            <!-- Category Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="bg-white/90 backdrop-blur-md text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm uppercase tracking-wide border border-blue-100">
                                    {{ $training->category ?? 'Umum' }}
                                </span>
                            </div>

                            <!-- Level Badge (Optional) -->
                            @if($training->level)
                            <div class="absolute bottom-4 left-4">
                                <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-medium px-2 py-1 rounded">
                                    Level {{ $training->level }}
                                </span>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="flex-grow">
                                <div class="flex items-center text-xs text-gray-500 mb-2 gap-2">
                                    <span class="flex items-center bg-gray-50 px-2 py-1 rounded text-gray-600">
                                        <i class="far fa-clock mr-1.5 text-blue-500"></i> {{ $training->duration ?? '-' }}
                                    </span>
                                    <span class="flex items-center bg-gray-50 px-2 py-1 rounded text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-1.5 text-red-500"></i> {{ $training->method ?? 'Offline' }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    <a href="{{ route('trainings.show', $training->id) }}">
                                        {{ $training->title }}
                                    </a>
                                </h3>
                                
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                                    {{ Str::limit(strip_tags($training->description), 100) }}
                                </p>

                                <div class="flex items-center mb-4">
                                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-2 text-xs font-bold border-2 border-white shadow-sm">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <span class="text-xs font-medium text-gray-600 truncate">
                                        {{ $training->trainingCenter->name ?? 'PJTKI Training Center' }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Card Footer -->
                            <div class="pt-4 border-t border-gray-100 flex items-center justify-between mt-auto">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-500">Biaya Pelatihan</span>
                                    <span class="text-lg font-bold text-blue-700">
                                        Rp {{ number_format($training->fee, 0, ',', '.') }}
                                    </span>
                                </div>
                                <a href="{{ route('trainings.show', $training->id) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300 shadow-sm hover:shadow-md">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $trainings->appends(request()->query())->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-gray-300 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tidak ada pelatihan ditemukan</h3>
                    <p class="text-gray-500 mb-6 max-w-md mx-auto">
                        Kami tidak dapat menemukan pelatihan yang sesuai dengan kriteria pencarian Anda. Coba gunakan kata kunci lain atau ubah filter kategori.
                    </p>
                    <a href="{{ route('trainings.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Reset Filter
                    </a>
                </div>
            @endif
        </div>

        <!-- Features Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-100 shadow-sm">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4 text-xl">
                    <i class="fas fa-video"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Metode Pembelajaran Fleksibel</h3>
                <p class="text-sm text-gray-600">Pilih antara kelas online, offline, atau hybrid sesuai kebutuhan dan ketersediaan waktu Anda.</p>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl border border-green-100 shadow-sm">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mb-4 text-xl">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Mentor Praktisi Ahli</h3>
                <p class="text-sm text-gray-600">Belajar langsung dari instruktur yang berpengalaman di industri dan negara tujuan kerja.</p>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-white p-6 rounded-xl border border-purple-100 shadow-sm">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-4 text-xl">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Dukungan Penempatan</h3>
                <p class="text-sm text-gray-600">Akses eksklusif ke jaringan mitra perusahaan kami setelah menyelesaikan pelatihan.</p>
            </div>
        </div>
    </div>
</x-app-layout>