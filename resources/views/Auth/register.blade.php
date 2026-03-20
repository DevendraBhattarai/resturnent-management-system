@extends('auth.layout')

@section('title', 'Register')
@section('auth-title', 'Create Account')
@section('auth-subtitle', 'Join us to start ordering delicious food')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="form-group">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" 
               id="name" 
               name="name" 
               class="form-input {{ $errors->has('name') ? 'input-error' : '' }}" 
               value="{{ old('name') }}" 
               placeholder="John Doe"
               required 
               autofocus>
        @error('name')
            <div class="error-message">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Email -->
    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" 
               id="email" 
               name="email" 
               class="form-input {{ $errors->has('email') ? 'input-error' : '' }}" 
               value="{{ old('email') }}" 
               placeholder="you@example.com"
               required>
        @error('email')
            <div class="error-message">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Phone (Optional) -->
    <div class="form-group">
        <label for="phone" class="form-label">Phone Number <span style="color: var(--color-text-muted); font-weight: 400;">(Optional)</span></label>
        <input type="tel" 
               id="phone" 
               name="phone" 
               class="form-input {{ $errors->has('phone') ? 'input-error' : '' }}" 
               value="{{ old('phone') }}" 
               placeholder="+1 (555) 000-0000">
        @error('phone')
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
        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">
            Must be at least 8 characters with uppercase, lowercase, numbers, and symbols
        </p>
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" 
               id="password_confirmation" 
               name="password_confirmation" 
               class="form-input" 
               placeholder="••••••••"
               required>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
        Create Account
    </button>

    <!-- Login Link -->
    <div class="form-footer">
        <span class="link-text">Already have an account? </span>
        <a href="{{ route('login') }}">Sign in</a>
    </div>
</form>
@endsection
