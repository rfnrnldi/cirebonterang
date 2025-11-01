{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIG PJU & KWh Meter')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    @stack('styles')

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Navbar styling */
        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            margin: 0 8px;
            padding: 8px 12px !important;
        }

        /* Admin Login Box Styling - Updated for authenticated users */
        .admin-login-box {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 0px;
            margin: 0px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .admin-login-box:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .admin-login {
            color: #fff !important;
            font-weight: 600;
            padding: 8px 12px !important;
            border-radius: 6px;
            margin: 0 !important;
        }

        .admin-login:hover {
            color: #ffc107 !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .admin-login i {
            color: #ffc107;
        }

        .user-avatar-small {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.8rem;
            margin-right: 8px;
        }

        /* Ensure all nav items are aligned */
        .navbar-nav {
            align-items: center;
        }

        .navbar-nav .nav-item {
            display: flex;
            align-items: center;
        }

        /* Notification styling */
        .notification {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
            padding: 12px 16px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateX(400px);
            transition: transform 0.3s ease-in-out;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background-color: #28a745;
        }

        .notification.error {
            background-color: #dc3545;
        }

        .notification.info {
            background-color: #17a2b8;
        }

        .notification.warning {
            background-color: #ffc107;
            color: #212529;
        }

        @media (max-width: 768px) {
            .notification {
                top: 60px;
                right: 10px;
                max-width: calc(100vw - 20px);
            }
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.map') }}">
                <img width="240" height="80" src="{{ asset('assets/logo-dishub.png') }}" alt="">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <!-- You can add public navigation items here -->
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showHelp()">
                            <i class="fas fa-question-circle me-1"></i>Bantuan
                        </a>
                    </li>

                    @auth
                        <!-- Authenticated User Menu -->
                        @if (Auth::user()->isAdmin())
                            <!-- Admin User -->
                            <li class="nav-item">
                                <div class="admin-login-box">
                                    <div class="dropdown">
                                        <a class="nav-link dropdown-toggle admin-login" href="#" id="adminDropdown"
                                            role="button" data-bs-toggle="dropdown">
                                            <div class="user-avatar-small">{{ substr(Auth::user()->name, 0, 1) }}</div>
                                            Admin Panel
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                                </a></li>
                                            <li><a class="dropdown-item" href="{{ route('admin.map.index') }}">
                                                    <i class="fas fa-map me-2"></i>Peta Admin
                                                </a></li>
                                            <li><a class="dropdown-item" href="{{ route('admin.kwh.index') }}">
                                                    <i class="fas fa-bolt me-2"></i>Kelola KWh
                                                </a></li>
                                            <li><a class="dropdown-item" href="{{ route('admin.pju.index') }}">
                                                    <i class="fas fa-lightbulb me-2"></i>Kelola PJU
                                                </a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                    <i class="fas fa-user me-2"></i>Profile
                                                </a></li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @else
                            <!-- Public User -->
                            <li class="nav-item">
                                <div class="admin-login-box">
                                    <div class="dropdown">
                                        <a class="nav-link dropdown-toggle admin-login" href="#" id="userDropdown"
                                            role="button" data-bs-toggle="dropdown">
                                            <div class="user-avatar-small">{{ substr(Auth::user()->name, 0, 1) }}</div>
                                            {{ Auth::user()->name }}
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                    <i class="fas fa-user me-2"></i>Profile
                                                </a></li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif
                    @else
                        <!-- Guest User -->
                        <li class="nav-item">
                            <div class="admin-login-box">
                                <a class="nav-link admin-login" href="#" onclick="showLoginModal()">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </div>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Login Modal - PASTIKAN INI ADA -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-shield me-2"></i>Login Admin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Masukkan email" required autofocus>
                            </div>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="passwordToggle"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="passwordError"></div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <div id="loginErrors" class="alert alert-danger d-none"></div>

                        <!-- Demo credentials info -->
                        <div class="alert alert-info">
                            <small>
                                <strong>Demo Login:</strong><br>
                                Admin: admin@sig.local / admin123<br>
                                Public: public@sig.local / public123
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="loginBtn">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        // Global functions
        function showHelp() {
            alert(
                'Panduan Penggunaan:\n\n' +
                '1. Gunakan filter untuk menyaring data berdasarkan jenis atau wilayah\n' +
                '2. Klik marker di peta untuk melihat detail\n' +
                '3. Gunakan tombol kontrol peta untuk navigasi\n' +
                '4. Data diperbarui secara otomatis setiap 5 menit\n\n' +
                '@auth @if (Auth::user()->isAdmin()) Anda login sebagai Admin, akses fitur lengkap tersedia. @endif @endauth'
            );
        }

        function showNotification(message, type = 'info', duration = 3000) {
            const notification = $(`
                <div class="notification ${type}">
                    <i class="fas fa-info-circle me-2"></i>${message}
                </div>
            `);

            $('body').append(notification);
            setTimeout(() => notification.addClass('show'), 100);
            setTimeout(() => {
                notification.removeClass('show');
                setTimeout(() => notification.remove(), 300);
            }, duration);
        }

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);

        // CSRF Token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Show welcome message for authenticated users
        @auth
        @if (session('success'))
            // Message already shown via session flash
        @else
            $(document).ready(function() {
                @if (Auth::user()->isAdmin())
                    showNotification('Selamat datang, {{ Auth::user()->name }}! Anda memiliki akses admin.',
                        'info', 4000);
                @endif
            });
        @endif
        @endauth
    </script>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-shield me-2"></i>Login Admin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Masukkan email" required autofocus>
                            </div>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="passwordToggle"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="passwordError"></div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <div id="loginErrors" class="alert alert-danger d-none"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="loginBtn">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @stack('scripts')

    <script>
        // Login Modal Functions
        function showLoginModal() {
            $('#loginModal').modal('show');
        }

        function togglePassword() {
            const passwordField = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordToggle.className = 'fas fa-eye-slash';
            } else {
                passwordField.type = 'password';
                passwordToggle.className = 'fas fa-eye';
            }
        }

        // Handle login form submission with AJAX
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const formData = new FormData(this);
            const loginBtn = $('#loginBtn');
            const originalBtnText = loginBtn.html();

            // Clear previous errors
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            $('#loginErrors').addClass('d-none');

            // Show loading state
            loginBtn.html('<i class="fas fa-spinner fa-spin me-1"></i>Memproses...')
                .prop('disabled', true);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    // Success - redirect will be handled by Laravel
                    showNotification('Login berhasil! Mengalihkan...', 'success', 2000);

                    setTimeout(() => {
                        // Let Laravel handle the redirect based on user role
                        window.location.reload();
                    }, 1000);
                },
                error: function(xhr) {
                    loginBtn.html(originalBtnText).prop('disabled', false);

                    if (xhr.status === 422) {
                        // Validation errors
                        const errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            const input = $(`#${field}`);
                            const errorDiv = $(`#${field}Error`);

                            input.addClass('is-invalid');
                            errorDiv.text(messages[0]);
                        });

                        showNotification('Periksa kembali data yang dimasukkan', 'warning', 3000);
                    } else if (xhr.status === 429) {
                        // Too many requests
                        showNotification('Terlalu banyak percobaan login. Coba lagi nanti.', 'error',
                            5000);
                    } else {
                        // Other errors
                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat login';
                        $('#loginErrors').removeClass('d-none').text(message);
                        showNotification(message, 'error', 5000);
                    }
                }
            });
        });

        // Reset form when modal is closed
        $('#loginModal').on('hidden.bs.modal', function() {
            $('#loginForm')[0].reset();
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            $('#loginErrors').addClass('d-none');
            $('#loginBtn').html('<i class="fas fa-sign-in-alt me-1"></i>Login').prop('disabled', false);
        });

        // Show login modal if redirected from login route or if there are auth errors
        @if (session('show_login_modal') ||
                ($errors->any() && !Auth::check()) ||
                request()->get('login') ||
                request()->get('show_login'))
            $(document).ready(function() {
                // Small delay untuk memastikan page fully loaded
                setTimeout(() => {
                    console.log('Showing login modal...'); // Debug log
                    showLoginModal();

                    // If there's an error message, show it in the modal
                    @if (session('error'))
                        $('#loginErrors').removeClass('d-none').text('{{ session('error') }}');
                    @endif
                }, 800); // Increase delay

                @if ($errors->has('email'))
                    $('#email').addClass('is-invalid');
                    $('#emailError').text('{{ $errors->first('email') }}');
                @endif
                @if ($errors->has('password'))
                    $('#password').addClass('is-invalid');
                    $('#passwordError').text('{{ $errors->first('password') }}');
                @endif
            });
        @endif

        // Make showLoginModal globally accessible
        window.showLoginModal = showLoginModal;
    </script>
</body>

</html>
