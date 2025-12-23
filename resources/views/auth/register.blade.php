@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        /* FULL-PAGE BACKGROUND USING PROVIDED IMAGE */
        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: #d2edd9;
            background-image: url("{{ asset('images/openarms-background-gradient.webp') }}");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
        }

        .auth-page-bg {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        /* MAIN WHITE CARD */
        .login-wrapper {
            width: 100%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 32px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
            display: flex;
            overflow: hidden;
        }

        /* LEFT HERO IMAGE */
        .login-left {
            flex: 1.1;
            display: flex;
            align-items: stretch;
            justify-content: center;
        }

        .login-left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 32px 0 0 32px;
            display: block;
        }

        /* RIGHT FORM AREA */
        .login-right {
            flex: 1;
            padding: 56px 64px 56px 56px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            /* so we can anchor top-right box */
        }

        .login-heading {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
            text-align: center;
        }

        .login-subtitle {
            font-size: 14px;
            color: #000000;
            margin-bottom: 28px;
            text-align: center;
            font-weight: 500;
        }

        .login-form {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        .form-label {
            font-size: 13px;
            color: #4b5563;
            margin-bottom: 6px;
            display: block;
        }

        /* GRADIENT INPUT WRAPPER: #d2edd9 → #ffffff */
        .input-wrapper {
            display: flex;
            align-items: center;
            border-radius: 999px;
            padding: 0 18px;
            background: linear-gradient(90deg, #d2edd9 0%, #ffffff 100%);
            margin-bottom: 14px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        }

        .input-icon {
            margin-right: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-icon svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .form-input {
            border: none;
            background: transparent;
            padding: 10px 0;
            width: 100%;
            font-size: 14px;
            color: #111827;
        }

        .form-input::placeholder {
            color: #6b7280;
        }

        .form-input:focus {
            outline: none;
        }

        .error-text {
            font-size: 12px;
            color: #dc2626;
            margin: 4px 4px 0;
        }

        /* PRIMARY BUTTON – same as login */
        .login-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            background: #d2edd9;
            color: #065f46;
            padding: 10px 18px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
            margin-bottom: 22px;
            box-shadow:
                0 10px 24px rgba(15, 23, 42, 0.12),
                0 0 40px rgba(120, 200, 150, 0.7);
            transition: transform 0.1s ease, box-shadow 0.1s ease, opacity 0.1s ease;
        }

        .login-btn:hover {
            opacity: 0.94;
            transform: translateY(-1px);
            box-shadow:
                0 16px 32px rgba(15, 23, 42, 0.16),
                0 0 48px rgba(120, 200, 150, 0.8);
        }

        .login-btn:active {
            transform: translateY(0);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.14);
        }

        .signup-row {
            margin-top: 10px;
            font-size: 13px;
            text-align: center;
            color: #4b5563;
        }

        .signup-row a {
            color: #16a34a;
            font-weight: 600;
            text-decoration: none;
        }

        .signup-row a:hover {
            text-decoration: underline;
        }

        /* ROLE SWITCH BOX (top-right) */
        .role-switch-box {
            position: absolute;
            top: 20px;
            right: 24px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid #d1fae5;
            background: #ecfdf5;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #065f46;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.15);
        }

        .role-switch-box span {
            opacity: 0.9;
        }

        .role-switch-box a {
            color: #059669;
            font-weight: 600;
            text-decoration: none;
        }

        .role-switch-box a:hover {
            text-decoration: underline;
        }

        .role-switch-icon svg {
            width: 16px;
            height: 16px;
            display: block;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .login-wrapper {
                max-width: 640px;
                flex-direction: column;
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 40px 24px 48px;
            }

            .login-form {
                max-width: 100%;
            }

            .role-switch-box {
                position: static;
                margin-left: auto;
                margin-bottom: 10px;
            }
        }
    </style>

    @php
        // Role comes from route or query, default to patient
        $role = $role ?? request('role', 'patient');

        $isProfessional = $role === 'resource_person';

        $heading = $isProfessional ? 'Create a Professional Account' : 'Create a Patient Account';

        $subtitle = $isProfessional
            ? 'Join OpenArms as a professional and support people on their journey.'
            : 'Join OpenArms and easily connect with trusted professionals.';
    @endphp

    <div class="auth-page-bg">
        <div class="login-wrapper">
            <!-- LEFT HERO IMAGE -->
            <div class="login-left">
                <img src="{{ asset('images/openarms-login-left-image.webp') }}" alt="Counselling support illustration">
            </div>

            <!-- RIGHT REGISTER CONTENT -->
            <div class="login-right">
                {{-- Top-right box: show only on patient registration --}}
                @if (!$isProfessional)
                    <div class="role-switch-box">
                        <span class="role-switch-icon">
                            <!-- briefcase/hat icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path fill="#059669"
                                    d="M10 4h4a2 2 0 0 1 2 2v1h3a1 1 0 0 1 1 1v3H4V8a1 1 0 0 1 1-1h3V6a2 2 0 0 1 2-2zm0 3h4V6h-4z" />
                                <path fill="#059669" d="M4 12h16v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" />
                            </svg>
                        </span>
                        <span>Are you a professional?</span>
                        <a href="{{ route('register', ['role' => 'resource_person']) }}">
                            Register as Resource Person
                        </a>
                    </div>
                @endif

                <h1 class="login-heading">{{ $heading }}</h1>
                <p class="login-subtitle">{{ $subtitle }}</p>

                <form method="POST" action="{{ route('register') }}" class="login-form">
                    @csrf

                    {{-- Hidden role: comes from link / route, keep old() on validation errors --}}
                    <input type="hidden" name="role" value="{{ old('role', $role) }}">

                    {{-- FULL NAME --}}
                    <label class="form-label" for="name">Full Name</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <!-- User SVG -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" fill="#6b7280" />
                                <path fill="#6b7280" d="M4 20c0-4 3-7 8-7s8 3 8 7v1H4z" />
                            </svg>
                        </span>
                        <input id="name" type="text" name="name" class="form-input" placeholder="Your full name"
                            value="{{ old('name') }}" required autofocus data-testid="register-name">
                    </div>
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    {{-- EMAIL --}}
                    <label class="form-label" for="email" style="margin-top: 8px;">Email Address</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <!-- Envelope SVG -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path fill="#6b7280"
                                    d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm0 3v-.001l8 4.8 8-4.8V7l-8 4.8z" />
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" class="form-input" placeholder="you@example.com"
                            value="{{ old('email') }}" required data-testid="register-email">
                    </div>
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    {{-- PASSWORD --}}
                    <label class="form-label" for="password" style="margin-top: 8px;">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <!-- Lock SVG -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path fill="#6b7280"
                                    d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-5 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm-3-9V7a3 3 0 0 1 6 0v2z" />
                            </svg>
                        </span>
                        <input id="password" type="password" name="password" class="form-input"
                            placeholder="Create a password" required data-testid="register-password">
                    </div>
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    {{-- CONFIRM PASSWORD --}}
                    <label class="form-label" for="password_confirmation" style="margin-top: 8px;">Confirm Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <!-- Lock SVG (same) -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path fill="#6b7280"
                                    d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-5 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm-3-9V7a3 3 0 0 1 6 0v2z" />
                            </svg>
                        </span>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-input"
                            placeholder="Repeat your password" required data-testid="register-password-confirmation">
                    </div>

                    <button type="submit" class="login-btn" data-testid="register-submit">
                        Create Account
                    </button>
                </form>

                <div class="signup-row">
                    Already have an account?
                    <a href="{{ route('login') }}">Login here</a>
                </div>
            </div>
        </div>
    </div>
@endsection
