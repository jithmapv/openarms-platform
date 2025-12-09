@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="max-width: 500px; margin: 0 auto;">
    <div class="card">
        <h2 style="margin-bottom: 20px;">Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control" required>
                @error('password')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center;">
                    <input type="checkbox" name="remember" style="margin-right: 8px;">
                    Remember me
                </label>
            </div>

            <div style="text-align: right; margin-bottom: 10px;">
                <a href="{{ route('password.request') }}" style="color: #3b82f6; font-size: 14px;">Forgot your password?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Login</button>
        </form>

        <p style="margin-top: 20px; text-align: center;">
            Don't have an account? <a href="{{ route('register') }}" style="color: #3b82f6;">Register here</a>
        </p>
    </div>
</div>
@endsection
