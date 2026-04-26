@extends('front.layout.master')
@section('title', __('Register') . ' | ' . env('APP_NAME'))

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
            max-width: 940px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
            overflow: hidden;
        }

        .auth-form-wrap {
            flex: 1.4;
            padding: 48px 52px;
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
            margin-bottom: 28px;
        }

        .form-row-2 {
            display: flex;
            gap: 16px;
        }

        .form-row-2 .form-group {
            flex: 1;
        }

        .form-group {
            margin-bottom: 18px;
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
            margin-top: 6px;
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
            margin-top: 20px;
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

        .auth-side {
            flex: 0.9;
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
            width: 90px;
            margin-bottom: 28px;
            filter: brightness(0) invert(1);
        }

        .auth-side h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .auth-side p {
            font-size: 14px;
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

        .password-hint {
            font-size: 12px;
            color: #999;
            margin-top: 4px;
        }

        @media (max-width: 700px) {
            .auth-side {
                display: none;
            }

            .auth-form-wrap {
                padding: 36px 24px;
            }

            .form-row-2 {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="auth-page">
        <div class="auth-card">

            {{-- Left Form Side --}}
            <div class="auth-form-wrap">
                <h1>{{ __('Create Account') }}</h1>
                <p class="subtitle">{{ __('Join us and start shopping today') }}</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">{{ __('Full Name') }}</label>
                        <div class="input-icon-wrap">
                            <i class="fa-regular fa-user"></i>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                autofocus autocomplete="name" placeholder="{{ __('Your full name') }}">
                        </div>
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">{{ __('Email Address') }}</label>
                        <div class="input-icon-wrap">
                            <i class="fa-regular fa-envelope"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="username" placeholder="example@email.com">
                        </div>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="password">{{ __('Password') }}</label>
                            <div class="input-icon-wrap">
                                <i class="fa-solid fa-lock"></i>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    placeholder="••••••••">
                            </div>
                            @error('password')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                            <p class="password-hint">{{ __('At least 8 characters') }}</p>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                            <div class="input-icon-wrap">
                                <i class="fa-solid fa-lock"></i>
                                <input id="password_confirmation" type="password" name="password_confirmation" required
                                    autocomplete="new-password" placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-auth">{{ __('Create Account') }}</button>
                </form>

                <p class="auth-footer-text">
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}">{{ __('Sign In') }}</a>
                </p>
            </div>

            {{-- Right Branding Side --}}
            <div class="auth-side">
                <img src="{{ asset('assets/img/Rectangle 2.png') }}" alt="Logo">
                <h2>{{ __('Welcome!') }}</h2>
                <p>{{ __('Already have an account? Sign in and continue your journey.') }}</p>
                <a href="{{ route('login') }}" class="side-link">{{ __('Sign In') }}</a>
            </div>

        </div>
    </div>
@endsection
