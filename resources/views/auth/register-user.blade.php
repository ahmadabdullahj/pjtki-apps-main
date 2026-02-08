<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar sebagai TKI - Aplikasi PJTKI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Flatpickr for date picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: linear-gradient(135deg, #2c3e50 0%, #4a6491 100%);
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
            background: #667eea;
            color: white;
        }
        .step-title {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .step.active .step-title {
            color: #667eea;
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
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card registration-card">
                    <div class="card-header registration-header text-white text-center py-4">
                        <h2 class="mb-1"><i class="fas fa-user-tie me-2"></i>Pendaftaran TKI</h2>
                        <p class="mb-0 text-light opacity-75">Bergabunglah sebagai Tenaga Kerja Indonesia</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <!-- Google Sign Up -->
                        <div class="text-center mb-4">
                            <a href="{{ route('auth.google') }}" class="btn btn-lg btn-danger text-white w-100">
                                <i class="fab fa-google me-2"></i>Daftar dengan Google
                            </a>
                            <div class="text-center mt-3">
                                <span class="text-muted">atau daftar manual</span>
                            </div>
                        </div>

                        <!-- Step Indicator -->
                        <div class="step-indicator">
                            <div class="step active" id="step1">
                                <div class="step-number">1</div>
                                <div class="step-title">Data Diri</div>
                            </div>
                            <div class="step" id="step2">
                                <div class="step-number">2</div>
                                <div class="step-title">Data Pribadi</div>
                            </div>
                            <div class="step" id="step3">
                                <div class="step-number">3</div>
                                <div class="step-title">Akun</div>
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

                        <form method="POST" action="{{ route('register.user') }}" id="registrationForm" enctype="multipart/form-data">
                            @csrf

                            <!-- Step 1: Personal Data -->
                            <div class="form-section active" id="section1">
                                <h4 class="mb-4 text-primary"><i class="fas fa-id-card me-2"></i>Data Diri</h4>
                                
                                <div class="mb-3">
                                    <label for="avatar" class="form-label">Foto Profil (Opsional)</label>
                                    <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                                    <div class="form-text">Format: JPG, PNG, GIF. Maks: 2MB</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="{{ old('name') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="id_card_number" class="form-label">Nomor KTP *</label>
                                        <input type="text" class="form-control" id="id_card_number" 
                                               name="id_card_number" value="{{ old('id_card_number') }}" required>
                                        <div class="form-text">16 digit nomor KTP</div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="birth_date" class="form-label">Tanggal Lahir *</label>
                                        <input type="text" class="form-control datepicker" id="birth_date" 
                                               name="birth_date" value="{{ old('birth_date') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Jenis Kelamin *</label>
                                        <select class="form-select" id="gender" name="gender" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Alamat Lengkap *</label>
                                    <textarea class="form-control" id="address" name="address" 
                                              rows="3" required>{{ old('address') }}</textarea>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" disabled>Sebelumnya</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(2)">Lanjut <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>

                            <!-- Step 2: Additional Data -->
                            <div class="form-section" id="section2">
                                <h4 class="mb-4 text-primary"><i class="fas fa-user-circle me-2"></i>Data Tambahan</h4>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="passport_number" class="form-label">Nomor Paspor</label>
                                        <input type="text" class="form-control" id="passport_number" 
                                               name="passport_number" value="{{ old('passport_number') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="passport_expiry" class="form-label">Masa Berlaku Paspor</label>
                                        <input type="text" class="form-control datepicker" id="passport_expiry" 
                                               name="passport_expiry" value="{{ old('passport_expiry') }}">
                                    </div>
                                </div>

                                <h5 class="mt-4 mb-3">Kontak Darurat</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="emergency_contact_name" class="form-label">Nama Kontak Darurat</label>
                                        <input type="text" class="form-control" id="emergency_contact_name" 
                                               name="emergency_contact_name" value="{{ old('emergency_contact_name') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="emergency_contact_phone" class="form-label">Telepon Kontak Darurat</label>
                                        <input type="text" class="form-control" id="emergency_contact_phone" 
                                               name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(1)">
                                        <i class="fas fa-arrow-left me-2"></i>Sebelumnya
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                        Lanjut <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Account Data -->
                            <div class="form-section" id="section3">
                                <h4 class="mb-4 text-primary"><i class="fas fa-user-lock me-2"></i>Data Akun</h4>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="{{ old('email') }}" required>
                                        <div class="form-text">Email aktif untuk verifikasi</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon *</label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                               value="{{ old('phone') }}" required>
                                        <div class="form-text">Format: 081234567890</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="referral_code" class="form-label">Kode Referral (Opsional)</label>
                                    <input type="text" class="form-control" id="referral_code" name="referral_code" 
                                           value="{{ old('referral_code', request('ref')) }}" placeholder="Masukkan kode referral jika ada">
                                    <div class="form-text">Jika Anda direferensikan oleh Mitra Sales/Agency/LPK</div>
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
                                            Saya menyetujui <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Syarat dan Ketentuan</a> yang berlaku *
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                        <i class="fas fa-arrow-left me-2"></i>Sebelumnya
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-2"></i>Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">Sudah memiliki akun? 
                                <a href="{{ route('login') }}" class="text-decoration-none">Login di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Terms content -->
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialize date pickers
        flatpickr('.datepicker', {
            dateFormat: 'Y-m-d',
            locale: 'id'
        });

        // Step navigation
        let currentStep = 1;
        
        function showStep(step) {
            // Hide all sections
            document.querySelectorAll('.form-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show current section
            document.getElementById(`section${step}`).classList.add('active');
            
            // Update step indicators
            document.querySelectorAll('.step').forEach((stepEl, index) => {
                if (index + 1 <= step) {
                    stepEl.classList.add('active');
                } else {
                    stepEl.classList.remove('active');
                }
            });
        }

        function nextStep(step) {
            // Validate current step before proceeding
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
                const requiredFields = ['name', 'id_card_number', 'birth_date', 'gender', 'address'];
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
            
            if (!isValid) {
                alert('Harap lengkapi semua field yang wajib diisi.');
            }
            
            return isValid;
        }

        // Real-time validation
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // NIK/KTP Validation (16 digits only)
        const nikInput = document.getElementById('id_card_number');
        if (nikInput) {
            nikInput.addEventListener('input', function(e) {
                // Remove non-numeric characters
                this.value = this.value.replace(/\D/g, '');
                
                // Show/hide validation state
                if (this.value.length !== 16 && this.value.length > 0) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });

            // Prevent form submission if NIK is not 16 digits
            document.getElementById('registrationForm').addEventListener('submit', function(e) {
                if (nikInput.value.length !== 16) {
                    e.preventDefault();
                    nikInput.classList.add('is-invalid');
                    alert('Nomor KTP harus 16 digit angka.');
                    nikInput.focus();
                    
                    // Switch to step 1 if we are not there (though validation usually prevents moving steps, 
                    // this is a safety net for final submission)
                    if(currentStep !== 1) {
                         prevStep(1);
                    }
                }
            });
        }
    </script>
</body>
</html>