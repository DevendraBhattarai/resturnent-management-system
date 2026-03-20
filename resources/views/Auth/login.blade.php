@extends('auth.layout')

@section('title', 'Login')
@section('auth-title', 'Welcome Back')
@section('auth-subtitle', 'Sign in to your account to continue')

@section('content')
<form method="POST" action="{{ route('login') }}">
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

    <!-- Password -->
    <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input type="password" 
               id="password" 
               name="password" 
               class="form-input {{ $errors->has('password') ? 'input-error' : '' }}" 
               placeholder="••••••••"
               required>
        @error('password')
            <div class="error-message">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Remember Me & Forgot Password -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div class="checkbox-group" style="margin-bottom: 0;">
            <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Remember me</label>
        </div>
        <a href="{{ route('password.request') }}" style="font-size: 0.875rem; color: var(--color-accent); text-decoration: none;">
            Forgot password?
        </a>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
        </svg>
        Sign In
    </button>

    <!-- Register Link -->
    <div class="form-footer">
        <span class="link-text">Don't have an account? </span>
        <a href="{{ route('register') }}">Create one now</a>
    </div>
</form>
@endsection
