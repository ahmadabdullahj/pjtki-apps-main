<x-app-layout title="Detail Lowongan">
    @php
        $jobs = [
            1 => [
                'id' => 1,
                'title' => 'Perawat Medis (Caregiver)',
                'company' => 'RS Seiwa, Tokyo Jepang',
                'location' => 'Tokyo, Jepang',
                'closing_date' => '30 November 2023',
                'salary' => '¥250,000 - ¥300,000/bulan',
                'type' => 'Full-time',
                'working_hours' => '8 jam/hari (termasuk istirahat)',
                'experience' => 'Minimal 1 tahun',
                'posted_date' => '15 Oktober 2023',
                'vacancies' => '5 orang',
                'gender' => 'Laki-laki/Perempuan',
                'education' => 'D3 Keperawatan/Sertifikat Caregiver',
                'max_age' => '35',
                'contact_phone' => '021-12345678',
                'contact_email' => 'recruitment@rseiwa.co.jp',
                'company_address' => '1-2-3 Shinjuku, Tokyo, Jepang 160-0022',
                'description' => '<p>Kami membutuhkan perawat medis (caregiver) untuk bekerja di rumah sakit khusus lansia di Tokyo, Jepang. Pekerjaan ini cocok untuk yang memiliki pengalaman merawat pasien lansia dan memiliki sertifikasi caregiver.</p><br>
                                <p><strong>Tugas dan Tanggung Jawab:</strong></p>
                                <ul class="list-disc pl-5">
                                    <li>Merawat dan memantau kondisi pasien lansia</li>
                                    <li>Membantu aktivitas sehari-hari pasien (makan, mandi, dll)</li>
                                    <li>Mengawasi pemberian obat sesuai resep dokter</li>
                                    <li>Mencatat perkembangan kondisi pasien</li>
                                    <li>Bekerja sama dengan tim medis lainnya</li>
                                </ul>',
                'requirements' => '<p><strong>Kualifikasi yang dibutuhkan:</strong></p>
                                <ul class="list-disc pl-5">
                                    <li>Minimal D3 Keperawatan atau memiliki sertifikat caregiver</li>
                                    <li>Pengalaman minimal 1 tahun sebagai perawat/caregiver</li>
                                    <li>Usia maksimal 35 tahun</li>
                                    <li>Sehat jasmani dan rohani</li>
                                    <li>Bersedia bekerja shift (pagi/siang/malam)</li>
                                    <li>Memiliki kemampuan bahasa Jepang dasar (JLPT N4 lebih disukai)</li>
                                </ul>
                                <p class="mt-4"><strong>Dokumen yang diperlukan:</strong></p>
                                <ul class="list-disc pl-5">
                                    <li>CV dalam bahasa Indonesia dan Inggris/Jepang</li>
                                    <li>Fotokopi ijazah dan sertifikat</li>
                                    <li>Paspor masih berlaku</li>
                                    <li>Surat keterangan sehat</li>
                                    <li>Surat keterangan kerja/pengalaman</li>
                                </ul>',
                'benefits' => '<p><strong>Keuntungan bekerja dengan kami:</strong></p>
                            <ul class="list-disc pl-5">
                                <li>Gaji kompetitif sesuai standar Jepang</li>
                                <li>Kontrak kerja 3 tahun (dapat diperpanjang)</li>
                                <li>Asuransi kesehatan dan tenaga kerja</li>
                                <li>Tempat tinggal disediakan (biaya ditanggung perusahaan)</li>
                                <li>Transportasi lokal ditanggung perusahaan</li>
                                <li>Kesempatan pelatihan bahasa Jepang lanjutan</li>
                                <li>Libur tahunan sesuai ketentuan Jepang</li>
                            </ul>',
                'country' => 'Jepang',
                'country_code' => 'jp'
            ],
            2 => [
                'id' => 2,
                'title' => 'Teknisi IT',
                'company' => 'Samsung Electronics',
                'location' => 'Seoul, Korea Selatan',
                'closing_date' => '10 Desember 2023',
                'salary' => '₩2,500,000 - ₩3,000,000/bulan',
                'type' => 'Kontrak',
                'working_hours' => '9 jam/hari',
                'experience' => 'Minimal 2 tahun',
                'posted_date' => '1 November 2023',
                'vacancies' => '3 orang',
                'gender' => 'Laki-laki/Perempuan',
                'education' => 'S1 Teknik Informatika/Ilmu Komputer',
                'max_age' => '40',
                'contact_phone' => '021-98765432',
                'contact_email' => 'recruitment@samsung.co.kr',
                'company_address' => '129 Samsung-ro, Yeongtong-gu, Suwon-si, Gyeonggi-do, Korea Selatan',
                'description' => '<p>Kami mencari teknisi IT untuk bergabung dengan tim teknisi di Samsung Electronics, Korea Selatan.</p><br>
                                <p><strong>Tugas dan Tanggung Jawab:</strong></p>
                                <ul class="list-disc pl-5">
                                    <li>Memperbaiki dan memelihara perangkat elektronik</li>
                                    <li>Melakukan quality control produk</li>
                                    <li>Bekerja di lini produksi elektronik</li>
                                    <li>Mengikuti protokol keamanan dan kualitas perusahaan</li>
                                </ul>',
                'requirements' => '<p><strong>Kualifikasi yang dibutuhkan:</strong></p>
                                <ul class="list-disc pl-5">
                                    <li>Pendidikan minimal S1 Teknik Informatika/Ilmu Komputer</li>
                                    <li>Pengalaman minimal 2 tahun di bidang terkait</li>
                                    <li>Memahami dasar elektronika dan komputer</li>
                                    <li>Bersedia bekerja di Korea Selatan selama 2 tahun</li>
                                    <li>Memiliki kemampuan bahasa Korea dasar (lebih disukai)</li>
                                </ul>
                                <p class="mt-4"><strong>Dokumen yang diperlukan:</strong></p>
                                <ul class="list-disc pl-5">
                                    <li>CV dalam bahasa Inggris/Korea</li>
                                    <li>Fotokopi ijazah dan transkrip</li>
                                    <li>Sertifikat pelatihan terkait (jika ada)</li>
                                    <li>Paspor masih berlaku</li>
                                </ul>',
                'benefits' => '<p><strong>Keuntungan bekerja dengan kami:</strong></p>
                            <ul class="list-disc pl-5">
                                <li>Gaji kompetitif sesuai standar Korea</li>
                                <li>Kontrak kerja 2 tahun</li>
                                <li>Asuransi kesehatan</li>
                                <li>Tunjangan transportasi</li>
                                <li>Kesempatan pelatihan bahasa Korea</li>
                            </ul>',
                'country' => 'Korea Selatan',
                'country_code' => 'kr'
            ]
        ];
        
        $job = $jobs[$id] ?? null;
    @endphp

    @if($job)
        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('jobs.index', strtolower($job['country'])) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke daftar lowongan
            </a>
        </div>

        <!-- Job Header -->
        <div class="bg-white rounded-xl p-6 mb-6 border border-gray-100 hover:border-gray-200 hover:shadow-xs transition-shadow">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-6">
                <div>
                    <h1 class="text-lg font-bold mb-2">{{ $job['title'] }}</h1>
                    <h2 class="text-gray-700 mb-3">{{ $job['company'] }}</h2>
                    <div class="flex flex-wrap items-center text-sm text-gray-600 mb-4">
                        <span class="flex items-center mr-4 mb-2 md:mb-0">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>
                            {{ $job['location'] }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-clock mr-2 text-blue-600"></i>
                            Ditutup pada {{ $job['closing_date'] }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-gray-50 rounded-lg p-3 transition-all border border-gray-100">
                    <h3 class="text-xs text-gray-500 mb-1">Gaji</h3>
                    <p class="font-medium text-gray-700 text-sm">{{ $job['salary'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3 transition-all border border-gray-100">
                    <h3 class="text-xs text-gray-500 mb-1">Jenis Pekerjaan</h3>
                    <p class="font-medium text-gray-700 text-sm">{{ $job['type'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3 transition-all border border-gray-100">
                    <h3 class="text-xs text-gray-500 mb-1">Jam Kerja</h3>
                    <p class="font-medium text-gray-700 text-sm">{{ $job['working_hours'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3 transition-all border border-gray-100">
                    <h3 class="text-xs text-gray-500 mb-1">Pengalaman</h3>
                    <p class="font-medium text-gray-700 text-sm">{{ $job['experience'] }}</p>
                </div>
            </div>
        </div>

        <!-- Job Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl p-6 border border-gray-100 hover:border-gray-200 hover:shadow-xs transition-shadow">
                    <h2 class="text-lg font-bold mb-4 text-gray-800">Deskripsi Pekerjaan</h2>
                    <div class="text-gray-600 text-sm">
                        {!! $job['description'] !!}
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 border border-gray-100 hover:border-gray-200 hover:shadow-xs transition-shadow">
                    <h2 class="text-lg font-bold mb-4 text-gray-800">Persyaratan</h2>
                    <div class="text-gray-600 text-sm">
                        {!! $job['requirements'] !!}
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 border border-gray-100 hover:border-gray-200 hover:shadow-xs transition-shadow">
                    <h2 class="text-lg font-bold mb-4 text-gray-800">Benefit</h2>
                    <div class="text-gray-600 text-sm">
                        {!! $job['benefits'] !!}
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <div class="bg-white rounded-xl p-6 border border-gray-100 hover:border-gray-200 hover:shadow-xs transition-shadow sticky top-6">
                    <h2 class="text-lg font-bold mb-4 text-gray-800">Ringkasan</h2>
                    
                    <div class="space-y-4 text-sm">
                        <div>
                            <h3 class="text-xs text-gray-500 mb-1">Dibuka pada</h3>
                            <p class="font-medium text-gray-700">{{ $job['posted_date'] }}</p>
                        </div>
                        <div>
                            <h3 class="text-xs text-gray-500 mb-1">Ditutup pada</h3>
                            <p class="font-medium text-gray-700">{{ $job['closing_date'] }}</p>
                        </div>
                        <div>
                            <h3 class="text-xs text-gray-500 mb-1">Jumlah Dibutuhkan</h3>
                            <p class="font-medium text-gray-700">{{ $job['vacancies'] }} orang</p>
                        </div>
                        <div>
                            <h3 class="text-xs text-gray-500 mb-1">Jenis Kelamin</h3>
                            <p class="font-medium text-gray-700">{{ $job['gender'] }}</p>
                        </div>
                        <div>
                            <h3 class="text-xs text-gray-500 mb-1">Pendidikan Minimal</h3>
                            <p class="font-medium text-gray-700">{{ $job['education'] }}</p>
                        </div>
                        <div>
                            <h3 class="text-xs text-gray-500 mb-1">Usia Maksimal</h3>
                            <p class="font-medium text-gray-700">{{ $job['max_age'] }} tahun</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h2 class="text-lg font-bold mb-4 text-gray-800">Kontak</h2>
                        <div class="space-y-4 text-sm">
                            <div class="flex items-start">
                                <i class="fas fa-phone-alt mt-1 mr-3 text-blue-600 text-sm"></i>
                                <div>
                                    <h3 class="text-xs text-gray-500">Telepon</h3>
                                    <p class="font-medium text-gray-700">{{ $job['contact_phone'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-envelope mt-1 mr-3 text-blue-600 text-sm"></i>
                                <div>
                                    <h3 class="text-xs text-gray-500">Email</h3>
                                    <p class="font-medium text-gray-700">{{ $job['contact_email'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-600 text-sm"></i>
                                <div>
                                    <h3 class="text-xs text-gray-500">Alamat Perusahaan</h3>
                                    <p class="font-medium text-gray-700">{{ $job['company_address'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 w-full">
                        <a href="{{ route('jobs.applications', ['id' => $id]) }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-full text-sm font-medium transition-colors">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Lamar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar Jobs -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Lowongan Serupa</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Similar Job 1 -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img src="https://flagcdn.com/w80/jp.png" alt="Japan flag" class="w-full h-full object-cover">
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Aktif
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">Caregiver Lansia</h3>
                    <p class="text-blue-600 font-medium mb-3">Nursing Home Osaka, Jepang</p>
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Osaka, Jepang
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-800">¥220,000-¥280,000</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Detail</a>
                    </div>
                </div>

                <!-- Similar Job 2 -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img src="https://flagcdn.com/w80/tw.png" alt="Taiwan flag" class="w-full h-full object-cover">
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Aktif
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">Perawat Medis</h3>
                    <p class="text-blue-600 font-medium mb-3">RS Taipei, Taiwan</p>
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Taipei, Taiwan
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-800">NT$25,000-NT$30,000</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Detail</a>
                    </div>
                </div>

                <!-- Similar Job 3 -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img src="https://flagcdn.com/w80/sg.png" alt="Singapore flag" class="w-full h-full object-cover">
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Aktif
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">Caregiver</h3>
                    <p class="text-blue-600 font-medium mb-3">Elderly Care Center, Singapura</p>
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Singapura
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-800">S$1,800-S$2,200</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl p-8 text-center border border-gray-100 hover:border-gray-200 hover:shadow-xs transition-shadow">
            <div class="bg-blue-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600 text-3xl">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-700 mb-2">Lowongan tidak ditemukan</h3>
            <p class="text-gray-500 text-sm mb-4">Lowongan yang Anda cari tidak tersedia atau sudah kadaluarsa</p>
            <a href="{{ route('jobs.select-country') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full text-sm font-medium transition-colors">
                Kembali ke Daftar Lowongan
            </a>
        </div>
    @endif
</x-app-layout>