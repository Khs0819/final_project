@extends('front.layout.master')
@section('title', __('Forgot Password') . ' | ' . env('APP_NAME'))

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

        .auth-card-simple {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
            overflow: hidden;
        }

        .auth-card-top {
            background: linear-gradient(135deg, #27ae60, #1a7a44);
            padding: 36px 40px 32px;
            text-align: center;
            color: #fff;
        }

        .auth-card-top .icon-circle {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 26px;
        }

        .auth-card-top h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .auth-card-top p {
            font-size: 14px;
            opacity: 0.85;
            line-height: 1.5;
        }

        .auth-card-body {
            padding: 36px 40px;
        }

        .auth-alert {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 22px;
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
        }

        .btn-auth:hover {
            opacity: 0.92;
            transform: translateY(-1px);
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
    </style>
@endsection

@section('content')
    <div class="auth-page">
        <div class="auth-card-simple">

            <div class="auth-card-top">
                <div class="icon-circle">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h2>{{ __('Forgot Password?') }}</h2>
                <p>{{ __("No worries! Enter your email and we'll send you a reset link.") }}</p>
            </div>

            <div class="auth-card-body">
                @if (session('status'))
                    <div class="auth-alert">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">{{ __('Email Address') }}</label>
                        <div class="input-icon-wrap">
                            <i class="fa-regular fa-envelope"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus placeholder="example@email.com">
                        </div>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-auth">{{ __('Send Reset Link') }}</button>
                </form>

                <p class="auth-footer-text">
                    <a href="{{ route('login') }}">
                        <i class="fa-solid fa-arrow-left" style="font-size:11px;"></i>
                        {{ __('Back to Sign In') }}
                    </a>
                </p>
            </div>

        </div>
    </div>
@endsection
