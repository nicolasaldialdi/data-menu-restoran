<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Wok &amp; Chopstick</title>
    <style>
        :root {
            --bg-dark: #110909;
            --card-bg: #1c1212;
            --input-bg: #261919;
            --input-icon-bg: #2e1e1e;
            --border-dark: #382424;
            --crimson: #b91c1c;
            --crimson-hover: #991b1b;
            --gold: #eab308;
            --gold-soft: #fde047;
            --text-main: #f8fafc;
            --text-muted: #a89994;
            --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-dark);
            background-image:
                radial-gradient(circle at 20% 20%, rgba(185, 28, 28, 0.14), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(234, 179, 8, 0.08), transparent 45%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        @keyframes cardPopIn {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background-color: var(--card-bg);
            border: 1px solid var(--border-dark);
            border-radius: 18px;
            padding: 34px 30px 28px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.55),
                        0 0 0 1px rgba(234, 179, 8, 0.06);
            animation: cardPopIn 0.55s var(--ease-smooth) both;
            transition: transform 0.3s var(--ease-smooth),
                        box-shadow 0.3s var(--ease-smooth),
                        border-color 0.3s ease;
        }

        .login-card:hover {
            border-color: #4f3131;
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.65),
                        0 0 24px rgba(185, 28, 28, 0.14);
        }

        /* Brand Header */
        .brand-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .brand-logo-box {
            background: linear-gradient(135deg, #dc2626, #991b1b);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.95rem;
            padding: 6px 10px;
            border-radius: 9px;
            letter-spacing: 0.5px;
            border: 1px solid rgba(253, 224, 71, 0.35);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.35);
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #ffffff;
            text-transform: uppercase;
        }

        .login-title {
            text-align: center;
            font-size: 1.55rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .login-subtitle {
            text-align: center;
            font-size: 0.86rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        /* Alert Error */
        .alert-error {
            background-color: rgba(185, 28, 28, 0.18);
            border: 1px solid rgba(248, 113, 113, 0.45);
            color: #fecaca;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.84rem;
            margin-bottom: 18px;
        }

        .alert-error ul {
            margin-left: 16px;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 7px;
        }

        .input-group {
            display: flex;
            align-items: stretch;
            background-color: var(--input-bg);
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            overflow: hidden;
            transition: border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .input-group:hover {
            border-color: #543636;
        }

        .input-group:focus-within {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.18);
        }

        .input-addon-left {
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--input-icon-bg);
            border-right: 1px solid var(--border-dark);
            color: var(--gold);
            flex-shrink: 0;
        }

        .form-control {
            flex: 1;
            width: 100%;
            background: transparent;
            border: none;
            padding: 11px 13px;
            font-size: 0.9rem;
            color: #ffffff;
            outline: none;
        }

        .form-control::placeholder {
            color: #7c6d68;
        }

        .btn-eye {
            width: 44px;
            background-color: var(--input-icon-bg);
            border: none;
            border-left: 1px solid var(--border-dark);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .btn-eye:hover {
            color: var(--gold-soft);
            background-color: #362323;
        }

        /* Row Remember & Back */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 14px 0 20px;
            font-size: 0.83rem;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #d6ccc8;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--crimson);
            border-radius: 4px;
            cursor: pointer;
        }

        .back-link {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .back-link:hover {
            color: var(--gold-soft);
            transform: translateX(-2px);
        }

        /* Submit Button */
        .btn-submit {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            color: #ffffff;
            font-size: 0.94rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.35);
            transition: transform 0.22s var(--ease-smooth),
                        box-shadow 0.22s var(--ease-smooth),
                        filter 0.22s ease;
        }

        .btn-submit::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 75%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s var(--ease-smooth);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 26px rgba(185, 28, 28, 0.45);
        }

        .btn-submit:hover::before {
            left: 140%;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        /* Divider & Account Box */
        .divider {
            height: 1px;
            background-color: var(--border-dark);
            margin: 22px 0 16px;
        }

        .account-info-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .account-box {
            background-color: #150c0c;
            border: 1px dashed #472e2e;
            border-radius: 10px;
            padding: 11px 14px;
            text-align: center;
            font-size: 0.82rem;
            color: #cbd5e1;
            line-height: 1.65;
        }

        .account-box span.cred {
            color: var(--gold);
            font-weight: 700;
            font-family: Consolas, Monaco, monospace;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-header">
            <span class="brand-logo-box">WC</span>
            <span class="brand-name">Wok &amp; Chopstick</span>
        </div>

        <h1 class="login-title">Login Admin</h1>
        <p class="login-subtitle">Masuk untuk mengelola panel Wok &amp; Chopstick</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="username" class="form-label">Username Admin</label>
                <div class="input-group">
                    <span class="input-addon-left" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-control"
                           value="{{ old('username') }}"
                           placeholder="Masukkan username"
                           required
                           autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-addon-left" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>
                    <button type="button"
                            class="btn-eye"
                            id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan password"
                            aria-pressed="false">
                        <svg id="eyeIcon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-meta">
                <label class="remember-label">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>

                <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>
            </div>

            <button type="submit" class="btn-submit">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
                <span>Masuk ke Admin</span>
            </button>
        </form>

        <div class="divider"></div>

        <div class="account-info-title">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            <span>Akun admin :</span>
        </div>

        <div class="account-box">
            Username: <span class="cred">admin</span> / Password: <span class="cred">password123</span>
        </div>
    </div>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const eyeIcon = document.getElementById('eyeIcon');

            if (!passwordInput || !toggleBtn || !eyeIcon) return;

            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleBtn.setAttribute('aria-pressed', String(isHidden));

                eyeIcon.innerHTML = isHidden
                    ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>'
                    : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            });
        })();
    </script>
</body>
</html>