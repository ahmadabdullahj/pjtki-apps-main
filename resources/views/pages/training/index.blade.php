<x-app-layout title="Training">
    <div class="container mx-auto">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-12 relative overflow-hidden">
            <div class="relative z-10 max-w-2xl">
                <h1 class="text-2xl md:text-4xl font-bold mb-4">Persiapkan Diri untuk Kerja di Luar Negeri</h1>
                <p class="text-blue-100 text-base md:text-lg mb-6">Ikuti pelatihan profesional kami untuk meningkatkan kompetensi dan peluang kerja Anda</p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-chalkboard-teacher text-yellow-300 mr-2"></i>
                        <span class="text-sm">Instruktur Berpengalaman</span>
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
                <i class="fas fa-graduation-cap text-[300px]"></i>
            </div>
        </div>

        <!-- Training Categories -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <!-- Language Training -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 h-fit">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center mr-4">
                        <i class="fas fa-language text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Pelatihan Bahasa</h2>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <p class="text-gray-600">Meningkatkan kemampuan komunikasi untuk kerja di luar negeri</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <p class="text-gray-600">Materi khusus untuk kebutuhan pekerja migran</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <p class="text-gray-600">Persiapan tes kemampuan bahasa resmi</p>
                    </div>
                </div>
                
                <!-- Language Options - Improved Flag Display -->
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">PILIHAN BAHASA:</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <div class="w-8 h-5 flex-shrink-0 mr-3 overflow-hidden rounded-sm shadow-xs" style="aspect-ratio: 3/2">
                                <img src="https://flagcdn.com/w40/jp.png" 
                                    srcset="https://flagcdn.com/w80/jp.png 2x"
                                    alt="Jepang" 
                                    class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-medium">Bahasa Jepang</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <div class="w-8 h-5 flex-shrink-0 mr-3 overflow-hidden rounded-sm shadow-xs" style="aspect-ratio: 3/2">
                                <img src="https://flagcdn.com/w40/kr.png" 
                                    srcset="https://flagcdn.com/w80/kr.png 2x"
                                    alt="Korea" 
                                    class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-medium">Bahasa Korea</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <div class="w-8 h-5 flex-shrink-0 mr-3 overflow-hidden rounded-sm shadow-xs" style="aspect-ratio: 3/2">
                                <img src="https://flagcdn.com/w40/cn.png" 
                                    srcset="https://flagcdn.com/w80/cn.png 2x"
                                    alt="Mandarin" 
                                    class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-medium">Bahasa Mandarin</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <div class="w-8 h-5 flex-shrink-0 mr-3 overflow-hidden rounded-sm shadow-xs" style="aspect-ratio: 3/2">
                                <img src="https://flagcdn.com/w40/ae.png" 
                                    srcset="https://flagcdn.com/w80/ae.png 2x"
                                    alt="Arab" 
                                    class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-medium">Bahasa Arab</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <div class="w-8 h-5 flex-shrink-0 mr-3 overflow-hidden rounded-sm shadow-xs" style="aspect-ratio: 3/2">
                                <img src="https://flagcdn.com/w40/gb.png" 
                                    srcset="https://flagcdn.com/w80/gb.png 2x"
                                    alt="Inggris" 
                                    class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-medium">Bahasa Inggris</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <i class="fas fa-ellipsis-h text-gray-400 mr-3"></i>
                            <span class="text-sm font-medium">Lainnya</span>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('trainings.language-training') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-xl transition-colors shadow-md hover:shadow-lg text-center">
                    Lihat Program Bahasa
                </a>
            </div>
            
            <!-- Skill Training -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center mr-4">
                        <i class="fas fa-tools text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Pelatihan Skill</h2>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <p class="text-gray-600">Meningkatkan keterampilan teknis sesuai kebutuhan pasar</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <p class="text-gray-600">Praktik langsung dengan peralatan standar internasional</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        </div>
                        <p class="text-gray-600">Pelatihan budaya kerja negara tujuan</p>
                    </div>
                </div>
                
                <!-- Skill Options -->
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">JENIS PELATIHAN:</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center">
                            <i class="fas fa-user-nurse text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium">Perawatan Orang</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center">
                            <i class="fas fa-utensils text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium">Jasa Boga</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center">
                            <i class="fas fa-industry text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium">Manufaktur</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center">
                            <i class="fas fa-hotel text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium">Perhotelan</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center">
                            <i class="fas fa-wrench text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium">Teknik</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 flex items-center">
                            <i class="fas fa-ellipsis-h text-gray-400 mr-2"></i>
                            <span class="text-sm font-medium">Lainnya</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('trainings.skill-training') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-xl transition-colors shadow-md hover:shadow-lg text-center">
                    Lihat Program Skill
                </a>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Keunggulan Pelatihan Kami</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-8">Kami menyediakan pelatihan berkualitas untuk mempersiapkan tenaga kerja Indonesia yang kompeten</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all group">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                        <i class="fas fa-user-tie text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Instruktur Profesional</h3>
                    <p class="text-gray-600">Diajar oleh instruktur bersertifikat dengan pengalaman kerja di luar negeri</p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all group">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                        <i class="fas fa-building text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Fasilitas Modern</h3>
                    <p class="text-gray-600">Peralatan pelatihan sesuai standar negara tujuan kerja</p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all group">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                        <i class="fas fa-handshake text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Jaminan Penempatan</h3>
                    <p class="text-gray-600">Prioritas penempatan kerja bagi peserta dengan nilai terbaik</p>
                </div>
            </div>
        </div>

        <!-- Testimonials -->
        <div class="bg-gray-50 rounded-2xl mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Testimoni Peserta</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-8">Apa kata mereka tentang pelatihan kami</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center mb-4">
                        <img class="w-12 h-12 rounded-full mr-4" src="https://randomuser.me/api/portraits/women/45.jpg" alt="Testimonial">
                        <div>
                            <h4 class="font-bold">Dewi Sartika</h4>
                            <p class="text-sm text-gray-500">Caregiver di Jepang</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Pelatihan bahasa Jepang di sini sangat membantu. Dalam 3 bulan saya sudah bisa berkomunikasi dasar dan memahami istilah-istilah penting untuk pekerjaan caregiver."</p>
                    <div class="mt-4 flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center mb-4">
                        <img class="w-12 h-12 rounded-full mr-4" src="https://randomuser.me/api/portraits/men/32.jpg" alt="Testimonial">
                        <div>
                            <h4 class="font-bold">Ahmad Fauzi</h4>
                            <p class="text-sm text-gray-500">Teknisi di Taiwan</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Pelatihan teknisnya sangat praktis dan sesuai dengan kebutuhan industri. Saya langsung bisa menerapkan ilmu yang didapat ketika mulai bekerja di Taiwan."</p>
                    <div class="mt-4 flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>