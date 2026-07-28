@extends('customer.layouts.main')

@section('title','Profile Settings')

@section('headerTitle')
    Profile Settings
@endsection

@section('headerSubtitle')
    Manage your account information and preferences
@endsection

@section('header-actions')
    <form method="POST" action="{{ route('customer.logout') }}">
        @csrf
        <button type="submit" class="btn-outline">Log Out</button>
    </form>
@endsection

@section('content')
    {{-- Mobile header title/subtitle (ensure visible on mobile for profile page) --}}
    <div class="page-mobile-title">
        <h1 style="margin:0;font-size:1.25rem;font-weight:700;">Profile Settings</h1>
        <p style="margin:6px 0 0;color:var(--muted-foreground);font-size:0.95rem;">Manage your account information and preferences</p>
    </div>
    {{-- toasts handled globally in layout --}}
    <!-- Account Statistics -->
    <div class="profile-card" style="margin-top:20px;">
      <div class="profile-section-title">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" style="color: var(--primary);">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke-width="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6" stroke-width="2" stroke-linecap="round"></line>
          <line x1="8" y1="2" x2="8" y2="6" stroke-width="2" stroke-linecap="round"></line>
          <line x1="3" y1="10" x2="21" y2="10" stroke-width="2" stroke-linecap="round"></line>
        </svg>
        <h2>Account Statistics</h2>
      </div>

      <div class="stats-grid-profile">
        <div class="stat-item">
          <div class="stat-item-icon blue">
            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"></path>
            </svg>
          </div>
          <div class="stat-item-content">
            <p>Total Bookings</p>
            <p>{{ $totalBookings ?? 0 }}</p>
          </div>
        </div>

        <div class="stat-item">
          <div class="stat-item-icon green">
            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path>
            </svg>
          </div>
          <div class="stat-item-content">
            <p>Completed Rides</p>
            <p>{{ $completedBookings ?? 0 }}</p>
          </div>
        </div>

        <div class="stat-item">
          <div class="stat-item-icon orange">
            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"></path>
            </svg>
          </div>
          <div class="stat-item-content">
            <p>Member Since</p>
            <p style="font-size: 1.125rem;">{{ optional($user->created_at)->format('M Y') ?? '' }}</p>
          </div>
        </div>

        <div class="stat-item">
          <div class="stat-item-icon warning">
            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"></path>
            </svg>
          </div>
          <div class="stat-item-content">
            <p>Average Rating</p>
            <p style="font-size: 1.125rem;">N/A ⭐</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Personal Information -->
    <div class="profile-card" id="profileCard">
      <div style="display:flex;align-items:center;justify-content:space-between;">
        <div class="profile-section-title" style="margin:0;">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" style="color: var(--primary);">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            <circle cx="12" cy="7" r="4" stroke-width="2"></circle>
          </svg>
          <h2 style="display:inline-block;margin-left:8px;">Personal Information</h2>
        </div>
        <div>
          <button id="profileEditBtn" class="btn-outline" type="button" onclick="toggleProfileEdit(true)" title="Edit profile" style="display:{{ ($errors->has('name') || $errors->has('email') || $errors->has('phone') || $errors->has('avatar')) ? 'none' : 'inline-flex' }};align-items:center;gap:6px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"></path></svg>
            Edit
          </button>
        </div>
      </div>

      {{-- view mode --}}
      <div id="profileView" style="margin-top:12px; {{ ($errors->has('name') || $errors->has('email') || $errors->has('phone') || $errors->has('avatar')) ? 'display:none;' : '' }}">
        <div class="avatar-section" style="display:flex;flex-direction:column;align-items:center;gap:12px;text-align:center;padding:18px 0;">
          @if(!empty($user->avatar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))
            <div style="width:120px;height:120px;border-radius:9999px;overflow:hidden;border:6px solid #fff;background:#f3f4f6;box-shadow:0 6px 20px rgba(16,24,40,0.06);">
              <img id="avatarViewImg" src="{{ asset('storage/'.$user->avatar) }}?v={{ optional($user->updated_at)->timestamp ?? time() }}" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">
            </div>
          @else
            <div class="avatar" style="width:120px;height:120px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-size:28px;background:#f3f4f6;color:var(--primary);font-weight:700;border:6px solid #fff;box-shadow:0 6px 20px rgba(16,24,40,0.06);">{{ strtoupper(substr($user->name ?? 'C',0,2)) }}</div>
          @endif
          <div>
            <div style="font-weight:800;font-size:1.125rem;">{{ $user->name ?? '' }}</div>
            <div style="color:var(--muted-foreground);margin-top:6px;font-size:0.95rem;">{{ $user->email ?? '' }}</div>
            <div style="color:var(--muted-foreground);margin-top:4px;font-size:0.95rem;">{{ $user->phone ?? '' }}</div>
            <div class="mobile-edit-wrapper" style="display:none;margin-top:12px;">
              <button id="profileEditBtnMobile" class="btn-primary" type="button" onclick="toggleProfileEdit(true)" style="display:inline-flex;align-items:center;gap:8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"></path></svg>
                Edit profile
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- edit mode (hidden by default) --}}
      <form id="profileEditForm" action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" style="{{ ($errors->has('name') || $errors->has('email') || $errors->has('phone') || $errors->has('avatar')) ? 'display:block;margin-top:12px;' : 'display:none;margin-top:12px;' }}">
        @csrf
        @method('PUT')
        <div style="display:flex;flex-direction:column;align-items:center;gap:8px;margin-bottom:12px;">
          <div id="avatarPreviewWrapper" style="width:96px;height:96px;border-radius:8px;overflow:hidden;background:var(--muted);display:flex;align-items:center;justify-content:center;">
            @if(!empty($user->avatar))
              <img id="avatarPreview" src="{{ asset('storage/'.$user->avatar) }}" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">
            @else
              <div id="avatarInitials" style="font-weight:700;color:var(--primary);">{{ strtoupper(substr($user->name ?? 'C',0,2)) }}</div>
            @endif
          </div>
          <div style="text-align:center;">
            <label for="avatar" class="btn-outline" style="display:inline-block;margin-bottom:6px;font-weight:600;cursor:pointer;padding:8px 12px;border-radius:8px;">Choose file</label>
            <input type="file" name="avatar" id="avatar" accept="image/*" style="display:none;">
            <div style="margin-top:8px;">
              <span id="fileChosenText" style="color:var(--muted-foreground);font-size:0.95rem;">No file chosen</span>
            </div>
            <p style="margin:6px 0 0;color:var(--muted-foreground);font-size:0.85rem;">JPG, PNG or GIF. Max size 2MB</p>
          </div>
        </div>
        <div class="form-grid">
          <div class="form-group">
            <label for="fullName">Full Name</label>
            <input name="name" type="text" id="fullName" value="{{ old('name', $user->name ?? '') }}">
            @error('name') <div style="color:#b91c1c;margin-top:6px;font-size:0.95rem;">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input name="email" type="email" id="email" value="{{ old('email', $user->email ?? '') }}">
            @error('email') <div style="color:#b91c1c;margin-top:6px;font-size:0.95rem;">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input name="phone" type="tel" id="phone" value="{{ old('phone', $user->phone ?? '') }}">
            @error('phone') <div style="color:#b91c1c;margin-top:6px;font-size:0.95rem;">{{ $message }}</div> @enderror
          </div>
        </div>

        <div style="display:flex;gap:8px;margin-top:12px;">
          <button type="submit" class="btn-primary">Save Changes</button>
          <button type="button" class="btn-outline" onclick="toggleProfileEdit(false)">Cancel</button>
        </div>
      </form>
    </div>

    <!-- Security Settings -->
    <div class="profile-card" id="securityCard" style="margin-top:12px;">
      <div class="profile-section-title" style="display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:8px;">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" style="color: var(--primary);">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke-width="2"></rect>
            <path d="M7 11V7a5 5 0 0110 0v4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
          <h2 style="margin:0;">Security Settings</h2>
        </div>
        <div>
          <button id="changePasswordBtn" type="button" class="btn-primary" onclick="togglePasswordEdit(true)">Change/Update password</button>
        </div>
      </div>

      {{-- password edit form hidden by default --}}
        <form id="passwordForm" action="{{ route('customer.change-password') }}" method="POST" style="{{ ($errors->has('current_password') || $errors->has('new_password') || $errors->has('new_password_confirmation')) ? 'display:block;margin-top:12px;' : 'display:none;margin-top:12px;' }}">
        @csrf
        @method('PUT')
        <div class="form-grid">
          <div class="form-group">
            <label for="currentPassword">Current Password</label>
            <input name="current_password" type="password" id="currentPassword">
            @error('current_password') <div style="color:#b91c1c;margin-top:6px;font-size:0.95rem;">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label for="newPassword">New Password</label>
            <input name="new_password" type="password" id="newPassword">
            @error('new_password') <div style="color:#b91c1c;margin-top:6px;font-size:0.95rem;">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label for="confirmPassword">Confirm New Password</label>
            <input name="new_password_confirmation" type="password" id="confirmPassword">
            @error('new_password_confirmation') <div style="color:#b91c1c;margin-top:6px;font-size:0.95rem;">{{ $message }}</div> @enderror
          </div>
        </div>

        <div style="display:flex;gap:8px;margin-top:12px;">
          <button type="submit" class="btn-primary">Update Password</button>
          <button type="button" class="btn-outline" onclick="togglePasswordEdit(false)">Cancel</button>
        </div>
      </form>
    </div>
