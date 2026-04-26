@extends('front.layout.master')
@section('title', __('Profile') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .profile-page {
            max-width: 700px;
            margin: 60px auto;
            padding: 0 20px 60px;
        }

        .profile-page h1 {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
        }

        .profile-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 24px;
        }

        .profile-card h2 {
            font-size: 18px;
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
        }

        .profile-card p.subtitle {
            font-size: 14px;
            color: #888;
            margin-bottom: 24px;
        }

        .profile-card label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #444;
            margin-bottom: 6px;
        }

        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }

        .profile-card input:focus {
            border-color: #27ae60;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-error {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 4px;
        }

        .btn-save {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-save:hover {
            background: #219150;
        }

        .btn-danger {
            background: #e74c3c;
            color: #fff;
            border: none;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .unverified-notice {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #856404;
            margin-top: 8px;
        }

        .unverified-notice button {
            background: none;
            border: none;
            color: #856404;
            text-decoration: underline;
            cursor: pointer;
            font-size: 13px;
            padding: 0;
        }
    </style>
@endsection

@section('content')
    <div class="profile-page">
        <h1>{{ __('My Profile') }}</h1>

        {{-- Update Profile Information --}}
        <div class="profile-card">
            <h2>{{ __('Profile Information') }}</h2>
            <p class="subtitle">{{ __("Update your account's profile information and email address.") }}</p>

            @if (session('status') === 'profile-updated')
                <div class="alert-success">{{ __('Profile updated successfully.') }}</div>
            @endif

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-group">
                    <label for="name">{{ __('Name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        autofocus />
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">{{ __('Email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                        required />
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                        <div class="unverified-notice">
                            {{ __('Your email address is unverified.') }}
                            <button
                                form="send-verification">{{ __('Click here to re-send the verification email.') }}</button>
                            @if (session('status') === 'verification-link-sent')
                                <p style="color:#155724;margin-top:6px;">{{ __('A new verification link has been sent.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn-save">{{ __('Save') }}</button>
            </form>
        </div>

        {{-- Update Password --}}
        <div class="profile-card">
            <h2>{{ __('Update Password') }}</h2>
            <p class="subtitle">{{ __('Use a long, random password to keep your account secure.') }}</p>

            @if (session('status') === 'password-updated')
                <div class="alert-success">{{ __('Password updated successfully.') }}</div>
            @endif

            <form method="post" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group">
                    <label for="current_password">{{ __('Current Password') }}</label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" />
                    @error('current_password', 'updatePassword')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">{{ __('New Password') }}</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" />
                    @error('password', 'updatePassword')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" />
                </div>

                <button type="submit" class="btn-save">{{ __('Save') }}</button>
            </form>
        </div>

        {{-- Delete Account --}}
        <div class="profile-card">
            <h2 style="color:#e74c3c;">{{ __('Delete Account') }}</h2>
            <p class="subtitle">{{ __('Once your account is deleted, all data will be permanently deleted.') }}</p>

            <form method="post" action="{{ route('profile.destroy') }}"
                onsubmit="return confirm('{{ __('Are you sure you want to delete your account?') }}')">
                @csrf
                @method('delete')

                <div class="form-group">
                    <label for="del_password">{{ __('Your Password') }}</label>
                    <input type="password" id="del_password" name="password" autocomplete="current-password" />
                    @error('password', 'userDeletion')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-danger">{{ __('Delete Account') }}</button>
            </form>
        </div>
    </div>
@endsection
