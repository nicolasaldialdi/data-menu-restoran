<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Wok & Chopstick')</title>
    <style>
        :root {
            --bg-canvas: #120909;
            --bg-sidebar: #180c0c;
            --bg-card: #1f1111;
            --bg-card-soft: #291616;
            --border-line: #3b2222;
            --crimson: #a61c1c;
            --crimson-dark: #741010;
            --gold: #eab308;
            --gold-soft: #fde047;
            --ink-light: #faf5f0;
            --ink-muted: #b5a39c;
            --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-canvas);
            background-image:
                radial-gradient(circle at 88% 12%, rgba(166, 28, 28, 0.16), transparent 42%),
                radial-gradient(circle at 12% 88%, rgba(234, 179, 8, 0.07), transparent 45%);
            color: var(--ink-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        @keyframes adminFadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Topbar */
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 60;
            background: linear-gradient(90deg, #420c0c 0%, #831515 55%, #9d1a1a 100%);
            border-bottom: 1.5px solid rgba(234, 179, 8, 0.5);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.38);
        }

        .admin-topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            min-height: 60px;
            padding: 8px 22px;
            flex-wrap: wrap;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.04rem;
            color: #ffffff;
            transition: transform 0.22s var(--ease-smooth);
        }

        .admin-brand:hover {
            transform: translateY(-1px);
        }

        .admin-brand-mark {
            background: #ffd966;
            color: #2b0909;
            font-size: 0.76rem;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 7px;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 8px;
            background: #240c0c;
            border: 1px solid rgba(234, 179, 8, 0.5);
            color: var(--gold-soft);
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.22s ease, transform 0.2s var(--ease-smooth), color 0.2s ease;
        }

        .btn-logout:hover {
            background: #140505;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Shell Layout */
        .admin-shell {
            flex: 1;
            display: grid;
            grid-template-columns: 245px minmax(0, 1fr);
            min-height: calc(100vh - 60px);
        }

        /* Sidebar */
        .admin-sidebar {
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-line);
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-heading {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: #9e8c85;
            padding: 8px 12px 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 13px;
            border-radius: 9px;
            font-size: 0.87rem;
            font-weight: 600;
            color: #e6d9d3;
            border: 1px solid transparent;
            transition: background-color 0.22s var(--ease-smooth),
                        color 0.22s var(--ease-smooth),
                        border-color 0.22s var(--ease-smooth),
                        transform 0.2s var(--ease-smooth);
        }

        .sidebar-link:hover {
            background-color: var(--bg-card-soft);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar-link.is-active {
            background: linear-gradient(135deg, var(--crimson), var(--crimson-dark));
            color: #ffffff;
            border-color: rgba(234, 179, 8, 0.45);
            box-shadow: 0 6px 16px rgba(120, 18, 18, 0.35);
        }

        /* Floating Toast Pop-up */
        .toast-stack {
            position: fixed;
            top: 74px;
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

        /* Main Area */
        .admin-content {
            padding: 22px 26px 46px;
            animation: adminFadeUp 0.45s var(--ease-smooth) both;
        }

        @media (max-width: 880px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                border-right: none;
                border-bottom: 1px solid var(--border-line);
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
                padding: 12px 16px;
            }

            .sidebar-heading {
                display: none;
            }

            .admin-content {
                padding: 18px 16px 36px;
            }
        }

        @stack('styles')
    </style>
</head>
<body>
    <header class="admin-topbar">
        <div class="admin-topbar-inner">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <span class="admin-brand-mark">WC</span>
                <span>Wok &amp; Chopstick &mdash; Admin</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="sidebar-heading">Kelola Restoran</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <span>Dashboard</span>
            </a>

            <a href="{{ route('menus.index') }}"
               class="sidebar-link {{ request()->routeIs('menus.*') ? 'is-active' : '' }}">
                <span>Data Menu</span>
            </a>

            <a href="{{ route('admin.home.edit') }}"
               class="sidebar-link {{ request()->routeIs('admin.home.*') ? 'is-active' : '' }}">
                <span>Konten Beranda</span>
            </a>

            <a href="{{ route('admin.profile.edit') }}"
               class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'is-active' : '' }}">
                <span>Profil Restoran</span>
            </a>
        </aside>

        @if (session('success') || $errors->any())
            <div class="toast-stack" id="wcAdminToastStack">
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

        <main class="admin-content">
            @yield('content')
        </main>
    </div>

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