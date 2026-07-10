@extends('layouts.app')
@section('title', 'Login — DENIM Store')

@section('styles')
    <style>
        main {
            padding: 0 !important;
            max-width: 100% !important;
        }

        .auth-page {
            min-height: calc(100vh - 68px);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT PANEL */
        .auth-visual {
            background: linear-gradient(145deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .auth-visual::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            border-radius: 50%;
        }

        .auth-visual::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.2) 0%, transparent 70%);
            bottom: -50px;
            left: -50px;
            border-radius: 50%;
        }

        .auth-visual-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .auth-visual-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 28px;
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.4);
        }

        .auth-visual h2 {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .auth-visual p {
            color: #a5b4fc;
            font-size: 1rem;
            line-height: 1.6;
            max-width: 320px;
        }

        .auth-features {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .auth-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #c7d2fe;
            font-size: 0.9rem;
        }

        .auth-feature i {
            color: #818cf8;
            font-size: 1rem;
            width: 20px;
        }

        /* RIGHT PANEL */
        .auth-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            background: #f8fafc;
        }

        .auth-form-wrap {
            width: 100%;
            max-width: 400px;
        }

        .auth-form-header {
            margin-bottom: 32px;
        }

        .auth-form-header h1 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .auth-form-header p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .auth-form-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border);
            padding: 36px;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap .form-control {
            padding-left: 42px;
        }

        .input-icon-wrap .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-light);
            font-size: 0.9rem;
            pointer-events: none;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 20px;
        }

        .remember-row input {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .auth-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
            color: var(--gray-light);
            font-size: 0.8rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: var(--border);
        }

        .auth-divider::before {
            left: 0;
        }

        .auth-divider::after {
            right: 0;
        }

        .demo-box {
            background: linear-gradient(135deg, #f0f4ff, #e8eeff);
            border: 1px solid #c7d2fe;
            border-radius: 12px;
            padding: 14px 16px;
            margin-top: 20px;
        }

        .demo-box-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--primary-dark);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .demo-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #dde4ff;
            font-size: 0.82rem;
        }

        .demo-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .demo-role {
            background: var(--primary);
            color: #fff;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .demo-creds {
            color: var(--dark-3);
            font-family: monospace;
            font-size: 0.8rem;
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.875rem;
            color: var(--gray);
        }

        .auth-footer-link a {
            color: var(--primary);
            font-weight: 600;
        }

        .auth-footer-link a:hover {
            text-decoration: underline;
        }

        @media(max-width: 768px) {
            .auth-page {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .auth-visual {
                display: none;
            }

            .auth-form-panel {
                padding: 32px 20px;
            }

            .auth-form-card {
                padding: 24px 20px;
            }

            .auth-form-header h1 {
                font-size: 1.5rem;
            }
        }

        @media(max-width: 400px) {
            .demo-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="auth-page">
        <div class="auth-visual">
            <div class="auth-visual-content">
                <div class="auth-visual-icon"><i class="fa-solid fa-shirt"></i></div>
                <h2>Welcome to DENIM</h2>
                <p>Your premium destination for the finest denim clothing. Style meets comfort.</p>
                <div class="auth-features">
                    <div class="auth-feature"><i class="fa-solid fa-check-circle"></i> 100+ Premium Denim Products</div>
                    <div class="auth-feature"><i class="fa-solid fa-check-circle"></i> Free Shipping on All Orders</div>
                    <div class="auth-feature"><i class="fa-solid fa-check-circle"></i> Easy Returns & Exchanges</div>
                    <div class="auth-feature"><i class="fa-solid fa-check-circle"></i> Secure Checkout</div>
                </div>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="auth-form-wrap">
                <div class="auth-form-header">
                    <h1>Sign in</h1>
                    <p>Welcome back! Enter your credentials to continue.</p>
                </div>

                <div class="auth-form-card">
                    <form method="POST" action="/login">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <div class="input-icon-wrap">
                                <i class="fa-solid fa-envelope input-icon"></i>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="you@example.com" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-icon-wrap">
                                <i class="fa-solid fa-lock input-icon"></i>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="remember-row">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Keep me signed in</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="fa-solid fa-right-to-bracket"></i> Sign In
                        </button>
                    </form>

                    <div class="auth-divider">or use demo account</div>

                    <div class="demo-box">
                        <div class="demo-box-title"><i class="fa-solid fa-key"></i> Demo Credentials</div>
                        <div class="demo-row">
                            <span class="demo-role">Admin</span>
                            <span class="demo-creds">admin@denim.com / password</span>
                        </div>
                        <div class="demo-row">
                            <span class="demo-role" style="background:#10b981">Customer</span>
                            <span class="demo-creds">customer@denim.com / password</span>
                        </div>
                    </div>
                </div>

                <div class="auth-footer-link">
                    Don't have an account? <a href="/register">Create one free</a>
                </div>
            </div>
        </div>
    </div>
@endsection
