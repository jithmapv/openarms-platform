@extends('layouts.app')

@section('title', 'Login')

@section('content')
<style>
    /* PAGE BACKGROUND */
    body {
        margin: 0;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        background-color: #d2edd9;
        background-image: url('{{ asset('images/openarms-background-gradient.webp') }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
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

    /* LEFT IMAGE SECTION */
    .login-left {
        flex: 1.1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 32px 32px 32px 40px;
    }

    .login-left img {
        max-width: 100%;
        height: auto;
        border-radius: 28px;
        display: block;
    }

    /* RIGHT FORM SECTION */
    .login-right {
        flex: 1;
        padding: 48px 56px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-heading {
        font-size: 28px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 6px;
    }

    .login-subtitle {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 26px;
    }

    .login-form {
        width: 100%;
    }

    .form-label {
        font-size: 13px;
        color: #4b5563;
        margin-bottom: 8px;
        display: block;
    }

    /* GRADIENT INPUTS */
    .input-wrapper {
        display: flex;
        align-items: center;
        border-radius: 999px;
        padding: 0 18px;
        background: linear-gradient(90deg, #ffffff 0%, #d2edd9 100%);
        margin-bottom: 14px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
    }

    .input-icon {
        font-size: 15px;
        color: #6b7280;
        margin-right: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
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
        margin: 6px 0 10px;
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

    /* PRIMARY BUTTON: #d2edd9 */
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
        border-radius: 999px;
        border: 1px solid #111827;
        background: #ffffff;
        padding: 8px 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        color: #111827;
        cursor: pointer;
    }

    .google-btn img {
        width: 18px;
        height: 18px;
    }

    .google-btn:hover {
        background: #f9fafb;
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
            padding: 24px;
        }

        .login-right {
            padding: 32px 24px 40px;
        }
    }

    @media (max-width: 640px) {
        .login-left {
            display: none; /* hide hero image on very small screens */
        }
    }
</style>

<div class="auth-container">
    <div class="login-wrapper">
        <!-- LEFT IMAGE -->
        <div class="login-left">
            <img
                src="{{ asset('images/openarms-login-left-image.webp') }}"
                alt="Counselling illustration">
        </div>

        <!-- RIGHT FORM -->
        <div class="login-right">
            <h1 class="login-heading">Login</h1>
            <p class="login-subtitle">Today is the day you invest in your peace.</p>

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <label for="email" class="form-label">Email</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128100;</span> {{-- user icon --}}
                    <input id="email"
                           type="email"
                           name="email"
                           class="form-input"
                           placeholder="Username or Email"
                           value="{{ old('email') }}"
                           required autofocus>
                </div>
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror

                <label for="password" class="form-label" style="margin-top: 10px;">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128274;</span> {{-- lock icon --}}
                    <input id="password"
                           type="password"
                           name="password"
                           class="form-input"
                           placeholder="Password"
                           required>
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

                <button type="submit" class="login-btn">
                    Login
                </button>
            </form>

            <p class="google-section-title">Login with Google</p>

            
            <form action="#" method="GET">
                <button type="submit" class="google-btn">
                    <img src="{{ asset('images/google-icon.png') }}" alt="Google">
                    <span>Login with Google</span>
                </button>
            </form>

            <div class="signup-row">
                New Here?
                <a href="{{ route('register') }}">Create an Account</a>
            </div>
        </div>
    </div>
</div>
@endsection
