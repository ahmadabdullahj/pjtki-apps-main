<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Pendaftaran - Aplikasi PJTKI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-option {
            transition: all 0.3s ease;
            border: 2px solid transparent;
            cursor: pointer;
        }
        .card-option:hover {
            transform: translateY(-10px);
            border-color: #667eea;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center text-white mb-5">
                    <h1 class="display-5 fw-bold mb-3">Bergabung dengan Aplikasi PJTKI</h1>
                    <p class="lead">Pilih jenis pendaftaran sesuai dengan kebutuhan Anda</p>
                </div>

                <div class="row g-4">
                    <!-- User Registration Card -->
                    <div class="col-md-6">
                        <div class="card card-option h-100" onclick="window.location.href='{{ route('register.user') }}'">
                            <div class="card-body text-center p-5">
                                <div class="icon-wrapper bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h3 class="card-title mb-3">Pencari Kerja (TKI)</h3>
                                <p class="card-text text-muted mb-4">
                                    Daftar sebagai Tenaga Kerja Indonesia untuk mendapatkan akses ke lowongan kerja di dalam dan luar negeri.
                                </p>
                                <ul class="list-unstyled text-start mb-4">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Akses lowongan kerja terbaru</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Pelatihan dan sertifikasi</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Bimbingan karir</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Pengurusan dokumen kerja</li>
                                </ul>
                                <button class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i> Daftar sebagai TKI
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Mitra Registration Card -->
                    <div class="col-md-6">
                        <div class="card card-option h-100" onclick="window.location.href='{{ route('register.mitra') }}'">
                            <div class="card-body text-center p-5">
                                <div class="icon-wrapper bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <h3 class="card-title mb-3">Mitra Kerja</h3>
                                <p class="card-text text-muted mb-4">
                                    Gabung sebagai mitra resmi: Agensi (P3MI), Lembaga Pelatihan (LPK), atau Sales Partner.
                                </p>
                                <ul class="list-unstyled text-start mb-4">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Agensi:</strong> Publikasi lowongan & kelola TKI</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>LPK:</strong> Manajemen pelatihan & sertifikasi</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Sales:</strong> Pemasaran & rekrutmen kandidat</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Akses dashboard manajemen khusus</li>
                                </ul>
                                <button class="btn btn-success btn-lg">
                                    <i class="fas fa-building me-2"></i> Daftar sebagai Mitra
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <p class="text-white mb-3">Sudah memiliki akun?</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i> Login ke Akun Anda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>