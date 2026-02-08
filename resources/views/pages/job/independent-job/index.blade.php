@extends('layouts.landing')

@section('title', 'Lowongan Mandiri Luar Negeri')

@section('content')
    @php
    // Colors for company initial placeholders (for consistent coloring)
    $initialColors = [
        'A' => 'bg-blue-100 text-blue-600',
        'B' => 'bg-red-100 text-red-600',
        'C' => 'bg-green-100 text-green-600',
        'D' => 'bg-purple-100 text-purple-600',
        'E' => 'bg-yellow-100 text-yellow-600',
        'F' => 'bg-indigo-100 text-indigo-600',
        'G' => 'bg-pink-100 text-pink-600',
        'H' => 'bg-teal-100 text-teal-600',
        'I' => 'bg-orange-100 text-orange-600',
        'J' => 'bg-gray-100 text-gray-600',
        'K' => 'bg-red-100 text-red-600',
        'L' => 'bg-blue-100 text-blue-600',
        'M' => 'bg-green-100 text-green-600',
        'N' => 'bg-purple-100 text-purple-600',
        'O' => 'bg-yellow-100 text-yellow-600',
        'P' => 'bg-indigo-100 text-indigo-600',
        'Q' => 'bg-pink-100 text-pink-600',
        'R' => 'bg-teal-100 text-teal-600',
        'S' => 'bg-orange-100 text-orange-600',
        'T' => 'bg-blue-100 text-blue-600',
        'U' => 'bg-red-100 text-red-600',
        'V' => 'bg-green-100 text-green-600',
        'W' => 'bg-purple-100 text-purple-600',
        'X' => 'bg-yellow-100 text-yellow-600',
        'Y' => 'bg-indigo-100 text-indigo-600',
        'Z' => 'bg-pink-100 text-pink-600',
    ];

    // Fallback if not passed
    if (!isset($jobListings)) {
        $jobListings = collect([]);
    }
    
    // Filter options - Default if not provided
    if (!isset($filterOptions)) {
        $filterOptions = [
            'countries' => [
                ['value' => 'japan', 'label' => 'Jepang'],
                ['value' => 'singapore', 'label' => 'Singapura'],
                ['value' => 'korea', 'label' => 'Korea Selatan'],
                ['value' => 'australia', 'label' => 'Australia'],
                ['value' => 'malaysia', 'label' => 'Malaysia'],
                ['value' => 'taiwan', 'label' => 'Taiwan'],
                ['value' => 'other', 'label' => 'Lainnya']
            ],
            'industries' => [
                ['value' => 'it', 'label' => 'IT & Software'],
                ['value' => 'manufacturing', 'label' => 'Manufaktur'],
                ['value' => 'healthcare', 'label' => 'Kesehatan'],
                ['value' => 'hospitality', 'label' => 'Perhotelan'],
                ['value' => 'engineering', 'label' => 'Teknik'],
                ['value' => 'education', 'label' => 'Pendidikan'],
                ['value' => 'other', 'label' => 'Lainnya']
            ],
            'jobStatus' => [
                ['value' => 'on-site', 'label' => 'On-site'],
                ['value' => 'remote', 'label' => 'Remote'],
                ['value' => 'talent-pool', 'label' => 'Talent Pool']
            ]
        ];
    }
    
    $activeFilters = []; // Initialize empty
    @endphp

    <!-- Main Container with proper padding for mobile -->
    <div class="container mx-auto">
        <!-- Search and Filter Section -->
        <div class="bg-white rounded-lg p-4 sm:p-5 mb-6 border border-gray-200">
            <!-- Search Bar -->
            <div class="relative mb-4">
                <input type="text" placeholder="Cari lowongan, perusahaan, atau keahlian..." 
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
            </div>
            
            <!-- Filter Pills -->
            <div class="flex flex-wrap gap-2 mb-4">
                <button class="inline-flex items-center bg-white border border-gray-300 rounded-full px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-globe mr-2 text-gray-500"></i>
                    Negara
                    <i class="fas fa-chevron-down ml-2 text-gray-500 text-xs"></i>
                </button>
                
                <button class="inline-flex items-center bg-white border border-gray-300 rounded-full px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-building mr-2 text-gray-500"></i>
                    Bidang
                    <i class="fas fa-chevron-down ml-2 text-gray-500 text-xs"></i>
                </button>
                
                <button class="inline-flex items-center bg-white border border-gray-300 rounded-full px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-clock mr-2 text-gray-500"></i>
                    Tipe
                    <i class="fas fa-chevron-down ml-2 text-gray-500 text-xs"></i>
                </button>
                
                <button class="inline-flex items-center bg-white border border-gray-300 rounded-full px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-tag mr-2 text-gray-500"></i>
                    Status
                    <i class="fas fa-chevron-down ml-2 text-gray-500 text-xs"></i>
                </button>
                
                <button class="inline-flex items-center bg-white border border-gray-300 rounded-full px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-money-bill-wave mr-2 text-gray-500"></i>
                    Gaji
                    <i class="fas fa-chevron-down ml-2 text-gray-500 text-xs"></i>
                </button>
                
                <button id="advancedFilterBtn" class="inline-flex items-center bg-white border border-gray-300 rounded-full px-4 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50 hover:border-blue-300">
                    <i class="fas fa-sliders-h mr-2"></i>
                    Filter Lanjutan
                </button>
            </div>
            
            <!-- Advanced Filter Panel (Hidden by default) -->
            <div id="advancedFilterPanel" class="hidden border-t border-gray-200 pt-4 mt-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Countries Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Negara</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($filterOptions['countries'] as $country)
                            <label class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                                <input type="checkbox" class="form-checkbox h-4 w-4 text-blue-600 mr-2">
                                {{ $country['label'] }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Industries Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bidang Pekerjaan</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($filterOptions['industries'] as $industry)
                            <label class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                                <input type="checkbox" class="form-checkbox h-4 w-4 text-blue-600 mr-2">
                                {{ $industry['label'] }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Job Status Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Pekerjaan</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($filterOptions['jobStatus'] as $status)
                            <label class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                                <input type="checkbox" class="form-checkbox h-4 w-4 text-blue-600 mr-2">
                                {{ $status['label'] }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Salary Range Filter -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kisaran Gaji (USD/bulan)</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="col-span-1">
                            <input type="number" placeholder="Min" class="w-full border border-gray-300 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="col-span-1">
                            <input type="number" placeholder="Max" class="w-full border border-gray-300 rounded-lg py-2 px-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="col-span-2">
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Active Filters - Will show when filters are applied -->
            @if(count($activeFilters) > 0)
            <div class="mt-4 pt-4 border-t border-gray-200" id="activeFilters">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm text-gray-500">Filter aktif:</span>
                    @foreach($activeFilters as $filter)
                    <div class="flex items-center bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs sm:text-sm">
                        <span>{{ $filter['value'] }}</span>
                        <button class="ml-2 text-blue-400 hover:text-blue-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                    <button class="text-xs sm:text-sm text-blue-600 hover:text-blue-800">
                        Reset semua
                    </button>
                </div>
            </div>
            @endif
        </div>

        <!-- Job Listings Section -->
        <div>
            
            <!-- Open Application Card (Talent Pool) -->
            <div class="bg-white rounded-xl p-4 my-6 sm:p-6 border-2 border-green-100 hover:border-green-200 hover:shadow-md transition-all">
                <div class="flex flex-col sm:flex-row">
                    <div class="flex-shrink-0 mb-4 sm:mb-0 sm:mr-5">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-green-50 flex items-center justify-center">
                            <i class="fas fa-globe text-green-500 text-lg sm:text-xl"></i>
                        </div>
                    </div>
                    
                    <div class="flex-grow">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <h3 class="text-base sm:text-lg font-bold text-gray-800 hover:text-green-600 transition-colors">
                                <a href="#">Talent Pool Internasional</a>
                            </h3>
                            <span class="inline-block px-3 py-1 bg-yellow-50 text-yellow-600 rounded-full text-xs font-medium">
                                Talent Pool
                            </span>
                        </div>
                        
                        <p class="text-gray-600 text-xs sm:text-sm mb-3">
                            Daftarkan profil Anda untuk dipertimbangkan oleh perusahaan luar negeri yang mencari talent
                        </p>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-3 border-t border-gray-100">
                            <div class="text-xs sm:text-sm text-gray-500 mb-3 sm:mb-0">
                                Profil Anda akan dipertimbangkan sesuai kebutuhan perusahaan
                            </div>
                            <a href="#" class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-colors">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Lowongan Mandiri Luar Negeri</h2>
                <div class="text-xs sm:text-sm text-gray-500">
                    Menampilkan <span class="font-medium">{{ $jobListings->count() }}</span> dari <span class="font-medium">{{ $jobListings->total() }}</span> lowongan
                </div>
            </div>
            
            <!-- Mobile Filter Tabs -->
            <div class="flex items-center mb-4 border-b border-gray-200 overflow-x-auto whitespace-nowrap sm:hidden">
                <button class="py-2 px-4 border-b-2 border-blue-500 text-blue-600 font-medium text-sm">
                    Semua
                </button>
                <button class="py-2 px-4 text-gray-500 hover:text-gray-700 font-medium text-sm">
                    On-site
                </button>
                <button class="py-2 px-4 text-gray-500 hover:text-gray-700 font-medium text-sm">
                    Remote
                </button>
                <button class="py-2 px-4 text-gray-500 hover:text-gray-700 font-medium text-sm">
                    Talent Pool
                </button>
            </div>
            
            <!-- Job Listings -->
            <div class="space-y-4">
                @forelse($jobListings as $job)
                @php
                    $companyInitial = substr($job->company ?? 'C', 0, 1);
                    $bgColor = $initialColors[$companyInitial] ?? 'bg-gray-100 text-gray-600';
                    $statusLabel = $job->contract_type ?? 'Full-time';
                    $statusClass = 'bg-blue-50 text-blue-600';
                    if(str_contains(strtolower($statusLabel), 'remote')) {
                         $statusClass = 'bg-green-50 text-green-600';
                    }
                @endphp
                <!-- Job Card -->
                <div class="bg-white rounded-xl p-4 sm:p-6 border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all">
                    <div class="flex flex-col sm:flex-row">
                        <!-- Company Logo/Initial -->
                        <div class="flex-shrink-0 mb-4 sm:mb-0 sm:mr-5">
                            @if($job->image)
                                <img src="{{ asset('storage/' . $job->image) }}" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover border border-gray-200" alt="{{ $job->company }}">
                            @else
                                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full {{ $bgColor }} flex items-center justify-center font-bold text-lg">
                                    {{ $companyInitial }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Job Details -->
                        <div class="flex-grow">
                            <div class="flex flex-col mb-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                    <h3 class="text-base sm:text-lg font-bold text-gray-800 hover:text-blue-600 transition-colors">
                                        <a href="{{ route('jobs.show', $job->id) }}">{{ $job->title }}</a>
                                    </h3>
                                    
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                
                                <div class="flex flex-wrap items-center text-gray-600 text-xs sm:text-sm mb-2 gap-y-1 gap-x-4">
                                    <span class="flex items-center">
                                        <i class="fas fa-building mr-1.5 text-gray-400"></i>
                                        {{ $job->company }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-map-marker-alt mr-1.5 text-gray-400"></i>
                                        {{ $job->countryRef->name ?? $job->country ?? 'Unknown' }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-money-bill-wave mr-1.5 text-gray-400"></i>
                                        {{ number_format($job->salary, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Job Description Preview -->
                            <p class="text-gray-600 text-xs sm:text-sm mb-3 line-clamp-2">
                                {{ Str::limit($job->description, 150) }}
                            </p>
                            
                            <!-- Requirements (Simplified) -->
                            <div class="mb-3">
                                <div class="flex flex-wrap gap-1.5">
                                   <!-- Dynamic requirements can be added here later -->
                                </div>
                            </div>
                            
                            <!-- Footer -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-3 border-t border-gray-100">
                                <div class="flex flex-wrap items-center text-xs sm:text-sm text-gray-500 mb-3 sm:mb-0 gap-y-1 gap-x-4">
                                    <span class="flex items-center">
                                        <i class="fas fa-clock mr-1.5 text-gray-400"></i>
                                        {{ $job->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <div class="flex space-x-3 justify-end">
                                    <button class="inline-flex items-center justify-center p-3 w-9 h-9 border border-gray-200 rounded-full text-gray-400 hover:bg-gray-50 transition-colors">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <a href="{{ route('jobs.show', $job->id) }}" class="w-full inline-flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-medium transition-colors shadow-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <p class="text-gray-500">Belum ada lowongan tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                {{ $jobListings->links() }}
            </div>
        </div>
    </div>

    <!-- JavaScript for Filter Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const advancedFilterBtn = document.getElementById('advancedFilterBtn');
            const advancedFilterPanel = document.getElementById('advancedFilterPanel');
            
            advancedFilterBtn.addEventListener('click', function() {
                advancedFilterPanel.classList.toggle('hidden');
            });
        });
    </script>
@endsection
