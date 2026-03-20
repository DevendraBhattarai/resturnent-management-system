@extends('admin.layouts.app')

@section('page-title', 'Settings')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Settings</h2>
        <p class="page-subtitle">Manage your account and preferences</p>
    </div>
</div>

<style>
    .page-header {
        margin-bottom: 2rem;
    }

    .page-subtitle {
        color: var(--color-text-muted);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .settings-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 1.5rem;
    }

    .settings-nav {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .settings-nav-item {
        padding: 0.875rem 1rem;
        border-radius: 8px;
        font-weight: 500;
        color: var(--color-text-muted);
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .settings-nav-item:hover {
        background: var(--color-surface-hover);
        color: var(--color-text);
    }

    .settings-nav-item.active {
        background: rgba(255, 107, 53, 0.1);
        color: var(--color-accent);
    }

    .settings-section {
        display: none;
    }

    .settings-section.active {
        display: block;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .theme-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .theme-card {
        padding: 1.5rem;
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        position: relative;
    }

    .theme-card:hover {
        border-color: var(--color-accent);
        transform: translateY(-2px);
    }

    .theme-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.05);
    }

    .theme-preview {
        width: 100%;
        height: 120px;
        border-radius: 8px;
        margin-bottom: 1rem;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .theme-header {
        height: 30%;
        display: flex;
        align-items: center;
        padding: 0 1rem;
    }

    .theme-body {
        height: 70%;
        padding: 1rem;
    }

    .theme-label {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .theme-description {
        font-size: 0.75rem;
        color: var(--color-text-muted);
    }

    .checkmark {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--color-accent);
        color: white;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .theme-card.selected .checkmark {
        display: flex;
    }

    .password-requirements {
        background: var(--color-bg);
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid var(--color-border);
        margin-top: 1rem;
    }

    .password-requirements ul {
        list-style: none;
        padding: 0;
        margin: 0.5rem 0 0 0;
    }

    .password-requirements li {
        padding: 0.25rem 0;
        font-size: 0.875rem;
        color: var(--color-text-muted);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .password-requirements li::before {
        content: '•';
        color: var(--color-accent);
    }

    @media (max-width: 1024px) {
        .settings-container {
            grid-template-columns: 1fr;
        }

        .settings-nav {
            flex-direction: row;
            overflow-x: auto;
        }

        .theme-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="settings-container" x-data="settingsManager()">
    <!-- Settings Navigation -->
    <div class="card" style="position: sticky; top: 24px; height: fit-content;">
        <div class="card-body">
            <div class="settings-nav">
                <div class="settings-nav-item" :class="{ 'active': activeTab === 'profile' }" @click="activeTab = 'profile'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                </div>

                <div class="settings-nav-item" :class="{ 'active': activeTab === 'password' }" @click="activeTab = 'password'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Password
                </div>

                <div class="settings-nav-item" :class="{ 'active': activeTab === 'theme' }" @click="activeTab = 'theme'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                    </svg>
                    Theme
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Content -->
    <div>
        <!-- Profile Settings -->
        <div class="settings-section" :class="{ 'active': activeTab === 'profile' }">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Profile Information</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update-profile') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" 
                                       name="name" 
                                       class="form-input" 
                                       value="{{ old('name', auth()->user()->name) }}" 
                                       required>
                                @error('name')
                                    <div style="color: var(--color-danger); font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" 
                                       name="email" 
                                       class="form-input" 
                                       value="{{ old('email', auth()->user()->email) }}" 
                                       required>
                                @error('email')
                                    <div style="color: var(--color-danger); font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            @if(auth()->user()->phone)
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" 
                                       name="phone" 
                                       class="form-input" 
                                       value="{{ old('phone', auth()->user()->phone) }}">
                                @error('phone')
                                    <div style="color: var(--color-danger); font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                        </div>

                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border);">
                            <button type="submit" class="btn btn-primary">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Password Settings -->
        <div class="settings-section" :class="{ 'active': activeTab === 'password' }">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Change Password</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update-password') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label class="form-label">Current Password *</label>
                                <input type="password" 
                                       name="current_password" 
                                       class="form-input" 
                                       required>
                                @error('current_password')
                                    <div style="color: var(--color-danger); font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">New Password *</label>
                                <input type="password" 
                                       name="password" 
                                       class="form-input" 
                                       required>
                                @error('password')
                                    <div style="color: var(--color-danger); font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Confirm New Password *</label>
                                <input type="password" 
                                       name="password_confirmation" 
                                       class="form-input" 
                                       required>
                            </div>
                        </div>

                        <div class="password-requirements">
                            <strong style="font-size: 0.875rem;">Password Requirements:</strong>
                            <ul>
                                <li>At least 8 characters long</li>
                                <li>Contains uppercase and lowercase letters</li>
                                <li>Contains at least one number</li>
                                <li>Contains at least one special character</li>
                            </ul>
                        </div>

                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border);">
                            <button type="submit" class="btn btn-primary">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Theme Settings -->
        <div class="settings-section" :class="{ 'active': activeTab === 'theme' }">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Theme Preferences</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update-theme') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <p style="color: var(--color-text-muted); margin-bottom: 1.5rem;">Choose a color theme for your admin panel</p>

                        <div class="theme-grid">
                            <!-- Dark Theme (Default) -->
                            <label class="theme-card" :class="{ 'selected': selectedTheme === 'dark' }">
                                <input type="radio" name="theme" value="dark" style="display: none;" x-model="selectedTheme">
                                <div class="theme-preview" style="background: #1a1d2e;">
                                    <div class="theme-header" style="background: #252836;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #FF6B35; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #4ECDC4; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #FFE66D;"></div>
                                    </div>
                                    <div class="theme-body" style="background: #1a1d2e;">
                                        <div style="width: 60%; height: 8px; background: #252836; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 80%; height: 8px; background: #252836; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 40%; height: 8px; background: #252836; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="theme-label">Dark (Default)</div>
                                <div class="theme-description">Classic dark mode</div>
                                <div class="checkmark">✓</div>
                            </label>

                            <!-- Blue Theme -->
                            <label class="theme-card" :class="{ 'selected': selectedTheme === 'blue' }">
                                <input type="radio" name="theme" value="blue" style="display: none;" x-model="selectedTheme">
                                <div class="theme-preview" style="background: #0f1729;">
                                    <div class="theme-header" style="background: #1e3a8a;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #3b82f6; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #60a5fa; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #93c5fd;"></div>
                                    </div>
                                    <div class="theme-body" style="background: #0f1729;">
                                        <div style="width: 60%; height: 8px; background: #1e3a8a; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 80%; height: 8px; background: #1e3a8a; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 40%; height: 8px; background: #1e3a8a; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="theme-label">Ocean Blue</div>
                                <div class="theme-description">Cool blue tones</div>
                                <div class="checkmark">✓</div>
                            </label>

                            <!-- Purple Theme -->
                            <label class="theme-card" :class="{ 'selected': selectedTheme === 'purple' }">
                                <input type="radio" name="theme" value="purple" style="display: none;" x-model="selectedTheme">
                                <div class="theme-preview" style="background: #1e1b2e;">
                                    <div class="theme-header" style="background: #6b21a8;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #a855f7; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #c084fc; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #e9d5ff;"></div>
                                    </div>
                                    <div class="theme-body" style="background: #1e1b2e;">
                                        <div style="width: 60%; height: 8px; background: #6b21a8; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 80%; height: 8px; background: #6b21a8; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 40%; height: 8px; background: #6b21a8; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="theme-label">Deep Purple</div>
                                <div class="theme-description">Rich purple shades</div>
                                <div class="checkmark">✓</div>
                            </label>

                            <!-- Green Theme -->
                            <label class="theme-card" :class="{ 'selected': selectedTheme === 'green' }">
                                <input type="radio" name="theme" value="green" style="display: none;" x-model="selectedTheme">
                                <div class="theme-preview" style="background: #0f2015;">
                                    <div class="theme-header" style="background: #065f46;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #34d399; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #6ee7b7;"></div>
                                    </div>
                                    <div class="theme-body" style="background: #0f2015;">
                                        <div style="width: 60%; height: 8px; background: #065f46; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 80%; height: 8px; background: #065f46; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 40%; height: 8px; background: #065f46; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="theme-label">Forest Green</div>
                                <div class="theme-description">Natural green tones</div>
                                <div class="checkmark">✓</div>
                            </label>

                            <!-- Red Theme -->
                            <label class="theme-card" :class="{ 'selected': selectedTheme === 'red' }">
                                <input type="radio" name="theme" value="red" style="display: none;" x-model="selectedTheme">
                                <div class="theme-preview" style="background: #2d1212;">
                                    <div class="theme-header" style="background: #991b1b;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #ef4444; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #f87171; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #fca5a5;"></div>
                                    </div>
                                    <div class="theme-body" style="background: #2d1212;">
                                        <div style="width: 60%; height: 8px; background: #991b1b; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 80%; height: 8px; background: #991b1b; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 40%; height: 8px; background: #991b1b; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="theme-label">Ruby Red</div>
                                <div class="theme-description">Bold red accent</div>
                                <div class="checkmark">✓</div>
                            </label>

                            <!-- Teal Theme -->
                            <label class="theme-card" :class="{ 'selected': selectedTheme === 'teal' }">
                                <input type="radio" name="theme" value="teal" style="display: none;" x-model="selectedTheme">
                                <div class="theme-preview" style="background: #0d2328;">
                                    <div class="theme-header" style="background: #0f766e;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #14b8a6; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #2dd4bf; margin-right: 4px;"></div>
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #5eead4;"></div>
                                    </div>
                                    <div class="theme-body" style="background: #0d2328;">
                                        <div style="width: 60%; height: 8px; background: #0f766e; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 80%; height: 8px; background: #0f766e; border-radius: 4px; margin-bottom: 6px;"></div>
                                        <div style="width: 40%; height: 8px; background: #0f766e; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="theme-label">Turquoise Teal</div>
                                <div class="theme-description">Fresh teal colors</div>
                                <div class="checkmark">✓</div>
                            </label>
                        </div>

                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border);">
                            <button type="submit" class="btn btn-primary">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Apply Theme
                            </button>
                            <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 1rem;">
                                Note: Theme changes will be applied immediately after saving.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function settingsManager() {
    return {
        activeTab: 'profile',
        selectedTheme: '{{ auth()->user()->theme ?? 'dark' }}'
    }
}
</script>
@endpush

@endsection