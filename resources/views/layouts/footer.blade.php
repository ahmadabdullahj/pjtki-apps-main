<!-- Main Footer -->
<footer class="bg-white border-t border-gray-200 pt-12 pb-12 mt-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
            <!-- Column 1: About & Contact -->
            <div>
                <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 flex items-center mb-4">
                    PJ<span class="text-blue-800">TKI</span>
                </a>
                <p class="text-gray-600 text-sm mb-4">
                    Portal informasi terpercaya untuk pekerja migran Indonesia. Dapatkan info terbaru tentang pekerjaan, pelatihan dan dokumen.
                </p>
                <div class="flex flex-col space-y-2">
                    <a href="mailto:info@migrasikerja.id" class="text-gray-600 hover:text-blue-600 flex items-center text-sm">
                        <i class="fas fa-envelope mr-2 w-5 text-blue-600"></i> info@migrasikerja.id
                    </a>
                    <a href="tel:+6281234567890" class="text-gray-600 hover:text-blue-600 flex items-center text-sm">
                        <i class="fas fa-phone mr-2 w-5 text-blue-600"></i> +62 812-3456-7890
                    </a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 flex items-center text-sm">
                        <i class="fas fa-map-marker-alt mr-2 w-5 text-blue-600"></i> Jakarta, Indonesia
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Tautan Cepat</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('jobs.select-country') }}" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Lowongan Kerja
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings.index') }}" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Program Pelatihan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('documents.index') }}" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Layanan Dokumen
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> FAQ
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Blog & Berita
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Resources -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Sumber Informasi</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Panduan Migrasi
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Peraturan & Kebijakan
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Checklist Persiapan
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Testimoni PJTKI
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-sm flex items-center">
                            <i class="fas fa-chevron-right mr-2 text-xs text-blue-600"></i> Download Aplikasi
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Newsletter -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Dapatkan Update Terbaru</h3>
                <p class="text-gray-600 text-sm mb-4">
                    Langganan newsletter kami untuk mendapatkan info terbaru tentang peluang kerja dan program pelatihan.
                </p>
                <form class="mb-4">
                    <div class="flex">
                        <input type="email" placeholder="Email Anda" class="flex-1 px-4 py-2 rounded-l-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <div class="flex space-x-4">
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-colors">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-gray-200 pt-6 flex flex-col md:flex-row justify-between items-center">
            <p class="text-sm text-gray-600 mb-4 md:mb-0">
                &copy; {{ date('Y') }} MigrasiKerja. Hak Cipta Dilindungi.
            </p>
            <div class="flex space-x-6">
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">Kebijakan Privasi</a>
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">Syarat & Ketentuan</a>
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<!-- Mobile Footer Button for Scroll to Top -->
<button id="scrollToTop" class="fixed bottom-24 lg:bottom-12 right-4 md:right-8 w-10 h-10 rounded-full bg-blue-600 text-white shadow-lg flex items-center justify-center z-40 hover:bg-blue-700 transition-colors">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Add script for scroll-to-top button -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const scrollToTopButton = document.getElementById('scrollToTop');
        
        // Show/hide the button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopButton.classList.remove('hidden');
            } else {
                scrollToTopButton.classList.add('hidden');
            }
        });
        
        // Scroll to top when button is clicked
        scrollToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Initially hide the button
        scrollToTopButton.classList.add('hidden');
    });
</script>