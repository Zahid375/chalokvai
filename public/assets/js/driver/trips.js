// Trips Page JavaScript

// Check authentication
if (!localStorage.getItem('driverLoggedIn')) {
    window.location.href = 'login.html';
}

// App State
let tripsState = {
    activeTab: 'completed',
    completedTrips: [],
    upcomingTrips: []
};

// Mock Data
const mockCompletedTrips = [
    {
        id: '1',
        customerName: 'Sarah Johnson',
        date: '2024-01-20',
        time: '14:30',
        pickupLocation: 'Connaught Place',
        dropLocation: 'IGI Airport Terminal 3',
        tripType: 'One Way',
        status: 'completed',
        duration: '45 min',
        distance: '28 km',
        fare: 850,
        rating: 5,
        customerRating: 4.9
    },
    {
        id: '2',
        customerName: 'Rajesh Kumar',
        date: '2024-01-20',
        time: '10:15',
        pickupLocation: 'Cyber City, Gurgaon',
        dropLocation: 'Karol Bagh',
        tripType: 'Hourly',
        status: 'completed',
        duration: '3 hours',
        distance: '24 km',
        fare: 1200,
        rating: 4,
        customerRating: 4.7
    },
    {
        id: '3',
        customerName: 'Priya Sharma',
        date: '2024-01-19',
        time: '18:45',
        pickupLocation: 'India Gate',
        dropLocation: 'Dwarka Sector 21',
        tripType: 'Round Trip',
        status: 'completed',
        duration: '1.5 hours',
        distance: '42 km',
        fare: 1500,
        rating: 5,
        customerRating: 4.8
    },
    {
        id: '4',
        customerName: 'Amit Verma',
        date: '2024-01-18',
        time: '09:30',
        pickupLocation: 'Dwarka, New Delhi',
        dropLocation: 'Noida Sector 62',
        tripType: 'One Way',
        status: 'completed',
        duration: '2 hours',
        distance: '35 km',
        fare: 950,
        rating: 4,
        customerRating: 4.6
    },
    {
        id: '5',
        customerName: 'Neha Gupta',
        date: '2024-01-17',
        time: '16:20',
        pickupLocation: 'Janakpuri, Delhi',
        dropLocation: 'Gurgaon Cyber Hub',
        tripType: 'One Way',
        status: 'completed',
        duration: '1.5 hours',
        distance: '28 km',
        fare: 780,
        rating: 5,
        customerRating: 4.9
    }
];

const mockUpcomingTrips = [
    {
        id: '6',
        customerName: 'Amit Patel',
        date: '2024-01-22',
        time: '09:00',
        pickupLocation: 'Nehru Place',
        dropLocation: 'Noida Sector 62',
        tripType: 'Daily',
        status: 'confirmed',
        estimatedDuration: '1 hour',
        estimatedFare: 750
    },
    {
        id: '7',
        customerName: 'Ravi Singh',
        date: '2024-01-23',
        time: '14:30',
        pickupLocation: 'Karol Bagh',
        dropLocation: 'IGI Airport',
        tripType: 'One Way',
        status: 'confirmed',
        estimatedDuration: '1.5 hours',
        estimatedFare: 650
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

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-IN', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
    });
}

// Initialize Page
function initializePage() {
    tripsState.completedTrips = mockCompletedTrips;
    tripsState.upcomingTrips = mockUpcomingTrips;
    
    showTripsTab('completed');
    setupTabNavigation();
}

function setupTabNavigation() {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            showTripsTab(this.dataset.tab);
        });
    });
}

function showTripsTab(tabType) {
    tripsState.activeTab = tabType;
    
    // Update tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.tab === tabType) {
            btn.classList.add('active');
        }
    });
    
    // Update section title
    const sectionTitle = document.getElementById('sectionTitle');
    if (tabType === 'completed') {
        sectionTitle.textContent = 'Recent Trips';
    } else {
        sectionTitle.textContent = 'Scheduled Trips';
    }
    
    // Load trips data
    const tripsContent = document.getElementById('tripsContent');
    const trips = tripsState[tabType + 'Trips'] || [];
    
    if (trips.length === 0) {
        tripsContent.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="empty-content">
                    <h3>No ${tabType} trips</h3>
                    <p>Your ${tabType} trips will appear here</p>
                </div>
            </div>
        `;
        return;
    }
    
    tripsContent.innerHTML = '';
    trips.forEach(trip => {
        const tripCard = createTripCard(trip, tabType);
        tripsContent.appendChild(tripCard);
    });
}

function createTripCard(trip, tabType) {
    const card = document.createElement('div');
    card.className = 'trip-card';
    
    const statusClass = trip.status === 'completed' ? 'completed' : 'confirmed';
    const fareDisplay = tabType === 'completed' ? trip.fare : trip.estimatedFare;
    
    card.innerHTML = `
        <div class="trip-header">
            <div class="customer-info">
                <div class="customer-avatar">${getInitials(trip.customerName)}</div>
                <div class="customer-details">
                    <h4>${trip.customerName}</h4>
                    <div class="trip-datetime">
                        <i class="fas fa-calendar"></i>
                        <span>${formatDate(trip.date)}</span>
                        <span>•</span>
                        <i class="fas fa-clock"></i>
                        <span>${trip.time}</span>
                    </div>
                </div>
            </div>
            <div class="trip-status">
                <span class="badge ${statusClass}">${trip.status}</span>
                ${tabType === 'completed' ? '<i class="fas fa-chevron-right"></i>' : ''}
            </div>
        </div>
        
        <div class="trip-locations">
            <div class="location-item">
                <i class="fas fa-map-marker-alt pickup-icon"></i>
                <span class="location-text">${trip.pickupLocation}</span>
            </div>
            ${trip.dropLocation ? `
                <div class="location-item">
                    <i class="fas fa-map-marker-alt drop-icon"></i>
                    <span class="location-text">${trip.dropLocation}</span>
                </div>
            ` : ''}
        </div>
        
        <div class="trip-footer">
            <div class="trip-info">
                ${trip.duration || trip.estimatedDuration ? `
                    <span class="trip-duration">${trip.duration || trip.estimatedDuration}</span>
                    <span class="separator">•</span>
                ` : ''}
                <span class="badge trip-type">${trip.tripType}</span>
            </div>
            <div class="trip-fare">
                ${formatCurrency(fareDisplay)}
            </div>
        </div>
        
        ${tabType === 'completed' && trip.rating ? `
            <div class="trip-rating">
                <span>Your rating:</span>
                <div class="stars">
                    ${Array.from({length: 5}, (_, i) => 
                        `<i class="fas fa-star ${i < trip.rating ? 'filled' : ''}"></i>`
                    ).join('')}
                </div>
            </div>
        ` : ''}
    `;
    
    // Add click handler for completed trips
    if (tabType === 'completed') {
        card.addEventListener('click', () => {
            showTripDetails(trip);
        });
        card.style.cursor = 'pointer';
    }
    
    return card;
}

function showTripDetails(trip) {
    // For now, just show a toast with trip details
    showToast(`Trip Details: ${trip.customerName} - ${formatCurrency(trip.fare)}`);
    
    // In a real app, this would navigate to a detailed trip view
    // or open a modal with full trip information
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    initializePage();
});

// Filter functionality (placeholder)
document.querySelector('.btn-filter')?.addEventListener('click', function() {
    showToast('Filter options coming soon!');
});