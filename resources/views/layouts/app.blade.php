<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wok & Chopstick — Menu Restoran')</title>
    <style>
        :root {
            --bg-page: #120909;
            --bg-surface: #1f1111;
            --bg-soft: #281616;
            --ink-main: #faf5f0;
            --ink-muted: #b5a39c;
            --crimson: #a61c1c;
            --crimson-dark: #741010;
            --crimson-deep: #3a0b0b;
            --gold: #eab308;
            --gold-soft: #fde047;
            --border: #3a2121;
            --success-bg: rgba(22, 163, 74, 0.16);
            --success-ink: #86efac;
            --error-bg: rgba(220, 38, 38, 0.18);
            --error-ink: #fca5a5;
            --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
            --shadow-card: 0 12px 28px rgba(0, 0, 0, 0.35);
            --shadow-hover: 0 18px 36px rgba(0, 0, 0, 0.48);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-page);
            background-image:
                radial-gradient(circle at 85% 10%, rgba(166, 28, 28, 0.16), transparent 42%),
                radial-gradient(circle at 15% 90%, rgba(234, 179, 8, 0.07), transparent 45%);
            color: var(--ink-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 22px;
        }

        /* Animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.55s var(--ease-smooth) both;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, rgba(36, 9, 9, 0.96) 0%, rgba(101, 18, 18, 0.96) 55%, rgba(140, 26, 26, 0.96) 100%);
            backdrop-filter: blur(10px);
            border-bottom: 1.5px solid rgba(234, 179, 8, 0.45);
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 70px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.18rem;
            color: #ffffff;
            transition: transform 0.25s var(--ease-smooth);
        }

        .brand:hover {
            transform: translateY(-1px);
        }

        .brand-badge {
            background: #ffd966;
            color: #2b0909;
            font-size: 0.72rem;
            padding: 3px 9px;
            border-radius: 999px;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-link-item {
            position: relative;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #f5ebe6;
            transition: background-color 0.25s var(--ease-smooth), color 0.25s var(--ease-smooth), transform 0.2s var(--ease-smooth);
        }

        .nav-link-item::after {
            content: "";
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 3px;
            height: 2px;
            background: var(--gold);
            border-radius: 999px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.28s var(--ease-smooth);
        }

        .nav-link-item:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .nav-link-item:hover::after,
        .nav-link-item.is-active::after {
            transform: scaleX(1);
        }

        .nav-link-item.is-active {
            color: var(--gold-soft);
            background-color: rgba(18, 9, 9, 0.42);
        }

        .nav-user {
            font-size: 0.86rem;
            color: #fff2d6;
            padding: 0 6px;
        }

        /* Buttons */
        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 0.9rem;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.22s var(--ease-smooth),
                        background-color 0.22s var(--ease-smooth),
                        border-color 0.22s var(--ease-smooth),
                        box-shadow 0.22s var(--ease-smooth);
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-primary {
            background: linear-gradient(135deg, #c92222, #8c1616);
            color: #fff;
            border-color: rgba(253, 224, 71, 0.35);
            box-shadow: 0 6px 16px rgba(143, 22, 22, 0.35);
        }

        .btn-primary::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 80%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s var(--ease-smooth);
        }

        .btn-primary:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 10px 22px rgba(166, 28, 28, 0.45);
        }

        .btn-primary:hover::before {
            left: 140%;
        }

        .btn-outline {
            background-color: var(--bg-soft);
            color: #f5ebe6;
            border-color: #4d2e2e;
        }

        .btn-outline:hover {
            background-color: #341c1c;
            border-color: rgba(234, 179, 8, 0.5);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.82rem;
        }

        .btn-warning {
            background-color: rgba(234, 179, 8, 0.18);
            color: var(--gold-soft);
            border-color: rgba(234, 179, 8, 0.4);
        }

        .btn-warning:hover {
            background-color: rgba(234, 179, 8, 0.28);
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: rgba(220, 38, 38, 0.2);
            color: #fca5a5;
            border-color: rgba(248, 113, 113, 0.4);
        }

        .btn-danger:hover {
            background-color: rgba(220, 38, 38, 0.32);
            transform: translateY(-1px);
        }

        /* Floating Toast Pop-up */
        .toast-stack {
            position: fixed;
            top: 82px;
            right: 22px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: min(370px, calc(100vw - 32px));
            pointer-events: none;
        }

        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(24px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes toastProgress {
            from {
                transform: scaleX(1);
            }
            to {
                transform: scaleX(0);
            }
        }

        .wc-toast {
            position: relative;
            overflow: hidden;
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px 17px;
            border-radius: 13px;
            background: linear-gradient(135deg, #270909 0%, #1d0e0e 100%);
            border: 1px solid rgba(234, 179, 8, 0.5);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.52);
            color: #faf5f0;
            animation: toastSlideIn 0.36s var(--ease-smooth) both;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .wc-toast.is-hiding {
            opacity: 0;
            transform: translateX(18px) scale(0.97);
        }

        .wc-toast-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 800;
            font-size: 0.9rem;
        }

        .wc-toast-success .wc-toast-icon {
            background: rgba(234, 179, 8, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.5);
            color: #fde047;
        }

        .wc-toast-error .wc-toast-icon {
            background: rgba(220, 38, 38, 0.24);
            border: 1px solid rgba(248, 113, 113, 0.5);
            color: #fca5a5;
        }

        .wc-toast-body {
            flex: 1;
            min-width: 0;
        }

        .wc-toast-title {
            font-size: 0.86rem;
            font-weight: 800;
            color: #fde047;
            margin-bottom: 2px;
        }

        .wc-toast-error .wc-toast-title {
            color: #fca5a5;
        }

        .wc-toast-text {
            font-size: 0.85rem;
            color: #f5ebe6;
            line-height: 1.45;
        }

        .wc-toast-text ul {
            margin-left: 16px;
        }

        .wc-toast-close {
            background: transparent;
            border: none;
            color: #b5a39c;
            font-size: 1.15rem;
            line-height: 1;
            cursor: pointer;
            padding: 2px 4px;
            border-radius: 6px;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .wc-toast-close:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .wc-toast-bar {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            background: linear-gradient(90deg, #c92222, #eab308, #fde047);
            transform-origin: left;
            animation: toastProgress 4.5s linear forwards;
        }

        /* Main & Footer */
        main {
            flex: 1;
            padding: 28px 0 52px;
        }

        footer {
            background-color: #180c0c;
            border-top: 1px solid var(--border);
            padding: 20px 0;
            text-align: center;
            font-size: 0.85rem;
            color: var(--ink-muted);
        }

        @stack('styles')
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <span>Wok &amp; Chopstick</span>
                <span class="brand-badge">Chinese Kitchen</span>
            </a>

            <nav class="nav-actions">
                <a href="{{ route('home') }}" class="nav-link-item {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ route('landing') }}" class="nav-link-item {{ request()->routeIs('landing') ? 'is-active' : '' }}">Menu</a>
                <a href="{{ route('profile') }}" class="nav-link-item {{ request()->routeIs('profile') ? 'is-active' : '' }}">Profil</a>

                @unless (request()->routeIs('login'))
                    @auth
                        <a href="{{ route('menus.index') }}" class="nav-link-item {{ request()->routeIs('menus.*') ? 'is-active' : '' }}">Kelola Menu</a>
                        <span class="nav-user">Hi, <strong>{{ auth()->user()->name }}</strong></span>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login Admin</a>
                    @endauth
                @endunless
            </nav>
        </div>
    </header>

    @if (session('success') || $errors->any())
        <div class="toast-stack" id="wcToastStack">
            @if (session('success'))
                <div class="wc-toast wc-toast-success" data-auto-dismiss="4500">
                    <div class="wc-toast-icon">&#10003;</div>
                    <div class="wc-toast-body">
                        <div class="wc-toast-title">Wok &amp; Chopstick</div>
                        <div class="wc-toast-text">{{ session('success') }}</div>
                    </div>
                    <button type="button" class="wc-toast-close" aria-label="Tutup">&times;</button>
                    <div class="wc-toast-bar"></div>
                </div>
            @endif

            @if ($errors->any())
                <div class="wc-toast wc-toast-error" data-auto-dismiss="6000">
                    <div class="wc-toast-icon">!</div>
                    <div class="wc-toast-body">
                        <div class="wc-toast-title">Periksa Input</div>
                        <div class="wc-toast-text">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="wc-toast-close" aria-label="Tutup">&times;</button>
                    <div class="wc-toast-bar" style="animation-duration:6s;"></div>
                </div>
            @endif
        </div>
    @endif

    <main>
        <div class="container animate-fade-up">
            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            Sistem Manajemen Menu Restoran &mdash; Wok &amp; Chopstick
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.wc-toast').forEach(function (toast) {
                const closeBtn = toast.querySelector('.wc-toast-close');
                const delay = parseInt(toast.getAttribute('data-auto-dismiss') || '4500', 10);

                function dismissToast() {
                    toast.classList.add('is-hiding');
                    setTimeout(function () {
                        toast.remove();
                    }, 260);
                }

                if (closeBtn) {
                    closeBtn.addEventListener('click', dismissToast);
                }

                if (delay > 0) {
                    setTimeout(dismissToast, delay);
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>