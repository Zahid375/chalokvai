// Login Page JavaScript

// App State
let loginState = {
    currentStep: 'phone',
    phoneNumber: '',
    otpSent: false
};

// Mock Driver Data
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
    },
    city: 'New Delhi'
};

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

function validatePhoneNumber(phone) {
    const phoneRegex = /^[6-9]\d{9}$/;
    return phoneRegex.test(phone);
}

function validateOTP(otp) {
    return otp.length === 6 && /^\d{6}$/.test(otp);
}

// Authentication Functions
function sendOTP() {
    const phoneInput = document.getElementById('phoneInput');
    const phone = phoneInput.value.trim();
    
    if (!phone) {
        showToast('Please enter your phone number', 'error');
        phoneInput.focus();
        return;
    }
    
    if (!validatePhoneNumber(phone)) {
        showToast('Please enter a valid 10-digit phone number', 'error');
        phoneInput.focus();
        return;
    }
    
    loginState.phoneNumber = '+91 ' + phone;
    
    // Show loading state
    const sendBtn = document.querySelector('#phoneStep .btn-primary');
    const originalText = sendBtn.textContent;
    sendBtn.textContent = 'Sending...';
    sendBtn.disabled = true;
    
    // Simulate OTP sending
    setTimeout(() => {
        document.getElementById('phoneStep').classList.remove('active');
        document.getElementById('otpStep').classList.add('active');
        document.getElementById('sentPhone').textContent = loginState.phoneNumber;
        loginState.currentStep = 'otp';
        loginState.otpSent = true;
        
        // Reset button
        sendBtn.textContent = originalText;
        sendBtn.disabled = false;
        
        // Focus OTP input
        setTimeout(() => {
            document.getElementById('otpInput').focus();
        }, 100);
        
        showToast('OTP sent successfully');
    }, 1500);
}

function verifyOTP() {
    const otpInput = document.getElementById('otpInput');
    const otp = otpInput.value.trim();
    
    if (!otp) {
        showToast('Please enter the OTP', 'error');
        otpInput.focus();
        return;
    }
    
    if (!validateOTP(otp)) {
        showToast('Please enter a valid 6-digit OTP', 'error');
        otpInput.focus();
        return;
    }
    
    // Show loading state
    const verifyBtn = document.querySelector('#otpStep .btn-primary');
    const originalText = verifyBtn.textContent;
    verifyBtn.textContent = 'Verifying...';
    verifyBtn.disabled = true;
    
    // Simulate OTP verification
    setTimeout(() => {
        // Reset button
        verifyBtn.textContent = originalText;
        verifyBtn.disabled = false;
        
        // Login success
        login();
    }, 1500);
}

function changePhone() {
    document.getElementById('otpStep').classList.remove('active');
    document.getElementById('phoneStep').classList.add('active');
    document.getElementById('phoneInput').value = '';
    document.getElementById('otpInput').value = '';
    loginState.currentStep = 'phone';
    loginState.otpSent = false;
    
    // Focus phone input
    setTimeout(() => {
        document.getElementById('phoneInput').focus();
    }, 100);
}

function login() {
    // Store login state
    localStorage.setItem('driverLoggedIn', 'true');
    localStorage.setItem('driverData', JSON.stringify(mockDriver));
    
    showToast('Welcome to DrivePro!');
    
    // Redirect to home page
    setTimeout(() => {
        window.location.href = 'home.html';
    }, 1000);
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Check if already logged in
    if (localStorage.getItem('driverLoggedIn')) {
        window.location.href = 'home.html';
        return;
    }
    
    // Phone input event listeners
    const phoneInput = document.getElementById('phoneInput');
    phoneInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendOTP();
        }
    });
    
    // Only allow digits in phone input
    phoneInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
    });
    
    // OTP input event listeners
    const otpInput = document.getElementById('otpInput');
    otpInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            verifyOTP();
        }
    });
    
    // Only allow digits in OTP input
    otpInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length > 6) {
            this.value = this.value.slice(0, 6);
        }
    });
    
    // Auto-focus phone input
    setTimeout(() => {
        phoneInput.focus();
    }, 100);
});

// Add some demo phone numbers for testing
const demoPhones = ['9876543210', '9876543211', '9876543212'];
console.log('Demo phone numbers for testing:', demoPhones);
console.log('Use any 6-digit number as OTP (e.g., 123456)');