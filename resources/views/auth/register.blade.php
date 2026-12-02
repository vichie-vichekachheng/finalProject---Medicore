<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | MediCore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #F3F7FA;
            font-family: Arial, sans-serif;
        }

        .register-container {
            max-width: 1100px;
        }

        .left-panel {
            background-color: #123047;
            min-height: 700px;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background-color: #087E8B;
            border-radius: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #087E8B;
            box-shadow: 0 0 0 0.2rem rgba(8, 126, 139, 0.15);
        }

        .register-btn {
            background-color: #087E8B;
            color: white;
            transition: 0.3s;
        }

        .register-btn:hover {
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

        <div class="container register-container">
            <div class="row bg-white rounded-4 shadow-lg overflow-hidden">

                <!-- Left Panel -->
                <div class="col-md-5 left-panel p-5 text-white d-flex flex-column justify-content-between">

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
                                Join Our<br>
                                Healthcare Team.
                            </h1>

                            <p class="text-white-50 lh-lg">
                                Create your staff account to access MediCore's
                                hospital management system and healthcare services.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-shield-check fs-3 text-info"></i>
                            <small class="text-white-50">Your information is securely protected.</small>
                        </div>

                        <p class="text-white-50 small mt-4 mb-0">
                            &copy; {{ date('Y') }} MediCore. All rights reserved.
                        </p>
                    </div>

                </div>

                <!-- Right Panel -->
                <div class="col-md-7 p-4 p-lg-5">

                    <div class="mb-4">
                        <h2 class="fw-bold" style="color: #123047;">Create Account</h2>
                        <p class="text-secondary">Register your information to join our hospital team.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <!-- Full Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Full Name</label>
                                <input
                                    type="text"
                                    class="form-control py-2"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter your full name"
                                    required
                                >

                                @if ($errors->has('name'))
                                    <div class="text-danger small mt-1">{{ $errors->first('name') }}</div>
                                @endif
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input
                                    type="email"
                                    class="form-control py-2"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Enter your email"
                                    required
                                >

                                @if ($errors->has('email'))
                                    <div class="text-danger small mt-1">{{ $errors->first('email') }}</div>
                                @endif
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                <input
                                    type="text"
                                    class="form-control py-2"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter your phone number"
                                    required
                                >

                                @if ($errors->has('phone'))
                                    <div class="text-danger small mt-1">{{ $errors->first('phone') }}</div>
                                @endif
                            </div>

                            <!-- Gender -->
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label fw-semibold">Gender</label>
                                <select class="form-select py-2" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>

                                @if ($errors->has('gender'))
                                    <div class="text-danger small mt-1">{{ $errors->first('gender') }}</div>
                                @endif
                            </div>

                            <!-- Profile Image -->
                            <div class="col-12 mb-3">
                                <label for="image" class="form-label fw-semibold">Profile Image <span class="text-secondary fw-normal">(Optional)</span></label>
                                <input
                                    type="file"
                                    class="form-control py-2"
                                    id="image"
                                    name="image"
                                    accept="image/png,image/jpeg,image/webp"
                                >

                                @if ($errors->has('image'))
                                    <div class="text-danger small mt-1">{{ $errors->first('image') }}</div>
                                @endif
                            </div>

                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input
                                    type="password"
                                    class="form-control py-2"
                                    id="password"
                                    name="password"
                                    placeholder="Create a password"
                                    required
                                    autocomplete="new-password"
                                >

                                @if ($errors->has('password'))
                                    <div class="text-danger small mt-1">{{ $errors->first('password') }}</div>
                                @endif
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                                <input
                                    type="password"
                                    class="form-control py-2"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Confirm your password"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>

                        </div>

                        <!-- Notice -->
                        <div class="alert alert-info small mt-2">
                            <i class="bi bi-info-circle me-2"></i>
                            Your account will remain pending until an administrator reviews and approves your registration.
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn register-btn w-100 py-2 fw-semibold mt-2">
                            <i class="bi bi-person-plus me-2"></i>
                            Create Account
                        </button>

                    </form>

                    <!-- Login Link -->
                    <div class="text-center border-top mt-4 pt-4">
                        <p class="text-secondary small mb-0">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-teal text-decoration-none fw-semibold">
                                Sign In
                            </a>
                        </p>
                    </div>

                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>