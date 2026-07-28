<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chalok Vai - Professional Driver Platform</title>
    <meta name="description" content="Chalok Vai - Professional driver platform for vetted, certified drivers with transparent pricing">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @include('partials.pwa_tags')
</head>
<body>
    <!-- Login Page -->
    <div id="loginPage" class="page active">
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <div class="logo-container">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="login-title">
                        <h1>DrivePro</h1>
                        <p>Professional Driver Platform</p>
                    </div>
                </div>

                <div class="login-content">
                    <!-- Phone Input Step -->
                    <div id="phoneStep" class="step active">
                        <div class="input-group">
                            <label for="phoneInput">Phone Number</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phoneInput" placeholder="+91 98765 43210">
                            </div>
                        </div>
                        <button class="btn-primary" onclick="sendOTP()">Sign in</button>
                        <button class="btn-google" onclick="window.location='{{ route('driver.login.google') }}'" style="margin-top:8px;">Sign in with Google</button>
                    </div>

                    <!-- OTP Input Step -->
                    <div id="otpStep" class="step">
                        <div class="input-group">
                            <label for="otpInput">Verification Code</label>
                            <input type="text" id="otpInput" placeholder="Enter 6-digit OTP" maxlength="6" class="otp-input">
                            <p class="otp-sent-text">Code sent to <span id="sentPhone"></span></p>
                        </div>
                        <div class="button-group">
                            <button class="btn-primary" onclick="verifyOTP()">Verify & Login</button>
                            <button class="btn-ghost" onclick="changePhone()">Change Phone Number</button>
                        </div>
                    </div>

                    <div class="login-footer">
                        <p>Contact admin to register as a driver</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Page -->
    <div id="dashboardPage" class="page">
        <div class="dashboard-container">
            <!-- Header with Hero -->
            <div class="dashboard-header">
                <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=400&fit=crop" alt="DrivePro Dashboard" class="hero-image">
                <div class="header-overlay"></div>
                <div class="header-content">
                    <div class="welcome-section">
                        <h1>Welcome, <span id="driverName">John Doe</span></h1>
                        <p>Ready to drive?</p>
                    </div>
                    <div class="header-actions">
                        <button id="statusToggle" class="btn-status offline" onclick="toggleOnlineStatus()">Go Online</button>
                        <button class="btn-logout" onclick="logout()">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <!-- Quick Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-star stat-icon rating-icon"></i>
                        <div class="stat-value" id="driverRating">4.8</div>
                        <div class="stat-label">Rating</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-route stat-icon trips-icon"></i>
                        <div class="stat-value" id="totalTrips">245</div>
                        <div class="stat-label">Total Trips</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-dollar-sign stat-icon earnings-icon"></i>
                        <div class="stat-value" id="totalEarnings">৳45,230</div>
                        <div class="stat-label">Earnings</div>
                    </div>
                </div>

                <!-- Active Trip -->
                <div id="activeTrip" class="trip-card active-trip" style="display: none;">
                    <div class="trip-header">
                        <h3>Active Trip</h3>
                        <span class="badge in-progress">In Progress</span>
                    </div>
                    <div class="trip-details">
                        <div class="location-item">
                            <i class="fas fa-map-marker-alt pickup-icon"></i>
                            <div>
                                <p class="location-label">Pickup</p>
                                <p class="location-address" id="activePickup">Central Mall, Sector 17</p>
                            </div>
                        </div>
                        <div class="location-item">
                            <i class="fas fa-map-marker-alt drop-icon"></i>
                            <div>
                                <p class="location-label">Drop</p>
                                <p class="location-address" id="activeDrop">Airport Terminal 1</p>
                            </div>
                        </div>
                    </div>
                    <div class="trip-actions">
                        <button class="btn-navigate">
                            <i class="fas fa-directions"></i>
                            Navigate
                        </button>
                        <button class="btn-icon">
                            <i class="fas fa-phone"></i>
                        </button>
                        <button class="btn-icon">
                            <i class="fas fa-comment"></i>
                        </button>
                    </div>
                </div>

                <!-- Trip Requests -->
                <div id="tripRequests" class="trip-requests">
                    <h2>New Requests</h2>
                    <div id="requestsList"></div>
                </div>

                <!-- Offline State -->
                <div id="offlineState" class="offline-card">
                    <div class="offline-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="offline-content">
                        <h3>You're Offline</h3>
                        <p>Go online to start receiving trip requests</p>
                    </div>
                    <button class="btn-go-online" onclick="toggleOnlineStatus()">Go Online</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trips Page -->
    <div id="tripsPage" class="page">
        <div class="page-container">
            <div class="page-header">
                <h1>Your Trips</h1>
            </div>
            <div class="tabs">
                <button class="tab-btn active" data-tab="completed">Completed</button>
                <button class="tab-btn" data-tab="upcoming">Upcoming</button>
            </div>
            <div id="tripsContent" class="trips-content"></div>
        </div>
    </div>

    <!-- Earnings Page -->
    <div id="earningsPage" class="page">
        <div class="page-container">
            <div class="page-header">
                <h1>Earnings</h1>
            </div>
            <div class="earnings-summary">
                <div class="earnings-card">
                    <h3>Today</h3>
                    <div class="amount">৳1,250</div>
                    <div class="trips">5 trips</div>
                </div>
                <div class="earnings-card">
                    <h3>This Week</h3>
                    <div class="amount">৳8,750</div>
                    <div class="trips">32 trips</div>
                </div>
                <div class="earnings-card">
                    <h3>This Month</h3>
                    <div class="amount">৳35,200</div>
                    <div class="trips">128 trips</div>
                </div>
            </div>
            <div class="earnings-chart">
                <h3>Weekly Earnings</h3>
                <div class="chart-container">
                    <div class="chart-bar" style="height: 60%">
                        <span class="bar-value">৳1,200</span>
                        <span class="bar-label">Mon</span>
                    </div>
                    <div class="chart-bar" style="height: 80%">
                        <span class="bar-value">৳1,600</span>
                        <span class="bar-label">Tue</span>
                    </div>
                    <div class="chart-bar" style="height: 45%">
                        <span class="bar-value">৳900</span>
                        <span class="bar-label">Wed</span>
                    </div>
                    <div class="chart-bar" style="height: 100%">
                        <span class="bar-value">৳2,000</span>
                        <span class="bar-label">Thu</span>
                    </div>
                    <div class="chart-bar" style="height: 75%">
                        <span class="bar-value">৳1,500</span>
                        <span class="bar-label">Fri</span>
                    </div>
                    <div class="chart-bar" style="height: 90%">
                        <span class="bar-value">৳1,800</span>
                        <span class="bar-label">Sat</span>
                    </div>
                    <div class="chart-bar" style="height: 55%">
                        <span class="bar-value">৳1,100</span>
                        <span class="bar-label">Sun</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Page -->
    <div id="profilePage" class="page">
        <div class="page-container">
            <div class="page-header">
                <h1>Profile</h1>
            </div>
            <div class="profile-card">
                <div class="profile-info">
                    <div class="avatar">
                        <span>JD</span>
                    </div>
                    <div class="profile-details">
                        <h2>John Doe</h2>
                        <p>+91 98765 43210</p>
                        <span class="verified-badge">
                            <i class="fas fa-check-circle"></i>
                            Verified
                        </span>
                    </div>
                </div>
                <div class="profile-stats">
                    <div class="profile-stat">
                        <i class="fas fa-star"></i>
                        <span>4.8 Rating</span>
                    </div>
                    <div class="profile-stat">
                        <i class="fas fa-route"></i>
                        <span>245 Total Trips</span>
                    </div>
                </div>
            </div>
            
            <div class="profile-sections">
                <div class="profile-section">
                    <h3>Account</h3>
                    <div class="section-items">
                        <div class="section-item">
                            <i class="fas fa-user"></i>
                            <span>Edit Profile</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="section-item">
                            <i class="fas fa-phone"></i>
                            <span>+91 98765 43210</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="section-item">
                            <i class="fas fa-envelope"></i>
                            <span>john.doe@email.com</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
                
                <div class="profile-section">
                    <h3>Vehicle</h3>
                    <div class="section-items">
                        <div class="section-item">
                            <i class="fas fa-car"></i>
                            <span>Honda City - DL 01 AB 1234</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="section-item">
                            <i class="fas fa-id-card"></i>
                            <span>License: DL123456789</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
                
                <div class="profile-section">
                    <h3>Support</h3>
                    <div class="section-items">
                        <div class="section-item">
                            <i class="fas fa-headset"></i>
                            <span>Help & Support</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="section-item">
                            <i class="fas fa-file-alt"></i>
                            <span>Terms & Conditions</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav id="bottomNav" class="bottom-nav" style="display: none;">
        <div class="nav-item active" data-page="dashboard">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </div>
        <div class="nav-item" data-page="trips">
            <i class="fas fa-car"></i>
            <span>Trips</span>
        </div>
        <div class="nav-item" data-page="earnings">
            <i class="fas fa-chart-line"></i>
            <span>Earnings</span>
        </div>
        <div class="nav-item" data-page="profile">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </div>
    </nav>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script src="{{ asset('assets/js/driver/script.js') }}"></script>
    @include('partials.pwa_scripts')
</body>
</html>