@extends('layouts.app')
@section('title', 'Register — DENIM Store')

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

        .auth-steps {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .auth-step {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .step-num {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.3);
            border: 1px solid rgba(99, 102, 241, 0.5);
            color: #a5b4fc;
            font-size: 0.82rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-text {
            color: #c7d2fe;
            font-size: 0.9rem;
        }

        .auth-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            background: #f8fafc;
        }

        .auth-form-wrap {
            width: 100%;
            max-width: 420px;
        }

        .auth-form-header {
            margin-bottom: 28px;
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

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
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

        .terms-note {
            font-size: 0.78rem;
            color: var(--gray-light);
            text-align: center;
            margin-top: 14px;
            line-height: 1.5;
        }

        .terms-note a {
            color: var(--primary);
        }

        @media(max-width: 768px) {
            .auth-page {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                display: none;
            }
        }
    </style>
@endsection

@section('content')
    <div class="auth-page">
        <div class="auth-visual">
            <div class="auth-visual-content">
                <div class="auth-visual-icon"><i class="fa-solid fa-user-plus"></i></div>
                <h2>Join DENIM</h2>
                <p>Create your account and start exploring our premium denim collection today.</p>
                <div class="auth-steps">
                    <div class="auth-step">
                        <div class="step-num">1</div>
                        <div class="step-text">Create your free account</div>
                    </div>
                    <div class="auth-step">
                        <div class="step-num">2</div>
                        <div class="step-text">Browse our denim collection</div>
                    </div>
                    <div class="auth-step">
                        <div class="step-num">3</div>
                        <div class="step-text">Add items to your cart</div>
                    </div>
                    <div class="auth-step">
                        <div class="step-num">4</div>
                        <div class="step-text">Checkout & enjoy!</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="auth-form-wrap">
                <div class="auth-form-header">
                    <h1>Create Account</h1>
                    <p>Fill in your details to get started for free.</p>
                </div>

                <div class="auth-form-card">
                    <form method="POST" action="/register">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <div class="input-icon-wrap">
                                <i class="fa-solid fa-user input-icon"></i>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="John Doe" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <div class="input-icon-wrap">
                                <i class="fa-solid fa-envelope input-icon"></i>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="you@example.com" required>
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <div class="input-icon-wrap">
                                    <i class="fa-solid fa-lock input-icon"></i>
                                    <input type="password" name="password" class="form-control" placeholder="Min 8 chars"
                                        required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Confirm</label>
                                <div class="input-icon-wrap">
                                    <i class="fa-solid fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Repeat" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="fa-solid fa-user-plus"></i> Create Account
                        </button>
                    </form>
                    <div class="terms-note">By registering you agree to our <a href="#">Terms of Service</a> and <a
                            href="#">Privacy Policy</a>.</div>
                </div>

                <div class="auth-footer-link">
                    Already have an account? <a href="/login">Sign in</a>
                </div>
            </div>
        </div>
    </div>
@endsection
