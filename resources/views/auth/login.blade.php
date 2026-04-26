@extends('front.layout.master')
@section('title', __('Login') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .auth-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
            background: linear-gradient(135deg, #f0faf4 0%, #ffffff 60%, #e8f5e9 100%);
        }

        .auth-card {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
            overflow: hidden;
        }

        .auth-side {
            flex: 1;
            background: linear-gradient(160deg, #27ae60 0%, #1a7a44 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            color: #fff;
            text-align: center;
        }

        .auth-side img {
            width: 100px;
            margin-bottom: 28px;
            filter: brightness(0) invert(1);
        }

        .auth-side h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .auth-side p {
            font-size: 15px;
            opacity: 0.85;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .auth-side a.side-link {
            display: inline-block;
            border: 2px solid rgba(255, 255, 255, 0.7);
            color: #fff;
            padding: 10px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .auth-side a.side-link:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #fff;
        }

        .auth-form-wrap {
            flex: 1.2;
            padding: 50px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form-wrap h1 {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
        }

        .auth-form-wrap .subtitle {
            font-size: 14px;
            color: #888;
            margin-bottom: 32px;
        }

        .auth-alert {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #444;
            margin-bottom: 7px;
        }

        .form-group .input-icon-wrap {
            position: relative;
        }

        .form-group .input-icon-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
            background: #fafafa;
        }

        .form-group input:focus {
            border-color: #27ae60;
            box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.12);
            background: #fff;
        }

        .form-error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 14px;
            color: #555;
            cursor: pointer;
        }

        .remember-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #27ae60;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            color: #27ae60;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, #27ae60, #1a7a44);
            color: #fff;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.5px;
            transition: opacity 0.2s, transform 0.1s;
            box-shadow: 0 4px 14px rgba(39, 174, 96, 0.3);
        }

        .btn-auth:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-auth:active {
            transform: translateY(0);
        }

        .auth-footer-text {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #777;
        }

        .auth-footer-text a {
            color: #27ae60;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 680px) {
            .auth-side {
                display: none;
            }

            .auth-form-wrap {
                padding: 40px 28px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="auth-page">
        <div class="auth-card">

            {{-- Left Branding Side --}}
            <div class="auth-side">
                <img src="{{ asset('assets/img/Rectangle 2.png') }}" alt="Logo">
                <h2>{{ __('Welcome Back!') }}</h2>
                <p>{{ __('Sign in to access your orders, favorites, and more.') }}</p>
                <a href="{{ route('register') }}" class="side-link">{{ __('Create Account') }}</a>
            </div>

            {{-- Right Form Side --}}
            <div class="auth-form-wrap">
                <h1>{{ __('Sign In') }}</h1>
                <p class="subtitle">{{ __('Enter your credentials to continue') }}</p>

                @if (session('status'))
                    <div class="auth-alert">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">{{ __('Email Address') }}</label>
                        <div class="input-icon-wrap">
                            <i class="fa-regular fa-envelope"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="example@email.com">
                        </div>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">{{ __('Password') }}</label>
                        <div class="input-icon-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-row">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" id="remember_me">
                            {{ __('Remember me') }}
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">{{ __('Forgot password?') }}</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-auth">{{ __('Sign In') }}</button>
                </form>

                <p class="auth-footer-text">
                    {{ __("Don't have an account?") }}
                    <a href="{{ route('register') }}">{{ __('Register Now') }}</a>
                </p>
            </div>

        </div>
    </div>
@endsection
