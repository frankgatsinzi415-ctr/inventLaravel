<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Permission System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1f2937 0%, #0f172a 100%);
        }
        .login-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
        }
        .login-banner {
            background: linear-gradient(160deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            border-radius: 18px 0 0 18px;
        }
        .form-control,
        .form-check-input {
            border-color: #cbd5e1;
        }
        .form-control:focus,
        .form-check-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.15);
        }
        @media (max-width: 767.98px) {
            .login-banner {
                border-radius: 18px 18px 0 0;
            }
        }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="card login-card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5 login-banner d-flex flex-column justify-content-center p-5">
                            <p class="text-uppercase small fw-semibold mb-2">Student Permission System</p>
                            <h1 class="display-6 fw-bold mb-3">Welcome back</h1>
                            <p class="mb-0 text-white-50">
                                Sign in to manage students, staff, and permission requests from one place.
                            </p>
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4 p-md-5">
                                <div class="mb-4">
                                    <h2 class="h3 mb-1">Login</h2>
                                    <p class="text-muted mb-0">Use your existing account to access the dashboard.</p>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login.attempt') }}">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email address</label>
                                        <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}"
                                            required
                                            autofocus
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            required
                                        >
                                    </div>

                                    <div class="form-check mb-4">
                                        <input
                                            type="checkbox"
                                            name="remember"
                                            id="remember"
                                            class="form-check-input"
                                            value="1"
                                            @checked(old('remember'))
                                        >
                                        <label for="remember" class="form-check-label">Keep me signed in</label>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100 py-2">Sign in</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
