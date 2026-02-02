<footer class="bg-gray-900 text-white py-8 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Bagian 1: Tentang Perusahaan -->
            <div>
                <h5 class="text-xl font-bold mb-4 flex items-center">
                    <span class="text-2xl font-bold text-blue-400 mr-2">PJTKI</span>
                    Perusahaan Jasa Tenaga Kerja Indonesia
                </h5>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Kami membantu ribuan tenaga kerja Indonesia meraih kesuksesan di berbagai negara dengan layanan profesional dan terpercaya.
                </p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-facebook-f text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-linkedin-in text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-youtube text-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Bagian 2: Layanan -->
            <div>
                <h5 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Layanan Kami</h5>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('jobs.select-country') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center">
                            <i class="fas fa-briefcase mr-2 text-sm"></i>
                            Job Offer
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('jobs.independent.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center">
                            <i class="fas fa-user-tie mr-2 text-sm"></i>
                            Job Mandiri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center">
                            <i class="fas fa-graduation-cap mr-2 text-sm"></i>
                            Pelatihan Kerja
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('documents.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center">
                            <i class="fas fa-file-contract mr-2 text-sm"></i>
                            Pengurusan Dokumen
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('currency-exchanges.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center">
                            <i class="fas fa-exchange-alt mr-2 text-sm"></i>
                            Penukaran Mata Uang
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Bagian 3: Kontak -->
            <div>
                <h5 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Hubungi Kami</h5>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-blue-400 mt-1 mr-3"></i>
                        <div>
                            <p class="text-gray-300 text-sm">Jl. Sudirman No. 123, Jakarta Pusat<br>DKI Jakarta 10220, Indonesia</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone-alt text-blue-400 mr-3"></i>
                        <div>
                            <p class="text-gray-300 text-sm">(021) 1234-5678</p>
                            <p class="text-gray-300 text-sm">(021) 9876-5432</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-blue-400 mr-3"></i>
                        <div>
                            <p class="text-gray-300 text-sm">info@pjtki.com</p>
                            <p class="text-gray-300 text-sm">support@pjtki.com</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-blue-400 mr-3"></i>
                        <div>
                            <p class="text-gray-300 text-sm">Senin - Jumat: 08:00 - 17:00</p>
                            <p class="text-gray-300 text-sm">Sabtu: 08:00 - 14:00</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 4: Newsletter -->
            <div>
                <h5 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Berlangganan Info</h5>
                <p class="text-gray-300 text-sm mb-4">Dapatkan informasi terbaru tentang lowongan kerja dan pelatihan langsung ke email Anda.</p>
                
                <form action="#" method="POST" class="mb-4">
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input 
                            type="email" 
                            placeholder="Email Anda" 
                            class="flex-grow px-4 py-2 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        >
                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition-colors duration-300 whitespace-nowrap"
                        >
                            <i class="fas fa-paper-plane mr-2"></i> Kirim
                        </button>
                    </div>
                </form>
                
                <div class="mt-4">
                    <h6 class="font-bold mb-2 text-gray-200">Download Aplikasi</h6>
                    <div class="flex space-x-3">
                        <a href="#" class="flex-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" 
                                 alt="Google Play" 
                                 class="h-10 w-full object-contain hover:opacity-90 transition-opacity">
                        </a>
                        <a href="#" class="flex-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" 
                                 alt="App Store" 
                                 class="h-10 w-full object-contain hover:opacity-90 transition-opacity">
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Garis Pembatas -->
        <hr class="border-gray-700 my-8">

        <!-- Bagian Bawah Footer -->
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} <span class="text-blue-400 font-bold">PJTKI</span>. 
                    Semua hak dilindungi undang-undang.
                </p>
                <p class="text-gray-500 text-xs mt-1">
                    Terdaftar dan diawasi oleh Kementerian Ketenagakerjaan Republik Indonesia
                </p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">
                    Kebijakan Privasi
                </a>
                <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">
                    Syarat & Ketentuan
                </a>
                <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">
                    Kebijakan Cookie
                </a>
                <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">
                    Peta Situs
                </a>
                <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">
                    FAQ
                </a>
            </div>
        </div>

        <!-- Sertifikat dan Lisensi -->
        <div class="mt-8 pt-6 border-t border-gray-800">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="text-gray-500 text-xs">
                        Lisensi No: SK.123/MPP/2024<br>
                        Berlaku hingga: 31 Desember 2026
                    </p>
                </div>
                
                <div class="flex flex-wrap justify-center gap-4">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-900 rounded-lg flex items-center justify-center mx-auto mb-1">
                            <i class="fas fa-shield-alt text-blue-400"></i>
                        </div>
                        <p class="text-gray-400 text-xs">Terpercaya</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-900 rounded-lg flex items-center justify-center mx-auto mb-1">
                            <i class="fas fa-award text-blue-400"></i>
                        </div>
                        <p class="text-gray-400 text-xs">Bersertifikat</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-900 rounded-lg flex items-center justify-center mx-auto mb-1">
                            <i class="fas fa-check-circle text-blue-400"></i>
                        </div>
                        <p class="text-gray-400 text-xs">Resmi</p>
                    </div>
                </div>
                
                <div class="text-center md:text-right mt-4 md:mt-0">
                    <p class="text-gray-500 text-xs">
                        <i class="fas fa-globe mr-1"></i>
                        Website Resmi PJTKI Indonesia
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button 
    id="backToTop" 
    class="fixed bottom-8 right-8 bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition-all duration-300 opacity-0 transform translate-y-10 z-40"
    onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
>
    <i class="fas fa-chevron-up"></i>
</button>

<script>
    // Back to Top Button
    const backToTopButton = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopButton.classList.remove('opacity-0', 'translate-y-10');
            backToTopButton.classList.add('opacity-100', 'translate-y-0');
        } else {
            backToTopButton.classList.remove('opacity-100', 'translate-y-0');
            backToTopButton.classList.add('opacity-0', 'translate-y-10');
        }
    });
</script>

<style>
    /* Animasi untuk back to top button */
    #backToTop {
        transition: all 0.3s ease;
    }
    
    /* Hover efek untuk link */
    footer a {
        transition: color 0.2s ease;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        footer .grid {
            gap: 2rem;
        }
        
        #backToTop {
            bottom: 4rem;
            right: 1rem;
            padding: 2rem;
        }
    }
    
    @media (max-width: 640px) {
        footer {
            padding: 2rem 1rem;
        }
        
        footer .grid {
            grid-template-columns: 1fr;
        }
    }
</style>