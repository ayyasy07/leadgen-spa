@extends('user.layouts.auth')

@section('title', 'Reset Password — LeadGen Spa')

@section('content')

<div class="auth-container">
    <div class="auth-logo">
        <div class="logo-badge">
            <i class="fa-solid fa-spa"></i>
        </div>
        <span class="brand-name">LeadGen</span>
        <h2>Reset Password</h2>
        <p>Choose a new password for your account</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" id="resetForm">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-wrapper">
                <i class="fa-regular fa-envelope icon-left"></i>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $email) }}"
                       placeholder="your@email.com"
                       required autocomplete="email">
            </div>
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-lock icon-left"></i>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="At least 8 characters"
                       required autocomplete="new-password">
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-lock icon-left"></i>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Repeat your new password"
                       required autocomplete="new-password">
            </div>
        </div>

        <button type="submit" class="auth-btn">
            <span id="btnText">Reset Password</span>
        </button>
    </form>

    <div class="auth-link">
        Remember your password? <a href="{{ route('login') }}">Back to Login</a>
    </div>
</div>

@endsection