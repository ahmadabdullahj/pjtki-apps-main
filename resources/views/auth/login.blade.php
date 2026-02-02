<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi PJTKI</title>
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

        .login-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .login-header {
            background: linear-gradient(135deg, #2c3e50 0%, #4a6491 100%);
        }

        .login-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .login-logo i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .login-footer {
            background-color: #f8f9fa;
        }

        .user-type-badge {
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 20px;
            margin-left: 5px;
        }

        .badge-admin {
            background: linear-gradient(135deg, #48dbfb 0%, #0abde3 100%);
            color: white;
        }

        .badge-mitra {
            background: linear-gradient(135deg, #1dd1a1 0%, #10ac84 100%);
            color: white;
        }

        .badge-user {
            background: linear-gradient(135deg, #f368e0 0%, #ff9ff3 100%);
            color: white;
        }

        .alert-custom {
            border-left: 4px solid #e74c3c;
        }

        .role-selector {
            margin-bottom: 20px;
        }

        .role-option {
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 10px;
        }

        .role-option:hover {
            border-color: #667eea;
            background-color: #f8f9fa;
        }

        .role-option.active {
            border-color: #667eea;
            background-color: rgba(102, 126, 234, 0.1);
        }

        .role-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="card-header login-header text-white text-center py-4">
                        <div class="login-logo">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="mb-1">Aplikasi PJTKI</h3>
                        <p class="mb-0 text-light opacity-75">Sistem Manajemen Tenaga Kerja Indonesia</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <!-- Flash Messages -->
                        @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show alert-custom" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if(session('status'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i> {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Login Form -->
                        <form method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf

                            <div class="mb-4">
                                <label for="login_input" class="form-label">
                                    <i class="fas fa-user me-2"></i>Email, Username, atau ID
                                </label>
                                <input type="text"
                                    class="form-control form-control-lg @error('login_input') is-invalid @enderror"
                                    id="login_input"
                                    name="login_input"
                                    value="{{ old('login_input') }}"
                                    required
                                    autofocus
                                    placeholder="Masukkan Email, Username, atau ID Anda">
                                @error('login_input')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        required
                                        placeholder="masukkan password Anda">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="checkbox"
                                                class="form-check-input"
                                                id="remember"
                                                name="remember">
                                            <label class="form-check-label" for="remember">Ingat Saya</label>
                                        </div>
                                    </div>
                                    <div class="col-6 text-end">
                                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                                            <i class="fas fa-key me-1"></i>Lupa Password?
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-lg btn-login text-white" id="loginButton">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>
                            </div>

                            <div class="d-grid mb-4">
                                <a href="{{ route('auth.google') }}" class="btn btn-lg btn-danger text-white">
                                    <i class="fab fa-google me-2"></i>Login dengan Google
                                </a>
                            </div>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-3">Belum memiliki akun?</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('register.user') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-user me-2"></i>Daftar sebagai User (Pencari Kerja)
                                </a>
                                <a href="{{ route('register.mitra') }}" class="btn btn-outline-success">
                                    <i class="fas fa-handshake me-2"></i>Daftar sebagai Mitra
                                </a>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Registrasi Admin hanya melalui sistem
                                </small>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer login-footer text-center py-3">
                        <div class="row">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <small class="text-muted">
                                    <i class="fas fa-phone me-1"></i> (021) 1234-5678
                                </small>
                            </div>
                            <div class="col-md-4 mb-2 mb-md-0">
                                <small class="text-muted">
                                    <i class="fas fa-envelope me-1"></i> support@pjtki.id
                                </small>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i> 08:00 - 17:00 WIB
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility 
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Form submission loading state 
        document.getElementById('loginForm').addEventListener('submit', function() {
            const button = document.getElementById('loginButton');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            button.disabled = true;

            // Reset button after 5 seconds if form submission fails 
            setTimeout(() => {
                if (button.disabled) {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            }, 5000);
        });

        // Auto-hide alerts after 5 seconds 
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>

</html>