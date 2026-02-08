<!-- Desktop Header -->
<header class="hidden lg:block bg-white border-b border-gray-100 fixed w-full top-0 z-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 flex items-center">
                    PJ<span class="text-blue-800">TKI</span>
                </a>
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-xl mx-4 relative group">
                <div class="relative overflow-hidden rounded-full transition-all duration-300 shadow-sm group-hover:shadow-md">
                    <input type="text" placeholder="Cari pekerjaan, pelatihan, atau informasi..."
                        class="w-full py-2 px-4 pr-10 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition-all duration-300">
                    <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600 transition-colors duration-300">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex space-x-1">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium flex items-center border-b-2 border-transparent hover:border-blue-600 transition-all duration-200">
                    <i class="fas fa-home mr-2"></i> Beranda
                </a>
                <a href="{{ route('jobs.select-country') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium flex items-center border-b-2 border-transparent hover:border-blue-600 transition-all duration-200">
                    <i class="fas fa-briefcase mr-2"></i> Job Offer
                </a>
                <a href="{{ route('jobs.independent.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium flex items-center border-b-2 border-transparent hover:border-blue-600 transition-all duration-200">
                    <i class="fas fa-user-tie mr-2"></i> Job Mandiri
                </a>
                <a href="{{ route('trainings.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium flex items-center border-b-2 border-transparent hover:border-blue-600 transition-all duration-200">
                    <i class="fas fa-graduation-cap mr-2"></i> Pelatihan
                </a>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium flex items-center border-b-2 border-transparent hover:border-blue-600 transition-all duration-200">
                        <i class="fas fa-th-large mr-2"></i> Lainnya
                        <i class="fas fa-chevron-down text-xs ml-1 transition-transform duration-200" :class="{ 'transform rotate-180': open }"></i>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        class="absolute left-0 mt-1 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-4"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-4">
                        <a href="{{ route('documents.index') }}" class="flex items-center px-5 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-file-alt mr-3 text-blue-500"></i> Pengurusan Dokumen
                        </a>
                        <a href="{{ route('currency-exchanges.index') }}" class="flex items-center px-5 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-money-bill-wave mr-3 text-blue-500"></i> Penukaran Mata Uang
                        </a>
                        <a href="{{ route('seminars.index') }}" class="flex items-center px-5 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-chalkboard-teacher mr-3 text-blue-500"></i> Info Seminar
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Right Menu -->
            <div class="flex items-center space-x-3">
                <!-- Language Switcher -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-1 p-1 rounded-full text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                        <span class="w-6 h-6 flex items-center justify-center">
                            <i class="fas fa-globe"></i>
                        </span>
                        <span class="text-xs font-medium">ID</span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'transform rotate-180': open }"></i>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-4"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-4">
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <span class="w-6 h-6 flex items-center justify-center mr-2">🇮🇩</span> Indonesia
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <span class="w-6 h-6 flex items-center justify-center mr-2">🇬🇧</span> English
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <span class="w-6 h-6 flex items-center justify-center mr-2">🇲🇾</span> Melayu
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <span class="w-6 h-6 flex items-center justify-center mr-2">🇸🇦</span> Arabic
                        </a>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-1 h-8 w-8 rounded-full text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                        <span class="sr-only">Notifications</span>
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-0 right-0 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-1 w-80 bg-white rounded-lg shadow-xl z-50 border border-gray-100 overflow-hidden"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-4"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-4">
                        <div class="px-4 py-2 flex justify-between items-center">
                            <h3 class="font-medium">Notifikasi</h3>
                            <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full">3 Baru</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 rounded-full bg-blue-100 p-2">
                                        <i class="fas fa-briefcase text-blue-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Lowongan baru tersedia</p>
                                        <p class="text-xs text-gray-500 mt-1">5 lowongan cook di Malaysia baru saja diposting</p>
                                        <p class="text-xs text-gray-400 mt-1">10개 menit yang lalu</p>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 rounded-full bg-green-100 p-2">
                                        <i class="fas fa-graduation-cap text-green-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Pelatihan selesai</p>
                                        <p class="text-xs text-gray-500 mt-1">Selamat! Anda telah menyelesaikan pelatihan Bahasa Korea</p>
                                        <p class="text-xs text-gray-400 mt-1">1 jam yang lalu</p>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 rounded-full bg-yellow-100 p-2">
                                        <i class="fas fa-file-alt text-yellow-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Status dokumen diperbarui</p>
                                        <p class="text-xs text-gray-500 mt-1">Visa kerja Anda sedang dalam proses review</p>
                                        <p class="text-xs text-gray-400 mt-1">1 hari yang lalu</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <a href="#" class="block bg-gray-50 text-center py-2 text-sm font-medium text-blue-600 hover:bg-gray-100">
                            Lihat semua notifikasi
                        </a>
                    </div>
                </div>

                <!-- User Menu -->
                <!-- Auth Section -->
                <div class="relative" x-data="{ open: false }">
                    @auth
                    <!-- Jika user sudah login -->
                    <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-600 to-blue-400 flex items-center justify-center text-white overflow-hidden border-2 border-white shadow-sm">
                            @if(Auth::user()->profile && Auth::user()->profile->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->profile->avatar) }}" alt="Profile" class="w-full h-full object-cover">
                            @else
                            <i class="fas fa-user-circle"></i>
                            @endif
                        </div>
                        <div class="hidden md:block text-left">
                            <span class="block text-sm font-medium text-gray-700">
                                Hi, {{ Str::limit(Auth::user()->name, 15) }}
                            </span>
                            <span class="block text-xs text-gray-500">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                        <i class="fas fa-chevron-down text-xs text-gray-500 transition-transform duration-200" :class="{ 'transform rotate-180': open }"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-4"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-4">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->email }}</p>
                            <p class="text-xs text-blue-600 mt-1">
                                <i class="fas fa-user-tag mr-1"></i>
                                {{ ucfirst(Auth::user()->role) }}
                            </p>
                        </div>

                        <!-- Menu berdasarkan role -->
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard Admin
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-users w-5 h-5 mr-3 text-blue-500"></i> Kelola User
                        </a>
                        @elseif(Auth::user()->role === 'agency_partner')
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard
                        </a>
                        <a href="{{ route('mitra.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-building w-5 h-5 mr-3 text-blue-500"></i> Profil Agency
                        </a>
                        <a href="{{ route('agency.documents') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-folder-open w-5 h-5 mr-3 text-blue-500"></i> Dokumen Agency
                        </a>
                        @elseif(Auth::user()->role === 'sales_partner')
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard
                        </a>
                        <a href="{{ route('mitra.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-user-tie w-5 h-5 mr-3 text-blue-500"></i> Profil Sales
                        </a>
                        <a href="{{ route('sales.documents') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-folder-open w-5 h-5 mr-3 text-blue-500"></i> Dokumen Sales
                        </a>
                        @elseif(Auth::user()->role === 'training_partner')
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard
                        </a>
                        <a href="{{ route('mitra.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-building w-5 h-5 mr-3 text-blue-500"></i> Profil Pelatihan
                        </a>
                        <a href="{{ route('mitra.documents') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-folder-open w-5 h-5 mr-3 text-blue-500"></i> Dokumentasi Lembaga Pelatihan
                        </a>
                        @else
                        <!-- Menu untuk user biasa / candidate -->
                        <a href="{{ route('candidate.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard
                        </a>
                        <a href="{{ route('candidate.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-user-circle w-5 h-5 mr-3 text-blue-500"></i> Profil Saya
                        </a>
                        <a href="{{ route('candidate.independent-jobs') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-user-tie w-5 h-5 mr-3 text-blue-500"></i> Job Mandiri
                        </a>
                        <a href="{{ route('candidate.trainings') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-graduation-cap w-5 h-5 mr-3 text-blue-500"></i> Pelatihan Saya
                        </a>
                        <a href="{{ route('candidate.applications') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-briefcase w-5 h-5 mr-3 text-blue-500"></i> Lamaran Saya
                        </a>
                        <a href="{{ route('candidate.documents') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-file-alt w-5 h-5 mr-3 text-blue-500"></i> Dokumen Saya
                        </a>
                        @endif

                        <div class="border-t border-gray-100 mt-2 pt-2">
                            <a href="{{ route('password.change') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                <i class="fas fa-key w-5 h-5 mr-3 text-blue-500"></i> Ubah Password
                            </a>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt w-5 h-5 mr-3 text-red-500"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <!-- Jika user belum login - Tampilkan tombol Login & Register -->
                    <div class="flex items-center space-x-3">
                        <!-- Desktop View -->
                        <div class="hidden md:flex space-x-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors">
                                <i class="fas fa-sign-in-alt mr-1"></i> Login
                            </a>
                            <a href="{{ route('corporate.login') }}" class="px-4 py-2 text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                                <i class="fas fa-building mr-1"></i> Login Corporate
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                                <i class="fas fa-user-plus mr-1"></i> Registration
                            </a>
                        </div>

                        <!-- Mobile View -->
                        <div class="md:hidden flex space-x-2">
                            <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors">
                                <i class="fas fa-sign-in-alt"></i>
                            </a>
                            <button @click="open = !open" class="px-3 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                                <i class="fas fa-user-plus"></i>
                            </button>

                            <!-- Mobile Dropdown -->
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-10 w-48 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform -translate-y-4"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform translate-y-0"
                                x-transition:leave-end="opacity-0 transform -translate-y-4">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">Menu Daftar</p>
                                </div>
                                <a href="{{ route('corporate.login') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-building w-5 h-5 mr-3 text-indigo-500"></i> Login Corporate
                                </a>
                                <a href="{{ route('mitra.login') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-handshake w-5 h-5 mr-3 text-green-500"></i> Login Mitra
                                </a>
                                <a href="{{ route('register') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-user-plus w-5 h-5 mr-3 text-blue-500"></i> Daftar sebagai Mitra
                                </a>
                                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-question-circle w-5 h-5 mr-3 text-blue-500"></i> Cara Daftar
                                </a>
                                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-phone w-5 h-5 mr-3 text-blue-500"></i> Hubungi Admin
                                </a>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>
