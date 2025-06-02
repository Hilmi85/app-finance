<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang_v1.login') }}</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-container {
            min-height: 100vh;
        }
        .login-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>

<div class="container login-container d-flex justify-content-center align-items-center">
    <div class="col-md-5">
        <div class="login-box">
            <h3 class="text-center text-primary mb-4">{{ __('lang_v1.login') }}</h3>

            <form method="POST" action="" id="login-form">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">@lang('lang_v1.username')</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input id="username" type="text" class="form-control" name="username" value="" required autofocus placeholder="@lang('lang_v1.username')">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">@lang('lang_v1.password')</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                        <input id="password" type="password" class="form-control" name="password" required placeholder="@lang('lang_v1.password')">
                    </div>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">@lang('lang_v1.remember_me')</label>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-sign-in-alt"></i> @lang('lang_v1.login')
                    </button>
                </div>

                {{-- Optional: Tambahkan link lupa password --}}
                <div class="text-center">
                    <a href="" class="text-decoration-none">@lang('lang_v1.forgot_password')</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
