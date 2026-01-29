<x-app-layout title="Language Training">
    <div class="container mx-auto">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-12 relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mr-4">
                        <i class="fas fa-language text-white text-xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold">Program Pelatihan Bahasa</h1>
                </div>
                <p class="text-blue-100 text-lg mb-6 max-w-2xl">
                    Tingkatkan kemampuan bahasa Anda dengan program pelatihan kami yang dirancang khusus untuk pekerja migran
                </p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-chalkboard-teacher text-yellow-300 mr-2"></i>
                        <span class="text-sm">Instruktur Profesional</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-certificate text-green-300 mr-2"></i>
                        <span class="text-sm">Sertifikat Resmi</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-briefcase text-purple-300 mr-2"></i>
                        <span class="text-sm">Penempatan Kerja</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 opacity-10">
                <i class="fas fa-comments text-[300px]"></i>
            </div>
        </div>

        <!-- Language Programs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach([
                [
                    'language' => 'Jepang',
                    'level' => 'N5',
                    'description' => 'Pelatihan dasar bahasa Jepang untuk pemula dengan fokus percakapan sehari-hari',
                    'duration' => '3 Bulan',
                    'price' => 'Rp 2.500.000',
                    'flag' => 'jp'
                ],
                [
                    'language' => 'Jepang',
                    'level' => 'N4',
                    'description' => 'Tingkat menengah dengan fokus tata bahasa dan persiapan ujian JLPT',
                    'duration' => '4 Bulan',
                    'price' => 'Rp 3.200.000',
                    'flag' => 'jp'
                ],
                [
                    'language' => 'Korea',
                    'level' => 'Dasar',
                    'description' => 'Bahasa Korea Dasar Belajar Hangul dan percakapan dasar untuk pekerja industri',
                    'duration' => '2 Bulan',
                    'price' => 'Rp 1.800.000',
                    'flag' => 'kr'
                ],
                [
                    'language' => 'Mandarin',
                    'level' => 'HSK 1',
                    'description' => 'Pengenalan bahasa Mandarin dengan fokus pengucapan dan penulisan',
                    'duration' => '3 Bulan',
                    'price' => 'Rp 2.700.000',
                    'flag' => 'cn'
                ],
                [
                    'language' => 'Arab',
                    'level' => 'Dasar',
                    'description' => 'Bahasa Arab untuk pekerja domestik dengan fokus percakapan praktis',
                    'duration' => '2 Bulan',
                    'price' => 'Rp 1.500.000',
                    'flag' => 'ae'
                ],
                [
                    'language' => 'Inggris',
                    'level' => 'Basic',
                    'description' => 'Bahasa Inggris komunikatif untuk pekerja migran di berbagai negara',
                    'duration' => '3 Bulan',
                    'price' => 'Rp 2.000.000',
                    'flag' => 'gb'
                ]
            ] as $program)
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-7 rounded-sm overflow-hidden mr-4 shadow-xs">
                            <img src="https://flagcdn.com/w40/{{ $program['flag'] }}.png" 
                                alt="{{ $program['language'] }}" 
                                class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">{{ $program['language'] }} <span class="text-blue-600">{{ $program['level'] }}</span></h3>
                            <p class="text-sm text-gray-500">{{ $program['duration'] }} • {{ $program['price'] }}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-5">{{ $program['description'] }}</p>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-users text-gray-400 mr-2 text-sm"></i>
                            <span class="text-xs text-gray-500">12-15 peserta/kelas</span>
                        </div>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center">
                            Detail <i class="fas fa-chevron-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-6 py-3 bg-gray-50">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors text-sm">
                        Daftar Sekarang
                    </button>
                </div>
            </div>
            @endforeach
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
</x-app-layout>