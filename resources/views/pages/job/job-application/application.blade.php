<x-app-layout title="Apply Job">
    @php
        $jobs = [
            1 => [
                'id' => 1,
                'title' => 'Perawat Medis (Caregiver)',
                'company_name' => 'RS Seiwa, Tokyo Jepang',
                'location' => 'Tokyo, Jepang',
                'closing_date' => '30 November 2023',
                'salary' => '¥250,000 - ¥300,000/bulan',
                'employment_type' => 'Full-time',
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
                'company_name' => 'Samsung Electronics',
                'location' => 'Seoul, Korea Selatan',
                'closing_date' => '10 Desember 2023',
                'salary' => '₩2,500,000 - ₩3,000,000/bulan',
                'employment_type' => 'Kontrak',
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
        
        $job = (object)$jobs[$id] ?? null;
    @endphp

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6 pt-4">
            <a href="{{ route('jobs.independent.detail', ['id' => $job->id]) }}" class="inline-flex items-center text-blue-700 hover:text-blue-900 font-medium transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke detail lowongan
            </a>
        </div>
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl shadow-md border border-blue-200 p-6 mb-8">
            <div class="flex flex-col md:flex-row items-start">
                <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-6">
                    <div class="w-16 h-16 rounded-xl bg-white flex items-center justify-center text-blue-600 text-2xl border-2 border-blue-200 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Apply untuk: {{ $job->title }}</h1>
                    <p class="text-lg font-medium text-blue-700 mb-2">{{ $job->company_name }}</p>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $job->location }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $job->salary }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $job->employment_type }}
                        </span>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Data Anda akan kami jaga kerahasiaannya
                    </div>
                </div>
            </div>
        </div>

        
        <!-- Form -->
        <form action="#" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-10">
            @csrf
            <input type="hidden" name="job_id" value="{{ $job->id }}">
            
            <!-- Step 1: Basic Information -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    Informasi Dasar
                </h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Nama Lengkap
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="full_name" name="full_name" required 
                                   class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                   placeholder="Nama sesuai KTP" value="{{ old('full_name', auth()->user()->name ?? '') }}">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Email
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="email" id="email" name="email" required 
                                   class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                   placeholder="email@anda.com" value="{{ old('email', auth()->user()->email ?? '') }}">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Nomor Telepon
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="tel" id="phone" name="phone" required 
                                   class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                   placeholder="0812-3456-7890" value="{{ old('phone') }}">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Alamat
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="address" name="address" required 
                                   class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                   placeholder="Alamat tempat tinggal saat ini" value="{{ old('address') }}">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Professional Information -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    Informasi Profesional
                </h3>
                <div class="space-y-6">
                    <div>
                        <label for="education" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Pendidikan Terakhir
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="education" name="education" required 
                                    class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none transition duration-200">
                                <option value="">Pilih Pendidikan</option>
                                <option value="Elementary" {{ old('education') == 'Elementary' ? 'selected' : '' }}>SD/Sederajat</option>
                                <option value="Junior High" {{ old('education') == 'Junior High' ? 'selected' : '' }}>SMP/Sederajat</option>
                                <option value="High School" {{ old('education') == 'High School' ? 'selected' : '' }}>SMA/SMK</option>
                                <option value="Diploma" {{ old('education') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                <option value="Bachelor" {{ old('education') == 'Bachelor' ? 'selected' : '' }}>Sarjana (S1)</option>
                                <option value="Master" {{ old('education') == 'Master' ? 'selected' : '' }}>Magister (S2)</option>
                                <option value="Doctorate" {{ old('education') == 'Doctorate' ? 'selected' : '' }}>Doktor (S3)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="experience" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Pengalaman Kerja (Relevan)
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="experience" name="experience" required 
                                    class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none transition duration-200">
                                <option value="">Pilih Pengalaman</option>
                                <option value="No Experience" {{ old('experience') == 'No Experience' ? 'selected' : '' }}>Tidak berpengalaman</option>
                                <option value="<1 Year" {{ old('experience') == '<1 Year' ? 'selected' : '' }}>Kurang dari 1 tahun</option>
                                <option value="1-2 Years" {{ old('experience') == '1-2 Years' ? 'selected' : '' }}>1-2 tahun</option>
                                <option value="3-5 Years" {{ old('experience') == '3-5 Years' ? 'selected' : '' }}>3-5 tahun</option>
                                <option value="6-10 Years" {{ old('experience') == '6-10 Years' ? 'selected' : '' }}>6-10 tahun</option>
                                <option value="10+ Years" {{ old('experience') == '10+ Years' ? 'selected' : '' }}>10+ tahun</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="skills" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Kemampuan yang Relevan
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <textarea id="skills" name="skills" required rows="3"
                                  class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                  placeholder="Sebutkan kemampuan yang relevan dengan pekerjaan ini">{{ old('skills') }}</textarea>
                        <p class="mt-2 text-xs text-gray-500">Pisahkan dengan koma setiap skill yang Anda miliki</p>
                    </div>
                    <div>
                        <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Surat Lamaran
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <textarea id="cover_letter" name="cover_letter" required rows="5"
                                  class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                  placeholder="Ceritakan mengapa Anda cocok untuk posisi ini">{{ old('cover_letter') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Step 3: Documents -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    Dokumen Pendukung
                </h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Upload CV/Resume
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition duration-200">
                            <div class="space-y-3 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex flex-col sm:flex-row text-sm text-gray-600 justify-center items-center">
                                    <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none border border-blue-200 px-3 py-1">
                                        <span>Pilih File</span>
                                        <input type="file" name="cv" class="sr-only" required accept=".pdf,.doc,.docx,.jpg,.png">
                                    </label>
                                    <p class="mt-2 sm:mt-0 sm:ml-2">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, DOC, DOCX, JPG, PNG (Maks. 5MB)</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="certificates" class="block text-sm font-medium text-gray-700 mb-2">Sertifikat (opsional)</label>
                        <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition duration-200">
                            <div class="space-y-3 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex flex-col sm:flex-row text-sm text-gray-600 justify-center items-center">
                                    <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none border border-blue-200 px-3 py-1">
                                        <span>Pilih File</span>
                                        <input type="file" name="certificates[]" class="sr-only" multiple accept=".pdf,.jpg,.png">
                                    </label>
                                    <p class="mt-2 sm:mt-0 sm:ml-2">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, JPG, PNG (Maks. 5MB per file)</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="portfolio" class="block text-sm font-medium text-gray-700 mb-2">Portofolio (opsional)</label>
                        <div class="relative">
                            <input type="url" id="portfolio" name="portfolio" 
                                   class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                   placeholder="https://contohportofolio.com" value="{{ old('portfolio') }}">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Kirim Lamaran
                </button>
                <p class="mt-3 text-center text-xs text-gray-500">
                    Dengan mengirimkan formulir ini, Anda menyetujui 
                    <a href="#" class="text-blue-600 hover:text-blue-800">Syarat & Ketentuan</a> dan 
                    <a href="#" class="text-blue-600 hover:text-blue-800">Kebijakan Privasi</a> kami.
                </p>
            </div>
        </form>
    </div>
</x-app-layout>