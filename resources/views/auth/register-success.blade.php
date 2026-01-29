<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil - Aplikasi PJTKI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-check-circle text-success fa-3x"></i>
                            </div>
                        </div>
                        
                        <h2 class="mb-3">Registrasi Berhasil!</h2>
                        
                        <div class="alert alert-info text-start mb-4">
                            <h5><i class="fas fa-clock me-2"></i>Status Pendaftaran: <span class="badge bg-warning">Menunggu Verifikasi</span></h5>
                            <p class="mb-0 mt-2">
                                Pendaftaran akun mitra Anda telah berhasil. Saat ini akun Anda dalam status <strong>"Menunggu Verifikasi"</strong> oleh administrator kami.
                            </p>
                        </div>
                        
                        <div class="text-start mb-4">
                            <h5 class="mb-3"><i class="fas fa-list-check me-2"></i>Proses Selanjutnya:</h5>
                            <ol class="ps-3">
                                <li class="mb-2">Tim admin akan memverifikasi data perusahaan dan dokumen Anda</li>
                                <li class="mb-2">Proses verifikasi biasanya memakan waktu 1-3 hari kerja</li>
                                <li class="mb-2">Setelah diverifikasi, Anda akan menerima email konfirmasi</li>
                                <li>Anda dapat login dan mengakses dashboard mitra</li>
                            </ol>
                        </div>
                        
                        <div class="alert alert-light border text-start mb-4">
                            <h6><i class="fas fa-envelope me-2"></i>Informasi Kontak:</h6>
                            <p class="mb-0">
                                Jika dalam 3 hari kerja belum menerima konfirmasi, silakan hubungi kami di:<br>
                                <strong>Email:</strong> admin@pjtki.com<br>
                                <strong>Telepon:</strong> 021-12345678
                            </p>
                        </div>
                        
                        <div class="d-grid gap-2 col-md-8 mx-auto">
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Login ke Sistem
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-2"></i>Kembali ke Halaman Utama
                            </a>
                        </div>
                        
                        <div class="mt-4 text-muted">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Anda dapat mencoba login, namun akses penuh akan diberikan setelah verifikasi admin.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>