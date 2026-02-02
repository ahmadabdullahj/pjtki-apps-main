@extends('layouts.landing')

@section('title', 'Profil Saya')

@section('content')
    <div class="row">
        <!-- Sidebar Navigation (Sticky) -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1000;">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush rounded-3">
                        <a href="#personal-info" class="list-group-item list-group-item-action py-3 active" data-bs-toggle="list">
                            <i class="fas fa-user-circle me-2"></i> Informasi Pribadi
                        </a>
                        <a href="#skills" class="list-group-item list-group-item-action py-3" data-bs-toggle="list">
                            <i class="fas fa-tools me-2"></i> Keahlian & Dokumen
                        </a>
                        <a href="#experience" class="list-group-item list-group-item-action py-3" data-bs-toggle="list">
                            <i class="fas fa-briefcase me-2"></i> Pengalaman Kerja
                        </a>
                        <a href="#education" class="list-group-item list-group-item-action py-3" data-bs-toggle="list">
                            <i class="fas fa-graduation-cap me-2"></i> Pendidikan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Profil Saya</h2>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-download me-2"></i> Unduh CV
                </button>
            </div>

            <!-- Profile Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row align-items-center gap-4">
                        <div class="position-relative">
                            @if($user->profile && $user->profile->avatar)
                                <img src="{{ asset('storage/' . $user->profile->avatar) }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover" width="120" height="120">
                            @else
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center text-primary fw-bold fs-1" style="width: 120px; height: 120px;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                            <button class="btn btn-sm btn-light position-absolute bottom-0 end-0 rounded-circle shadow-sm border" title="Ubah Foto" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="fas fa-camera text-secondary"></i>
                            </button>
                        </div>
                        <div class="text-center text-md-start flex-grow-1">
                            <h3 class="fw-bold mb-1">{{ $user->name }}</h3>
                            <p class="text-muted mb-2"><i class="fas fa-envelope me-1"></i> {{ $user->email }}</p>
                            <p class="mb-3">{{ $user->profile->bio ?? 'Belum ada bio singkat. Tambahkan untuk menarik perhatian rekruter.' }}</p>
                            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> Akun Terverifikasi
                                </span>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                    <i class="fas fa-briefcase me-1"></i> Siap Bekerja
                                </span>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-1"></i> Edit Profil
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sections -->
            <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example" tabindex="0">
                
                <!-- Personal Info -->
                <div id="personal-info" class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-user text-primary me-2"></i> Informasi Pribadi</h5>
                            <button class="btn btn-sm btn-light text-primary" data-bs-toggle="modal" data-bs-target="#editPersonalInfoModal">
                                <i class="fas fa-pen"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted small mb-1">Nomor Telepon</label>
                                <p class="fw-medium mb-0">{{ $user->profile->phone ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small mb-1">Nomor Identitas (KTP/Paspor)</label>
                                <p class="fw-medium mb-0">{{ $user->profile->identity_no ?? '-' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="text-muted small mb-1">Alamat Lengkap</label>
                                <p class="fw-medium mb-0">{{ $user->profile->address ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small mb-1">Tanggal Bergabung</label>
                                <p class="fw-medium mb-0">{{ $user->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skills & Documents -->
                <div id="skills" class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-tools text-warning me-2"></i> Keahlian & Preferensi</h5>
                            <button class="btn btn-sm btn-light text-primary" data-bs-toggle="modal" data-bs-target="#editSkillsModal">
                                <i class="fas fa-pen"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Keahlian (Skills)</h6>
                            @if($candidateDetail && $candidateDetail->skills)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($candidateDetail->skills as $skill)
                                        <span class="badge bg-light text-dark border px-3 py-2">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted fst-italic">Belum ada data keahlian.</p>
                            @endif
                        </div>
                        <div>
                            <h6 class="fw-bold mb-3">Negara Tujuan Preferensi</h6>
                            @if($candidateDetail && $candidateDetail->preferred_countries)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($candidateDetail->preferred_countries as $country)
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                            <i class="fas fa-globe me-1"></i> {{ $country }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted fst-italic">Belum ada preferensi negara.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Experience -->
                <div id="experience" class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-briefcase text-success me-2"></i> Pengalaman Kerja</h5>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addExperienceModal">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($experiences->count() > 0)
                            <div class="timeline">
                                @foreach($experiences as $exp)
                                    <div class="d-flex gap-3 mb-4">
                                        <div class="flex-shrink-0 mt-1">
                                            <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center text-success" style="width: 40px; height: 40px;">
                                                <i class="fas fa-building"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 border-bottom pb-4">
                                            <div class="d-flex justify-content-between mb-1">
                                                <h6 class="fw-bold mb-0">{{ $exp->title }}</h6>
                                                <div class="dropdown">
                                                    <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                                        <li><a class="dropdown-item text-danger" href="#">Hapus</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <p class="fw-medium text-dark mb-1">{{ $exp->company }} <span class="text-muted mx-1">•</span> <span class="text-muted small">{{ $exp->location }}</span></p>
                                            <p class="text-muted small mb-2">
                                                {{ \Carbon\Carbon::parse($exp->start_date)->format('M Y') }} - 
                                                {{ $exp->is_current ? 'Sekarang' : ($exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : 'Sekarang') }}
                                            </p>
                                            <p class="text-secondary small mb-0">{{ $exp->description }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="No Experience" width="60" class="opacity-25 mb-3">
                                <p class="text-muted">Belum ada pengalaman kerja yang ditambahkan.</p>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addExperienceModal">Tambah Pengalaman</button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Education -->
                <div id="education" class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-graduation-cap text-info me-2"></i> Pendidikan</h5>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addEducationModal">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($educations->count() > 0)
                            @foreach($educations as $edu)
                                <div class="d-flex gap-3 mb-4">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center text-info" style="width: 40px; height: 40px;">
                                            <i class="fas fa-university"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 border-bottom pb-4">
                                        <div class="d-flex justify-content-between mb-1">
                                            <h6 class="fw-bold mb-0">{{ $edu->institution }}</h6>
                                            <div class="dropdown">
                                                <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item text-danger" href="#">Hapus</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="fw-medium text-dark mb-1">{{ $edu->degree }} - {{ $edu->field_of_study }}</p>
                                        <p class="text-muted small mb-0">
                                            {{ \Carbon\Carbon::parse($edu->start_date)->format('Y') }} - 
                                            {{ $edu->end_date ? \Carbon\Carbon::parse($edu->end_date)->format('Y') : 'Sekarang' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <img src="https://cdn-icons-png.flaticon.com/512/2997/2997324.png" alt="No Education" width="60" class="opacity-25 mb-3">
                                <p class="text-muted">Belum ada riwayat pendidikan yang ditambahkan.</p>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addEducationModal">Tambah Pendidikan</button>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

<!-- Modals (Placeholders for CRUD functionality) -->

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('candidate.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" class="form-control" name="avatar">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bio Singkat</label>
                        <textarea class="form-control" name="bio" rows="2">{{ $user->profile->bio ?? '' }}</textarea>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" name="phone" value="{{ $user->profile->phone ?? $user->phone }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="address" rows="3">{{ $user->profile->address ?? '' }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Personal Info Modal -->
<div class="modal fade" id="editPersonalInfoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Informasi Pribadi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('candidate.profile.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="name" value="{{ $user->name }}">
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" name="phone" value="{{ $user->profile->phone ?? $user->phone }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Identitas (KTP/Paspor)</label>
                        <input type="text" class="form-control" name="identity_no" value="{{ $user->profile->identity_no ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="address" rows="3">{{ $user->profile->address ?? '' }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Experience Modal -->
<div class="modal fade" id="addExperienceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengalaman Kerja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Posisi / Jabatan</label>
                        <input type="text" class="form-control" placeholder="Contoh: Staff Gudang">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Perusahaan</label>
                        <input type="text" class="form-control" placeholder="Nama Perusahaan">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Mulai</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Selesai</label>
                            <input type="date" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Education Modal -->
<div class="modal fade" id="addEducationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pendidikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nama Institusi / Sekolah</label>
                        <input type="text" class="form-control" placeholder="Contoh: SMK Negeri 1 Jakarta">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" class="form-control" placeholder="Contoh: Teknik Mesin">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenjang</label>
                        <select class="form-select">
                            <option>SD</option>
                            <option>SMP</option>
                            <option>SMA/SMK</option>
                            <option>Diploma</option>
                            <option>Sarjana</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Smooth scrolling offset for sticky header */
    html {
        scroll-padding-top: 100px;
    }
    
    .list-group-item.active {
        background-color: transparent;
        color: var(--bs-primary);
        font-weight: bold;
        border-color: transparent;
        border-left: 3px solid var(--bs-primary);
    }
    
    .list-group-item {
        border: none;
        border-left: 3px solid transparent;
        color: #6c757d;
        transition: all 0.2s;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        color: var(--bs-primary);
    }
</style>

<script>
    // Simple script to handle active state on scroll
    document.addEventListener('DOMContentLoaded', function() {
        var triggerTabList = [].slice.call(document.querySelectorAll('.list-group-item'))
        triggerTabList.forEach(function (triggerEl) {
            triggerEl.addEventListener('click', function (event) {
                event.preventDefault()
                // Scroll to target
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if(targetElement){
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
                
                // Update active class
                triggerTabList.forEach(el => el.classList.remove('active'));
                this.classList.add('active');
            })
        })
    });
</script>
@endsection