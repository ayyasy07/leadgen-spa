@extends('user.layouts.auth')

@section('title', 'Forgot Password — LeadGen Spa')

@section('content')

<div class="auth-container">
    <div class="auth-logo">
        <div class="logo-badge">
            <i class="fa-solid fa-spa"></i>
        </div>
        <span class="brand-name">LeadGen</span>
        <h2>Forgot Password</h2>
        <p>Enter your email and we'll send you a reset link</p>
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

    <form method="POST" action="{{ route('password.email') }}" id="forgotForm">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-wrapper">
                <i class="fa-regular fa-envelope icon-left"></i>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="your@email.com"
                       required autofocus autocomplete="email">
            </div>
        </div>

        <button type="submit" class="auth-btn">
            <span id="btnText">Send Reset Link</span>
        </button>
    </form>

    <div class="auth-link">
        Remember your password? <a href="{{ route('login') }}">Back to Login</a>
    </div>
</div>

@endsection