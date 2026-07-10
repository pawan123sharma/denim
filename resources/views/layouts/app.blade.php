<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DENIM — Premium Store')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #eef2ff;
            --dark: #0f172a;
            --dark-2: #1e293b;
            --dark-3: #334155;
            --gray: #64748b;
            --gray-light: #94a3b8;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --bg-2: #f1f5f9;
            --white: #ffffff;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --radius: 12px;
            --radius-sm: 8px;
            --radius-lg: 18px;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            --transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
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
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        /* ══════════════════════════════
           NAVBAR
        ══════════════════════════════ */
        .navbar {
            background: #0f172a;
            position: sticky;
            top: 0;
            z-index: 999;
            height: 64px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .navbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 1.25rem;
            font-weight: 900;
            color: #fff;
            letter-spacing: 1px;
            flex-shrink: 0;
        }

        .brand-dot {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        /* Desktop nav links */
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 2px;
            list-style: none;
        }

        .navbar-links a {
            color: #94a3b8;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 6px 13px;
            border-radius: 7px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .navbar-links a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
        }

        .navbar-links a.active {
            color: #fff;
            background: rgba(99, 102, 241, 0.25);
        }

        /* Right side */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .nav-cart-link {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #e2e8f0;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .nav-cart-link:hover {
            background: rgba(255, 255, 255, 0.13);
            color: #fff;
        }

        .cart-badge {
            background: var(--primary);
            color: #fff;
            font-size: 0.62rem;
            font-weight: 800;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
        }

        .nav-user {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            padding: 6px 13px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.22);
            color: #fff;
        }

        .btn-nav-login {
            color: #94a3b8;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 6px 13px;
        }

        .btn-nav-login:hover {
            color: #fff;
        }

        .btn-nav-register {
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            padding: 7px 16px;
            border-radius: 9px;
            font-size: 0.85rem;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 3px 10px rgba(99, 102, 241, 0.3);
        }

        .btn-nav-register:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 6px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hamburger span {
            display: block;
            width: 20px;
            height: 2px;
            background: #e2e8f0;
            border-radius: 2px;
            transition: var(--transition);
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* Mobile drawer */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 64px;
            left: 0;
            right: 0;
            background: #0f172a;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 16px 20px 20px;
            z-index: 998;
            flex-direction: column;
            gap: 4px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }

        .mobile-menu.open {
            display: flex;
        }

        .mobile-menu a,
        .mobile-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 11px 14px;
            border-radius: 9px;
            transition: var(--transition);
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .mobile-menu a:hover,
        .mobile-menu button:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
        }

        .mobile-menu a.active {
            color: #fff;
            background: rgba(99, 102, 241, 0.2);
        }

        .mobile-menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.07);
            margin: 8px 0;
        }

        .mobile-menu-user {
            font-size: 0.78rem;
            color: #475569;
            padding: 6px 14px;
            font-weight: 500;
        }

        /* ══════════════════════════════
           MAIN
        ══════════════════════════════ */
        main {
            flex: 1;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 32px 20px;
        }

        /* ══════════════════════════════
           ALERTS
        ══════════════════════════════ */
        .alert {
            padding: 13px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .alert ul {
            padding-left: 16px;
            margin: 0;
        }

        /* ══════════════════════════════
           FOOTER
        ══════════════════════════════ */
        footer {
            background: var(--dark);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 32px 20px;
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-brand {
            font-size: 1.1rem;
            font-weight: 900;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-links a {
            font-size: 0.82rem;
            color: #475569;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: #94a3b8;
        }

        .footer-copy {
            font-size: 0.78rem;
            color: #334155;
            width: 100%;
            text-align: center;
            margin-top: 8px;
        }

        /* ══════════════════════════════
           BUTTONS
        ══════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            border: none;
            transition: var(--transition);
            white-space: nowrap;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            box-shadow: 0 3px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, 0.4);
        }

        .btn-dark {
            background: var(--dark);
            color: #fff;
        }

        .btn-dark:hover {
            background: var(--dark-2);
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-outline {
            background: transparent;
            color: var(--dark-3);
            border: 1.5px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--bg-2);
        }

        .btn-success {
            background: var(--success);
            color: #fff;
        }

        .btn-sm {
            padding: 6px 13px;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        .btn-lg {
            padding: 13px 28px;
            font-size: 0.95rem;
            border-radius: 11px;
        }

        .btn-block {
            width: 100%;
        }

        /* ══════════════════════════════
           FORMS
        ══════════════════════════════ */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--dark-3);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-control {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            background: var(--white);
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        textarea.form-control {
            resize: vertical;
        }

        .form-hint {
            font-size: 0.76rem;
            color: var(--gray-light);
            margin-top: 4px;
        }

        /* ══════════════════════════════
           CARD
        ══════════════════════════════ */
        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
        }

        .card-body {
            padding: 22px;
        }

        /* ══════════════════════════════
           TABLE
        ══════════════════════════════ */
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
            min-width: 600px;
        }

        thead tr {
            background: var(--bg);
        }

        th {
            padding: 12px 16px;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
            color: var(--dark-2);
        }

        tbody tr:hover td {
            background: #fafbff;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ══════════════════════════════
           BADGES
        ══════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.7;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-shipped {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-inactive {
            background: #f1f5f9;
            color: #6b7280;
        }

        .badge-category {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        /* ══════════════════════════════
           PAGE HEADER
        ══════════════════════════════ */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-header-left h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.3px;
        }

        .page-header-left p {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 3px;
        }

        /* ══════════════════════════════
           PAGINATION
        ══════════════════════════════ */
        .pagination {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
            align-items: center;
        }

        .pagination a,
        .pagination span {
            padding: 6px 11px;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1.5px solid var(--border);
            color: var(--dark-3);
            background: var(--white);
            transition: var(--transition);
        }

        .pagination a:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary-dark);
        }

        .pagination .active span {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        nav[role="navigation"] {
            margin-top: 20px;
        }

        /* ══════════════════════════════
           BACK LINK
        ══════════════════════════════ */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--gray);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 18px;
            transition: var(--transition);
        }

        .back-link:hover {
            color: var(--primary);
        }

        /* ══════════════════════════════
           STAT CARD
        ══════════════════════════════ */
        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .stat-icon.purple {
            background: var(--primary-light);
            color: var(--primary);
        }

        .stat-icon.green {
            background: #d1fae5;
            color: var(--success);
        }

        .stat-icon.amber {
            background: #fef3c7;
            color: var(--warning);
        }

        .stat-icon.blue {
            background: #dbeafe;
            color: var(--info);
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.78rem;
            color: var(--gray);
            margin-top: 3px;
            font-weight: 500;
        }

        /* ══════════════════════════════
           RESPONSIVE BREAKPOINTS
        ══════════════════════════════ */
        @media (max-width: 768px) {
            .navbar-links {
                display: none;
            }

            .navbar-right {
                display: none;
            }

            .hamburger {
                display: flex;
            }

            main {
                padding: 20px 16px;
            }

            .page-header-left h1 {
                font-size: 1.3rem;
            }
        }

    </style>
    @yield('styles')
