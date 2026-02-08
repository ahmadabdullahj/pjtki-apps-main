<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar sebagai Mitra - Aplikasi PJTKI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .registration-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .registration-header {
            background: linear-gradient(135deg, #1d4e48 0%, #2980b9 100%);
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .step {
            text-align: center;
            flex: 1;
            position: relative;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
        }
        .step.active .step-number {
            background: #11998e;
            color: white;
        }
        .step-title {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .step.active .step-title {
            color: #11998e;
            font-weight: bold;
        }
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e9ecef;
            z-index: -1;
        }
        .form-section {
            display: none;
        }
        .form-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .mitra-option {
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #e9ecef;
        }
        .mitra-option:hover, .mitra-option.selected {
            border-color: #11998e;
            background-color: rgba(17, 153, 142, 0.05);
        }
        .mitra-icon {
            font-size: 2.5rem;
            color: #11998e;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card registration-card">
                    <div class="card-header registration-header text-white text-center py-4">
                        <h2 class="mb-1"><i class="fas fa-handshake me-2"></i>Pendaftaran Mitra</h2>
                        <p class="mb-0 text-light opacity-75">Gabung sebagai Agensi atau Lembaga Pelatihan</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <!-- Step Indicator -->
                        <div class="step-indicator">
                            <div class="step active" id="step1">
                                <div class="step-number">1</div>
                                <div class="step-title">Jenis Mitra</div>
                            </div>
                            <div class="step" id="step2">
                                <div class="step-number">2</div>
                                <div class="step-title">Profil Perusahaan</div>
                            </div>
                            <div class="step" id="step3">
                                <div class="step-number">3</div>
                                <div class="step-title">Akun Penanggung Jawab</div>
                            </div>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h5><i class="fas fa-exclamation-triangle me-2"></i>Terjadi kesalahan:</h5>
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.mitra') }}" id="registrationForm" enctype="multipart/form-data">
                            @csrf

                            <!-- Step 1: Mitra Type -->
                            <div class="form-section active" id="section1">
                                <h4 class="mb-4 text-success"><i class="fas fa-shapes me-2"></i>Pilih Jenis Kemitraan</h4>
                                
                                <div class="row g-4 justify-content-center">
                                    <div class="col-md-4">
                                        <div class="card h-100 mitra-option p-4 text-center" onclick="selectMitra('agency')">
                                            <div class="mitra-icon">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <h5>Agensi (P3MI)</h5>
                                            <p class="text-muted small">Untuk perusahaan penyalur tenaga kerja ke luar negeri.</p>
                                            <input type="radio" name="mitra_type" value="agency" class="d-none" id="type_agency" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card h-100 mitra-option p-4 text-center" onclick="selectMitra('training')">
                                            <div class="mitra-icon">
                                                <i class="fas fa-graduation-cap"></i>
                                            </div>
                                            <h5>Lembaga Pelatihan (LPK)</h5>
                                            <p class="text-muted small">Untuk lembaga yang menyediakan pelatihan kerja dan bahasa.</p>
                                            <input type="radio" name="mitra_type" value="training" class="d-none" id="type_training">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card h-100 mitra-option p-4 text-center" onclick="selectMitra('sales')">
                                            <div class="mitra-icon">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <h5>Mitra Sales</h5>
                                            <p class="text-muted small">Untuk agen individu/perusahaan yang mereferensikan kandidat.</p>
                                            <input type="radio" name="mitra_type" value="sales" class="d-none" id="type_sales">
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-5">
                                    <button type="button" class="btn btn-success" onclick="nextStep(2)">Lanjut <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>

                            <!-- Step 2: Company Profile -->
                            <div class="form-section" id="section2">
                                <h4 class="mb-4 text-success"><i class="fas fa-building me-2"></i>Profil Perusahaan</h4>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="company_name" class="form-label">Nama Perusahaan/Lembaga *</label>
                                        <input type="text" class="form-control" id="company_name" name="company_name" 
                                               value="{{ old('company_name') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="license_number" class="form-label">Nomor Izin/SIP *</label>
                                        <input type="text" class="form-control" id="license_number" 
                                               name="license_number" value="{{ old('license_number') }}" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="logo" class="form-label">Logo Perusahaan (Opsional)</label>
                                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                    <div class="form-text">Format: JPG, PNG, GIF. Maks: 2MB</div>
                                </div>

                                <div class="mb-3">
                                    <label for="referral_code" class="form-label">Kode Referral (Opsional)</label>
                                    <input type="text" class="form-control" id="referral_code" name="referral_code" 
                                           value="{{ old('referral_code', request('ref')) }}" placeholder="Masukkan kode referral jika ada">
                                    <div class="form-text">Jika Anda direferensikan oleh Mitra Sales/Agency/LPK</div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Alamat Kantor Lengkap *</label>
                                    <textarea class="form-control" id="address" name="address" 
                                              rows="3" required>{{ old('address') }}</textarea>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(1)">
                                        <i class="fas fa-arrow-left me-2"></i>Sebelumnya
                                    </button>
                                    <button type="button" class="btn btn-success" onclick="nextStep(3)">
                                        Lanjut <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Account Data -->
                            <div class="form-section" id="section3">
                                <h4 class="mb-4 text-success"><i class="fas fa-user-shield me-2"></i>Akun Penanggung Jawab</h4>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap PIC *</label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="{{ old('name') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon/WA *</label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                               value="{{ old('phone') }}" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Perusahaan *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="{{ old('email') }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Password *</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <div class="form-text">Minimal 8 karakter</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                                        <input type="password" class="form-control" id="password_confirmation" 
                                               name="password_confirmation" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agree_terms" 
                                               name="agree_terms" required>
                                        <label class="form-check-label" for="agree_terms">
                                            Saya menyatakan data yang diisi adalah benar dan menyetujui Syarat & Ketentuan *
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                        <i class="fas fa-arrow-left me-2"></i>Sebelumnya
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-2"></i>Daftar Mitra
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">Sudah menjadi mitra? 
                                <a href="{{ route('login') }}" class="text-decoration-none text-success fw-bold">Login Mitra</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectMitra(type) {
            document.querySelectorAll('.mitra-option').forEach(el => el.classList.remove('selected'));
            document.querySelectorAll('input[name="mitra_type"]').forEach(el => el.checked = false);
            
            document.getElementById('type_' + type).checked = true;
            event.currentTarget.classList.add('selected');
        }

        // Step navigation
        let currentStep = 1;
        
        function showStep(step) {
            document.querySelectorAll('.form-section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(`section${step}`).classList.add('active');
            
            document.querySelectorAll('.step').forEach((stepEl, index) => {
                if (index + 1 <= step) {
                    stepEl.classList.add('active');
                } else {
                    stepEl.classList.remove('active');
                }
            });
        }

        function nextStep(step) {
            if (validateStep(currentStep)) {
                currentStep = step;
                showStep(currentStep);
            }
        }

        function prevStep(step) {
            currentStep = step;
            showStep(currentStep);
        }

        function validateStep(step) {
            let isValid = true;
            
            if (step === 1) {
                if (!document.querySelector('input[name="mitra_type"]:checked')) {
                    alert('Silakan pilih jenis kemitraan terlebih dahulu.');
                    isValid = false;
                }
            } else if (step === 2) {
                let requiredFields = ['company_name', 'address'];
                
                // License number is required for agency and training, but optional for sales
                const mitraType = document.querySelector('input[name="mitra_type"]:checked').value;
                if (mitraType !== 'sales') {
                    requiredFields.push('license_number');
                }

                requiredFields.forEach(field => {
                    const element = document.getElementById(field);
                    if (!element.value.trim()) {
                        element.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        element.classList.remove('is-invalid');
                    }
                });
            }
            
            return isValid;
        }
    </script>
</body>
</html>
