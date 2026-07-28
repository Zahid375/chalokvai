<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Optional: VAPID public key for direct Web Push; set FIREBASE_VAPID_KEY in .env if using VAPID subscription --}}
    <meta name="firebase-vapid-key" content="{{ env('FIREBASE_VAPID_KEY', '') }}">
    <title>Account - ChalokVai</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        body {
            padding-top: 75px;
        }

        /* Standardized Header Styles */
        .header {
            background: #000000;
            color: #fff;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            min-height: 75px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        @media (max-width: 768px) {
            .header-title {
                display: none !important;
            }
        }

        /* Language Dropdown */
        .language-dropdown {
            position: absolute;
            right: 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .language-dropdown .globe-icon {
            color: #ffffff;
            font-size: 24px;
            transition: color 0.3s;
        }

        .language-dropdown:hover .globe-icon {
            color: #cccccc;
        }

        .language-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 10px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .language-menu.show {
            display: block;
        }

        .language-menu-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            color: #333;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .language-menu-item:last-child {
            border-bottom: none;
        }

        .language-menu-item:hover {
            background: #f5f5f5;
        }

        .language-menu-item.active {
            background: #f0f0f0;
            font-weight: 600;
            color: #000;
        }
    </style>
</head>

<body>
    <div class="min-h-screen bg-background profile-page">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                style="height:44px; width:auto; position:absolute; left:20px;">
            <h1 class="header-title">
                <span data-i18n="header_title">Account</span>
            </h1>

            <!-- Language Dropdown -->
            <div class="language-dropdown" id="languageDropdown">
                <i class="fas fa-globe globe-icon"></i>
                <div class="language-menu" id="languageMenu">
                    <div class="language-menu-item active" data-lang="en">English</div>
                    <div class="language-menu-item" data-lang="bn">বাংলা</div>
                </div>
            </div>
        </div>

        <!-- Mobile Top Navigation -->
        <div class="profile-mobile-nav">
            <div class="profile-nav-scroll">
                <button class="profile-nav-item active" data-section="profile">
                    <i class="fas fa-user"></i>
                    <span data-i18n="nav_profile">Profile</span>
                </button>
                <button class="profile-nav-item" data-section="referrals">
                    <i class="fas fa-address-book"></i>
                    <span data-i18n="nav_referrals">Referrals</span>
                </button>
                <button class="profile-nav-item" data-section="documents">
                    <i class="fas fa-file-alt"></i>
                    <span data-i18n="nav_documents">Documents</span>
                </button>
                <button class="profile-nav-item" data-section="references">
                    <i class="fas fa-users"></i>
                    <span>References</span>
                </button>
                <button class="profile-nav-item" data-section="additionalDocs">
                    <i class="fas fa-folder-plus"></i>
                    <span>Additional Documents</span>
                </button>
                <button class="profile-nav-item" data-section="city">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Preferred City</span>
                </button>
                <button class="profile-nav-item" data-section="settings">
                    <i class="fas fa-cog"></i>
                    <span>Settings & Security</span>
                </button>
                <button class="profile-nav-item" data-section="support">
                    <i class="fas fa-question-circle"></i>
                    <span>Support</span>
                </button>
                <button class="profile-nav-item profile-logout-mobile" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </div>
        </div>

        <div class="profile-layout">
            <!-- Left Sidebar - Desktop -->
            <div class="profile-desktop-sidebar">
                <nav class="profile-sidebar-nav">
                    <button class="profile-sidebar-item active" data-section="profile" title="Profile">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="referrals" title="Referrals">
                        <i class="fas fa-address-book"></i>
                        <span>Referrals</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="documents" title="Documents">
                        <i class="fas fa-file-alt"></i>
                        <span>Documents</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="references" title="References">
                        <i class="fas fa-users"></i>
                        <span>References</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="additionalDocs" title="Additional Documents">
                        <i class="fas fa-folder-plus"></i>
                        <span>Additional Documents</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="city" title="Preferred City">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Preferred City</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="settings" title="Settings & Security">
                        <i class="fas fa-cog"></i>
                        <span>Settings & Security</span>
                    </button>
                    <button class="profile-sidebar-item" data-section="support" title="Support">
                        <i class="fas fa-question-circle"></i>
                        <span>Support</span>
                    </button>
                </nav>

                <!-- Logout Button -->
                <div class="profile-sidebar-logout">
                    <button class="profile-logout-btn" onclick="logout()" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>

            <!-- Main Content -->
            <div class="profile-main-content">
                <div class="profile-content-container">
                    <!-- Profile Section -->
                    <div id="profileSection" class="profile-section active">
                        <div class="profile-main-card">
                            <div class="profile-photo-section">
                                <div class="profile-avatar-large">
                                    @if ($driver->avatar)
                                        <img src="{{ asset('storage/' . $driver->avatar) }}" alt="Profile Photo">
                                    @else
                                        <i class="fas fa-user"></i>
                                    @endif
                                </div>
                                <div class="profile-basic-info">
                                    <h2 id="profileName">{{ $driver->name }}</h2>
                                    <p id="profilePhone">{{ $driver->phone }}</p>
                                    <div class="profile-verification-badge">
                                        @if (isset($isVerified) ? $isVerified : $profile->isVerified())
                                            <i class="fas fa-check-circle"></i>
                                            <span>Verified Driver</span>
                                        @else
                                            <i class="fas fa-clock"></i>
                                            <span>Verification Pending</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="profile-stats">
                                <div class="stat-item">
                                    <div class="stat-value">
                                        @php
                                            $avg = $avgRating !== null ? floatval($avgRating) : 0;
                                            $filled = floor($avg);
                                            $half = $avg - $filled >= 0.5 ? 1 : 0;
                                            $empty = 5 - $filled - $half;
                                        @endphp
                                        <span class="rating-stars">
                                            @for ($i = 0; $i < $filled; $i++)
                                                <i class="fas fa-star" style="color:#fbbf24;"></i>
                                            @endfor
                                            @if ($half)
                                                <i class="fas fa-star-half-alt" style="color:#fbbf24;"></i>
                                            @endif
                                            @for ($i = 0; $i < $empty; $i++)
                                                <i class="far fa-star" style="color:#fbbf24;"></i>
                                            @endfor
                                        </span>
                                        <span style="margin-left:6px;">
                                            {{ $avgRating !== null ? number_format($avgRating, 2) : 'N/A' }}
                                            @if ($ratingsCount > 0)
                                                <small class="text-muted"
                                                    style="font-size:0.95em;">({{ $ratingsCount }})</small>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="stat-label">Rating</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">
                                        {{ $driver->bookings()->where('booking_status', 'completed')->count() }}</div>
                                    <div class="stat-label">Total Trips</div>
                                </div>
                            </div>
                        </div>

                        <div class="profile-details-card">
                            <h3>Profile Details</h3>
                            <div class="profile-detail-items">
                                <button class="profile-detail-item" onclick="showEditProfile()">
                                    <div class="detail-icon">
                                        <i class="fas fa-edit"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-title">Edit Profile</div>
                                        <div class="detail-subtitle">Update your personal information</div>
                                    </div>
                                    <i class="fas fa-chevron-right detail-arrow"></i>
                                </button>

                                <button class="profile-detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-title">Phone Number</div>
                                        <div class="detail-subtitle" id="profilePhoneDetail">{{ $driver->phone }}
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-right detail-arrow"></i>
                                </button>

                                <button class="profile-detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-title">Email Address</div>
                                        <div class="detail-subtitle" id="profileEmailDetail">
                                            {{ $driver->email ?? 'Not provided' }}</div>
                                    </div>
                                    <i class="fas fa-chevron-right detail-arrow"></i>
                                </button>

                                <button class="profile-detail-item" onclick="showUploadPhoto()">
                                    <div class="detail-icon">
                                        <i class="fas fa-camera"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-title">Profile Photo</div>
                                        <div class="detail-subtitle">Update your profile picture</div>
                                    </div>
                                    <i class="fas fa-chevron-right detail-arrow"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    <!-- Documents Section -->
                    <div id="documentsSection" class="section">
                        <div class="documents-header">
                            <h2><i class="fas fa-file-alt"></i> Documents</h2>
                            <p>Upload and manage your verification documents</p>
                        </div>

                        <div class="documents-grid">
                            <div class="document-card">
                                <div class="document-header">
                                    <h3><i class="fas fa-shield-check"></i> Document Verification</h3>
                                </div>

                                <div class="document-items">
                                    <!-- Driver's License -->
                                    <div
                                        class="document-item {{ $documentStatus['license'] ?? ($profile->drivers_license_status ?? 'pending') }}">
                                        <div class="document-info">
                                            <div class="document-icon">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                            <div class="document-details">
                                                <h4>Driver's License</h4>
                                                <p class="document-status">
                                                    @php $doc = $documents['license'] ?? null; @endphp
                                                    @if ($doc)
                                                        Uploaded: {{ optional($doc->created_at)->format('d/m/Y') }}
                                                    @else
                                                        Not uploaded
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="document-actions">
                                            <span
                                                class="status-badge {{ $documentStatus['license'] ?? 'pending' }}">{{ ucfirst($documentStatus['license'] ?? 'pending') }}</span>
                                            <button class="btn-upload" onclick="uploadDocument('drivers_license')">
                                                @php $has = isset($documents['license']) && $documents['license']; @endphp
                                                <i class="fas fa-{{ $has ? 'sync-alt' : 'upload' }}"></i>
                                                {{ $has ? 'Replace' : 'Upload' }}
                                            </button>
                                        </div>
                                    </div>

                                    <!-- National Identity Card -->
                                    <div
                                        class="document-item {{ $documentStatus['nid'] ?? ($profile->drivers_nid_status ?? 'pending') }}">
                                        <div class="document-info">
                                            <div class="document-icon">
                                                <i class="fas fa-id-badge"></i>
                                            </div>
                                            <div class="document-details">
                                                <h4>National Identity Card</h4>
                                                <p class="document-status">
                                                    @php $doc = $documents['nid'] ?? null; @endphp
                                                    @if ($doc)
                                                        Uploaded: {{ optional($doc->created_at)->format('d/m/Y') }}
                                                    @else
                                                        Not uploaded
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="document-actions">
                                            <span
                                                class="status-badge {{ $documentStatus['nid'] ?? 'pending' }}">{{ ucfirst($documentStatus['nid'] ?? 'pending') }}</span>
                                            <button class="btn-upload" onclick="uploadDocument('drivers_nid')">
                                                @php $has = isset($documents['nid']) && $documents['nid']; @endphp
                                                <i class="fas fa-{{ $has ? 'sync-alt' : 'upload' }}"></i>
                                                {{ $has ? 'Replace' : 'Upload' }}
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Proof of Address -->
                                    <div
                                        class="document-item {{ $documentStatus['address'] ?? ($profile->drivers_proof_of_address_status ?? 'pending') }}">
                                        <div class="document-info">
                                            <div class="document-icon">
                                                <i class="fas fa-home"></i>
                                            </div>
                                            <div class="document-details">
                                                <h4>Proof of Address</h4>
                                                <p class="document-status">
                                                    @php $doc = $documents['address'] ?? null; @endphp
                                                    @if ($doc)
                                                        @if ($doc->status === 'rejected')
                                                            {{ $doc->admin_notes ?? 'Document rejected. Please re-upload.' }}
                                                        @else
                                                            Uploaded: {{ optional($doc->created_at)->format('d/m/Y') }}
                                                        @endif
                                                    @else
                                                        Not uploaded
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="document-actions">
                                            <span
                                                class="status-badge {{ $documentStatus['address'] ?? 'pending' }}">{{ ucfirst($documentStatus['address'] ?? 'pending') }}</span>
                                            <button class="btn-upload"
                                                onclick="uploadDocument('drivers_proof_of_address')">
                                                @php $has = isset($documents['address']) && $documents['address']; @endphp
                                                <i class="fas fa-{{ $has ? 'sync-alt' : 'upload' }}"></i>
                                                {{ $has ? 'Replace' : 'Upload' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- References Section -->
                    <div id="referencesSection" class="section">
                        <div class="references-header">
                            <h2><i class="fas fa-users"></i> References</h2>
                            <button class="btn-add-reference" onclick="addReference()">
                                <i class="fas fa-plus"></i> Add Reference
                            </button>
                        </div>

                        <div class="references-grid">
                            @for ($i = 1; $i <= 3; $i++)
                                @php
                                    $reference = $references->where('reference_number', $i)->first();
                                @endphp
                                <div class="reference-card">
                                    <div class="reference-header">
                                        <h3><i class="fas fa-user-circle"></i> Reference {{ $i }}</h3>
                                        <span class="status-badge {{ $reference ? $reference->status : 'pending' }}">
                                            {{ $reference ? ucfirst($reference->status) : 'Pending' }}
                                        </span>
                                    </div>
                                    <div class="reference-form">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text" placeholder="Full name" class="form-input"
                                                id="ref{{ $i }}_name"
                                                value="{{ $reference->name ?? '' }}">
                                        </div>
                                        <div class="form-group">
                                            <label>Relation</label>
                                            <select class="form-select" id="ref{{ $i }}_relation">
                                                <option value="">Select relation</option>
                                                <option value="Friend"
                                                    {{ $reference && $reference->relation === 'Friend' ? 'selected' : '' }}>
                                                    Friend</option>
                                                <option value="Colleague"
                                                    {{ $reference && $reference->relation === 'Colleague' ? 'selected' : '' }}>
                                                    Colleague</option>
                                                <option value="Neighbor"
                                                    {{ $reference && $reference->relation === 'Neighbor' ? 'selected' : '' }}>
                                                    Neighbor</option>
                                                <option value="Family Member"
                                                    {{ $reference && $reference->relation === 'Family Member' ? 'selected' : '' }}>
                                                    Family Member</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Contact Number</label>
                                            <input type="tel" placeholder="Phone number" class="form-input"
                                                id="ref{{ $i }}_contact"
                                                value="{{ $reference->contact_number ?? '' }}">
                                        </div>
                                        <button class="btn-save-reference"
                                            onclick="saveReference({{ $i }})">
                                            {{ $reference ? 'Update' : 'Save' }} Reference
                                        </button>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Referrals Section -->
                    <div id="referralsSection" class="section">
                        <div class="referrals-header">
                            <h2><i class="fas fa-user-friends"></i> Referrals</h2>
                            <p class="text-muted">Invite friends and see the status of your referrals.</p>
                        </div>

                        <div class="invite-card"
                            style="background:#fff;padding:12px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.06);display:flex;gap:8px;align-items:center;margin-bottom:12px;">
                            <input type="tel" id="referralPhone" placeholder="Enter friend's phone number"
                                maxlength="32"
                                style="flex:1;padding:8px 10px;border:1px solid #e5e7eb;border-radius:6px;">
                            <button class="btn-invite" id="sendReferralBtn"
                                style="background:#2563eb;color:#fff;border:none;padding:8px 12px;border-radius:6px;display:inline-flex;gap:8px;align-items:center;">
                                <i class="fas fa-paper-plane"></i>
                                <span>Send Invite</span>
                            </button>
                        </div>

                        <div class="referrals-table-wrap"
                            style="background:#fff;padding:12px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.04);">
                            <table id="referralsTable" class="display" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Complete Trips</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($referrals) && $referrals->count())
                                        @foreach ($referrals as $ref)
                                            <tr id="ref-{{ $ref->id }}">
                                                <td>{{ $loop->iteration + ($referrals->currentPage() - 1) * $referrals->perPage() }}
                                                </td>
                                                <td>{{ $ref->referral_phone }}</td>
                                                <td>{{ ucfirst($ref->status) }}</td>
                                                <td>{{ $ref->complete_trip }}</td>
                                                <td>{{ $ref->created_at->diffForHumans() }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>

                            <div style="margin-top:10px;">
                                @if (isset($referrals) && method_exists($referrals, 'links'))
                                    {{ $referrals->links() }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- City Section -->
                    <div id="citySection" class="section">
                        <div class="city-card">
                            <h2>Preferred City</h2>
                            <div class="current-city">
                                <i class="fas fa-map-marker-alt"></i>
                                <span id="currentCity">{{ $profile->preferred_city ?? 'Not selected' }}</span>
                            </div>
                            <button class="btn-change-city" onclick="showCitySelector()">Change City</button>
                        </div>

                        <div class="city-info">
                            <h3>Available Cities</h3>
                            <div class="city-list">
                                @php
                                    $cities = ['Dhaka', 'Chittagong'];
                                @endphp
                                @foreach ($cities as $city)
                                    <div class="city-item {{ $profile->preferred_city === $city ? 'selected' : '' }}"
                                        onclick="selectCity('{{ $city }}')">
                                        <span>{{ $city }}</span>
                                        @if ($profile->preferred_city === $city)
                                            <i class="fas fa-check"></i>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Settings Section -->
                    <div id="settingsSection" class="section">
                        <!-- Language Preference -->
                        <div class="settings-group">
                            <h2><i class="fas fa-globe"></i> Language Preference</h2>
                            <div class="setting-item language-setting">
                                <div class="setting-content">
                                    <h3>App Language</h3>
                                    <p>Choose your preferred language</p>
                                </div>
                                <div class="language-selector">
                                    <select class="form-select" id="appLanguage" onchange="updateLanguage()">
                                        <option value="en"
                                            {{ $profile->language_preference === 'en' ? 'selected' : '' }}>English
                                        </option>
                                        <option value="hi"
                                            {{ $profile->language_preference === 'hi' ? 'selected' : '' }}>Hindi
                                        </option>
                                        <option value="es"
                                            {{ $profile->language_preference === 'es' ? 'selected' : '' }}>Spanish
                                        </option>
                                        <option value="fr"
                                            {{ $profile->language_preference === 'fr' ? 'selected' : '' }}>French
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Notifications -->
                        <div class="settings-group">
                            <h2><i class="fas fa-bell"></i> Notifications</h2>
                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>Push Notifications</h3>
                                    <p>Receive push notifications on your device</p>
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="pushNotifications"
                                        {{ $profile->push_notifications ? 'checked' : '' }}
                                        onchange="togglePushNotifications(this.checked)">
                                    <label for="pushNotifications"></label>
                                </div>
                            
                            </div>

                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>Email Notifications</h3>
                                    <p>Receive notifications via email</p>
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="emailNotifications"
                                        {{ $profile->email_notifications ? 'checked' : '' }}
                                        onchange="updateSetting('email_notifications', this.checked)">
                                    <label for="emailNotifications"></label>
                                </div>
                            </div>
                        </div>

                        <!-- Communication Preferences -->
                        <div class="settings-group">
                            <h2><i class="fas fa-comments"></i> Communication Preferences</h2>
                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>SMS Opt-out</h3>
                                    <p>Stop receiving SMS messages</p>
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="smsOptOut"
                                        {{ $profile->sms_opt_out ? 'checked' : '' }}
                                        onchange="updateSetting('sms_opt_out', this.checked)">
                                    <label for="smsOptOut"></label>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>WhatsApp Opt-out</h3>
                                    <p>Stop receiving WhatsApp messages</p>
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="whatsappOptOut"
                                        {{ $profile->whatsapp_opt_out ? 'checked' : '' }}
                                        onchange="updateSetting('whatsapp_opt_out', this.checked)">
                                    <label for="whatsappOptOut"></label>
                                </div>
                            </div>
                        </div>

                        <!-- Privacy -->
                        <div class="settings-group">
                            <h2><i class="fas fa-shield-alt"></i> Privacy</h2>
                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>Location Sharing</h3>
                                    <p>Share location with customers during trips</p>
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="locationSharing"
                                        {{ $profile->location_sharing ? 'checked' : '' }}
                                        onchange="updateSetting('location_sharing', this.checked)">
                                    <label for="locationSharing"></label>
                                </div>
                            </div>
                        </div>

                        <!-- Authentication & Security -->
                        <div class="settings-group auth-section">
                            <h2><i class="fas fa-shield-alt"></i> Authentication & Security</h2>

                            <!-- OTP Login Toggle -->
                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>OTP Login</h3>
                                    <p>Login using phone number and OTP verification</p>
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="otpLoginEnabled"
                                        {{ $profile->otp_login_enabled ? 'checked' : '' }}
                                        onchange="updateAuthPreference('otp_login_enabled', this.checked)">
                                    <label for="otpLoginEnabled"></label>
                                </div>
                            </div>

                            <!-- Password Login Toggle -->
                            <div class="setting-item">
                                <div class="setting-content">
                                    <h3>Password Login</h3>
                                    <p>Login using phone/email and password</p>
                                    @if (!$profile->hasPassword())
                                        <span class="warning-text">⚠️ Set a password first to enable this option</span>
                                    @endif
                                </div>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="passwordLoginEnabled"
                                        {{ $profile->password_login_enabled ? 'checked' : '' }}
                                        onchange="updateAuthPreference('password_login_enabled', this.checked)"
                                        {{ !$profile->hasPassword() ? 'disabled' : '' }}>
                                    <label for="passwordLoginEnabled"></label>
                                </div>
                            </div>

                            <!-- Password Management -->
                            <div class="setting-item password-management">
                                <div class="setting-content">
                                    <h3>Password Management</h3>
                                    <p>{{ $profile->hasPassword() ? 'Update your current password' : 'Set a password for your account' }}
                                    </p>
                                    @if ($profile->hasPassword())
                                        <small class="text-muted">Last updated:
                                            {{ $profile->password_set_at ? $profile->password_set_at->format('d M Y') : 'Never' }}</small>
                                    @endif
                                </div>
                                <button class="btn-primary" onclick="showPasswordForm()">
                                    {{ $profile->hasPassword() ? 'Change Password' : 'Set Password' }}
                                </button>
                            </div>
                        </div>

                        <!-- App Info -->
                        <div class="app-info-section">
                            <div class="app-info">
                                <p class="app-name">ChalokVai Driver App</p>
                                <p class="app-version">Version 2.1.1</p>
                            </div>
                        </div>
                    </div>

                    <!-- Support Section -->
                    <div id="supportSection" class="section">
                        <div class="support-options">
                            <div class="support-item">
                                <div class="support-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="support-content">
                                    <h3>Call Support</h3>
                                    <p>Get immediate help from our team</p>
                                </div>
                                <button class="btn-support" onclick="callSupport()">Call Now</button>
                            </div>

                            <div class="support-item">
                                <div class="support-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="support-content">
                                    <h3>Email Support</h3>
                                    <p>Send us your queries via email</p>
                                </div>
                                <button class="btn-support" onclick="emailSupport()">Send Email</button>
                            </div>

                            <div class="support-item">
                                <div class="support-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="support-content">
                                    <h3>Live Chat</h3>
                                    <p>Chat with our support team</p>
                                </div>
                                <button class="btn-support" onclick="startChat()">Start Chat</button>
                            </div>
                        </div>

                        <div class="faq-section">
                            <h2>Frequently Asked Questions</h2>
                            <div class="faq-item">
                                <div class="faq-question">How do I update my vehicle details?</div>
                                <div class="faq-answer">You can update vehicle details in the Profile section.</div>
                            </div>
                            <div class="faq-item">
                                <div class="faq-question">When do I receive payouts?</div>
                                <div class="faq-answer">Payouts are processed weekly on Mondays.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Spacing -->
                    <div class="profile-bottom-spacing"></div>
                </div>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="{{ route('driver.home') }}" class="nav-item" data-page="home">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('driver.trips') }}" class="nav-item" data-page="trips">
                <i class="fas fa-route"></i>
                <span>Trips</span>
            </a>
            <a href="{{ route('driver.earnings') }}" class="nav-item" data-page="earnings">
                <i class="fas fa-wallet"></i>
                <span>Earnings</span>
            </a>
            <a href="{{ route('driver.profile') }}" class="nav-item active" data-page="profile">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </nav>

        <!-- Toast -->
        <div id="toast" class="toast"></div>

        <!-- Hidden file input for document uploads -->
        <input type="file" id="documentUpload" accept=".jpg,.jpeg,.png,.pdf" style="display: none;"
            onchange="handleDocumentUpload()">
    </div>

    <script>
        // Set up CSRF token for AJAX requests
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let currentDocumentType = '';
        // Initialize Firebase (compat) for messaging if config present
        (function(){
            try {
                // Firebase web config - replace values with your project config if present
                const firebaseConfig = {
                    apiKey: "AIzaSyCSYQfcEsWjH3W5rKZuHFwccBu40UsXcFA",
                    authDomain: "godriver-edf94.firebaseapp.com",
                    projectId: "godriver-edf94",
                    storageBucket: "godriver-edf94.firebasestorage.app",
                    messagingSenderId: "914133858302",
                    appId: "1:914133858302:web:aaae37c05f695c864a72af",
                    measurementId: "G-SPC3SC4GK5"
                };

                // Load compat scripts dynamically and expose a ready promise so callers can await initialization
                window._firebaseReady = new Promise((resolve) => {
                    const script1 = document.createElement('script');
                    script1.src = 'https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js';
                    script1.onload = function() {
                        const script2 = document.createElement('script');
                        script2.src = 'https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging-compat.js';
                        script2.onload = function() {
                            try {
                                if (!window.firebase || !firebase.apps || !firebase.apps.length) {
                                    firebase.initializeApp(firebaseConfig);
                                }
                                const messaging = firebase.messaging();
                                messaging.onMessage((payload) => {
                                    console.log('Message received. ', payload);
                                    const title = (payload.notification && payload.notification.title) || 'Notification';
                                    const body = (payload.notification && payload.notification.body) || '';
                                    showToast(`${title}: ${body}`, 'info');
                                });
                                resolve(true);
                            } catch (e) {
                                console.warn('firebase init failed', e);
                                resolve(false);
                            }
                        };
                        script2.onerror = function() { resolve(false); };
                        document.head.appendChild(script2);
                    };
                    script1.onerror = function() { resolve(false); };
                    document.head.appendChild(script1);
                    // Safety timeout
                    setTimeout(() => { resolve(!!(window.firebase && window.firebase.apps && window.firebase.apps.length)); }, 8000);
                });
            } catch (e) {}
        })();

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast show ${type}`;

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Section navigation
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.profile-nav-item, .profile-sidebar-item');
            const sections = document.querySelectorAll('.section, .profile-section');

            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetSection = this.getAttribute('data-section');

                    // Skip logout button
                    if (this.classList.contains('profile-logout-mobile') || this.onclick) {
                        return;
                    }

                    console.log('Tab clicked:', targetSection);

                    // Remove active class from all nav items and sections
                    navItems.forEach(nav => nav.classList.remove('active'));
                    sections.forEach(section => section.classList.remove('active'));

                    // Add active class to clicked nav item and corresponding section
                    this.classList.add('active');

                    // Handle different section naming patterns
                    const sectionMap = {
                        'additionalDocs': 'additionalDocsSection',
                        'profile': 'profileSection',
                        'documents': 'documentsSection',
                        'references': 'referencesSection',
                        'city': 'citySection',
                        'settings': 'settingsSection',
                        'support': 'supportSection'
                    };

                    const sectionId = sectionMap[targetSection] || (targetSection + 'Section');

                    console.log('Looking for section:', sectionId);

                    const targetElement = document.getElementById(sectionId);
                    if (targetElement) {
                        targetElement.classList.add('active');
                        console.log('Section activated:', sectionId);
                    } else {
                        console.error('Section not found:', sectionId);
                        // Fallback: try to find any section with data-section attribute
                        const fallbackSection = document.querySelector(
                            `[data-section="${targetSection}"]`);
                        if (fallbackSection && fallbackSection.id) {
                            fallbackSection.classList.add('active');
                            console.log('Fallback section activated:', fallbackSection.id);
                        }
                    }
                    // Update the URL hash for referrals, clear it for other sections
                    try {
                        if (targetSection === 'referrals') {
                            // add #referrals without reloading
                            history.replaceState(null, '', location.pathname + location.search +
                                '#referrals');
                        } else {
                            // remove hash
                            history.replaceState(null, '', location.pathname + location.search);
                        }
                    } catch (e) {
                        // ignore history API errors
                    }
                });
            });

            // Activate section from URL hash or query param (e.g. #referrals or ?section=referrals)
            const activateSection = (sectionKey) => {
                if (!sectionKey) return;
                // remove active from all nav items and sections
                navItems.forEach(nav => nav.classList.remove('active'));
                sections.forEach(section => section.classList.remove('active'));

                // add active to all nav items that match the section key (mobile + sidebar)
                Array.from(navItems).forEach(n => {
                    if (n.getAttribute('data-section') === sectionKey) {
                        n.classList.add('active');
                    }
                });

                // compute section id and activate it
                const sectionMap = {
                    'additionalDocs': 'additionalDocsSection',
                    'profile': 'profileSection',
                    'documents': 'documentsSection',
                    'references': 'referencesSection',
                    'city': 'citySection',
                    'settings': 'settingsSection',
                    'support': 'supportSection'
                };
                const sectionId = sectionMap[sectionKey] || (sectionKey + 'Section');
                const targetElement = document.getElementById(sectionId);
                if (targetElement) {
                    targetElement.classList.add('active');
                }
            };

            const hash = (location.hash || '').replace('#', '');
            if (hash) {
                activateSection(hash);
            } else {
                const params = new URLSearchParams(location.search);
                const sectionParam = params.get('section');
                if (sectionParam) activateSection(sectionParam);
            }
        });

        function uploadDocument(documentType) {
            currentDocumentType = documentType;
            const fileInput = document.getElementById('documentUpload');
            if (fileInput) {
                fileInput.click();
            }
        }

        function handleDocumentUpload() {
            const fileInput = document.getElementById('documentUpload');
            const file = fileInput.files[0];

            if (!file) return;

            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                showToast('Please upload only JPEG, PNG, or PDF files', 'error');
                fileInput.value = '';
                return;
            }

            // Validate file size (2MB max)
            if (file.size > 2 * 1024 * 1024) {
                showToast('File size must be less than 2MB', 'error');
                fileInput.value = '';
                return;
            }

            // Show upload progress
            showToast('Uploading document...', 'info');

            const formData = new FormData();
            formData.append('document', file);
            formData.append('document_type', currentDocumentType);

            fetch('{{ route('driver.upload-document') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        showToast(data.message || 'Upload failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Upload failed. Please try again.', 'error');
                });

            // Reset file input
            fileInput.value = '';
        }

        function saveReference(referenceNumber) {
            const name = document.getElementById(`ref${referenceNumber}_name`).value;
            const relation = document.getElementById(`ref${referenceNumber}_relation`).value;
            const contact = document.getElementById(`ref${referenceNumber}_contact`).value;

            if (!name || !relation || !contact) {
                showToast('Please fill all reference fields', 'error');
                return;
            }

            fetch(`/driver/reference/${referenceNumber}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify({
                        name: name,
                        relation: relation,
                        contact_number: contact
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message || 'Failed to save reference', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        function selectCity(city) {
            fetch('{{ route('driver.profile.update') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify({
                        preferred_city: city
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(`Preferred city updated to ${city}`, 'success');
                        document.getElementById('currentCity').textContent = city;

                        // Update UI
                        document.querySelectorAll('.city-item').forEach(item => {
                            item.classList.remove('selected');
                            item.querySelector('.fas')?.remove();
                        });

                        const selectedItem = [...document.querySelectorAll('.city-item')].find(item =>
                            item.textContent.trim().startsWith(city)
                        );
                        if (selectedItem) {
                            selectedItem.classList.add('selected');
                            selectedItem.appendChild(document.createElement('i')).className = 'fas fa-check';
                        }
                    } else {
                        showToast('Failed to update city', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        function updateSetting(setting, value) {
            const data = {};
            data[setting] = value;

            fetch('{{ route('driver.profile.update') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Setting updated successfully', 'success');
                    } else {
                        showToast('Failed to update setting', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        function updateLanguage() {
            const language = document.getElementById('appLanguage').value;
            updateSetting('language_preference', language);
        }

        function callSupport() {
            window.location.href = 'tel:+911234567890';
        }

        function emailSupport() {
            window.location.href = 'mailto:support@drivepro.com';
        }

        function startChat() {
            showToast('Live chat will be available soon', 'info');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('{{ route('driver.logout') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': window.csrfToken
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = '{{ route('driver.login') }}';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        window.location.href = '{{ route('driver.login') }}';
                    });
            }
        }

        // Debug function to check sections
        function debugSections() {
            console.log('Available sections:');
            document.querySelectorAll('.section, .profile-section').forEach(section => {
                console.log(`- ${section.id}: ${section.classList.contains('active') ? 'active' : 'inactive'}`);
            });

            console.log('Navigation items:');
            document.querySelectorAll('.profile-nav-item, .profile-sidebar-item').forEach(nav => {
                console.log(
                    `- ${nav.getAttribute('data-section')}: ${nav.classList.contains('active') ? 'active' : 'inactive'}`
                );
            });
        }

        // Make debug function available globally
        window.debugSections = debugSections;

        // Profile editing functions
        function showEditProfile() {
            const modal = document.getElementById('profileEditModal');
            if (modal) {
                modal.style.display = 'block';
                document.body.classList.add('modal-open');
                preventBodyScroll();

                // Scroll to top of modal on mobile
                const modalContent = modal.querySelector('.modal-content');
                if (modalContent) {
                    modalContent.scrollTop = 0;
                }

                // Focus first input
                const firstInput = modal.querySelector('input[type="text"]');
                if (firstInput) {
                    setTimeout(() => firstInput.focus(), 100);
                }
            }
        }

        function hideProfileEditForm() {
            const modal = document.getElementById('profileEditModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                restoreBodyScroll();
            }
        }

        function submitProfileEdit() {
            const form = document.getElementById('profileEditForm');
            const formData = new FormData(form);

            // Convert to JSON
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                years_of_experience: formData.get('years_of_experience'),
                preferred_city: formData.get('preferred_city')
            };

            // Show loading state
            const submitBtn = document.querySelector('#profileEditModal .btn-primary');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            fetch('{{ route('driver.profile.update') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        hideProfileEditForm();
                        // Update profile display
                        updateProfileDisplay();
                        // Refresh page to show updated data
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showToast(data.message || 'Failed to update profile', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong. Please try again.', 'error');
                })
                .finally(() => {
                    // Restore button state
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
        }

        function updateProfileDisplay() {
            // Update displayed profile information
            const nameElement = document.querySelector('.profile-name h2');
            const emailElement = document.querySelector('.profile-info .contact-item:nth-child(2) .info-value');
            const phoneElement = document.getElementById('profilePhoneDetail');

            if (nameElement) {
                nameElement.textContent = document.getElementById('edit_name').value;
            }
            if (emailElement) {
                emailElement.textContent = document.getElementById('edit_email').value || 'Not provided';
            }
        }

        // Settings update function
        function updateSetting(setting, value) {
            const data = {
                [setting]: value
            };

            fetch('{{ route('driver.profile.update') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Setting updated successfully', 'success');
                    } else {
                        showToast(data.message || 'Failed to update setting', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        /**
         * Handle push notifications toggle.
         * When enabled, try to subscribe via the browser Push API (VAPID) or Firebase messaging if available,
         * then POST the resulting token/subscription to the server.
         */
        async function togglePushNotifications(enabled) {
            // Update server-side profile first (optimistic)
            updateSetting('push_notifications', enabled);

            if (!enabled) {
                // try to remove existing subscriptions stored locally (both firebase and web-push)
                try {
                    const firebaseToken = localStorage.getItem('push_subscription_token');
                    const pushJson = localStorage.getItem('push_subscription_json');
                    if (firebaseToken) {
                        await fetch('{{ route('driver.push.remove') }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': window.csrfToken
                            },
                            body: JSON.stringify({ token: firebaseToken })
                        });
                        localStorage.removeItem('push_subscription_token');
                    }
                    if (pushJson) {
                        await fetch('{{ route('driver.push.remove') }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': window.csrfToken
                            },
                            body: JSON.stringify({ token: pushJson })
                        });
                        localStorage.removeItem('push_subscription_json');
                    }
                } catch (e) {
                    console.warn('Failed to remove push subscription', e);
                }
                showToast('Push notifications disabled', 'info');
                return;
            }

            // Enabled -> subscribe with both Firebase (if available) and Push API
            try {
                const results = await subscribeBoth();
                // store tokens locally for removal later
                if (results.firebase) localStorage.setItem('push_subscription_token', results.firebase);
                if (results.push) localStorage.setItem('push_subscription_json', JSON.stringify(results.push));
                showToast('Push notifications enabled', 'success');
            } catch (e) {
                console.error('subscribeBoth failed', e);
                showToast('Failed to enable push notifications', 'error');
            }
        }

        // Utility to convert base64 VAPID key to Uint8Array
        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        // Wait for firebase compat to be initialized (poll)
        function waitForFirebase(timeout = 7000) {
            return new Promise(async (resolve) => {
                if (window._firebaseReady) {
                    const ok = await Promise.race([
                        window._firebaseReady,
                        new Promise(res => setTimeout(() => res(false), timeout))
                    ]);
                    return resolve(!!ok);
                }
                const start = Date.now();
                (function poll() {
                    if (window.firebase && firebase.messaging && firebase.apps && firebase.apps.length) {
                        return resolve(true);
                    }
                    if (Date.now() - start > timeout) return resolve(false);
                    setTimeout(poll, 200);
                })();
            });
        }

        // Subscribe both Firebase token (if available) and Web Push subscription, then POST both to server
        async function subscribeBoth() {
            const result = { firebase: null, push: null };
            if (!('serviceWorker' in navigator)) throw new Error('ServiceWorker not supported');

            // register service worker and wait until ready
            const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js').catch(()=>null);
            await navigator.serviceWorker.ready;

            // Ensure permission
            if (Notification.permission !== 'granted') {
                const perm = await Notification.requestPermission();
                if (perm !== 'granted') throw new Error('Permission denied');
            }

            // Firebase token (only if firebase initialized)
            try {
                const ready = await waitForFirebase(7000);
                if (ready) {
                    const messaging = firebase.messaging();
                    // try meta tag first, fallback to server endpoint
                    let vapidKey = (document.querySelector('meta[name=\"firebase-vapid-key\"]') || {}).content || '';
                    if (!vapidKey) {
                        try {
                            const vk = await fetch('/push/vapid-public').then(r=>r.json()).catch(()=>({vapid:''}));
                            vapidKey = vk.vapid || '';
                        } catch (e) { vapidKey = ''; }
                    }
                    const opts = {};
                    if (vapidKey) opts.vapidKey = vapidKey;
                    if (registration) opts.serviceWorkerRegistration = registration;
                    try {
                        const token = await messaging.getToken(opts);
                        if (token) result.firebase = token;
                    } catch (e) {
                        console.warn('firebase.getToken failed', e);
                    }
                } else {
                    console.warn('Firebase SDK not ready for messaging');
                }
            } catch (e) {
                console.warn('firebase flow failed', e);
            }

            // Push API subscription (VAPID)
            try {
                let vk = { vapid: '' };
                try { vk = await fetch('/push/vapid-public').then(r=>r.json()).catch(()=>({vapid:''})); } catch(e){}
                const vapid = vk.vapid || '';
                let sub = await registration.pushManager.getSubscription();
                if (!sub && vapid) {
                    sub = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(vapid)
                    });
                }
                if (sub) result.push = sub.toJSON ? sub.toJSON() : sub;
            } catch (e) {
                console.warn('pushManager subscribe/get failed', e);
            }

            // POST both to server (server will store whichever is present)
            try {
                await fetch('{{ route('driver.push.store') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken },
                    body: JSON.stringify({
                        firebase_token: result.firebase,
                        push_subscription: result.push
                    })
                });
            } catch (e) {
                console.warn('Failed to POST subscription to server', e);
            }

            return result;
        }

        // Language update function
        function updateLanguage() {
            const language = document.getElementById('appLanguage').value;
            updateSetting('language_preference', language);
        }

        // Authentication preference functions
        function updateAuthPreference(preference, value) {
            // Validate that at least one method stays enabled
            if (preference === 'otp_login_enabled' && !value) {
                const passwordEnabled = document.getElementById('passwordLoginEnabled').checked;
                const hasPassword = {{ $profile->hasPassword() ? 'true' : 'false' }};

                if (!passwordEnabled || !hasPassword) {
                    showToast('You must have password login enabled or set a password before disabling OTP login', 'error');
                    document.getElementById('otpLoginEnabled').checked = true;
                    return;
                }
            }

            fetch('{{ route('driver.auth-preferences.update') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify({
                        [preference]: value,
                        otp_login_enabled: document.getElementById('otpLoginEnabled').checked,
                        password_login_enabled: document.getElementById('passwordLoginEnabled').checked
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message || 'Failed to update preferences', 'error');
                        // Revert the toggle
                        document.getElementById(preference.replace('_', '') + 'LoginEnabled').checked = !value;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                    // Revert the toggle
                    document.getElementById(preference.replace('_', '') + 'LoginEnabled').checked = !value;
                });
        }

        // Password management functions
        function showPasswordForm() {
            const modal = document.getElementById('passwordModal');
            if (modal) {
                modal.style.display = 'block';
                document.body.classList.add('modal-open');
            }
        }

        function hidePasswordForm() {
            const modal = document.getElementById('passwordModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                // Clear form
                document.getElementById('passwordForm').reset();
            }
        }

        function submitPasswordForm() {
            const form = document.getElementById('passwordForm');
            const formData = new FormData(form);

            // Convert to JSON
            const data = {
                current_password: formData.get('current_password'),
                password: formData.get('password'),
                password_confirmation: formData.get('password_confirmation')
            };

            fetch('{{ route('driver.set-password') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        hidePasswordForm();
                        // Refresh page to update UI
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showToast(data.message || 'Failed to set password', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const passwordModal = document.getElementById('passwordModal');
            const profileModal = document.getElementById('profileEditModal');

            if (event.target === passwordModal) {
                hidePasswordForm();
            } else if (event.target === profileModal) {
                hideProfileEditForm();
            }
        }

        // Handle escape key to close modals
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const passwordModal = document.getElementById('passwordModal');
                const profileModal = document.getElementById('profileEditModal');

                if (passwordModal && passwordModal.style.display === 'block') {
                    hidePasswordForm();
                } else if (profileModal && profileModal.style.display === 'block') {
                    hideProfileEditForm();
                }
            }
        });

        // Prevent body scroll when modal is open
        function preventBodyScroll() {
            document.body.style.overflow = 'hidden';
            document.body.style.position = 'fixed';
            document.body.style.width = '100%';
        }

        function restoreBodyScroll() {
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.width = '';
        }
    </script>

    </script>

    <!-- Profile Edit Modal -->
    <div id="profileEditModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Profile</h2>
                <span class="close" onclick="hideProfileEditForm()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="profileEditForm">
                    <div class="form-group">
                        <label for="edit_name">Full Name</label>
                        <input type="text" id="edit_name" name="name" value="{{ $driver->name }}" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_email">Email Address</label>
                        <input type="email" id="edit_email" name="email" value="{{ $driver->email }}">
                    </div>

                    <div class="form-group">
                        <label for="edit_phone">Phone Number</label>
                        <input type="tel" id="edit_phone" name="phone" value="{{ $driver->phone }}" readonly>
                        <small class="help-text">Phone number cannot be changed</small>
                    </div>

                    <div class="form-group">
                        <label for="edit_experience">Years of Experience</label>
                        <input type="number" id="edit_experience" name="years_of_experience"
                            value="{{ $profile->years_of_experience ?? '' }}" min="0" max="50">
                    </div>

                    <div class="form-group">
                        <label for="edit_city">Preferred City</label>
                        <select id="edit_city" name="preferred_city">
                            <option value="">Select your preferred city</option>
                            <option value="Dhaka" {{ $profile->preferred_city === 'Dhaka' ? 'selected' : '' }}>Dhaka
                            </option>
                            <option value="Chittagong"
                                {{ $profile->preferred_city === 'Chittagong' ? 'selected' : '' }}>Chittagong</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="hideProfileEditForm()">Cancel</button>
                <button type="button" class="btn-primary" onclick="submitProfileEdit()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Password Modal -->
    <div id="passwordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>{{ $profile->hasPassword() ? 'Change Password' : 'Set Password' }}</h2>
                <span class="close" onclick="hidePasswordForm()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="passwordForm">
                    @if ($profile->hasPassword())
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" minlength="8" required>
                        <small class="help-text">Minimum 8 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            minlength="8" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="hidePasswordForm()">Cancel</button>
                <button type="button" class="btn-primary" onclick="submitPasswordForm()">
                    {{ $profile->hasPassword() ? 'Update Password' : 'Set Password' }}
                </button>
            </div>
        </div>
    </div>