</head>

<body>

    <nav class="navbar">
        <div class="navbar-inner">
            <a href="/" class="navbar-brand">
                <div class="brand-dot"><i class="fa-solid fa-shirt"></i></div>
                DENIM
            </a>

            {{-- Desktop nav --}}
            @auth
                <ul class="navbar-links">
                    <li><a href="/shop" class="{{ request()->is('shop*') ? 'active' : '' }}"><i
                                class="fa-solid fa-store"></i> Shop</a></li>
                    @if (auth()->user()->isAdmin())
                        <li><a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}"><i
                                    class="fa-solid fa-box"></i> Products</a></li>
                        <li><a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active' : '' }}"><i
                                    class="fa-solid fa-receipt"></i> Orders</a></li>
                    @else
                        <li><a href="/orders" class="{{ request()->is('orders*') ? 'active' : '' }}"><i
                                    class="fa-solid fa-bag-shopping"></i> My Orders</a></li>
                    @endif
                </ul>
            @else
                <ul class="navbar-links">
                    <li><a href="/shop"><i class="fa-solid fa-store"></i> Shop</a></li>
                </ul>
            @endauth

            <div class="navbar-right">
                @auth
                    @if (!auth()->user()->isAdmin())
                        <a href="/cart" class="nav-cart-link">
                            <i class="fa-solid fa-cart-shopping"></i>
                            Cart <span class="cart-badge"
                                id="cart-count">{{ auth()->user()->cartItems()->sum('quantity') }}</span>
                        </a>
                    @endif
                    <span class="nav-user">{{ auth()->user()->name }}</span>
                    <form method="POST" action="/logout" style="display:inline">
                        @csrf
                        <button class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                    </form>
                @else
                    <a href="/login" class="btn-nav-login">Login</a>
                    <a href="/register" class="btn-nav-register">Get Started</a>
                @endauth
            </div>

            {{-- Hamburger --}}
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div class="mobile-menu" id="mobile-menu">
        @auth
            <div class="mobile-menu-user"><i class="fa-solid fa-user"></i> {{ auth()->user()->name }}</div>
            <div class="mobile-menu-divider"></div>
            <a href="/shop" class="{{ request()->is('shop*') ? 'active' : '' }}"><i class="fa-solid fa-store"></i>
                Shop</a>
            @if (auth()->user()->isAdmin())
                <a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}"><i
                        class="fa-solid fa-box"></i> Products</a>
                <a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active' : '' }}"><i
                        class="fa-solid fa-receipt"></i> Orders</a>
            @else
                <a href="/cart"><i class="fa-solid fa-cart-shopping"></i> Cart <span class="cart-badge"
                        style="margin-left:4px">{{ auth()->user()->cartItems()->sum('quantity') }}</span></a>
                <a href="/orders" class="{{ request()->is('orders*') ? 'active' : '' }}"><i
                        class="fa-solid fa-bag-shopping"></i> My Orders</a>
            @endif
            <div class="mobile-menu-divider"></div>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
            </form>
        @else
            <a href="/shop"><i class="fa-solid fa-store"></i> Shop</a>
            <a href="/login"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
            <a href="/register"><i class="fa-solid fa-user-plus"></i> Register</a>
        @endauth
    </div>

    <main>
        @if (session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer>
        <div class="footer-inner">
            <div class="footer-brand"><i class="fa-solid fa-shirt"></i> DENIM</div>
            <div class="footer-links">
                <a href="/shop">Shop</a>
                <a href="#">About</a>
                <a href="#">Contact</a>
            </div>
            <div class="footer-copy">&copy; {{ date('Y') }} Denim Store. All rights reserved.</div>
        </div>
    </footer>

    <script>
        $(function() {
            $('#hamburger').on('click', function() {
                $(this).toggleClass('open');
                $('#mobile-menu').toggleClass('open');
            });
            // Close on outside click
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.navbar, .mobile-menu').length) {
                    $('#hamburger').removeClass('open');
                    $('#mobile-menu').removeClass('open');
                }
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
