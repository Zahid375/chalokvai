// DrivePro Driver App JavaScript

// App State
let appState = {
    isLoggedIn: false,
    currentPage: 'login',
    driver: null,
    isOnline: false,
    currentStep: 'phone',
    tripRequests: [],
    trips: {
        completed: [],
        upcoming: []
    }
};

// Mock Data
const mockDriver = {
    id: 'driver_1',
    name: 'John Doe',
    phone: '+91 98765 43210',
    email: 'john.doe@email.com',
    rating: 4.8,
    totalTrips: 245,
    totalEarnings: 45230,
    isVerified: true,
    vehicle: {
        type: 'Honda City',
        number: 'DL 01 AB 1234',
        license: 'DL123456789'
    }
};

const mockTripRequests = [
    {
        id: 'req_1',
        customerName: 'Sarah Johnson',
        customerPhone: '+91 98765 43211',
        tripType: 'Hourly',
        pickupLocation: 'Central Mall, Sector 17',
        dropLocation: 'Airport Terminal 1',
        pickupDate: '2024-01-20',
        pickupTime: '10:30 AM',
        estimatedFare: 450
    },
    {
        id: 'req_2',
        customerName: 'Michael Chen',
        customerPhone: '+91 98765 43212',
        tripType: 'Outstation',
        pickupLocation: 'Railway Station',
        dropLocation: 'Gurgaon Cyber City',
        pickupDate: '2024-01-20',
        pickupTime: '2:15 PM',
        estimatedFare: 1200
    }
];

const mockCompletedTrips = [
    {
        id: 'trip_1',
        customerName: 'Alice Smith',
        date: '2024-01-19',
        time: '9:30 AM',
        pickup: 'Hotel Radisson',
        drop: 'IGI Airport',
        fare: 680,
        distance: '12 km',
        status: 'completed'
    },
    {
        id: 'trip_2',
        customerName: 'Bob Wilson',
        date: '2024-01-19',
        time: '2:45 PM',
        pickup: 'Connaught Place',
        drop: 'Noida Sector 62',
        fare: 420,
        distance: '8 km',
        status: 'completed'
    },
    {
        id: 'trip_3',
        customerName: 'Carol Davis',
        date: '2024-01-18',
        time: '6:15 PM',
        pickup: 'Metro Station',
        drop: 'Shopping Mall',
        fare: 150,
        distance: '3 km',
        status: 'completed'
    }
];

const mockUpcomingTrips = [
    {
        id: 'trip_4',
        customerName: 'David Brown',
        date: '2024-01-21',
        time: '8:00 AM',
        pickup: 'Home Address',
        drop: 'Office Complex',
        fare: 300,
        distance: '5 km',
        status: 'scheduled'
    }
];

// Utility Functions
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = `toast ${type}`;
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function formatCurrency(amount) {
    return `৳${amount.toLocaleString()}`;
}

function getInitials(name) {
    return name.split(' ').map(word => word[0]).join('').toUpperCase();
}

// Page Management
function showPage(pageId) {
    // Hide all pages
    document.querySelectorAll('.page').forEach(page => {
        page.classList.remove('active');
    });
    
    // Show target page
    document.getElementById(pageId + 'Page').classList.add('active');
    
    // Update navigation
    updateNavigation(pageId);
    
    appState.currentPage = pageId;
}

function updateNavigation(activePageId) {
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.classList.remove('active');
        if (item.dataset.page === activePageId) {
            item.classList.add('active');
        }
    });
}

// Authentication Functions
function sendOTP() {
    const phoneInput = document.getElementById('phoneInput');
    const phone = phoneInput.value.trim();
    
    if (!phone) {
        showToast('Please enter your phone number', 'error');
        return;
    }
    
    // Simulate OTP sending
    setTimeout(() => {
        document.getElementById('phoneStep').classList.remove('active');
        document.getElementById('otpStep').classList.add('active');
        document.getElementById('sentPhone').textContent = phone;
        appState.currentStep = 'otp';
        showToast('OTP sent successfully');
    }, 1000);
}

function verifyOTP() {
    const otpInput = document.getElementById('otpInput');
    const otp = otpInput.value.trim();
    
    if (!otp || otp.length !== 6) {
        showToast('Please enter a valid 6-digit OTP', 'error');
        return;
    }
    
    // Simulate OTP verification
    setTimeout(() => {
        login();
    }, 1000);
}

function changePhone() {
    document.getElementById('otpStep').classList.remove('active');
    document.getElementById('phoneStep').classList.add('active');
    document.getElementById('phoneInput').value = '';
    document.getElementById('otpInput').value = '';
    appState.currentStep = 'phone';
}

function login() {
    appState.isLoggedIn = true;
    appState.driver = mockDriver;
    appState.tripRequests = mockTripRequests;
    appState.trips.completed = mockCompletedTrips;
    appState.trips.upcoming = mockUpcomingTrips;
    
    // Update UI
    updateDriverInfo();
    loadTripRequests();
    loadTripsData();
    
    // Show dashboard and navigation
    showPage('dashboard');
    document.getElementById('bottomNav').style.display = 'flex';
    
    showToast('Welcome to DrivePro!');
}

function logout() {
    appState.isLoggedIn = false;
    appState.driver = null;
    appState.isOnline = false;
    appState.tripRequests = [];
    
    // Reset form
    document.getElementById('phoneInput').value = '';
    document.getElementById('otpInput').value = '';
    changePhone();
    
    // Hide navigation and show login
    document.getElementById('bottomNav').style.display = 'none';
    showPage('login');
    
    showToast('Logged out successfully');
}

// Dashboard Functions
function updateDriverInfo() {
    if (!appState.driver) return;
    
    document.getElementById('driverName').textContent = appState.driver.name;
    document.getElementById('driverRating').textContent = appState.driver.rating;
    document.getElementById('totalTrips').textContent = appState.driver.totalTrips;
    document.getElementById('totalEarnings').textContent = formatCurrency(appState.driver.totalEarnings);
}

function toggleOnlineStatus() {
    appState.isOnline = !appState.isOnline;
    const statusBtn = document.getElementById('statusToggle');
    const offlineState = document.getElementById('offlineState');
    const tripRequests = document.getElementById('tripRequests');
    
    if (appState.isOnline) {
        statusBtn.textContent = 'Online';
        statusBtn.className = 'btn-status online';
        offlineState.style.display = 'none';
        tripRequests.style.display = 'block';
        showToast("You're online! You'll receive trip requests now.");
    } else {
        statusBtn.textContent = 'Go Online';
        statusBtn.className = 'btn-status offline';
        offlineState.style.display = 'block';
        tripRequests.style.display = 'none';
        showToast("You're offline. You won't receive new requests.");
    }
}

function loadTripRequests() {
    const requestsList = document.getElementById('requestsList');
    requestsList.innerHTML = '';
    
    appState.tripRequests.forEach(request => {
        const requestCard = createTripRequestCard(request);
        requestsList.appendChild(requestCard);
    });
}

function createTripRequestCard(request) {
    const card = document.createElement('div');
    card.className = 'request-card';
    card.innerHTML = `
        <div class="request-header">
            <div class="customer-info">
                <div class="customer-avatar">${getInitials(request.customerName)}</div>
                <div class="customer-details">
                    <h4>${request.customerName}</h4>
                    <p>${request.customerPhone}</p>
                </div>
            </div>
            <span class="badge trip-type-badge">${request.tripType}</span>
        </div>
        
        <div class="request-details">
            <div class="detail-item">
                <i class="fas fa-map-marker-alt pickup-icon"></i>
                <span class="detail-label">Pickup:</span>
                <span class="detail-value">${request.pickupLocation}</span>
            </div>
            ${request.dropLocation ? `
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt drop-icon"></i>
                    <span class="detail-label">Drop:</span>
                    <span class="detail-value">${request.dropLocation}</span>
                </div>
            ` : ''}
            <div class="detail-item">
                <i class="fas fa-calendar"></i>
                <span class="detail-label">Time:</span>
                <span class="detail-value">${request.pickupDate} at ${request.pickupTime}</span>
            </div>
        </div>
        
        <div class="fare-section">
            <div class="fare-amount">
                <i class="fas fa-dollar-sign"></i>
                <span>${request.estimatedFare}</span>
            </div>
        </div>
        
        <div class="request-actions">
            <button class="btn-decline" onclick="declineTrip('${request.id}')">
                <i class="fas fa-times"></i>
                Decline
            </button>
            <button class="btn-accept" onclick="acceptTrip('${request.id}')">
                <i class="fas fa-check-circle"></i>
                Accept
            </button>
        </div>
    `;
    return card;
}

