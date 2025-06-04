<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - Finance App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #7dbb8f, #c3cfe2);
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
           background: #f8fafc; 
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s ease;
        }

        .register-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.18);
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
            color: #2e2e2e;
        }

        .register-header h2 {
            font-weight: 700;
            font-size: 1.9rem;
            margin-bottom: 0.25rem;
            color: #2a7f62;
        }

        .register-header p {
            color: #555;
            font-size: 1rem;
        }

        label {
            color: #444;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            border-radius: 12px;
            border: 1.8px solid #d1d5db;
            padding: 12px 15px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #2a7f62;
            box-shadow: 0 0 8px rgba(42, 127, 98, 0.4);
            outline: none;
        }

        .form-error {
            color: #d93025;
            font-size: 0.875em;
            margin-top: 6px;
        }

        .btn-primary {
            background-color: #2a7f62;
            border-color: #2a7f62;
            font-weight: 600;
            padding: 12px 0;
            font-size: 1.1rem;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(42, 127, 98, 0.35);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #24684f;
            border-color: #24684f;
            box-shadow: 0 6px 16px rgba(36, 104, 79, 0.55);
        }

        a {
            color: #2a7f62;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        a:hover {
            color: #1e5742;
            text-decoration: underline;
        }

        hr {
            border-top: 1px solid #e0e0e0;
        }

        .text-muted {
            color: #888 !important;
        }

        /* Responsive tweak */
        @media (max-width: 480px) {
            .register-container {
                padding: 30px 25px;
                max-width: 100%;
                margin: 0 15px;
            }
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
                <label for="username"><i class="fas fa-user"></i> Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Choose a username" required autofocus />
                @error('username')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email"><i class="fas fa-envelope"></i> Email address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required />
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Create a password" required />
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation"><i class="fas fa-lock"></i> Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required />
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-user-plus me-1"></i> Register
            </button>

            <hr class="my-4" />

            <div class="text-center">
                <span class="text-muted">Already have an account?</span>
                <a href="/login" class="fw-semibold text-decoration-none ms-1">
                    Login here
                </a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
