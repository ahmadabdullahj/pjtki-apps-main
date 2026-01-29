<x-app-layout title="Informasi Seminar">
    @php
    // Mock data untuk seminar
    $seminars = [
        [
            'id' => 1,
            'title' => 'Mastering Digital Marketing 2023',
            'image' => 'https://images.unsplash.com/photo-1431540015161-0bf868a2d407?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'date' => '15 Agustus 2023',
            'time' => '09:00 - 16:00',
            'location' => 'JW Marriott Hotel, Jakarta',
            'type' => 'offline',
            'status' => 'Tersedia',
            'seats_left' => 5,
            'category' => 'Bisnis & Marketing',
            'price' => 'Rp 499.000',
            'participants' => 25,
            'description' => 'Pelajari strategi terbaru digital marketing dari para praktisi berpengalaman. Cocok untuk pemula hingga profesional.',
            'duration' => '7 jam (1 hari)',
        ],
        [
            'id' => 2,
            'title' => 'Data Science for Beginners',
            'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'date' => '22 Agustus 2023',
            'time' => '13:00 - 17:00',
            'location' => '',
            'type' => 'online',
            'status' => 'Tersedia',
            'seats_left' => 15,
            'category' => 'Teknologi',
            'price' => 'Rp 299.000',
            'participants' => 42,
            'description' => 'Pengenalan dasar Data Science dengan Python. Tidak perlu pengalaman coding sebelumnya.',
            'duration' => '4 jam (1 sesi)',
        ],
        [
            'id' => 3,
            'title' => 'Leadership in Digital Era',
            'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'date' => '5 September 2023',
            'time' => '08:30 - 15:30',
            'location' => 'Grand Hyatt, Surabaya',
            'type' => 'offline',
            'status' => 'Tersedia',
            'seats_left' => 2,
            'category' => 'Pengembangan Diri',
            'price' => 'Rp 799.000',
            'participants' => 18,
            'description' => 'Kembangkan keterampilan kepemimpinan Anda di era digital dengan metode terbaru dari para eksekutif ternama.',
            'duration' => '7 jam (1 hari)',
        ]
    ];

    // Mock data untuk acara mendatang
    $upcomingEvents = [
        [
            'title' => 'Fintech Innovation Summit',
            'month' => 'SEP',
            'day' => '12',
            'location' => 'Jakarta',
            'time' => '09:00',
            'color' => 'bg-blue-100 text-blue-600'
        ],
        [
            'title' => 'AI for Business Workshop',
            'month' => 'OKT',
            'day' => '05',
            'location' => 'Online',
            'time' => '13:00',
            'color' => 'bg-green-100 text-green-600'
        ],
        [
            'title' => 'Healthcare Digital Transformation',
            'month' => 'NOV',
            'day' => '18',
            'location' => 'Bandung',
            'time' => '08:30',
            'color' => 'bg-purple-100 text-purple-600'
        ]
    ];
    @endphp

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-4 relative overflow-hidden">
        <div class="relative z-10">
            <div class="flex items-center mb-6">
                <h1 class="text-2xl md:text-4xl font-bold">Informasi Seminar & Workshop</h1>
            </div>
            <p class="text-blue-100 text-base md:text-lg mb-6 max-w-2xl">
                Tingkatkan pengetahuan dan keterampilan Anda melalui seminar-seminar berkualitas dari para ahli di bidangnya.
            </p>
            <div class="flex flex-wrap gap-3">
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-microphone-alt text-yellow-300 mr-2"></i>
                    <span class="text-sm">Pembicara Berpengalaman</span>
                </div>
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-certificate text-green-300 mr-2"></i>
                    <span class="text-sm">Sertifikat Peserta</span>
                </div>
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-network-wired text-pink-300 mr-2"></i>
                    <span class="text-sm">Networking Opportunity</span>
                </div>
            </div>
        </div>
        <div class="absolute -right-20 -bottom-20 opacity-10">
            <i class="fas fa-users text-[300px]"></i>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-8">
        <!-- Filters Section yang lebih responsif -->
        <div class="bg-white rounded-lg p-5 mb-6 border border-gray-200 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="w-full">
                    <label for="category-filter" class="block text-sm font-medium text-gray-700 mb-2">Filter Seminar</label>
                    <div class="flex flex-wrap gap-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                            Semua (12)
                        </button>
                        <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200 shadow-sm">
                            Bisnis (5)
                        </button>
                        <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200 shadow-sm">
                            Teknologi (4)
                        </button>
                        <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200 shadow-sm">
                            Kesehatan (3)
                        </button>
                    </div>
                </div>
                <div class="w-full md:w-64">
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                    <div class="relative">
                        <select id="sort" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-2.5 pl-4 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option>Terbaru</option>
                            <option>Harga Tertinggi</option>
                            <option>Harga Terendah</option>
                            <option>Tanggal Terdekat</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Seminar List -->
        <div class="mb-10">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Daftar Seminar Tersedia <span class="text-gray-500 font-normal">(12 seminar)</span></h2>
            
            <div class="space-y-5">
                @foreach ($seminars as $seminar)
                <!-- Seminar Card yang lebih informatif -->
                <div class="group bg-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 shadow-sm hover:shadow-md transition-all duration-200">
                    <div class="flex flex-col md:flex-row">
                        <!-- Seminar Image dengan placeholder fallback -->
                        <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-5 relative w-full md:w-56 h-48">
                            <img src="{{ $seminar['image'] }}" 
                                 alt="{{ $seminar['title'] }}" 
                                 class="w-full h-full rounded-lg object-cover"
                                 onerror="this.src='https://via.placeholder.com/400x300?text=Seminar+Image'">
                            <div class="absolute top-3 right-3 flex flex-col gap-2">
                                @if ($seminar['type'] === 'online')
                                <span class="bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                    ONLINE
                                </span>
                                @elseif ($seminar['type'] === 'offline')
                                <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                    OFFLINE
                                </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Seminar Details -->
                        <div class="flex-grow">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-3">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">
                                        {{ $seminar['title'] }}
                                    </h3>
                                    <div class="flex flex-wrap items-center text-gray-600 text-sm gap-x-4 gap-y-2 mb-3">
                                        <span class="flex items-center">
                                            <i class="far fa-calendar-alt mr-2 text-gray-400 text-xs"></i>
                                            {{ $seminar['date'] }} • {{ $seminar['time'] }} WIB
                                        </span>
                                        <span class="flex items-center">
                                            @if ($seminar['type'] === 'online')
                                            <i class="fas fa-laptop mr-2 text-gray-400 text-xs"></i>
                                            Seminar Online (Zoom)
                                            @else
                                            <i class="fas fa-map-marker-alt mr-2 text-gray-400 text-xs"></i>
                                            {{ $seminar['location'] }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="mb-3 md:mb-0">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $seminar['seats_left'] < 3 ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                        @if($seminar['seats_left'] < 3 && $seminar['seats_left'] > 0)
                                        Tersedia ({{ $seminar['seats_left'] }} kursi)
                                        @elseif($seminar['seats_left'] == 0)
                                        Penuh
                                        @else
                                        Tersedia
                                        @endif
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Seminar Highlights -->
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-blue-50 text-blue-600 border border-blue-100">
                                    <i class="fas fa-tag text-blue-500 mr-2 text-xs"></i>
                                    <span>{{ $seminar['category'] }}</span>
                                </div>
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-gray-50 text-gray-600 border border-gray-100">
                                    <i class="fas fa-money-bill-wave text-gray-500 mr-2 text-xs"></i>
                                    <span class="font-medium">{{ $seminar['price'] }}</span>
                                </div>
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-gray-50 text-gray-600 border border-gray-100">
                                    <i class="fas fa-users text-gray-500 mr-2 text-xs"></i>
                                    <span>{{ $seminar['participants'] }} Peserta</span>
                                </div>
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-gray-50 text-gray-600 border border-gray-100">
                                    <i class="fas fa-clock text-gray-500 mr-2 text-xs"></i>
                                    <span>{{ $seminar['duration'] }}</span>
                                </div>
                            </div>
                            
                            <!-- Seminar Description Preview -->
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                {{ $seminar['description'] }}
                            </p>
                            
                            <!-- Footer -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-4 border-t border-gray-100">
                                <div class="flex items-center space-x-4 text-xs text-gray-500 mb-3 sm:mb-0">
                                    <span class="flex items-center">
                                        <i class="far fa-calendar-check mr-1 text-gray-400"></i>
                                        Batas pendaftaran: 3 hari lagi
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-certificate mr-1 text-gray-400"></i>
                                        Sertifikat
                                    </span>
                                </div>
                                <div class="flex space-x-3">
                                    <a href="#" class="inline-flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm hover:shadow-md">
                                        <i class="fas fa-info-circle mr-2"></i> Detail Seminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            <nav class="flex items-center space-x-2">
                <a href="#" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-chevron-left mr-2"></i> Sebelumnya
                </a>
                <a href="#" class="inline-flex items-center px-4 py-2 border border-blue-500 text-sm font-medium rounded-lg bg-blue-50 text-blue-600">
                    1
                </a>
                <a href="#" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                    2
                </a>
                <a href="#" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                    3
                </a>
                <a href="#" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                    Selanjutnya <i class="fas fa-chevron-right ml-2"></i>
                </a>
            </nav>
        </div>
    </div>

    <!-- Upcoming Events Banner yang lebih konsisten -->
    <div class="bg-gray-50 py-12 border-t border-gray-200">
        <div class="container px-4 sm:px-6">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Seminar Mendatang</h2>
                <p class="mt-2 text-lg text-gray-600">Jangan lewatkan acara-acara menarik kami</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($upcomingEvents as $event)
                <!-- Upcoming Event -->
                <div class="bg-white rounded-lg shadow-sm p-6 flex items-start border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all">
                    <div class="{{ $event['color'] }} rounded-lg p-3 mr-4 text-center min-w-[60px]">
                        <div class="text-sm font-semibold">{{ $event['month'] }}</div>
                        <div class="text-2xl font-bold">{{ $event['day'] }}</div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $event['title'] }}</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-{{ $event['location'] === 'Online' ? 'laptop' : 'map-marker-alt' }} mr-1"></i>
                            {{ $event['location'] }} • {{ $event['time'] }} WIB
                        </p>
                        <div class="mt-3">
                            <a href="#" class="inline-flex items-center text-blue-600 text-sm font-medium hover:text-blue-800 transition-colors">
                                Lihat Detail 
                                <i class="fas fa-chevron-right ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-8">
                <a href="#" class="inline-flex items-center px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Lihat Semua Acara Mendatang
                </a>
            </div>
        </div>
    </div>

    <!-- Loading State (hidden by default) -->
    <div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl p-6 max-w-sm w-full shadow-lg text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
            <h3 class="text-lg font-medium text-gray-900">Memuat seminar...</h3>
            <p class="mt-2 text-sm text-gray-500">Silakan tunggu sebentar</p>
        </div>
    </div>

    <script>
        // Simulasi loading state
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('#category-filter button');
            const sortSelect = document.getElementById('sort');
            const loadingOverlay = document.getElementById('loading-overlay');
            
            // Tambahkan event listener untuk filter dan sorting
            [...filterButtons, sortSelect].forEach(element => {
                element.addEventListener('click', function() {
                    loadingOverlay.classList.remove('hidden');
                    
                    // Simulasi loading
                    setTimeout(() => {
                        loadingOverlay.classList.add('hidden');
                    }, 1000);
                });
            });
            
            // Tooltip untuk tombol bookmark
            tippy('[data-tooltip]', {
                content: (reference) => reference.getAttribute('data-tooltip'),
            });
        });
    </script>
</x-app-layout>