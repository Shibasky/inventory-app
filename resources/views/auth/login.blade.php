@extends('layouts.app')
@section('content')
    <div class="wms-login">
        <div class="wms-login-header">
            <div class="wms-login-icon">
                <i class="fa-solid fa-right-to-bracket"></i>
            </div>
            <div>
                <h1>Welcome Back</h1>
                <p>Sign in to access your warehouse dashboard</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="wms-form-group">
                <label for="email">Email Adress</label>
                <div class="wms-input-wrapper">
                    <i class="fa-regular fa-envelope wms-input-icon"></i>
                    <input id="email" type="email" class="wms-input @error('email') wms-input-error @enderror"
                    name="email" value="{{ old('email') }}" placeholder="Enter your email" required autocomplete="email" autofocus>
                </div>
                @error('email')
                    <div class="wms-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="wms-form-group">
                <label for="password">Password</label>
                <div class="wms-input-wrapper">
                    <i class="fa-solid fa-lock wms-input-icon"></i>
                    <input id="password" type="password" class="wms-input @error() wms-input-error @enderror"
                    name="password" placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="wms-password-toggle" onclick="togglePassword()" aria-label="'Show Password">
                        <i class="fa-solid fa-eye" id="password-eye"></i>
                    </button>
                </div>

                @error('password')
                    <div class="wms-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="wms-login-option">
                <label class="wms-remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="wms-forgot">Forgot Password</a>
                @endif
            </div>

            <button type="submit" class="wms-login-button">
                <span>Sign In</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="wms-security">
            <div class="wms-security-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <strong>Secure Access</strong>
                <p>Your warehouse data is protected and securly managed.</p>
            </div>
        </div>
    </div>

    <style>

    </style>