</body>

</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    // Initialize referrals table and invite handler
    document.addEventListener('DOMContentLoaded', function() {
        try {
            if (window.jQuery && $.fn.dataTable) {
                // expose the DataTable instance so other functions can reload it
                window.referralsTable = $('#referralsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('driver.referrals') }}',
                        type: 'GET'
                    },
                    columns: [{
                            data: 'id',
                            name: 'id',
                            orderable: false
                        },
                        {
                            data: 'referral_phone',
                            name: 'referral_phone'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'complete_trip',
                            name: 'complete_trip'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        }
                    ],
                    searching: true,
                    ordering: true,
                    pageLength: 10,
                    lengthChange: false,
                    language: {
                        processing: 'Loading referrals...'
                    }
                });
            }
        } catch (e) {
            console.warn('DataTables init failed', e);
        }

        const btn = document.getElementById('sendReferralBtn');
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                sendReferralInvite();
            });
        }
    });

    function sendReferralInvite() {
        const phoneEl = document.getElementById('referralPhone');
        if (!phoneEl) return;
        const phone = phoneEl.value.trim();
        if (!phone) {
            showToast('Please enter a phone number', 'error');
            return;
        }

        const btn = document.getElementById('sendReferralBtn');
        btn.disabled = true;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending';

        fetch('{{ route('driver.invite') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    phone: phone
                })
            }).then(r => r.json())
            .then(data => {
                if (data && data.success) {
                    // reload DataTable rows from server so the new referral appears
                    if (window.referralsTable && typeof window.referralsTable.ajax === 'object') {
                        window.referralsTable.ajax.reload(null, false);
                    }
                    phoneEl.value = '';
                    showToast('Invite recorded', 'success');
                } else {
                    showToast((data && data.message) || 'Failed to record invite', 'error');
                }
            }).catch(err => {
                console.error('Invite error', err);
                showToast('Something went wrong', 'error');
            }).finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
    }

    // Translation Logic
    const translations = {
        en: {
            header_title: "Account",
            nav_profile: "Profile",
            nav_referrals: "Referrals",
            nav_documents: "Documents",
            nav_references: "References",
            nav_additional: "Additional Documents",
            nav_city: "Preferred City",
            nav_settings: "Settings & Security",
            nav_support: "Support",
            nav_logout: "Logout"
        },
        bn: {
            header_title: "অ্যাকাউন্ট",
            nav_profile: "প্রোফাইল",
            nav_referrals: "রেফারেল",
            nav_documents: "নথিপত্র",
            nav_references: "রেফারেন্স",
            nav_additional: "অতিরিক্ত নথিপত্র",
            nav_city: "পছন্দসই শহর",
            nav_settings: "সেটিংস ও নিরাপত্তা",
            nav_support: "সহায়তা",
            nav_logout: "লগআউট"
        }
    };

    function translatePage(lang) {
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (translations[lang] && translations[lang][key]) {
                el.textContent = translations[lang][key];
            }
        });
        document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
    }

    // Language dropdown toggle
    const languageDropdown = document.getElementById('languageDropdown');
    const languageMenu = document.getElementById('languageMenu');

    if (languageDropdown) {
        languageDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
            languageMenu.classList.toggle('show');
        });
    }

    document.addEventListener('click', function () {
        if (languageMenu) {
            languageMenu.classList.remove('show');
        }
    });

    const menuItems = document.querySelectorAll('.language-menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', function () {
            menuItems.forEach(mi => mi.classList.remove('active'));
            this.classList.add('active');

            const lang = this.getAttribute('data-lang');
            translatePage(lang);
            localStorage.setItem('selectedLang', lang);
            languageMenu.classList.remove('show');
        });
    });

    // Initialize language
    const savedLang = localStorage.getItem('selectedLang') || 'en';
    const activeMenuItem = document.querySelector(`.language-menu-item[data-lang="${savedLang}"]`);
    if (activeMenuItem) {
        menuItems.forEach(mi => mi.classList.remove('active'));
        activeMenuItem.classList.add('active');
        translatePage(savedLang);
    } else {
        translatePage('en');
    }
</script>
