<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rockliz Solution CRM</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>

    <div class="login-card">
        <div class="login-brand">
            <div class="login-logo">R</div>
            <h1 class="login-title">Rockliz Solution CRM</h1>
            <p class="login-subtitle">Sign in to access your agency workspace</p>
        </div>

        @if($errors->any())
            <div class="login-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-icon-wrap">
                    <i class="fa-regular fa-envelope left-icon"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control"
                        placeholder="admin@rockliz.com" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="passwordInput">Password</label>
                <div class="input-icon-wrap">
                    <i class="fa-solid fa-lock left-icon"></i>
                    <input type="password" id="passwordInput" name="password" class="form-control"
                        placeholder="Enter your password" required>
                    <button type="button" class="toggle-pass-btn" id="togglePasswordBtn" title="Show / Hide Password"
                        aria-label="Show or hide password">
                        <i class="fa-regular fa-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="login-remember-row">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>

            <button type="submit" class="btn-login">
                <span>Sign In</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="login-footer">
            &copy; {{ date('Y') }} Rockliz Solution Digital. All rights reserved.
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passInput = document.getElementById('passwordInput');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (passInput && toggleBtn && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passInput.type === 'password';
                    passInput.type = isHidden ? 'text' : 'password';

                    toggleIcon.classList.toggle('fa-eye', !isHidden);
                    toggleIcon.classList.toggle('fa-eye-slash', isHidden);
                });
            }
        });
    </script>

</body>

</html>