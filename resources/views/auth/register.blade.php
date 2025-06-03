<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - Finance App</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #f1f8ff);
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 40px 15px; /* agar tidak mentok di layar kecil */
        }

        .register-container {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h2 {
            color: #0d6efd;
            font-weight: 600;
        }

        .register-header p {
            color: #6c757d;
            margin-top: 5px;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            font-weight: 500;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #084298;
            transform: scale(1.02);
        }

        .form-control {
            border-radius: 10px;
        }

        .form-label i {
            margin-right: 6px;
            color: #0d6efd;
        }

        .form-error {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 4px;
        }

        a {
            color: #0d6efd;
        }

        a:hover {
            text-decoration: underline;
        }

        .divider {
            border-top: 1px solid #dee2e6;
            margin: 30px 0;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="register-header">
            <h2><i class="fas fa-user-plus"></i> Finance App</h2>
            <p>Create a new account</p>
        </div>

        <form method="POST" action="">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label"><i class="fas fa-id-card"></i> Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="username" class="form-label"><i class="fas fa-user"></i> Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username"
                    value="{{ old('username') }}" placeholder="Enter username" required autofocus>
                @error('username')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ old('email') }}" placeholder="Enter your email" required>
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label"><i class="fas fa-lock"></i> Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Create a password" required>
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label"><i class="fas fa-lock"></i> Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                    placeholder="Repeat your password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-user-plus me-1"></i> Register
            </button>

            <div class="divider"></div>

            <div class="text-center">
                <span class="text-muted">Already have an account?</span>
                <a href="/login" class="fw-semibold ms-1">Login</a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
