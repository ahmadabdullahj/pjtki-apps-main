<x-app-layout title="Job Offer">
    <!-- Country List Section -->
    <div class="bg-white rounded-xl p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-semibold">Pilih Negara Tujuan</h2>
            <div class="text-sm text-gray-500">
                Menampilkan {{ count($countries) }} negara
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($countries as $country)
                <a href="{{ route('jobs.country', \Illuminate\Support\Str::slug($country->name)) }}"
                   class="bg-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 hover:shadow-sm transition-all group relative overflow-hidden">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full border border-gray-200 bg-gray-100 flex items-center justify-center mr-3 overflow-hidden">
                            @if($country->code === 'globe' || empty($country->code))
                                <i class="fas fa-globe text-gray-400 text-3xl"></i>
                            @else
                                <img src="https://flagcdn.com/{{ strtolower($country->code) }}.svg" alt="{{ $country->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <h3 class="font-bold text-lg group-hover:text-blue-600 transition-colors">{{ $country->name }}</h3>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Tersedia</span>
                        <span class="font-medium">{{ $country->jobs_count }} lowongan</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>