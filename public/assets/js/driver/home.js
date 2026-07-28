// Home Page JavaScript

// Check authentication
if (!localStorage.getItem('driverLoggedIn')) {
    window.location.href = 'login.html';
}

// App State
let homeState = {
    isOnline: false,
    activeTrip: null,
    tripRequests: [],
    driver: null
};

// Mock Data
const mockDriver = JSON.parse(localStorage.getItem('driverData')) || {
    id: 'driver_1',
    name: 'John Doe',
    phone: '+91 98765 43210',
    email: 'john.doe@email.com',
    rating: 4.8,
    totalTrips: 245,
    totalEarnings: 45230,
    isVerified: true
};

const mockTripRequests = [
    {
        id: 'req_1',
        customerName: 'Sarah Johnson',
        customerPhone: '+91 98765 43211',
        tripType: 'Hourly',
        pickupLocation: 'Connaught Place, New Delhi',
        dropLocation: null,
        pickupDate: '2024-01-25',
        pickupTime: '10:30 AM',
        estimatedFare: 1200,
        estimatedDuration: '4 hours',
        rating: 4.9,
        timeAgo: '2 min ago'
    },
    {
        id: 'req_2',
        customerName: 'Rajesh Kumar',
        customerPhone: '+91 98765 43212',
        tripType: 'One-way',
        pickupLocation: 'Cyber City, Gurgaon',
        dropLocation: 'Karol Bagh, Delhi',
        pickupDate: '2024-01-25',
        pickupTime: '11:30 AM',
        estimatedFare: 800,
        estimatedDuration: '2 hours',
        rating: 4.7,
        timeAgo: '5 min ago'
    },
    {
        id: 'req_3',
        customerName: 'Priya Sharma',
        customerPhone: '+91 98765 43213',
        tripType: 'Daily Driver',
        pickupLocation: 'Golf Course Road, Gurgaon',
        dropLocation: null,
        pickupDate: '2024-01-25',
        pickupTime: '08:00 AM',
        estimatedFare: 12000,
        estimatedDuration: '8 hours daily',
        tripDates: '25 Jan - 29 Jan',
        numberOfDays: 5,
        rating: 4.8,
        timeAgo: '1 min ago'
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

// Initialize Page
function initializePage() {
    homeState.driver = mockDriver;
    homeState.tripRequests = mockTripRequests;
    
    updateDriverInfo();
    updateOnlineStatus();
    loadTripRequests();
    calculateTodaysEarnings();
}

function updateDriverInfo() {
    if (!homeState.driver) return;
    
    document.getElementById('driverWelcome').textContent = `Welcome, ${homeState.driver.name}`;
    document.getElementById('driverRating').textContent = homeState.driver.rating;
    document.getElementById('totalTrips').textContent = homeState.driver.totalTrips;
}

function calculateTodaysEarnings() {
    // Simulate today's earnings
    const todaysEarnings = Math.floor(Math.random() * 5000) + 1000;
    document.getElementById('todaysEarnings').textContent = formatCurrency(todaysEarnings);
}

function toggleOnlineStatus() {
    homeState.isOnline = !homeState.isOnline;
    updateOnlineStatus();
    
    if (homeState.isOnline) {
        showToast("You're online! You'll receive trip requests now.");
    } else {
        showToast("You're offline. You won't receive new requests.");
    }
}

function updateOnlineStatus() {
    const statusBtn = document.getElementById('statusToggle');
    const offlineState = document.getElementById('offlineState');
    const tripRequestsSection = document.getElementById('tripRequestsSection');
    const goOnlineBtn = document.getElementById('goOnlineBtn');
    
    if (homeState.isOnline) {
        statusBtn.textContent = 'Online';
        statusBtn.className = 'btn-status online';
        offlineState.style.display = 'none';
        tripRequestsSection.style.display = 'block';
    } else {
        statusBtn.textContent = 'Go Online';
        statusBtn.className = 'btn-status offline';
        offlineState.style.display = 'block';
        tripRequestsSection.style.display = 'none';
    }
    
    // Update go online button
    if (goOnlineBtn) {
        goOnlineBtn.onclick = toggleOnlineStatus;
    }
}

function loadTripRequests() {
    const requestsList = document.getElementById('requestsList');
    if (!requestsList) return;
    
    requestsList.innerHTML = '';
    
    homeState.tripRequests.forEach(request => {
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
                    <div class="request-time">${request.timeAgo}</div>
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
            ${request.estimatedDuration ? `
                <div class="detail-item">
                    <i class="fas fa-clock"></i>
                    <span class="detail-label">Duration:</span>
                    <span class="detail-value">${request.estimatedDuration}</span>
                </div>
            ` : ''}
        </div>
        
        <div class="fare-section">
            <div class="fare-amount">
                <i class="fas fa-dollar-sign"></i>
                <span>৳${request.estimatedFare}</span>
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
    const trip = homeState.tripRequests.find(t => t.id === tripId);
    if (trip) {
        // Remove from requests
        homeState.tripRequests = homeState.tripRequests.filter(t => t.id !== tripId);
        
        // Set active trip
        homeState.activeTrip = trip;
        
        // Show active trip
        document.getElementById('activePickup').textContent = trip.pickupLocation;
        document.getElementById('activeDrop').textContent = trip.dropLocation || 'Roundtrip';
        document.getElementById('activeTrip').style.display = 'block';
        
        // Reload requests
        loadTripRequests();
        
        showToast(`Trip accepted! Navigate to ${trip.pickupLocation}`);
    }
}

function declineTrip(tripId) {
    homeState.tripRequests = homeState.tripRequests.filter(t => t.id !== tripId);
    loadTripRequests();
    showToast('Trip declined. Looking for more requests...', 'error');
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    initializePage();
    
    // Status toggle button
    const statusToggle = document.getElementById('statusToggle');
    if (statusToggle) {
        statusToggle.addEventListener('click', toggleOnlineStatus);
    }
});

// Auto-refresh trip requests every 30 seconds when online
setInterval(() => {
    if (homeState.isOnline && homeState.tripRequests.length < 3) {
        // Simulate new requests coming in
        const newRequest = {
            id: 'req_' + Date.now(),
            customerName: 'New Customer',
            customerPhone: '+91 99999 99999',
            tripType: 'One-way',
            pickupLocation: 'Delhi Railway Station',
            dropLocation: 'IGI Airport',
            pickupDate: new Date().toISOString().split('T')[0],
            pickupTime: new Date().toLocaleTimeString(),
            estimatedFare: Math.floor(Math.random() * 1000) + 500,
            timeAgo: 'Just now'
        };
        
        homeState.tripRequests.unshift(newRequest);
        if (homeState.tripRequests.length > 5) {
            homeState.tripRequests.pop();
        }
        loadTripRequests();
    }
}, 30000);