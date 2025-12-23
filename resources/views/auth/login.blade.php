@php
    $vm = view_contract($vm ?? get_defined_vars(), required: [], defaults: ['title' => 'Login']);
@endphp

@extends('layouts.app')

@section('title', $vm['title'])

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

        /* GRADIENT INPUT WRAPPER: white → #d2edd9 */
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

        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #4b5563;
            margin: 6px 0 14px;
        }

        .remember-left {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .remember-left input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #d2edd9;
        }

        .forgot-link {
            color: #111827;
            text-decoration: none;
            font-size: 13px;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* PRIMARY LOGIN BUTTON – primary color #d2edd9 */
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

        .google-section-title {
            text-align: center;
            font-size: 13px;
            color: #4b5563;
            margin-bottom: 10px;
        }

        .google-btn {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            border-radius: 999px;
            border: 1px solid #111827;
            background: #ffffff;
            padding: 9px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 14px;
            color: #111827;
            cursor: pointer;
        }

        .google-btn:hover {
            background: #f9fafb;
        }

        .google-icon svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .signup-row {
            margin-top: 22px;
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

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .login-wrapper {
                max-width: 640px;
                flex-direction: column;
            }

            .login-left {
                display: none;
                /* hide hero image on smaller devices */
            }

            .login-right {
                padding: 40px 24px 48px;
            }

            .login-form,
            .google-btn {
                max-width: 100%;
            }
        }
    </style>

    <div class="auth-page-bg">
        <div class="login-wrapper">
            <!-- LEFT HERO IMAGE -->
            <div class="login-left">
                <img src="{{ asset('images/openarms-login-left-image.webp') }}" alt="Counselling support illustration">
            </div>

            <!-- RIGHT LOGIN CONTENT -->
            <div class="login-right">
                <h1 class="login-heading">Login</h1>
                <p class="login-subtitle">Today is the day you invest in your peace.</p>

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    {{-- EMAIL --}}
                    <label for="email" class="form-label">Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <!-- User SVG icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" fill="#6b7280" />
                                <path fill="#6b7280" d="M4 20c0-4 3-7 8-7s8 3 8 7v1H4z" />
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" class="form-input" placeholder="Username"
                            value="{{ old('email') }}" required autofocus data-testid="login-email">
                    </div>
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    {{-- PASSWORD --}}
                    <label for="password" class="form-label" style="margin-top: 8px;">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <!-- Lock SVG icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path fill="#6b7280"
                                    d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-5 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm-3-9V7a3 3 0 0 1 6 0v2z" />
                            </svg>
                        </span>
                        <input id="password" type="password" name="password" class="form-input" placeholder="Password"
                            required data-testid="login-password">
                    </div>
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    <div class="remember-row">
                        <label class="remember-left">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Forgot password?
                        </a>
                    </div>

                    <button type="submit" class="login-btn" data-testid="login-submit">
                        Login
                    </button>
                </form>

                <p class="google-section-title">Login with Google</p>

                {{-- TODO: replace "#" with your actual Google OAuth route --}}
                <form action="#" method="GET">
                    <button type="submit" class="google-btn">
                        <span class="google-icon">
                            <!-- GOOGLE SVG ICON -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                                <path fill="#FFC107"
                                    d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12
                                              c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24
                                              c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657
                                              C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                                <path fill="#4CAF50"
                                    d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36
                                              c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                                <path fill="#1976D2"
                                    d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571
                                              c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                            </svg>
                        </span>
                        <span>Login with Google</span>
                    </button>
                </form>

                <div class="signup-row">
                    New Here?
                    <a href="{{ route('register', ['role' => 'patient']) }}">Create Patient Account</a>
                </div>

            </div>
        </div>
    </div>
@endsection
