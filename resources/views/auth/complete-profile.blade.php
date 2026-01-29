@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white py-3">
                    <h3 class="mb-0"><i class="fas fa-user-check me-2"></i>Lengkapi Profil Anda</h3>
                    <p class="mb-0 text-light opacity-75">Lengkapi data profil untuk meningkatkan peluang kerja</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Profil yang lengkap akan meningkatkan peluang Anda mendapatkan pekerjaan. Anda bisa melengkapi profil nanti di menu Profil Saya.
                    </div>

                    <form method="POST" action="{{ route('profile.complete') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Education Section -->
                            <div class="col-md-6 mb-4">
                                <h5 class="mb-3"><i class="fas fa-graduation-cap me-2"></i>Pendidikan Terakhir</h5>
                                
                                <div class="mb-3">
                                    <label for="education_level" class="form-label">Jenjang Pendidikan</label>
                                    <select class="form-select" id="education_level" name="education_level">
                                        <option value="">Pilih Jenjang</option>
                                        <option value="SD">SD</option>
                                        <option value="SMP">SMP</option>
                                        <option value="SMA/SMK">SMA/SMK</option>
                                        <option value="D1/D2/D3">D1/D2/D3</option>
                                        <option value="S1">S1</option>
                                        <option value="S2">S2</option>
                                        <option value="S3">S3</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="education_institution" class="form-label">Nama Institusi</label>
                                    <input type="text" class="form-control" id="education_institution" name="education_institution">
                                </div>

                                <div class="mb-3">
                                    <label for="education_major" class="form-label">Jurusan</label>
                                    <input type="text" class="form-control" id="education_major" name="education_major">
                                </div>

                                <div class="mb-3">
                                    <label for="graduation_year" class="form-label">Tahun Lulus</label>
                                    <input type="number" class="form-control" id="graduation_year" name="graduation_year" min="1950" max="{{ date('Y') }}">
                                </div>
                            </div>

                            <!-- Experience Section -->
                            <div class="col-md-6 mb-4">
                                <h5 class="mb-3"><i class="fas fa-briefcase me-2"></i>Pengalaman Kerja</h5>
                                
                                <div class="mb-3">
                                    <label for="job_title" class="form-label">Posisi/Jabatan</label>
                                    <input type="text" class="form-control" id="job_title" name="job_title">
                                </div>

                                <div class="mb-3">
                                    <label for="company_name" class="form-label">Nama Perusahaan</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name">
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="start_date" class="form-label">Mulai</label>
                                        <input type="month" class="form-control" id="start_date" name="start_date">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="end_date" class="form-label">Selesai</label>
                                        <input type="month" class="form-control" id="end_date" name="end_date">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="job_description" class="form-label">Deskripsi Pekerjaan</label>
                                    <textarea class="form-control" id="job_description" name="job_description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Skills Section -->
                        <div class="mb-4">
                            <h5 class="mb-3"><i class="fas fa-tools me-2"></i>Keterampilan</h5>
                            <div class="mb-3">
                                <label for="skills" class="form-label">Keterampilan (pisahkan dengan koma)</label>
                                <input type="text" class="form-control" id="skills" name="skills" placeholder="Contoh: Microsoft Office, Bahasa Inggris, Welding">
                                <div class="form-text">Masukkan keterampilan yang Anda miliki</div>
                            </div>
                        </div>

                        <!-- Files Section -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <h5 class="mb-3"><i class="fas fa-file-pdf me-2"></i>Upload CV</h5>
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx">
                                    <div class="form-text">Format: PDF, DOC, DOCX (Max: 2MB)</div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h5 class="mb-3"><i class="fas fa-camera me-2"></i>Upload Foto</h5>
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                    <div class="form-text">Format: JPG, PNG (Max: 1MB)</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Nanti Saja
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection