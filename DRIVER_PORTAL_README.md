# DrivePro Driver Portal

A comprehensive driver portal built with Laravel and modern web technologies, featuring OTP-based authentication, real-time trip management, earnings tracking, and profile management.

## 🚀 Features Implemented

### 1. **OTP-Based Authentication**
- Phone number verification with 6-digit OTP
- Automatic driver account creation
- Secure session management
- Auto-redirect for authenticated users

### 2. **Dashboard (Home)**
- Driver online/offline status toggle
- Real-time statistics (rating, total trips, today's earnings)
- Active trip tracking with status updates
- Incoming trip request management
- Quick action buttons (accept/decline trips)

### 3. **Trip Management**
- Tabbed interface for completed vs upcoming trips
- Detailed trip information display
- Status tracking (accepted, picked up, in progress, completed)
- Customer contact options (call/message)
- Navigation integration with Google Maps
- Real-time trip status updates

### 4. **Earnings System**
- Flexible period selection (today, week, month, custom)
- Comprehensive earnings overview
- Trip statistics and averages
- Recent transaction history
- Payout schedule information
- Balance management features

### 5. **Profile Management**
- Multi-section profile interface
- Personal information editing
- Document upload and verification system
- Reference management (up to 3 references)
- Preferred city selection
- Application settings and preferences

### 6. **Document Verification**
- Driver's license upload and verification
- National ID card management
- Proof of address handling
- Status tracking (pending, verified, rejected)
- Admin notes display for rejected documents

### 7. **Settings & Preferences**
- Language preference selection
- Notification settings (push, email, SMS, WhatsApp)
- Communication preferences
- Privacy settings (location sharing)
- Payment information management

## 🛠 Technical Implementation

### Database Schema

#### Driver Profiles Table
```sql
- user_id (foreign key to users)
- online_status (boolean)
- years_of_experience (integer)
- preferred_city (string)
- document fields (license, NID, address proof)
- settings (notifications, communication preferences)
- payment information (bank details, UPI)
- admin fields (status, notes)
```

#### Driver References Table
```sql
- driver_id (foreign key to users)
- name, relation, contact_number
- reference_number (1, 2, or 3)
- status (pending, verified, rejected)
- admin_notes
```

### Controllers

#### `OtpAuthController`
- `sendOtp()` - Send OTP to phone number
- `verifyOtp()` - Verify OTP and login
- `logout()` - Secure logout
- `checkAuth()` - Authentication status check

#### `DashboardController`
- `index()` - Dashboard home page
- `trips()` - Trip history and management
- `earnings()` - Earnings calculations and display
- `profile()` - Profile management interface
- `toggleOnlineStatus()` - Driver status management
- `uploadDocument()` - Document upload handling
- `acceptTrip()` - Trip acceptance logic
- `updateTripStatus()` - Trip status updates

### Models

#### `DriverProfile`
- Comprehensive profile management
- Document verification helpers
- Settings and preferences
- Relationship with User model

#### `DriverReference`
- Reference information storage
- Verification status tracking
- Scopes for filtering by status

### Routes
All driver routes are prefixed with `/driver` and include:
- Authentication routes (OTP-based)
- Dashboard routes (protected)
- Profile management endpoints
- Trip management APIs
- Real-time data endpoints

## 🎨 Frontend Features

### Responsive Design
- Mobile-first approach
- Tablet and desktop optimized
- Touch-friendly interfaces
- Smooth animations and transitions

### User Experience
- Intuitive navigation with bottom tab bar
- Real-time updates without page refresh
- Toast notifications for user feedback
- Loading states and error handling
- Offline state management

### JavaScript Functionality
- CSRF token management
- AJAX API calls
- Real-time data fetching
- Form validation
- File upload handling
- Dynamic UI updates

## 📱 Pages Overview

### 1. Login Page (`/driver/login`)
- Clean, professional interface
- Phone number input with validation
- OTP verification with 6-digit input
- Error handling and user feedback
- Auto-focus and keyboard shortcuts

### 2. Dashboard (`/driver/dashboard`)
- Hero section with online status toggle
- Statistics cards (rating, trips, earnings)
- Active trip display with actions
- Trip request notifications
- Offline state encouragement

### 3. Trips Page (`/driver/trips`)
- Tabbed interface (completed/upcoming)
- Detailed trip cards with locations
- Status badges and timestamps
- Action buttons for trip management
- Empty states for no trips

### 4. Earnings Page (`/driver/earnings`)
- Period selector with custom dates
- Visual earnings overview
- Statistics breakdown
- Transaction history
- Payout information

### 5. Profile Page (`/driver/profile`)
- Multi-section navigation
- Profile information and stats
- Document upload interface
- Reference management forms
- Settings and preferences
- Support options

## 🔧 Setup Instructions

### 1. Database Migration
```bash
php artisan migrate
```

### 2. Start Development Server
```bash
php artisan serve
```

### 3. Access Driver Portal
- Direct URL: `http://localhost:8000/driver/login`
- Quick access: `http://localhost:8000/driver-portal`

### 4. Test Authentication
- Use any phone number (e.g., +91 9876543210)
- OTP verification (check logs for OTP code)
- Automatic driver account creation

## 🔒 Security Features

- CSRF protection on all forms
- Role-based access control
- Secure file upload handling
- Input validation and sanitization
- Session management
- OTP expiration handling

## 📈 Real-time Features

- Dashboard data refreshes every 30 seconds
- Trip request notifications
- Status updates without page reload
- Earnings updates
- Online status synchronization

## 🎯 API Endpoints

### Authentication
- `POST /driver/send-otp` - Send OTP
- `POST /driver/verify-otp` - Verify OTP
- `POST /driver/logout` - Logout

### Dashboard
- `GET /driver/api/dashboard-data` - Real-time data
- `POST /driver/toggle-online-status` - Status toggle

### Trip Management
- `POST /driver/accept-trip/{id}` - Accept trip
- `PUT /driver/trip/{id}/status` - Update status

### Profile
- `PUT /driver/profile` - Update profile
- `POST /driver/upload-document` - Upload document
- `PUT /driver/reference/{number}` - Update reference

## 🌟 Key Features Highlights

1. **Seamless Authentication**: OTP-based login with automatic account creation
2. **Real-time Updates**: Live dashboard data and trip notifications
3. **Comprehensive Profile**: Complete driver verification and document management
4. **Intuitive Design**: Mobile-first responsive interface
5. **Trip Management**: Full lifecycle trip tracking and management
6. **Earnings Tracking**: Detailed financial insights and payout management
7. **Settings Control**: Granular preference and notification management

## 🚦 Status

✅ **Completed Features:**
- OTP Authentication System
- Dashboard with Real-time Updates
- Trip Management (Full Lifecycle)
- Earnings Calculation and Display
- Profile Management with Documents
- References System
- Settings and Preferences
- Responsive Design
- API Endpoints
- Security Implementation

The driver portal is fully functional and ready for production use!

## 📞 Support

For any issues or questions regarding the driver portal implementation, please refer to:
- Laravel Documentation: https://laravel.com/docs
- Troubleshooting: Check logs in `storage/logs/laravel.log`
- Database: Verify migrations and seeders are run correctly