function acceptTrip(tripId) {
    const trip = appState.tripRequests.find(t => t.id === tripId);
    if (trip) {
        // Remove from requests
        appState.tripRequests = appState.tripRequests.filter(t => t.id !== tripId);
        
        // Show active trip
        document.getElementById('activePickup').textContent = trip.pickupLocation;
        document.getElementById('activeDrop').textContent = trip.dropLocation;
        document.getElementById('activeTrip').style.display = 'block';
        
        // Reload requests
        loadTripRequests();
        
        showToast(`Trip accepted! Navigate to ${trip.pickupLocation}`);
    }
}

function declineTrip(tripId) {
    appState.tripRequests = appState.tripRequests.filter(t => t.id !== tripId);
    loadTripRequests();
    showToast('Trip declined. Looking for more requests...', 'error');
}

// Trips Page Functions
function loadTripsData() {
    showTripsTab('completed');
}

function showTripsTab(tabType) {
    // Update tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.tab === tabType) {
            btn.classList.add('active');
        }
    });
    
    // Load trips data
    const tripsContent = document.getElementById('tripsContent');
    const trips = appState.trips[tabType] || [];
    
    if (trips.length === 0) {
        tripsContent.innerHTML = `
            <div class="offline-card">
                <div class="offline-icon">
                    <i class="fas fa-car"></i>
                </div>
                <div class="offline-content">
                    <h3>No ${tabType} trips</h3>
                    <p>Your ${tabType} trips will appear here</p>
                </div>
            </div>
        `;
        return;
    }
    
    tripsContent.innerHTML = '';
    trips.forEach(trip => {
        const tripCard = createTripCard(trip);
        tripsContent.appendChild(tripCard);
    });
}

function createTripCard(trip) {
    const card = document.createElement('div');
    card.className = 'trip-item';
    card.innerHTML = `
        <div class="trip-item-header">
            <span class="trip-date">${trip.date} • ${trip.time}</span>
            <span class="badge ${trip.status === 'completed' ? 'in-progress' : 'trip-type-badge'}">${trip.status}</span>
        </div>
        <div class="trip-item-locations">
            <div class="location-item">
                <i class="fas fa-map-marker-alt pickup-icon"></i>
                <div>
                    <p class="location-label">From</p>
                    <p class="location-address">${trip.pickup}</p>
                </div>
            </div>
            <div class="location-item">
                <i class="fas fa-map-marker-alt drop-icon"></i>
                <div>
                    <p class="location-label">To</p>
                    <p class="location-address">${trip.drop}</p>
                </div>
            </div>
        </div>
        <div class="trip-item-footer">
            <span class="trip-fare">${formatCurrency(trip.fare)}</span>
            <span class="trip-distance">${trip.distance}</span>
        </div>
    `;
    return card;
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Tab event listeners
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            showTripsTab(this.dataset.tab);
        });
    });
    
    // Navigation event listeners
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', function() {
            const page = this.dataset.page;
            showPage(page);
            
            // Load page-specific data
            if (page === 'trips') {
                loadTripsData();
            }
        });
    });
    
    // Form event listeners
    document.getElementById('phoneInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendOTP();
        }
    });
    
    document.getElementById('otpInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            verifyOTP();
        }
    });
    
    // Initialize app
    if (appState.isLoggedIn) {
        showPage('dashboard');
        document.getElementById('bottomNav').style.display = 'flex';
    } else {
        showPage('login');
        document.getElementById('bottomNav').style.display = 'none';
    }
});

// Auto-focus inputs
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        const phoneInput = document.getElementById('phoneInput');
        if (phoneInput) {
            phoneInput.focus();
        }
    }, 100);
});