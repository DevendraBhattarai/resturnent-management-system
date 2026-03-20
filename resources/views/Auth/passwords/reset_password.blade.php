@extends('auth.layout')

@section('title', 'Reset Password')
@section('auth-title', 'Reset Password')
@section('auth-subtitle', 'Enter your new password')

@section('content')
<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <!-- Token -->
    <input type="hidden" name="token" value="{{ $token }}">

    <!-- Email -->
    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" 
               id="email" 
               name="email" 
               class="form-input {{ $errors->has('email') ? 'input-error' : '' }}" 
               value="{{ $email ?? old('email') }}" 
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

    <!-- New Password -->
    <div class="form-group">
        <label for="password" class="form-label">New Password</label>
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Reset Password
    </button>
</form>
@endsection
