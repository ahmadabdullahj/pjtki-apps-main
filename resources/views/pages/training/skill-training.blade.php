<x-app-layout title="Skills Training">
    <div class="container mx-auto">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-12 relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mr-4">
                        <i class="fas fa-tools text-white text-xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold">Program Pelatihan Keterampilan</h1>
                </div>
                <p class="text-blue-100 text-lg mb-6 max-w-2xl">
                    Persiapkan diri Anda dengan keterampilan praktis untuk dunia kerja internasional melalui pelatihan kami yang terstruktur dan aplikatif.
                </p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-chalkboard-teacher text-yellow-300 mr-2"></i>
                        <span class="text-sm">Pelatihan Berbasis Praktik</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-clipboard-check text-green-300 mr-2"></i>
                        <span class="text-sm">Sertifikasi Kompetensi</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-hands-helping text-pink-300 mr-2"></i>
                        <span class="text-sm">Pendampingan Karir</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 opacity-10">
                <i class="fas fa-cogs text-[300px]"></i>
            </div>
        </div>

        <!-- Skills Training Programs -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach([
                [
                    'title' => 'Caregiver (Perawat Lansia)',
                    'duration' => '3 Bulan',
                    'price' => 'Rp 3.000.000',
                    'description' => 'Pelatihan intensif untuk merawat lansia, termasuk dasar kesehatan dan keselamatan kerja.',
                    'icon' => 'fas fa-user-nurse'
                ],
                [
                    'title' => 'Housekeeping',
                    'duration' => '2 Bulan',
                    'price' => 'Rp 2.200.000',
                    'description' => 'Pelatihan profesional untuk pekerjaan rumah tangga, kebersihan, dan etika kerja.',
                    'icon' => 'fas fa-broom'
                ],
                [
                    'title' => 'Operator Pabrik',
                    'duration' => '2.5 Bulan',
                    'price' => 'Rp 2.800.000',
                    'description' => 'Persiapan kerja di industri manufaktur, termasuk keselamatan dan SOP produksi.',
                    'icon' => 'fas fa-industry'
                ],
                [
                    'title' => 'Pertanian & Perkebunan',
                    'duration' => '2 Bulan',
                    'price' => 'Rp 1.900.000',
                    'description' => 'Keterampilan dasar pertanian modern untuk bekerja di sektor agrikultur internasional.',
                    'icon' => 'fas fa-tractor'
                ],
                [
                    'title' => 'Kuliner Internasional',
                    'duration' => '3 Bulan',
                    'price' => 'Rp 3.500.000',
                    'description' => 'Belajar memasak masakan internasional untuk bekerja di restoran dan hotel.',
                    'icon' => 'fas fa-utensils'
                ],
                [
                    'title' => 'Perawatan Anak (Babysitting)',
                    'duration' => '2 Bulan',
                    'price' => 'Rp 2.400.000',
                    'description' => 'Dasar-dasar merawat anak, psikologi anak, dan keamanan saat bekerja di rumah tangga.',
                    'icon' => 'fas fa-baby'
                ]
            ] as $skill)
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mr-4">
                            <i class="{{ $skill['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">{{ $skill['title'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $skill['duration'] }} • {{ $skill['price'] }}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-5">{{ $skill['description'] }}</p>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-users text-gray-400 mr-2 text-sm"></i>
                            <span class="text-xs text-gray-500">10-12 peserta/kelas</span>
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
