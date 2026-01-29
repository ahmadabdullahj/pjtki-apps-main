<x-app-layout title="Lowongan di {{ ucfirst($country) }}">
    @php
        $countryData = [
            'jepang' => [
                'name' => 'Jepang',
                'code' => 'jp',
                'jobs' => [
                    [
                        'id' => 1,
                        'title' => 'Perawat Medis (Caregiver)',
                        'company' => 'RS Seiwa, Tokyo',
                        'location' => 'Tokyo, Jepang',
                        'type' => 'Full-time',
                        'salary' => '¥250,000 - ¥300,000/bulan',
                        'working_hours' => '8 jam/hari (termasuk istirahat)',
                        'closing_date' => '30 November 2023',
                        'posted_date' => '2 minggu lalu',
                    ],
                    [
                        'id' => 2,
                        'title' => 'Operator Pabrik Elektronik',
                        'company' => 'PT Yamada Denki',
                        'location' => 'Osaka, Jepang',
                        'type' => 'Full-time',
                        'salary' => '¥220,000 - ¥250,000/bulan',
                        'working_hours' => 'Shift (pagi/siang/malam)',
                        'closing_date' => '15 Desember 2023',
                        'posted_date' => '3 hari lalu',
                    ]
                ]
            ],
            'korea-selatan' => [
                'name' => 'Korea Selatan',
                'code' => 'kr',
                'jobs' => [
                    [
                        'id' => 3,
                        'title' => 'Teknisi IT',
                        'company' => 'Samsung Electronics',
                        'location' => 'Seoul, Korea Selatan',
                        'type' => 'Kontrak',
                        'salary' => '₩2,500,000 - ₩3,000,000/bulan',
                        'working_hours' => '9 jam/hari',
                        'closing_date' => '10 Desember 2023',
                        'posted_date' => '1 minggu lalu',
                    ]
                ]
            ],
            'malaysia' => [
                'name' => 'Malaysia',
                'code' => 'my',
                'jobs' => [
                    [
                        'id' => 4,
                        'title' => 'Operator Pabrik',
                        'company' => 'Foxconn Malaysia',
                        'location' => 'Kuala Lumpur, Malaysia',
                        'type' => 'Full-time',
                        'salary' => 'RM1,800 - RM2,200/bulan',
                        'working_hours' => '8 jam/hari',
                        'closing_date' => '25 November 2023',
                        'posted_date' => '5 hari lalu',
                    ]
                ]
            ],
            'thailand' => [
                'name' => 'Thailand',
                'code' => 'th',
                'jobs' => [
                    [
                        'id' => 5,
                        'title' => 'Pekerja Konstruksi',
                        'company' => 'Thai Construction Co.',
                        'location' => 'Bangkok, Thailand',
                        'type' => 'Kontrak',
                        'salary' => '฿15,000 - ฿18,000/bulan',
                        'working_hours' => '10 jam/hari',
                        'closing_date' => '5 Desember 2023',
                        'posted_date' => '2 hari lalu',
                    ]
                ]
            ],
            'polandia' => [
                'name' => 'Polandia',
                'code' => 'pl',
                'jobs' => [
                    [
                        'id' => 6,
                        'title' => 'Pekerja Pabrik Makanan',
                        'company' => 'PolFood Industries',
                        'location' => 'Warsaw, Polandia',
                        'type' => 'Full-time',
                        'salary' => '3,500 - 4,000 PLN/bulan',
                        'working_hours' => '8 jam/hari',
                        'closing_date' => '20 Desember 2023',
                        'posted_date' => '1 minggu lalu',
                    ]
                ]
            ]
        ];
        
        $currentCountry = $countryData[$country] ?? [
            'name' => 'Negara Lainnya',
            'code' => 'globe',
            'flag' => '🌍',
            'jobs' => []
        ];
    @endphp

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
                    Peluang Kerja di {{ $currentCountry['name'] }}
                </h1>
                <div class="items-end w-12 h-8">
                    @if($currentCountry['code'] === 'globe')
                        <i class="fas fa-globe text-blue-600 text-sm"></i>
                    @else
                        <img src="https://flagcdn.com/w40/{{ $currentCountry['code'] }}.png" 
                            srcset="https://flagcdn.com/w80/{{ $currentCountry['code'] }}.png 2x"
                            alt="{{ $currentCountry['name'] }}" 
                            class="w-full h-full object-cover">
                    @endif
                </div>
            </div>
            
            <p class="text-blue-100 text-base md:text-lg mb-6 max-w-2xl">
                Temukan lowongan kerja terbaru di {{ $currentCountry['name'] }} untuk pekerja internasional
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
                    <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200">
                        Full-time
                    </button>
                    <button class="px-4 py-2 bg-white text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors border border-gray-200">
                        Kontrak
                    </button>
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
        
        <div class="space-y-5">
            @foreach($currentCountry['jobs'] as $job)
                <div class="group bg-white rounded-xl p-6 border border-gray-100 hover:border-gray-200 shadow hover:shadow-md transition-all">
                    <div class="flex flex-col md:flex-row">
                        <!-- Company Logo -->
                        <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-5">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center shadow-inner">
                                <i class="fas fa-building text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        
                        <!-- Job Details -->
                        <div class="flex-grow">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">{{ $job['title'] }}</h3>
                                    <div class="flex flex-wrap items-center text-gray-600 text-sm gap-x-4 gap-y-2 mb-3">
                                        <span class="flex items-center">
                                            <i class="fas fa-building mr-2 text-gray-400 text-xs"></i>
                                            {{ $job['company'] }}
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-map-marker-alt mr-2 text-gray-400 text-xs"></i>
                                            {{ $job['location'] }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mb-3 md:mb-0">
                                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-medium">
                                        {{ $job['posted_date'] }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Job Highlights -->
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-gray-50 text-gray-600 border border-gray-100">
                                    <i class="fas fa-briefcase text-gray-500 mr-2 text-xs"></i>
                                    <span>{{ $job['type'] }}</span>
                                </div>
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-gray-50 text-gray-600 border border-gray-100">
                                    <i class="fas fa-money-bill-wave text-gray-500 mr-2 text-xs"></i>
                                    <span>{{ $job['salary'] }}</span>
                                </div>
                                <div class="flex items-center px-3 py-1.5 rounded-lg text-xs bg-gray-50 text-gray-600 border border-gray-100">
                                    <i class="fas fa-clock text-gray-500 mr-2 text-xs"></i>
                                    <span>{{ $job['working_hours'] }}</span>
                                </div>
                            </div>
                            
                            <!-- Job Description Preview -->
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                Kami mencari kandidat yang bersemangat untuk bergabung dengan tim kami. Pengalaman minimal 2 tahun di bidang terkait. Kemampuan komunikasi yang baik dan bisa bekerja dalam tim.
                            </p>
                            
                            <!-- Footer -->
                            <div class="flex flex-col sm:flex-row md:items-center md:justify-between pt-4 border-t border-gray-100">
                                <div class="flex items-center text-xs text-gray-500 mb-3 sm:mb-0">
                                    <i class="fas fa-calendar-times mr-2 text-gray-400"></i>
                                    <span>Batas pendaftaran: {{ $job['closing_date'] }}</span>
                                </div>
                                
                                <div class="flex space-x-3 justify-end">
                                    <button class="inline-flex items-center justify-center p-3 w-9 h-9 border border-gray-200 rounded-full text-gray-400 hover:bg-gray-50 transition-colors">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <a href="{{ route('jobs.detail', $job['id']) }}" class="w-full inline-flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-medium transition-colors shadow-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            
            @if(count($currentCountry['jobs']) === 0)
                <div class="bg-white rounded-xl p-8 text-center border border-gray-100 hover:border-gray-200 hover:shadow-md transition-all">
                    <div class="mx-auto w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4 shadow-inner">
                        <i class="fas fa-briefcase text-blue-300 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Belum ada lowongan tersedia</h3>
                    <p class="text-gray-500 text-sm mb-5 max-w-md mx-auto">Silakan cek kembali nanti atau lihat lowongan di negara lainnya</p>
                    <a href="{{ route('jobs.select-country') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        <i class="fas fa-arrow-left mr-2 text-sm"></i> Kembali ke Daftar Negara
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>