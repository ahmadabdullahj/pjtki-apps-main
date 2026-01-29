
<!-- Mobile Search Bar -->
<div class="lg:hidden fixed top-16 left-0 right-0 px-4 py-3 bg-white border-b border-gray-200 z-[996] hidden" id="mobileSearchBar">
    <div class="relative">
        <input type="text" placeholder="Cari pekerjaan, pelatihan, atau informasi..." 
            class="w-full py-2 px-4 pr-10 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50">
        <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600">
            <i class="fas fa-search"></i>
        </button>
    </div>
</div>

<!-- Mobile Bottom Navigation -->
<div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-[997]">
    <div class="grid grid-cols-5">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center py-2 text-gray-600 hover:text-blue-600 transition-colors">
            <i class="fas fa-home text-xl"></i>
            <span class="text-xs mt-1">Beranda</span>
        </a>
        <a href="{{ route('jobs.select-country') }}" class="flex flex-col items-center justify-center py-2 text-gray-600 hover:text-blue-600 transition-colors">
            <i class="fas fa-briefcase text-xl"></i>
            <span class="text-xs mt-1">Job Offer</span>
        </a>
        <a href="{{ route('jobs.independent.index') }}" class="flex flex-col items-center justify-center py-2 text-gray-600 hover:text-blue-600 transition-colors">
            <i class="fas fa-user-tie text-xl"></i>
            <span class="text-xs mt-1">Job Mandiri</span>
        </a>
        <a href="{{ route('trainings.index') }}" class="flex flex-col items-center justify-center py-2 text-gray-600 hover:text-blue-600 transition-colors">
            <i class="fas fa-graduation-cap text-xl"></i>
            <span class="text-xs mt-1">Pelatihan</span>
        </a>
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex flex-col items-center justify-center py-2 text-gray-600 hover:text-blue-600 transition-colors">
                <i class="fas fa-ellipsis-h text-xl"></i>
                <span class="text-xs mt-1">Lainnya</span>
            </button>
            
            <!-- Mobile More Dropdown -->
            <div x-show="open" @click.away="open = false" 
                class="absolute bottom-full right-0 mb-2 w-64 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-100"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95">
                <a href="{{ route('documents.index') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                    <i class="fas fa-file-alt mr-3 text-blue-500"></i> Pengurusan Dokumen
                </a>
                <a href="{{ route('currency-exchanges.index') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                    <i class="fas fa-money-bill-wave mr-3 text-blue-500"></i> Penukaran Mata Uang
                </a>
                <a href="{{ route('seminars.index') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                    <i class="fas fa-chalkboard-teacher mr-3 text-blue-500"></i> Info Seminar
                </a>
                <div class="border-t border-gray-100 mt-1 pt-1">
                    <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                        <i class="fas fa-globe mr-3 text-blue-500"></i> Bahasa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Mobile Search Toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchToggle = document.getElementById('mobileSearchToggle');
        const searchBar = document.getElementById('mobileSearchBar');
        
        if (searchToggle && searchBar) {
            searchToggle.addEventListener('click', function() {
                searchBar.classList.toggle('hidden');
            });
        }
    });
</script>