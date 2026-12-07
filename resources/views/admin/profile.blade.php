@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">Account & Security Settings</h2>
            <p class="rk-subtitle">Manage your profile information, login email address, and account password.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="rk-btn-light">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Top Blue Profile Summary Banner -->
    <div class="prof-banner-card">
        <div class="prof-banner-left">
            <div class="prof-avatar-lg">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <div class="prof-user-name">{{ $user->name }}</div>
                <div class="prof-user-meta">
                    <span><i class="fa-regular fa-envelope"></i> {{ $user->email }}</span>
                    @if($user->phone)
                        <span>•</span>
                        <span><i class="fa-solid fa-phone"></i> {{ $user->phone }}</span>
                    @endif
                </div>
            </div>
        </div>

        <span class="prof-role-chip">
            <i class="fa-solid fa-shield-halved"></i> {{ str_replace('_', ' ', $user->role) }} Account
        </span>
    </div>

    <!-- 2-Column Profile & Password Forms -->
    <div class="rk-grid-2">
        <!-- Left Card: Update Profile & Login Email -->
        <div class="crm-card">
            <div class="prof-card-head">
                <div class="prof-card-icon">
                    <i class="fa-regular fa-id-card"></i>
                </div>
                <div>
                    <div class="prof-card-title">Profile & Login Email</div>
                    <div class="prof-card-sub">Update your display name, login email, and phone number</div>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="prof-field-group">
                    <label class="form-label" for="profName">Full Name</label>
                    <input type="text" id="profName" name="name" value="{{ old('name', $user->name) }}" class="form-control"
                        required>
                </div>

                <div class="prof-field-group">
                    <label class="form-label" for="profEmail">Login Email Address</label>
                    <input type="email" id="profEmail" name="email" value="{{ old('email', $user->email) }}"
                        class="form-control" required>
                </div>

                <div class="prof-field-group">
                    <label class="form-label" for="profPhone">Phone Number</label>
                    <input type="text" id="profPhone" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="form-control" placeholder="+91 9876543210">
                </div>

                <button type="submit" class="btn-navy">
                    <i class="fa-solid fa-check"></i> Save Email & Profile
                </button>
            </form>
        </div>

        <!-- Right Card: Change Password with Show/Hide Eye Buttons -->
        <div class="crm-card">
            <div class="prof-card-head">
                <div class="prof-card-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <div class="prof-card-title">Change Account Password</div>
                    <div class="prof-card-sub">Choose a strong password (minimum 6 characters)</div>
                </div>
            </div>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="prof-field-group">
                    <label class="form-label" for="currentPass">Current Password</label>
                    <div class="prof-pass-wrap">
                        <input type="password" id="currentPass" name="current_password" class="form-control"
                            placeholder="Enter current password" required>
                        <button type="button" class="prof-eye-btn" data-target="currentPass" title="Show / Hide">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="prof-field-group">
                    <label class="form-label" for="newPass">New Password</label>
                    <div class="prof-pass-wrap">
                        <input type="password" id="newPass" name="password" class="form-control"
                            placeholder="Enter new password" required>
                        <button type="button" class="prof-eye-btn" data-target="newPass" title="Show / Hide">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="prof-field-group">
                    <label class="form-label" for="confirmPass">Confirm New Password</label>
                    <div class="prof-pass-wrap">
                        <input type="password" id="confirmPass" name="password_confirmation" class="form-control"
                            placeholder="Re-enter new password" required>
                        <button type="button" class="prof-eye-btn" data-target="confirmPass" title="Show / Hide">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-navy">
                    <i class="fa-solid fa-key"></i> Update Password
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.prof-eye-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(this.getAttribute('data-target'));
                    const icon = this.querySelector('i');
                    if (!input || !icon) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';

                    icon.classList.toggle('fa-eye', !isHidden);
                    icon.classList.toggle('fa-eye-slash', isHidden);
                });
            });
        });
    </script>
@endpush