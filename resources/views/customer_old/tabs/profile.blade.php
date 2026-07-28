{{-- Profile Tab --}}
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Profile Settings</h1>
        <p class="dashboard-subtitle">Manage your account information and preferences</p>
    </div>
    <div class="header-actions">
        <form method="POST" action="{{ route('customer.logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-out-alt"></i>
                Log Out
            </button>
        </form>
    </div>
</div>
<div class="profile-container">
    <div class="profile-grid">
        <!-- Profile Information -->
        <div class="profile-card">
            <div class="profile-card-header">
                <h3>
                    <i class="fas fa-user"></i>
                    Personal Information
                </h3>
            </div>

            <form method="POST" action="{{ route('customer.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Avatar Section -->
                <div class="avatar-section">
                    <div class="avatar-current">
                        @if ($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" id="avatarPreview">
                        @else
                            <div class="avatar-placeholder" id="avatarPreview">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                    </div>
                    <div class="avatar-upload">
                        <input type="file" name="avatar" id="avatar" accept="image/*" style="display: none;"
                            onchange="previewAvatar(this)">
                        <label for="avatar" class="btn btn-outline">
                            <i class="fas fa-camera"></i>
                            Change Photo
                        </label>
                        <p class="avatar-hint">JPG, PNG or GIF. Max size 2MB</p>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            required>
                        @error('name')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}">
                        @error('email')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                            required>
                        @error('phone')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Security Settings -->
        <div class="profile-card">
            <div class="profile-card-header">
                <h3>
                    <i class="fas fa-shield-alt"></i>
                    Security Settings
                </h3>
            </div>

            <form method="POST" action="{{ route('customer.change-password') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" name="current_password" id="current_password" required>
                    @error('current_password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" name="new_password" id="new_password" required>
                    @error('new_password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="new_password_confirmation">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-key"></i>
                        Change Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Statistics -->
        <div class="profile-card">
            <div class="profile-card-header">
                <h3>
                    <i class="fas fa-chart-bar"></i>
                    Account Statistics
                </h3>
            </div>

            <div class="stats-list">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-label">Total Bookings</div>
                        <div class="stat-value">{{ $user->bookings()->count() }}</div>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-label">Completed Rides</div>
                        <div class="stat-value">{{ $user->bookings()->where('booking_status', 'completed')->count() }}
                        </div>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-label">Member Since</div>
                        <div class="stat-value">{{ $user->created_at->format('M Y') }}</div>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-label">Average Rating</div>
                        <div class="stat-value">
                            @php
                                $avgRating = $user->bookings()->whereNotNull('ride_rating')->avg('ride_rating');
                            @endphp
                            {{ $avgRating ? number_format($avgRating, 1) : 'N/A' }} ⭐
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