@push('scripts')
    <script>
        function toggleProfileEdit(enable) {
            const view = document.getElementById('profileView');
            const form = document.getElementById('profileEditForm');
            const editBtn = document.getElementById('profileEditBtn');
            const editBtnMobile = document.getElementById('profileEditBtnMobile');
            if (enable) {
                if (view) view.style.display = 'none';
                if (form) form.style.display = 'block';
                if (editBtn) editBtn.style.display = 'none';
                if (editBtnMobile) editBtnMobile.style.display = 'none';
            } else {
                if (view) view.style.display = 'block';
                if (form) form.style.display = 'none';
                if (editBtn) editBtn.style.display = 'inline-flex';
                if (editBtnMobile) editBtnMobile.style.display = 'inline-flex';
            }
        }

        function togglePasswordEdit(enable) {
            const form = document.getElementById('passwordForm');
            const btn = document.getElementById('changePasswordBtn');
            if (enable) {
                if (form) form.style.display = 'block';
                if (btn) btn.style.display = 'none';
            } else {
                if (form) form.style.display = 'none';
                if (btn) btn.style.display = 'inline-block';
            }
        }
        // Avatar preview
        const avatarInput = document.getElementById('avatar');
        if (avatarInput) {
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                const fileText = document.getElementById('fileChosenText');
                if (!file) {
                    if (fileText) fileText.textContent = 'No file chosen';
                    return;
                }
                if (fileText) fileText.textContent = file.name;
                const reader = new FileReader();
                reader.onload = function(ev) {
                    let img = document.getElementById('avatarPreview');
                    const initials = document.getElementById('avatarInitials');
                    if (!img) {
                        const wrapper = document.getElementById('avatarPreviewWrapper');
                        img = document.createElement('img');
                        img.id = 'avatarPreview';
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        if (initials) initials.style.display = 'none';
                        if (wrapper) wrapper.innerHTML = '';
                        if (wrapper) wrapper.appendChild(img);
                    }
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            });
        }
        // Preserve scroll position across submit so page doesn't jump to top on validation errors
        (function() {
            const forms = ['profileEditForm','passwordForm'];
            forms.forEach(id => {
                const f = document.getElementById(id);
                if (!f) return;
                f.addEventListener('submit', function() {
                    try { sessionStorage.setItem('savedScroll', String(window.scrollY || window.pageYOffset || 0)); } catch(e){}
                });
            });

            @if($errors->any())
                // restore saved scroll
                document.addEventListener('DOMContentLoaded', function() {
                    try {
                        const s = sessionStorage.getItem('savedScroll');
                        if (s !== null) {
                            window.scrollTo(0, parseInt(s,10) || 0);
                            sessionStorage.removeItem('savedScroll');
                        }
                    } catch(e){}
                    // focus first invalid field (priority order)
                    @if($errors->has('name'))
                        document.getElementById('fullName')?.focus();
                    @elseif($errors->has('email'))
                        document.getElementById('email')?.focus();
                    @elseif($errors->has('phone'))
                        document.getElementById('phone')?.focus();
                    @elseif($errors->has('avatar'))
                        document.getElementById('avatar')?.focus();
                    @elseif($errors->has('current_password'))
                        document.getElementById('currentPassword')?.focus();
                    @elseif($errors->has('new_password'))
                        document.getElementById('newPassword')?.focus();
                    @elseif($errors->has('new_password_confirmation'))
                        document.getElementById('confirmPassword')?.focus();
                    @endif
                });
            @endif
        })();
    </script>
@endpush

    {{-- removed duplicate Account Statistics (kept at top) --}}
@endsection