</header>

<!-- Mobile Header -->
<header class="lg:hidden bg-white border-b border-gray-100 fixed w-full top-0 z-[997]">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 flex items-center">
                    PJ<span class="text-blue-800">TKI</span>
                </a>
            </div>

            <!-- Right Menu (Mobile) -->
            <div class="flex items-center space-x-4">
                <!-- Search Button -->
                <button id="mobileSearchToggle" class="p-1 rounded-full text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                    <i class="fas fa-search"></i>
                </button>

                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-1 h-8 w-8 rounded-full text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                        <span class="sr-only">Notifications</span>
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-0 right-0 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-1 w-80 bg-white rounded-lg shadow-xl z-50 border border-gray-100 overflow-hidden"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-4"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-4">
                        <div class="px-4 py-2 flex justify-between items-center">
                            <h3 class="font-medium">Notifikasi</h3>
                            <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full">3 Baru</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 rounded-full bg-blue-100 p-2">
                                        <i class="fas fa-briefcase text-blue-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Lowongan baru tersedia</p>
                                        <p class="text-xs text-gray-500 mt-1">5 lowongan cook di Malaysia baru saja diposting</p>
                                        <p class="text-xs text-gray-400 mt-1">10 menit yang lalu</p>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 rounded-full bg-green-100 p-2">
                                        <i class="fas fa-graduation-cap text-green-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Pelatihan selesai</p>
                                        <p class="text-xs text-gray-500 mt-1">Selamat! Anda telah menyelesaikan pelatihan Bahasa Korea</p>
                                        <p class="text-xs text-gray-400 mt-1">1 jam yang lalu</p>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 rounded-full bg-yellow-100 p-2">
                                        <i class="fas fa-file-alt text-yellow-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Status dokumen diperbarui</p>
                                        <p class="text-xs text-gray-500 mt-1">Visa kerja Anda sedang dalam proses review</p>
                                        <p class="text-xs text-gray-400 mt-1">1 hari yang lalu</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <a href="#" class="block bg-gray-50 text-center py-2 text-sm font-medium text-blue-600 hover:bg-gray-100">
                            Lihat semua notifikasi
                        </a>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-1 focus:outline-none">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-600 to-blue-400 flex items-center justify-center text-white overflow-hidden border-2 border-white shadow-sm">
                            <i class="fas fa-user-circle"></i>
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-4"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-4">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900">User Name</p>
                            <p class="text-xs text-gray-500 mt-1">user@example.com</p>
                        </div>
                        <!-- Menu untuk user biasa -->
                        <a href="{{ Auth::user() && Auth::user()->role === 'candidate' ? route('candidate.profile') : route('profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-user-circle w-5 h-5 mr-3 text-blue-500"></i> Profil Saya
                        </a>
                        <a href="{{ Auth::user() && Auth::user()->role === 'candidate' ? route('candidate.applications') : route('applications.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-briefcase w-5 h-5 mr-3 text-blue-500"></i> Lamaran Saya
                        </a>
                        <a href="{{ Auth::user() && Auth::user()->role === 'candidate' ? route('candidate.documents') : route('documents.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-file-alt w-5 h-5 mr-3 text-blue-500"></i> Dokumen Saya
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fas fa-cog w-5 h-5 mr-3 text-blue-500"></i> Pengaturan
                        </a>
                        <div class="border-t border-gray-100 mt-2 pt-2">
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50"
                                onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                                <i class="fas fa-sign-out-alt w-5 h-5 mr-3 text-red-500"></i> Keluar
                            </a>
                            <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Search Bar -->
<div class="lg:hidden fixed top-16 left-0 right-0 px-4 py-3 bg-white border-b border-gray-200 z-[996] hidden" id="mobileSearchBar">
    <div class="relative">
        <input type="text" placeholder="Cari pekerjaan, pelatihan, atau informasi..."
            class="w-full py-2 px-4 pr-10 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50">
        <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600">
            <i class="fas fa-search"></i>
        </button>
    </div>
</div>