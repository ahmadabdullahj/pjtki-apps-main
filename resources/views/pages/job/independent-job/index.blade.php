<x-app-layout title="Lowongan Mandiri Luar Negeri">
    @php
    // Mock data that simulates API response
    $jobListings = [
        [
            'id' => 1,
            'title' => 'Senior Software Engineer',
            'company' => 'Tech Solutions Inc.',
            'location' => 'Tokyo, Jepang',
            'status' => [
                'type' => 'on-site',
                'label' => 'On-site',
                'color' => 'blue'
            ],
            'description' => 'Perusahaan teknologi di Jepang mencari Software Engineer berpengalaman untuk mengembangkan sistem backend. Harus menguasai Node.js, Python, dan memiliki pengalaman dengan sistem cloud. Bekerja dalam tim internasional.',
            'requirements' => [
                ['icon' => 'fas fa-briefcase', 'text' => 'Min. 5 tahun'],
                ['icon' => 'fas fa-graduation-cap', 'text' => 'S1 Informatika'],
                ['icon' => 'fas fa-code', 'text' => 'Node.js'],
                ['icon' => 'fas fa-code', 'text' => 'Python']
            ],
            'job_type' => 'Full-time',
            'salary' => '¥500,000 - ¥600,000/bulan',
            'company_initial' => 'T'
        ],
        [
            'id' => 2,
            'title' => 'Front-end Developer',
            'company' => 'Singtech Pte Ltd',
            'location' => 'Singapura',
            'status' => [
                'type' => 'remote',
                'label' => 'Remote',
                'color' => 'green'
            ],
            'description' => 'Perusahaan teknologi di Singapura mencari Front-end Developer untuk membangun antarmuka web yang responsif dan ramah pengguna. Harus menguasai React, TypeScript, dan memiliki pemahaman yang baik tentang desain UI/UX.',
            'requirements' => [
                ['icon' => 'fas fa-briefcase', 'text' => 'Min. 3 tahun'],
                ['icon' => 'fas fa-code', 'text' => 'React'],
                ['icon' => 'fas fa-code', 'text' => 'TypeScript'],
                ['icon' => 'fas fa-code', 'text' => 'UI/UX']
            ],
            'job_type' => 'Full-time',
            'salary' => 'SGD 5,000 - SGD 7,000/bulan',
            'company_initial' => 'S'
        ],
        [
            'id' => 3,
            'title' => 'UX/UI Designer',
            'company' => 'KoreaDesign Co. Ltd',
            'location' => 'Seoul, Korea Selatan',
            'status' => [
                'type' => 'on-site',
                'label' => 'On-site',
                'color' => 'blue'
            ],
            'description' => 'Perusahaan desain di Korea Selatan mencari UX/UI Designer untuk merancang antarmuka aplikasi mobile. Kandidat harus memiliki portofolio yang kuat dan pengalaman dalam merancang produk digital.',
            'requirements' => [
                ['icon' => 'fas fa-briefcase', 'text' => 'Min. 2 tahun'],
                ['icon' => 'fas fa-graduation-cap', 'text' => 'S1 Desain'],
                ['icon' => 'fas fa-palette', 'text' => 'UI/UX'],
                ['icon' => 'fas fa-mobile-alt', 'text' => 'Mobile Design']
            ],
            'job_type' => 'Full-time',
            'salary' => '₩3,000,000 - ₩4,000,000/bulan',
            'company_initial' => 'K'
        ],
        [
            'id' => 4,
            'title' => 'DevOps Engineer',
            'company' => 'Australia Cloud Solutions',
            'location' => 'Sydney, Australia',
            'status' => [
                'type' => 'remote',
                'label' => 'Remote',
                'color' => 'green'
            ],
            'description' => 'Perusahaan cloud di Australia mencari DevOps Engineer untuk mengelola infrastruktur cloud dan otomatisasi deployment. Harus memiliki pengalaman dengan AWS, Docker, dan Kubernetes.',
            'requirements' => [
                ['icon' => 'fas fa-briefcase', 'text' => 'Min. 4 tahun'],
                ['icon' => 'fas fa-cloud', 'text' => 'AWS/Azure'],
                ['icon' => 'fas fa-code', 'text' => 'Docker'],
                ['icon' => 'fas fa-code', 'text' => 'Kubernetes']
            ],
            'job_type' => 'Full-time',
            'salary' => 'AUD 110,000 - AUD 130,000/tahun',
            'company_initial' => 'A'
        ]
    ];

    // Filter options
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
        'jobTypes' => [
            ['value' => 'fulltime', 'label' => 'Full-time'],
            ['value' => 'parttime', 'label' => 'Part-time'],
            ['value' => 'contract', 'label' => 'Kontrak'],
            ['value' => 'freelance', 'label' => 'Freelance'],
            ['value' => 'internship', 'label' => 'Magang']
        ],
        'jobStatus' => [
            ['value' => 'on-site', 'label' => 'On-site'],
            ['value' => 'remote', 'label' => 'Remote'],
            ['value' => 'talent-pool', 'label' => 'Talent Pool']
        ]
    ];

    // Pagination data
    $pagination = [
        'currentPage' => 1,
        'totalPages' => 8,
        'totalItems' => 156,
        'perPage' => 24,
        'showing' => 5
    ];

    // Active filters (for demo purposes)
    $activeFilters = [
        ['type' => 'country', 'value' => 'Jepang'],
        ['type' => 'industry', 'value' => 'IT & Software']
    ];
    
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
                                <a href="{{ route('jobs.open-applications', ['id' => 1]) }}">Talent Pool Internasional</a>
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
                            <a href="{{ route('jobs.open-applications', ['id' => 1]) }}" class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-colors">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Lowongan Mandiri Luar Negeri</h2>
                <div class="text-xs sm:text-sm text-gray-500">
                    Menampilkan <span class="font-medium">{{ $pagination['showing'] }}</span> dari <span class="font-medium">{{ $pagination['totalItems'] }}</span> lowongan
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
                @foreach($jobListings as $job)
                <!-- Job Card -->
                <div class="bg-white rounded-xl p-4 sm:p-6 border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all">
                    <div class="flex flex-col sm:flex-row">
                        <!-- Company Logo/Initial -->
                        <div class="flex-shrink-0 mb-4 sm:mb-0 sm:mr-5">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full {{ $initialColors[$job['company_initial']] }} flex items-center justify-center font-bold text-lg">
                                {{ $job['company_initial'] }}
                            </div>
                        </div>
                        
                        <!-- Job Details -->
                        <div class="flex-grow">
                            <div class="flex flex-col mb-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                    <h3 class="text-base sm:text-lg font-bold text-gray-800 hover:text-blue-600 transition-colors">
                                        <a href="{{ route('jobs.independent.detail', ['id' => $job['id']]) }}">{{ $job['title'] }}</a>
                                    </h3>
                                    
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                    {{ $job['status']['type'] == 'remote' ? 'bg-green-50 text-green-600' : 'bg-blue-50 text-blue-600' }}">
                                        {{ $job['status']['label'] }}
                                    </span>
                                </div>
                                
                                <div class="flex flex-wrap items-center text-gray-600 text-xs sm:text-sm mb-2 gap-y-1 gap-x-4">
                                    <span class="flex items-center">
                                        <i class="fas fa-building mr-1.5 text-gray-400"></i>
                                        {{ $job['company'] }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-map-marker-alt mr-1.5 text-gray-400"></i>
                                        {{ $job['location'] }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Job Description Preview -->
                            <p class="text-gray-600 text-xs sm:text-sm mb-3 line-clamp-2">
                                {{ $job['description'] }}
                            </p>
                            
                            <!-- Requirements -->
                            <div class="mb-3">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($job['requirements'] as $requirement)
                                    <span class="px-2 py-1 bg-gray-50 text-gray-600 rounded-full text-xs">
                                        <i class="{{ $requirement['icon'] }} mr-1"></i> {{ $requirement['text'] }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Footer -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-3 border-t border-gray-100">
                                <div class="flex flex-wrap items-center text-xs sm:text-sm text-gray-500 mb-3 sm:mb-0 gap-y-1 gap-x-4">
                                    <span class="flex items-center">
                                        <i class="fas fa-clock mr-1.5 text-gray-400"></i>
                                        {{ $job['job_type'] }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-money-bill-wave mr-1.5 text-gray-400"></i>
                                        {{ $job['salary'] }}
                                    </span>
                                </div>
                                <div class="flex space-x-3 justify-end">
                                    <button class="inline-flex items-center justify-center p-3 w-9 h-9 border border-gray-200 rounded-full text-gray-400 hover:bg-gray-50 transition-colors">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <a href="{{ route('jobs.independent.detail', ['id' => $job['id']]) }}" class="w-full inline-flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-medium transition-colors shadow-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                <nav class="flex items-center space-x-1">
                    <a href="#" class="inline-flex items-center px-2 sm:px-3 py-1 sm:py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-chevron-left mr-1 sm:mr-2"></i> Prev
                    </a>
                    
                    @for($i = 1; $i <= min(3, $pagination['totalPages']); $i++)
                    <a href="#" class="inline-flex items-center px-2 sm:px-3 py-1 sm:py-2 border {{ $i == $pagination['currentPage'] ? 'border-blue-500 bg-blue-50 text-blue-600' : 'border-gray-300 text-gray-700 bg-white hover:bg-gray-50' }} text-xs sm:text-sm font-medium rounded-md">
                        {{ $i }}
                    </a>
                    @endfor
                    
                    @if($pagination['totalPages'] > 3)
                    <span class="px-1 sm:px-2 text-gray-500">...</span>
                    <a href="#" class="inline-flex items-center px-2 sm:px-3 py-1 sm:py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        {{ $pagination['totalPages'] }}
                    </a>
                    @endif
                    
                    <a href="#" class="inline-flex items-center px-2 sm:px-3 py-1 sm:py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Next <i class="fas fa-chevron-right ml-1 sm:ml-2"></i>
                    </a>
                </nav>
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
</x-app-layout>