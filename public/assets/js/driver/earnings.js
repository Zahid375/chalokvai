// Earnings Page JavaScript

// Check authentication
if (!localStorage.getItem('driverLoggedIn')) {
    window.location.href = 'login.html';
}

// App State
let earningsState = {
    activePeriod: 'today',
    customDateRange: null
};

// Mock Data
const earningsData = {
    today: {
        total: 2340,
        trips: 8,
        bonus: 150,
        avgPerTrip: 292
    },
    week: {
        total: 15680,
        trips: 52,
        bonus: 850,
        avgPerTrip: 301
    },
    month: {
        total: 68940,
        trips: 228,
        bonus: 3200,
        avgPerTrip: 302
    }
};

const recentEarnings = [
    {
        id: '1',
        date: '2024-01-20',
        time: '14:30',
        customer: 'Sarah Johnson',
        type: 'Trip Fare',
        amount: 850,
        status: 'completed'
    },
    {
        id: '2',
        date: '2024-01-20',
        time: '14:30',
        customer: 'Bonus',
        type: 'Peak Hour Bonus',
        amount: 150,
        status: 'completed'
    },
    {
        id: '3',
        date: '2024-01-20',
        time: '10:15',
        customer: 'Rajesh Kumar',
        type: 'Trip Fare',
        amount: 1200,
        status: 'completed'
    },
    {
        id: '4',
        date: '2024-01-19',
        time: '18:45',
        customer: 'Priya Sharma',
        type: 'Trip Fare',
        amount: 1500,
        status: 'completed'
    },
    {
        id: '5',
        date: '2024-01-19',
        time: '16:20',
        customer: 'Neha Gupta',
        type: 'Trip Fare',
        amount: 780,
        status: 'completed'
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

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-IN', { 
        day: 'numeric', 
        month: 'short'
    });
}

function getInitials(name) {
    return name.split(' ').map(word => word[0]).join('').toUpperCase();
}

// Initialize Page
function initializePage() {
    setupPeriodNavigation();
    updateEarningsDisplay();
    loadRecentEarnings();
    setupActionButtons();
}

function setupPeriodNavigation() {
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            showPeriod(this.dataset.period);
        });
    });
    
    // Custom date range button
    const dateRangeBtn = document.querySelector('.date-range-btn');
    if (dateRangeBtn) {
        dateRangeBtn.addEventListener('click', function() {
            showToast('Custom date range picker coming soon!');
        });
    }
}

function showPeriod(period) {
    earningsState.activePeriod = period;
    
    // Update period buttons
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.period === period) {
            btn.classList.add('active');
        }
    });
    
    updateEarningsDisplay();
}

function updateEarningsDisplay() {
    const currentData = earningsData[earningsState.activePeriod];
    
    // Update main earnings
    document.getElementById('totalEarnings').textContent = formatCurrency(currentData.total);
    
    // Update period text
    const periodText = {
        today: 'Cash Earnings (Today)',
        week: 'Cash Earnings (This Week)',
        month: 'Cash Earnings (This Month)'
    };
    document.getElementById('earningsPeriod').textContent = periodText[earningsState.activePeriod];
    
    // Update stats
    document.getElementById('tripsCompleted').textContent = currentData.trips;
    document.getElementById('avgPerTrip').textContent = formatCurrency(currentData.avgPerTrip);
    document.getElementById('bonusEarnings').textContent = formatCurrency(currentData.bonus);
}

function loadRecentEarnings() {
    const earningsList = document.getElementById('recentEarningsList');
    if (!earningsList) return;
    
    earningsList.innerHTML = '';
    
    recentEarnings.forEach(earning => {
        const earningCard = createEarningCard(earning);
        earningsList.appendChild(earningCard);
    });
}

function createEarningCard(earning) {
    const card = document.createElement('div');
    card.className = 'earning-item';
    
    const isBonus = earning.type.includes('Bonus');
    const iconClass = isBonus ? 'fas fa-arrow-up-right' : 'fas fa-dollar-sign';
    const iconColorClass = isBonus ? 'bonus-icon' : 'trip-icon';
    
    card.innerHTML = `
        <div class="earning-content">
            <div class="earning-icon ${iconColorClass}">
                <i class="${iconClass}"></i>
            </div>
            <div class="earning-details">
                <h4>${earning.customer}</h4>
                <p>${earning.type}</p>
                <div class="earning-time">
                    <span>${formatDate(earning.date)}</span>
                    <span>•</span>
                    <span>${earning.time}</span>
                </div>
            </div>
        </div>
        <div class="earning-amount">
            <div class="amount-value">+${formatCurrency(earning.amount)}</div>
            <div class="earning-status">${earning.status}</div>
        </div>
    `;
    
    return card;
}

function setupActionButtons() {
    // Pay Balance button
    const payBalanceBtn = document.querySelector('.btn-pay-balance');
    if (payBalanceBtn) {
        payBalanceBtn.addEventListener('click', function() {
            showToast('Payment initiated. Platform fee payment is being processed.');
        });
    }
    
    // Withdraw button
    const withdrawBtn = document.querySelector('.btn-withdraw');
    if (withdrawBtn) {
        withdrawBtn.addEventListener('click', function() {
            showToast('Withdrawal request submitted successfully!');
        });
    }
    
    // Quick action buttons
    document.querySelectorAll('.action-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.querySelector('span').textContent;
            showToast(`${action} feature coming soon!`);
        });
    });
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    initializePage();
});

// Auto-update earnings every minute (simulate real-time updates)
setInterval(() => {
    // Simulate small changes in today's earnings
    if (earningsState.activePeriod === 'today') {
        const randomIncrease = Math.floor(Math.random() * 100);
        earningsData.today.total += randomIncrease;
        
        if (randomIncrease > 0) {
            earningsData.today.trips += 1;
            earningsData.today.avgPerTrip = Math.floor(earningsData.today.total / earningsData.today.trips);
            updateEarningsDisplay();
        }
    }
}, 60000); // Update every minute