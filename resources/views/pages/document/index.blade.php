<x-app-layout title="Pengurusan Dokumen">
    <div class="container mx-auto">
        <!-- Hero Section - Lebih Professional -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl p-8 text-white mb-8 relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center mb-6">
                    <h1 class="text-2xl md:text-4xl font-bold">Pengurusan Dokumen</h1>
                </div>
                <p class="text-blue-100 text-base md:text-lg mb-6 max-w-2xl">
                    Layanan lengkap pengurusan dokumen untuk persiapan kerja di luar negeri
                </p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-clock text-blue-200 mr-2"></i>
                        <span class="text-sm">Proses Cepat</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-headset text-blue-200 mr-2"></i>
                        <span class="text-sm">Pendampingan</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-check-circle text-blue-200 mr-2"></i>
                        <span class="text-sm">Jaminan Legal</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 opacity-10">
                <i class="fas fa-passport text-[300px]"></i>
            </div>
        </div>

        <!-- Document Types Navigation - Lebih Sederhana -->
        <div class="flex overflow-x-auto pb-2 mb-8 scrollbar-hide">
            <div class="flex space-x-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium whitespace-nowrap text-sm">
                    Semua Dokumen
                </button>
                <button class="px-4 py-2 bg-white border border-gray-200 rounded-lg font-medium whitespace-nowrap hover:bg-gray-50 text-sm">
                    <i class="fas fa-passport mr-2 text-blue-500"></i> Paspor
                </button>
                <button class="px-4 py-2 bg-white border border-gray-200 rounded-lg font-medium whitespace-nowrap hover:bg-gray-50 text-sm">
                    <i class="fas fa-file-medical mr-2 text-blue-500"></i> Kesehatan
                </button>
                <button class="px-4 py-2 bg-white border border-gray-200 rounded-lg font-medium whitespace-nowrap hover:bg-gray-50 text-sm">
                    <i class="fas fa-file-contract mr-2 text-blue-500"></i> Lainnya
                </button>
                <button class="px-4 py-2 bg-white border border-gray-200 rounded-lg font-medium whitespace-nowrap hover:bg-gray-50 text-sm">
                    <i class="fas fa-stamp mr-2 text-blue-500"></i> Visa
                </button>
            </div>
        </div>

        <!-- Document List - Lebih Rapi dengan Scroll untuk Persyaratan -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @php
                // Mock data yang lebih profesional
                $documents = [
                    [
                        'id' => 1,
                        'type' => 'paspor',
                        'title' => 'Pembuatan Paspor Baru',
                        'description' => 'Layanan pembuatan paspor baru termasuk foto dan pengurusan dokumen pendukung',
                        'processing_time' => '7-10 hari kerja',
                        'price' => 'Rp 450.000',
                        'requirements' => ['KTP Asli', 'KK Asli', 'Akta Kelahiran', 'Foto 4x6', 'Surat Nikah (jika sudah menikah)', 'Surat Keterangan Kerja'],
                        'icon' => 'fa-passport',
                        'color' => 'blue'
                    ],
                    [
                        'id' => 2,
                        'type' => 'kesehatan',
                        'title' => 'Medical Check Up (MCU)',
                        'description' => 'Pemeriksaan kesehatan lengkap sesuai standar negara tujuan kerja',
                        'processing_time' => '1 hari',
                        'price' => 'Rp 350.000 - Rp 800.000',
                        'requirements' => ['KTP/Kartu Identitas', 'Foto 3x4', 'Riwayat Vaksin', 'Formulir MCU', 'Surat Rujukan (jika ada)'],
                        'icon' => 'fa-file-medical',
                        'color' => 'blue'
                    ],
                    [
                        'id' => 3,
                        'type' => 'lainnya',
                        'title' => 'Legalisir Dokumen',
                        'description' => 'Legalisir dokumen pendidikan dan sertifikat untuk keperluan kerja luar negeri',
                        'processing_time' => '3-5 hari kerja',
                        'price' => 'Rp 50.000/dokumen',
                        'requirements' => ['Dokumen Asli', 'Fotokopi Dokumen', 'Surat Permohonan', 'KTP Pemohon'],
                        'icon' => 'fa-file-signature',
                        'color' => 'blue'
                    ],
                    [
                        'id' => 4,
                        'type' => 'kesehatan',
                        'title' => 'Vaksinasi Wajib',
                        'description' => 'Vaksinasi sesuai persyaratan negara tujuan (COVID-19, Meningitis, dll)',
                        'processing_time' => '1 hari',
                        'price' => 'Tergantung vaksin',
                        'requirements' => ['KTP/Kartu Identitas', 'Riwayat Kesehatan', 'Paspor (jika sudah ada)', 'Surat Keterangan Dokter'],
                        'icon' => 'fa-syringe',
                        'color' => 'blue'
                    ],
                    [
                        'id' => 5,
                        'type' => 'paspor',
                        'title' => 'Perpanjangan Paspor',
                        'description' => 'Perpanjangan masa berlaku paspor yang hampir habis masa berlakunya',
                        'processing_time' => '5-7 hari kerja',
                        'price' => 'Rp 350.000',
                        'requirements' => ['Paspor Lama', 'KTP Asli', 'KK Asli', 'Surat Keterangan Kerja', 'Bukti Pembayaran PNBP'],
                        'icon' => 'fa-passport',
                        'color' => 'blue'
                    ],
                    [
                        'id' => 6,
                        'type' => 'visa',
                        'title' => 'Pengurusan Visa Kerja',
                        'description' => 'Bantuan pengurusan visa kerja untuk berbagai negara tujuan',
                        'processing_time' => '10-14 hari kerja',
                        'price' => 'Mulai Rp 1.500.000',
                        'requirements' => ['Paspor yang masih berlaku', 'Surat Kontrak Kerja', 'Medical Check Up', 'Foto Berwarna', 'Bukti Pembayaran Visa'],
                        'icon' => 'fa-stamp',
                        'color' => 'blue'
                    ]
                ];
            @endphp

            @foreach($documents as $document)
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow flex flex-col h-full">
                <div class="p-6 flex-grow">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center mr-3">
                            <i class="fas {{ $document['icon'] }} text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">{{ $document['title'] }}</h3>
                            <span class="inline-block px-2 py-0.5 text-xs rounded-full bg-blue-50 text-blue-700 capitalize">{{ $document['type'] }}</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm">{{ $document['description'] }}</p>
                    
                    <!-- Info Pills -->
                    <div class="flex flex-wrap gap-2 mb-3">
                        <div class="bg-gray-50 text-gray-600 text-sm px-3 py-1 rounded-full flex items-center">
                            <i class="fas fa-clock mr-1.5 text-blue-500"></i>
                            {{ $document['processing_time'] }}
                        </div>
                        <div class="bg-gray-50 text-gray-600 text-sm font-medium px-3 py-1 rounded-full flex items-center">
                            <i class="fas fa-tag mr-1.5 text-blue-500"></i>
                            {{ $document['price'] }}
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-list-check mr-2 text-blue-500"></i>
                            Persyaratan:
                        </h4>
                        <div class="max-h-40 overflow-y-auto pr-2 text-sm">
                            <ul class="list-disc list-inside text-gray-600 space-y-1">
                                @foreach($document['requirements'] as $requirement)
                                <li class="py-1">{{ $requirement }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors text-sm">
                        Ajukan Sekarang
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- How It Works Section - Lebih Visual -->
        <div class="bg-white rounded-2xl p-8 mb-12 border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Alur Pengurusan Dokumen</h2>
            
            <div class="relative">
                <!-- Garis horizontal -->
                <div class="hidden md:block absolute top-8 left-0 right-0 h-0.5 bg-gray-200"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="relative text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 relative z-10">
                            <i class="fas fa-search text-white text-xl"></i>
                        </div>
                        <h3 class="font-medium text-gray-800 mb-2">1. Pilih Dokumen</h3>
                        <p class="text-sm text-gray-600">Pilih jenis dokumen yang ingin diurus dari daftar layanan kami</p>
                    </div>
                    
                    <div class="relative text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 relative z-10">
                            <i class="fas fa-upload text-white text-xl"></i>
                        </div>
                        <h3 class="font-medium text-gray-800 mb-2">2. Upload Dokumen</h3>
                        <p class="text-sm text-gray-600">Upload persyaratan yang dibutuhkan secara digital</p>
                    </div>
                    
                    <div class="relative text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 relative z-10">
                            <i class="fas fa-credit-card text-white text-xl"></i>
                        </div>
                        <h3 class="font-medium text-gray-800 mb-2">3. Pembayaran</h3>
                        <p class="text-sm text-gray-600">Lakukan pembayaran melalui metode yang tersedia</p>
                    </div>
                    
                    <div class="relative text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 relative z-10">
                            <i class="fas fa-file-circle-check text-white text-xl"></i>
                        </div>
                        <h3 class="font-medium text-gray-800 mb-2">4. Dokumen Siap</h3>
                        <p class="text-sm text-gray-600">Tim kami akan menginformasikan ketika dokumen siap diambil</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
