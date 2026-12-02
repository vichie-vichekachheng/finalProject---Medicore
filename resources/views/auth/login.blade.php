<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MediCore</title>
    <link rel="icon" href="{{ asset('logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #F3F7FA;
            font-family: Arial, sans-serif;
        }

        .login-container {
            max-width: 1050px;
        }

        .left-panel {
            background-color: #123047;
            min-height: 580px;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background-color: #087E8B;
            border-radius: 12px;
        }

        .form-control:focus {
            border-color: #087E8B;
            box-shadow: 0 0 0 0.2rem rgba(8, 126, 139, 0.15);
        }

        .login-btn {
            background-color: #087E8B;
            color: white;
            transition: 0.3s;
        }

        .login-btn:hover {
            background-color: #066773;
            color: white;
        }

        .text-teal {
            color: #087E8B;
        }

        @media (max-width: 767px) {
            .left-panel {
                min-height: 350px;
            }
        }
    </style>
</head>

<body>

    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">

        <div class="container login-container">
            <div class="row bg-white rounded-4 shadow-lg overflow-hidden">

                <!-- Left Panel -->
                <div class="col-md-6 left-panel p-5 text-white d-flex flex-column justify-content-between">

                    <div>
                        <div class="d-flex align-items-center gap-3 mb-5">
                            <div class="brand-icon d-flex align-items-center justify-content-center">
                                <i class="bi bi-heart-pulse-fill fs-3"></i>
                            </div>

                            <div>
                                <h3 class="fw-bold mb-0">MediCore</h3>
                                <small class="text-white-50">HOSPITAL MANAGEMENT</small>
                            </div>
                        </div>

                        <div class="mt-5">
                            <h1 class="fw-bold display-5 mb-4">
                                Your Health,<br>
                                Our Priority.
                            </h1>

                            <p class="text-white-50 lh-lg">
                                A smarter way to manage hospital operations,
                                patient information, appointments, and medical records.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-shield-check fs-3 text-info"></i>
                            <small class="text-white-50">Secure access for authorized hospital staff</small>
                        </div>

                        <p class="text-white-50 small mt-4 mb-0">
                            &copy; {{ date('Y') }} MediCore. All rights reserved.
                        </p>
                    </div>

                </div>

                <!-- Right Panel -->
                <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">

                    <div class="mb-4">
                        <h2 class="fw-bold" style="color: #123047;">Welcome Back</h2>
                        <p class="text-secondary">Sign in to access your hospital dashboard.</p>
                    </div>

                    <!-- Success Message -->
                    @if (session('reg_success'))
                        <div class="alert alert-success">
                            {{ session('reg_success') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email Address</label>

                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-envelope text-secondary"></i>
                                </span>

                                <input
                                    type="email"
                                    class="form-control py-2"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Enter your email address"
                                    required
                                    autofocus
                                    autocomplete="username"
                                >
                            </div>

                            @if ($errors->has('email'))
                                <div class="text-danger small mt-2">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>

                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-lock text-secondary"></i>
                                </span>

                                <input
                                    type="password"
                                    class="form-control py-2"
                                    id="password"
                                    name="password"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >
                            </div>

                            @if ($errors->has('password'))
                                <div class="text-danger small mt-2">
                                    {{ $errors->first('password') }}
                                </div>
                            @endif
                        </div>

                        <!-- Remember Me -->
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="remember_me"
                                    name="remember"
                                >
                                <label class="form-check-label text-secondary small" for="remember_me">
                                    Remember me
                                </label>
                            </div>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold text-teal">
                                    Forgot password?
                                </a>
                            @endif

                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn login-btn w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Sign In
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>