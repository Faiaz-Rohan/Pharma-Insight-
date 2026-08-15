<x-app-layout>

<style>
    .profile-page {
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .profile-heading {
        margin-bottom: 24px;
    }

    .profile-heading h1 {
        margin: 0;
        color: #0f172a;
        font-size: 30px;
        font-weight: 700;
    }

    .profile-heading p {
        margin: 7px 0 0;
        color: #64748b;
        font-size: 14px;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .profile-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.06);
    }

    .profile-summary {
        text-align: center;
    }

    .profile-avatar-large {
        width: 100px;
        height: 100px;
        margin: 0 auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        font-weight: 700;
    }

    .profile-summary h2 {
        margin: 18px 0 5px;
        color: #0f172a;
        font-size: 20px;
    }

    .profile-summary-email {
        color: #64748b;
        font-size: 13px;
        word-break: break-word;
    }

    .profile-role {
        display: inline-block;
        margin-top: 14px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 700;
    }

    .profile-meta {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
    }

    .profile-meta-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        font-size: 13px;
    }

    .profile-meta-label {
        color: #64748b;
    }

    .profile-meta-value {
        color: #0f172a;
        font-weight: 600;
    }

    .profile-form-section + .profile-form-section {
        margin-top: 22px;
    }

    .profile-section-title {
        margin-bottom: 20px;
    }

    .profile-section-title h2 {
        margin: 0;
        color: #0f172a;
        font-size: 19px;
        font-weight: 700;
    }

    .profile-section-title p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .profile-form-group {
        margin-bottom: 18px;
    }

    .profile-label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .profile-input {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: #0f172a;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    .profile-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .profile-input:disabled {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }

    .profile-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .profile-help {
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
    }

    .profile-button {
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        background: #2563eb;
        color: #ffffff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s;
    }

    .profile-button:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .password-button {
        background: #0f172a;
    }

    .password-button:hover {
        background: #1e293b;
    }

    .profile-success {
        margin-bottom: 20px;
        padding: 13px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 900px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h1>My Profile</h1>
        <p>Manage your personal information and account password.</p>
    </div>

    @if(session('status') === 'profile-updated')
        <div class="profile-success">
            Profile information updated successfully.
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div class="profile-success">
            Password updated successfully.
        </div>
    @endif

    <div class="profile-layout">

        {{-- Profile summary --}}
        <aside class="profile-card profile-summary">

            <div class="profile-avatar-large">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <h2>{{ $user->name }}</h2>

            <div class="profile-summary-email">
                {{ $user->email }}
            </div>

            <span class="profile-role">
                {{ $user->role?->name ?? 'No Role Assigned' }}
            </span>

            <div class="profile-meta">

                <div class="profile-meta-row">
                    <span class="profile-meta-label">User ID</span>
                    <span class="profile-meta-value">#{{ $user->id }}</span>
                </div>

                <div class="profile-meta-row">
                    <span class="profile-meta-label">Account Status</span>
                    <span class="profile-meta-value">Active</span>
                </div>

            </div>

        </aside>

        <div>

            {{-- Update profile --}}
            <section class="profile-card profile-form-section">

                <div class="profile-section-title">
                    <h2>Personal Information</h2>
                    <p>Update your name and email address.</p>
                </div>

                <form
                    method="POST"
                    action="{{ route('profile.update') }}"
                >
                    @csrf
                    @method('PATCH')

                    <div class="profile-form-group">
                        <label for="name" class="profile-label">
                            Full Name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="profile-input"
                            value="{{ old('name', $user->name) }}"
                            required
                            autocomplete="name"
                        >

                        @error('name')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="profile-form-group">
                        <label for="email" class="profile-label">
                            Email Address
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="profile-input"
                            value="{{ old('email', $user->email) }}"
                            required
                            autocomplete="username"
                        >

                        @error('email')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="profile-form-group">
                        <label class="profile-label">
                            Assigned Role
                        </label>

                        <input
                            type="text"
                            class="profile-input"
                            value="{{ $user->role?->name ?? 'No Role Assigned' }}"
                            disabled
                        >

                        <div class="profile-help">
                            Only an authorized administrator can change roles.
                        </div>
                    </div>

                    <button type="submit" class="profile-button">
                        Save Changes
                    </button>
                </form>

            </section>

            {{-- Change password --}}
            <section
                id="change-password"
                class="profile-card profile-form-section"
            >

                <div class="profile-section-title">
                    <h2>Change Password</h2>
                    <p>Enter your current password before setting a new one.</p>
                </div>

                <form
                    method="POST"
                    action="{{ route('password.update') }}"
                >
                    @csrf
                    @method('PUT')

                    <div class="profile-form-group">
                        <label
                            for="current_password"
                            class="profile-label"
                        >
                            Current Password
                        </label>

                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            class="profile-input"
                            autocomplete="current-password"
                            required
                        >

                        @error('current_password', 'updatePassword')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="profile-form-group">
                        <label for="password" class="profile-label">
                            New Password
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="profile-input"
                            autocomplete="new-password"
                            required
                        >

                        @error('password', 'updatePassword')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="profile-form-group">
                        <label
                            for="password_confirmation"
                            class="profile-label"
                        >
                            Confirm New Password
                        </label>

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="profile-input"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="profile-button password-button"
                    >
                        Update Password
                    </button>
                </form>

            </section>

        </div>

    </div>

</div>

</x-app-layout>