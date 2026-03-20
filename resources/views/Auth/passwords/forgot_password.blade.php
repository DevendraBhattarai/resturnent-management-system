@extends('auth.layout')

@section('title', 'Forgot Password')
@section('auth-title', 'Forgot Password?')
@section('auth-subtitle', 'Enter your email to receive a password reset link')

@section('content')
<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <!-- Email -->
    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" 
               id="email" 
               name="email" 
               class="form-input {{ $errors->has('email') ? 'input-error' : '' }}" 
               value="{{ old('email') }}" 
               placeholder="you@example.com"
               required 
               autofocus>
        @error('email')
            <div class="error-message">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        Send Reset Link
    </button>

    <!-- Back to Login -->
    <div class="form-footer">
        <a href="{{ route('login') }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Login
        </a>
    </div>
</form>
@endsection
