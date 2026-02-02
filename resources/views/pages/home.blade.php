@extends('layouts.landing')

@section('title', 'Home')

@section('content')
    <!-- Menu Grid - Only visible for logged in users -->
    @auth
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-4">Menu Utama</h5>
        <div class="row g-4">
            
            {{-- MENU FOR CANDIDATES / USERS --}}
            @if(Auth::user()->role == 'candidate')
                @foreach([
                    ['icon' => 'fas fa-briefcase', 'color' => 'primary', 'label' => 'Lowongan Kerja', 'route' => 'candidate.jobs'],
                    ['icon' => 'fas fa-user-tie', 'color' => 'success', 'label' => 'Job Mandiri', 'route' => 'candidate.independent-jobs'],
                    ['icon' => 'fas fa-graduation-cap', 'color' => 'warning', 'label' => 'Pelatihan Saya', 'route' => 'candidate.trainings'],
                    ['icon' => 'fas fa-file-alt', 'color' => 'info', 'label' => 'Dokumen Saya', 'route' => 'candidate.documents'],
                    ['icon' => 'fas fa-file-signature', 'color' => 'secondary', 'label' => 'Lamaran Saya', 'route' => 'candidate.applications'],
                    ['icon' => 'fas fa-user-circle', 'color' => 'danger', 'label' => 'Profil Saya', 'route' => 'candidate.profile']
                ] as $menu)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm hover-shadow transition">
                            <div class="card-body py-4">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                                    <i class="{{ $menu['icon'] }} text-{{ $menu['color'] }} fs-2"></i>
                                </div>
                                <h6 class="card-title text-dark mb-0 fw-bold">{{ $menu['label'] }}</h6>
                            </div>
                        </a>
                    </div>
                @endforeach

            {{-- MENU FOR MITRA AGENCY --}}
            @elseif(Auth::user()->role == 'agency_partner')
                @foreach([
                    ['icon' => 'fas fa-id-card', 'color' => 'primary', 'label' => 'Peserta Masuk', 'route' => 'agency.candidates.index'],
                    ['icon' => 'fas fa-plane-departure', 'color' => 'success', 'label' => 'Peserta Terbang', 'route' => 'agency.candidates.flown'],
                    ['icon' => 'fas fa-tasks', 'color' => 'info', 'label' => 'Peserta Proses', 'route' => 'agency.candidates.process'],
                    ['icon' => 'fas fa-users', 'color' => 'warning', 'label' => 'Total Mitra bergabung', 'route' => 'agency.partners'],
                    ['icon' => 'fas fa-building', 'color' => 'secondary', 'label' => 'Profil Agensi', 'route' => 'agency.profile'],
                    ['icon' => 'fas fa-wallet', 'color' => 'danger', 'label' => 'Keuangan', 'route' => 'agency.finance']
                ] as $menu)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm hover-shadow transition">
                            <div class="card-body py-4">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                                    <i class="{{ $menu['icon'] }} text-{{ $menu['color'] }} fs-2"></i>
                                </div>
                                <h6 class="card-title text-dark mb-0 fw-bold">{{ $menu['label'] }}</h6>
                            </div>
                        </a>
                    </div>
                @endforeach
            
            {{-- DEFAULT FALLBACK --}}
            @else
                 <div class="col-12">
                    <div class="alert alert-info">Menu belum tersedia untuk role ini.</div>
                 </div>
            @endif

        </div>
    </div>
    @endauth

    <!-- Hero Section with Auth CTA -->
    <div class="row g-4 mb-5">
        <!-- Main Hero Section -->
        <div class="col-lg-6">
            <div class="card border-0 text-white overflow-hidden h-100 shadow" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <div class="card-body p-4 position-relative z-1">
                    <h3 cla>Temukan Karir Impian Anda di Luar Negeri</h3>
                    <p class="mb-4 text-light opacity-75">Kami membantu ribuan tenaga kerja Indonesia meraih kesuksesan di berbagai negara.</p>
                    @auth
                        <a href="{{ route('jobs.index') }}" class="btn btn-light text-primary rounded-pill px-4 fw-bold">
                            Lihat Lowongan
                        </a>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-light text-primary rounded-pill px-4 fw-bold">
                                Login untuk Melihat Lowongan
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                                Daftar Sekarang
                            </a>
                        </div>
                    @endauth
                </div>
                <i class="fas fa-globe position-absolute text-white opacity-10" style="font-size: 15rem; right: -3rem; bottom: -4rem;"></i>
            </div>
        </div>

        <!-- Promo Banner -->
        <div class="col-lg-6">
            <div class="card border-0 text-white overflow-hidden h-100 shadow" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body p-4 position-relative z-1">
                    <h3 class="fw-bold mb-3">Siap Memulai Perjalanan Kerja ke Luar Negeri?</h3>
                    <p class="mb-4 text-light opacity-75">Daftarkan diri Anda sekarang untuk mendapatkan pelatihan terbaik dan peluang kerja di berbagai negara.</p>
                    @auth
                        <a href="{{ route('trainings.index') }}" class="btn btn-light text-success rounded-pill px-4 fw-bold me-2">
                            Daftar Pelatihan
                        </a>
                        <button class="btn btn-outline-light rounded-pill px-4 fw-bold">
                            Konsultasi Gratis
                        </button>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('register') }}" class="btn btn-light text-success rounded-pill px-4 fw-bold">
                                Daftar Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                                Login
                            </a>
                        </div>
                    @endauth
                </div>
                <i class="fas fa-plane-departure position-absolute text-white opacity-10" style="font-size: 15rem; right: -3rem; bottom: -4rem;"></i>
            </div>
        </div>
    </div>

    <!-- News Section -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Artikel Terkini</h4>
            <a href="{{ route('articles.index') }}" class="text-decoration-none fw-bold">
                Lihat Semua <i class="fas fa-chevron-right ms-1 small"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach([
                ['title' => 'Peluang Kerja di Jepang Meningkat 20% di 2025',
                'excerpt' => 'Pemerintah Jepang membuka lebih banyak lowongan untuk pekerja asing di berbagai sektor industri...',
                'time' => '2 jam yang lalu',
                'bg' => 'https://images.unsplash.com/photo-1528360983277-13d9b152c6d1?auto=format&fit=crop&q=80&w=300&h=200'],
                ['title' => 'Persiapan Dokumen untuk Visa Kerja Jerman',
                'excerpt' => 'Berikut checklist dokumen yang perlu dipersiapkan untuk mengajukan visa kerja di Jerman...',
                'time' => 'Kemarin',
                'bg' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&q=80&w=300&h=200'],
                ['title' => 'Tips Sukses Interview Kerja di Luar Negeri',
                'excerpt' => 'Pelajari strategi menghadapi interview kerja untuk perusahaan internasional...',
                'time' => '3 hari lalu',
                'bg' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=300&h=200'],
                ['title' => 'Negara dengan Gaji Tertinggi untuk Pekerja Asing',
                'excerpt' => 'Simak daftar negara yang menawarkan gaji menarik untuk pekerja dari luar negeri...',
                'time' => '5 hari lalu',
                'bg' => 'https://images.unsplash.com/photo-1526304640152-d4619684e484?auto=format&fit=crop&q=80&w=300&h=200'],
                ['title' => 'Kursus Bahasa yang Dibutuhkan untuk Bekerja di Eropa',
                'excerpt' => 'Ketahui bahasa asing apa saja yang paling dicari oleh perusahaan Eropa...',
                'time' => '1 minggu lalu',
                'bg' => 'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=300&h=200']
            ] as $news)
                <div class="col-md-6 col-lg-2-4"> <!-- Custom column width if needed, fallback to col-lg-3 or similar -->
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition overflow-hidden">
                        <div class="position-relative" style="height: 150px;">
                            <img src="{{ $news['bg'] }}" alt="{{ $news['title'] }}" class="w-100 h-100 object-fit-cover">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="card-title fw-bold mb-2 text-truncate-2">{{ $news['title'] }}</h6>
                            <p class="card-text text-muted small mb-3 text-truncate-3">{{ $news['excerpt'] }}</p>
                            <div class="d-flex justify-content-between align-items-center small text-muted">
                                <span>{{ $news['time'] }}</span>
                                @auth
                                    <a href="#" class="text-decoration-none">Baca</a>
                                @else
                                    <a href="{{ route('login') }}" onclick="return confirm('Silakan login terlebih dahulu')" class="text-decoration-none">Baca</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Testimonials -->
    <div class="mb-5">
        <h4 class="fw-bold mb-4">Kisah Sukses TKI</h4>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm hover-shadow transition p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Testimonial" class="rounded-circle me-3" width="50" height="50">
                        <div>
                            <h6 class="fw-bold mb-0">Siti Rahayu</h6>
                            <small class="text-muted">Caregiver di Tokyo (2019-sekarang)</small>
                        </div>
                    </div>
                    <p class="text-muted fst-italic mb-0">"Bekerja di Jepang melalui PJTKI ini sangat membantu. Prosesnya jelas dan transparan. Sekarang saya bisa mengirim uang untuk keluarga sekaligus menabung."</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm hover-shadow transition p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Testimonial" class="rounded-circle me-3" width="50" height="50">
                        <div>
                            <h6 class="fw-bold mb-0">Budi Santoso</h6>
                            <small class="text-muted">Operator Pabrik di Osaka (2020-2023)</small>
                        </div>
                    </div>
                    <p class="text-muted fst-italic mb-0">"Pengalaman kerja di Jepang sangat berharga. Selain gaji yang baik, saya juga belajar disiplin dan teknologi baru yang bisa saya terapkan ketika pulang ke Indonesia."</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action for Registration -->
    @guest
    <div class="card border-0 shadow rounded-4 overflow-hidden mb-5 text-center text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body p-5">
            <h3 class="fw-bold mb-3">Bergabunglah dengan Ribuan TKI Sukses</h3>
            <p class="mb-4 text-light opacity-75 mx-auto" style="max-width: 700px;">Daftarkan diri Anda sekarang dan dapatkan akses ke lowongan kerja terbaik, pelatihan khusus, dan konsultasi gratis untuk karir impian Anda di luar negeri.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-light text-primary rounded-pill px-4 fw-bold">
                    <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                    Sudah Punya Akun? Login
                </a>
            </div>
        </div>
    </div>
    @endguest

    <style>
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .transition {
            transition: all .3s ease;
        }
        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .text-truncate-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .object-fit-cover {
            object-fit: cover;
        }
        /* Custom column for 5 items per row on large screens */
        @media (min-width: 992px) {
            .col-lg-2-4 {
                flex: 0 0 auto;
                width: 20%;
            }
        }
    </style>

@endsection
