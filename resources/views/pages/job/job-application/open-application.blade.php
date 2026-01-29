<x-app-layout title="Open Application - Lowongan Mandiri">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6 pt-4">
            <a href="{{ route('jobs.independent.index') }}" class="inline-flex items-center text-blue-700 hover:text-blue-900 font-medium transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke daftar lowongan
            </a>
        </div>

        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl shadow-md border border-blue-200 p-6 mb-8">
            <div class="flex flex-col md:flex-row items-start">
                <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-6">
                    <div class="w-16 h-16 rounded-xl bg-white flex items-center justify-center text-blue-600 text-2xl border-2 border-blue-200 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-3">Open Application - Talent Pool</h1>
                    <p class="text-gray-700 leading-relaxed">
                        Kirim profil Anda untuk dipertimbangkan oleh perusahaan luar negeri yang mencari kandidat di bidang Anda. 
                        Profil Anda akan masuk ke database talent pool kami dan memiliki kesempatan bekerja di luar negeri dengan gaji menarik.
                    </p>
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
                                   placeholder="Nama sesuai KTP">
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
                                   placeholder="email@anda.com">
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
                                   placeholder="0812-3456-7890">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Negara yang Diminati
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="country" name="country" required 
                                    class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none transition duration-200">
                                <option value="">Pilih Negara Tujuan</option>
                                <option value="Japan">Jepang</option>
                                <option value="South Korea">Korea Selatan</option>
                                <option value="Singapore">Singapura</option>
                                <option value="Taiwan">Taiwan</option>
                                <option value="Malaysia">Malaysia</option>
                                <option value="Middle East">Timur Tengah</option>
                                <option value="Other">Lainnya</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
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
                        <label for="profession" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Bidang Profesi
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="profession" name="profession" required 
                                    class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none transition duration-200">
                                <option value="">Pilih Bidang Profesi</option>
                                <option value="Construction">Konstruksi/Bangunan</option>
                                <option value="Manufacturing">Manufaktur/Pabrik</option>
                                <option value="Domestic Worker">Pekerja Rumah Tangga</option>
                                <option value="Healthcare">Perawatan/Kesehatan</option>
                                <option value="Agriculture">Pertanian/Perkebunan</option>
                                <option value="Marine">Kelautan/Perikanan</option>
                                <option value="IT">Teknologi Informasi</option>
                                <option value="Engineering">Teknik/Mekanik</option>
                                <option value="Education">Pendidikan/Pengasuh</option>
                                <option value="Other">Lainnya</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="education" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            Pendidikan Terakhir
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="education" name="education" required 
                                    class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none transition duration-200">
                                <option value="">Pilih Pendidikan</option>
                                <option value="Elementary">SD/Sederajat</option>
                                <option value="Junior High">SMP/Sederajat</option>
                                <option value="High School">SMA/SMK</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Bachelor">Sarjana (S1)</option>
                                <option value="Master">Magister (S2)</option>
                                <option value="Doctorate">Doktor (S3)</option>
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
                            Pengalaman Kerja
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="experience" name="experience" required 
                                    class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium appearance-none transition duration-200">
                                <option value="">Pilih Pengalaman</option>
                                <option value="No Experience">Tidak berpengalaman</option>
                                <option value="<1 Year">Kurang dari 1 tahun</option>
                                <option value="1-2 Years">1-2 tahun</option>
                                <option value="3-5 Years">3-5 tahun</option>
                                <option value="6-10 Years">6-10 tahun</option>
                                <option value="10+ Years">10+ tahun</option>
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
                            Kemampuan/Skill
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <textarea id="skills" name="skills" required rows="3"
                                  class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                  placeholder="Contoh: Memasak, Merawat Lansia, Konstruksi Bangunan, Mengemudi, Bahasa Asing, dll."></textarea>
                        <p class="mt-2 text-xs text-gray-500">Pisahkan dengan koma setiap skill yang Anda miliki</p>
                    </div>
                    <div class="rounded-xl p-4 border border-blue-200 bg-blue-50">
                        <label class="block text-sm font-medium text-gray-700 mb-3 flex items-center">
                            Kemampuan Bahasa
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="space-y-4">
                            <div class="relative">
                                <input type="text" placeholder="Ketik untuk mencari bahasa..." 
                                       class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center rounded-lg bg-white px-3 py-1 text-xs font-medium text-gray-800 border border-blue-200 shadow-sm">
                                        Inggris: Menengah
                                        <button type="button" class="ml-1.5 inline-flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full text-blue-400 hover:bg-blue-100 hover:text-blue-500">
                                            <svg class="h-2.5 w-2.5" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                                <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                            </svg>
                                        </button>
                                    </span>
                                    <span class="inline-flex items-center rounded-lg bg-white px-3 py-1 text-xs font-medium text-gray-800 border border-blue-200 shadow-sm">
                                        Jepang: Dasar
                                        <button type="button" class="ml-1.5 inline-flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full text-blue-400 hover:bg-blue-100 hover:text-blue-500">
                                            <svg class="h-2.5 w-2.5" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                                <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                            </svg>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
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
                        <label for="passport" class="block text-sm font-medium text-gray-700 mb-2">Upload Paspor (jika ada)</label>
                        <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition duration-200">
                            <div class="space-y-3 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex flex-col sm:flex-row text-sm text-gray-600 justify-center items-center">
                                    <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none border border-blue-200 px-3 py-1">
                                        <span>Pilih File</span>
                                        <input type="file" name="passport" class="sr-only" accept=".pdf,.jpg,.png">
                                    </label>
                                    <p class="mt-2 sm:mt-0 sm:ml-2">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, JPG, PNG (Maks. 5MB)</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="portfolio" class="block text-sm font-medium text-gray-700 mb-2">Portofolio (opsional)</label>
                        <div class="relative">
                            <input type="url" id="portfolio" name="portfolio" 
                                   class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                   placeholder="https://contohportofolio.com">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="additional_info" class="block text-sm font-medium text-gray-700 mb-2">Informasi Tambahan</label>
                        <textarea id="additional_info" name="additional_info" rows="4"
                                  class="block w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-white border text-gray-800 font-medium placeholder-gray-400 transition duration-200"
                                  placeholder="Ceritakan lebih lanjut tentang diri Anda, pengalaman kerja di luar negeri (jika ada), pencapaian, atau hal lain yang ingin perusahaan ketahui"></textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Kirim Profil ke Talent Pool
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