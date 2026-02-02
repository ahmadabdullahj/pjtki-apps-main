<nav class="bg-white shadow-md sticky top-0 z-50" x-data="{ open: false }">
    <!-- Top Bar dengan Logo, Slogan, dan User Info -->
    <div class="bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-2">
                <!-- Logo dan Slogan -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="text-2xl font-bold">PJTKI</span>
                        <span class="text-sm text-blue-100">Cari pekerjaan, pelatihan, atau ...</span>
                    </a>
                </div>

                <!-- User Info dan Language -->
                <div class="flex items-center space-x-4">
                    <!-- Language Selector -->
                    <div class="relative group">
                        <button class="flex items-center space-x-1 text-sm hover:text-blue-100 transition">
                            <span>ID</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- Language Dropdown (Hidden by default) -->
                        <div class="absolute right-0 mt-2 w-32 bg-white text-gray-800 rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">English</a>
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">العربية</a>
                            <a href="#" class="block px-4 py-2 hover:bg-gray-100">中文</a>
                        </div>
                    </div>

                    <!-- User Info -->
                    <div class="flex items-center space-x-3">
                        @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">
                                <div class="text-right hidden md:block">
                                    <div class="font-medium">{{ Auth::user()->name }}</div>
                                    <div class="text-xs text-blue-100">{{ ucfirst(Auth::user()->role) }}</div>
                                </div>
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center border-2 border-blue-400 overflow-hidden">
                                    @php
                                        $avatar = Auth::user()->profile?->avatar ?? Auth::user()->avatar;
                                        $isUrl = $avatar && (str_contains($avatar, 'http://') || str_contains($avatar, 'https://'));
                                    @endphp
                                    @if($avatar)
                                        <img src="{{ $isUrl ? $avatar : asset('storage/' . $avatar) }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-bold text-white">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    @endif
                                </div>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100 text-gray-800"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform -translate-y-4"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform translate-y-0"
                                x-transition:leave-end="opacity-0 transform -translate-y-4">
                                
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->email }}</p>
                                </div>

                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard Admin
                                </a>
                                @elseif(Auth::user()->role === 'mitra')
                                <a href="{{ route('mitra.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                    <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-blue-500"></i> Dashboard Mitra
                                </a>
                                @else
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
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt w-5 h-5 mr-3 text-red-500"></i> Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="text-sm font-medium text-white hover:text-blue-100 transition">Login</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-blue-600 bg-white rounded-lg hover:bg-blue-50 transition">Register</a>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Menu -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Desktop Navigation -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" 
                       class="{{ request()->routeIs('home') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700 hover:text-blue-600 hover:border-b-2 hover:border-blue-600' }} 
                              inline-flex items-center px-1 pt-1 text-sm font-medium h-16 transition-colors duration-200">
                        Beranda
                    </a>
                    <a href="{{ route('jobs.select-country') }}" 
                       class="{{ request()->routeIs('jobs.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700 hover:text-blue-600 hover:border-b-2 hover:border-blue-600' }} 
                              inline-flex items-center px-1 pt-1 text-sm font-medium h-16 transition-colors duration-200">
                        Job Offer
                    </a>
                    <a href="{{ route('jobs.independent.index') }}" 
                       class="{{ request()->routeIs('jobs.independent.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700 hover:text-blue-600 hover:border-b-2 hover:border-blue-600' }} 
                              inline-flex items-center px-1 pt-1 text-sm font-medium h-16 transition-colors duration-200">
                        Job Mandiri
                    </a>
                    <a href="{{ route('trainings.index') }}" 
                       class="{{ request()->routeIs('trainings.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700 hover:text-blue-600 hover:border-b-2 hover:border-blue-600' }} 
                              inline-flex items-center px-1 pt-1 text-sm font-medium h-16 transition-colors duration-200">
                        Pelatihan
                    </a>
                    <div class="relative inline-flex items-center h-16" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="{{ request()->routeIs('documents.*') || request()->routeIs('currency-exchanges.*') || request()->routeIs('seminars.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700 hover:text-blue-600 hover:border-b-2 hover:border-blue-600' }} 
                                       inline-flex items-center px-1 pt-1 text-sm font-medium h-full transition-colors duration-200 focus:outline-none">
                            Lainnya
                            <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute left-0 top-full mt-1 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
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
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="open = !open" 
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" :class="{ 'hidden': open, 'block': !open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="hidden h-6 w-6" :class="{ 'block': open, 'hidden': !open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden" x-show="open" x-transition:enter="transition ease-out duration-100" 
             x-transition:enter-start="transform opacity-0 scale-95" 
             x-transition:enter-end="transform opacity-100 scale-100" 
             x-transition:leave="transition ease-in duration-75" 
             x-transition:leave-start="transform opacity-100 scale-100" 
             x-transition:leave-end="transform opacity-0 scale-95"
             @click.away="open = false">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white shadow-lg">
                <a href="{{ route('home') }}" 
                   class="{{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} 
                          block px-3 py-2 rounded-md text-base font-medium">
                    Beranda
                </a>
                <a href="{{ route('jobs.select-country') }}" 
                   class="{{ request()->routeIs('jobs.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} 
                          block px-3 py-2 rounded-md text-base font-medium">
                    Job Offer
                </a>
                <a href="{{ route('jobs.independent.index') }}" 
                   class="{{ request()->routeIs('jobs.independent.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} 
                          block px-3 py-2 rounded-md text-base font-medium">
                    Job Mandiri
                </a>
                <a href="{{ route('trainings.index') }}" 
                   class="{{ request()->routeIs('trainings.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} 
                          block px-3 py-2 rounded-md text-base font-medium">
                    Pelatihan
                </a>
                <a href="{{ route('other') }}" 
                   class="{{ request()->routeIs('other') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} 
                          block px-3 py-2 rounded-md text-base font-medium">
                    Lainnya
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Add padding to body to account for fixed navbar height -->
<style>
    body {
        padding-top: 144px; /* Adjust based on navbar height */
    }
    
    @media (max-width: 768px) {
        body {
            padding-top: 120px; /* Smaller padding for mobile */
        }
    }
    
    /* Smooth transition for body padding when navbar collapses on mobile */
    .navbar-collapsed {
        padding-top: 120px;
    }
</style>

<script>
    // Adjust body padding when mobile menu is open/closed
    document.addEventListener('alpine:init', () => {
        Alpine.data('navbar', () => ({
            open: false,
            init() {
                // Update body padding when mobile menu state changes
                this.$watch('open', (value) => {
                    if (window.innerWidth < 768) {
                        if (value) {
                            document.body.classList.add('navbar-collapsed');
                        } else {
                            document.body.classList.remove('navbar-collapsed');
                        }
                    }
                });
            }
        }));
    });
</script>