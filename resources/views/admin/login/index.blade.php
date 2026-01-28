@include('admin.components.loader')

@section('title', 'Admin Login')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Library Management System - Sign In</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <style>
        :root {
            --primary: #04beb3;
            --primary-dark: #039d95;
            --gradient: linear-gradient(135deg, #04beb3 0%, #027c76 100%);
            --glow-color: rgba(4, 190, 179, 0.35);
            --card-bg: #ffffff;
            --text-dark: #212529;
            --text-muted: #6c757d;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: #ffffff;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .split-container {
            min-height: 100vh;
            display: flex;
            flex-direction: row;
        }

        .left-side {
            flex: 1;
            background: url('https://thumbs.dreamstime.com/b/depicts-allwhite-modern-library-interior-filled-shelves-packed-books-large-skylight-floods-space-natural-384658265.jpg') center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
        }

        .left-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.25);
            border-radius: inherit;
        }

        .left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.75);
            border-radius: 1rem;
            backdrop-filter: blur(6px);
        }

        .right-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            background: #ffffff;
        }

        .login-card {
            position: relative;
            width: 100%;
            max-width: 440px;
            border-radius: 1.4rem;
            background: var(--card-bg);
            overflow: hidden;
            padding: 2px;
            transition: all 0.35s ease;
            box-shadow:
                0 4px 12px rgba(0, 0, 0, 0.08),
                0 8px 24px rgba(0, 0, 0, 0.06),
                0 16px 40px rgba(4, 190, 179, 0.10);
        }

        .login-card:hover,
        .login-card:focus-within {
            transform: translateY(-3px);
            box-shadow:
                0 6px 16px rgba(0, 0, 0, 0.10),
                0 12px 32px rgba(0, 0, 0, 0.08),
                0 24px 56px rgba(4, 190, 179, 0.15);
        }

        .login-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 1.4rem;
            padding: 2px;
            background: var(--gradient);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            z-index: -1;
        }

        .login-card::after {
            content: '';
            position: absolute;
            inset: -6px;
            background: var(--gradient);
            filter: blur(12px);
            opacity: 0.2;
            border-radius: 2rem;
            z-index: -2;
            transition: opacity 0.4s ease;
        }

        .login-card:hover::after,
        .login-card:focus-within::after {
            opacity: 0.45;
        }

        .inner-content {
            position: relative;
            z-index: 1;
            border-radius: 1.3rem;
            background: #ffffff;
            padding: 2.5rem 2rem;
        }

        .form-control {
            background: #ffffff;
            border: 1px solid #dee2e6;
            color: var(--text-dark);
            border-radius: 0.8rem;
            padding: 0.8rem 1.1rem;
            transition: all 0.25s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(4, 190, 179, 0.18);
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-left: none;
            color: var(--text-muted);
            cursor: pointer;
            border-radius: 0 0.8rem 0.8rem 0;
        }

        .btn-primary {
            background: var(--gradient);
            border: none;
            border-radius: 0.9rem;
            padding: 0.85rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px var(--glow-color);
        }

        .btn-primary:disabled {
            opacity: 0.85;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .link-primary:hover {
            color: var(--primary-dark) !important;
        }

        @media (max-width: 991px) {
            .split-container {
                flex-direction: column;
            }

            .left-side {
                min-height: 45vh;
            }

            .right-side {
                padding: 2.5rem 1.5rem;
            }
        }

        @media (max-width: 576px) {

            .login-card,
            .inner-content {
                border-radius: 1.1rem;
            }

            h4 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="split-container">
        <!-- Left Side - Library Image -->
        <div class="left-side">
            <div class="left-overlay"></div>
            <div class="left-content">
                <i class="bi bi-bookshelf display-1 mb-3 d-block text-primary"></i>
                <h2 class="fw-bold mb-3">Library Management System</h2>
                <p class="lead text-muted fs-5">Manage books, members & issues with ease</p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="right-side">
            <div class="login-card">
                <div class="inner-content">
                    <h4 class="text-center fw-bold mb-4" style="color: var(--text-dark);">Admin / Librarian Login</h4>

                    <form id="adminLoginForm">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-medium">Username</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                placeholder="admin@gmail.com" value="{{ old('email') }}" required autofocus>
                            <div class="invalid-feedback email_error" style="display:none;"></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-medium">Password</label>
                            <div class="input-group">
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" id="passwordInput"
                                    placeholder="Enter your password" required>
                                <span class="input-group-text" id="togglePassword">
                                    <i class="bi bi-eye-fill" id="eyeIcon"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback password_error" style="display:none;"></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted small" for="remember">Remember me</label>
                            </div>
                            <a href="#" class="small text-decoration-none text-primary">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-semibold" id="loginBtn">
                            Sign In to Dashboard
                        </button>

                        <!-- Messages -->
                        <div class="mt-3 alert alert-danger general_error" style="display:none;"></div>
                        <div class="mt-3 alert alert-success general_success" style="display:none;"></div>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">© 2026 Library Management System</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword?.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('bi-eye-fill');
            eyeIcon.classList.toggle('bi-eye-slash-fill');
        });
        $(document).ready(function () {

            $('#adminLoginForm').on('submit', function (e) {
                e.preventDefault();
                $('.invalid-feedback').hide().text('');
                $('.general_error, .general_success').hide();

                const formData = new FormData(this);
                const $btn = $('#loginBtn');
                const originalButtonHTML = $btn.html().trim();
                $btn.prop('disabled', true)
                    .html(`
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Signing in...
            `);
                if (typeof showLoader === 'function') showLoader();

                $.ajax({
                    url: "{{ route('admin.login.submit') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            $('.general_success')
                                .text(response.message || 'Login successful! Redirecting...')
                                .show();
                            $btn.removeClass('btn-primary').addClass('btn-success')
                                .html(`
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Redirecting...
                        `);

                            setTimeout(() => {
                                window.location.href = response.redirect || '/admin' || '/admin/dashboard';
                            }, 1200);
                        }
                    },
                    error: function (xhr) {
                        const res = xhr.responseJSON || {};

                        if (res.errors) {
                            $.each(res.errors, function (field, messages) {
                                const errorDiv = $('.' + field + '_error');
                                errorDiv.text(messages[0]).show();
                                $('input[name="' + field + '"]').addClass('is-invalid');
                            });
                        } else {
                            $('.general_error')
                                .text(res.message || 'Invalid email or password. Please try again.')
                                .show();
                        }
                    },
                    complete: function () {
                        if (!$btn.hasClass('btn-success')) {
                            $btn.prop('disabled', false)
                                .html(originalButtonHTML);
                        }
                        if (typeof hideLoader === 'function') hideLoader();
                    }
                });
            });
        });
    </script>

</body>

</html>