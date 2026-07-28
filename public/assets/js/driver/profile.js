// Profile page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Check if driver is logged in
    const driver = localStorage.getItem('driverLoggedIn');
    if (!driver) {
        window.location.href = 'login.html';
        return;
    }

    // Set page title
    document.title = 'Account - DrivePro';

    // Initialize profile state
    const profileState = {
        activeSection: 'profile',
        driver: driver
    };

    // Mock driver data matching React version
    const mockDriver = {
        name: localStorage.getItem('driverName') || 'John Doe',
        phone: localStorage.getItem('driverPhone') || '+91 98765 43210',
        email: localStorage.getItem('driverEmail') || 'john.doe@email.com',
        rating: '4.8',
        totalTrips: '142',
        isVerified: true
    };

    // Toast notification
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        if (!toast) return;
        
        // Clear existing classes
        toast.className = 'toast';
        toast.textContent = message;
        
        // Add type class and show
        toast.classList.add(type, 'show');
        
        // Auto hide after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // Show active section content
    function showActiveSection() {
        console.log('showActiveSection called with:', profileState.activeSection);
        
        // Hide all sections first
        const sections = document.querySelectorAll('#profileSection, #verificationSection, #citySection, #settingsSection, #supportSection');
        console.log('Found sections:', sections.length);
        
        sections.forEach(section => {
            section.style.display = 'none';
            section.classList.remove('active');
        });
        
        // Show the active section
        let sectionId;
        switch (profileState.activeSection) {
            case 'profile':
                sectionId = 'profileSection';
                break;
            case 'verification':
                sectionId = 'verificationSection';
                break;
            case 'city':
                sectionId = 'citySection';
                break;
            case 'settings':
                sectionId = 'settingsSection';
                break;
            case 'support':
                sectionId = 'supportSection';
                break;
            default:
                sectionId = 'profileSection';
        }
        
        console.log('Showing section:', sectionId);
        const activeSection = document.getElementById(sectionId);
        if (activeSection) {
            activeSection.style.display = 'block';
            activeSection.classList.add('active');
            console.log('Section shown successfully');
        } else {
            console.error('Section not found:', sectionId);
        }
    }

    // Update profile data in existing HTML
    function updateProfileData() {
        // Update profile section with mock data
        const profileName = document.getElementById('profileName');
        const profilePhone = document.getElementById('profilePhone');
        const profilePhoneDetail = document.getElementById('profilePhoneDetail');
        const profileEmailDetail = document.getElementById('profileEmailDetail');
        
        if (profileName) profileName.textContent = mockDriver.name;
        if (profilePhone) profilePhone.textContent = mockDriver.phone;
        if (profilePhoneDetail) profilePhoneDetail.textContent = mockDriver.phone;
        if (profileEmailDetail) profileEmailDetail.textContent = mockDriver.email;
    }

    // Handle navigation
    function handleNavigation() {
        // Mobile navigation
        const mobileNavItems = document.querySelectorAll('.profile-nav-item');
        console.log('Mobile nav items found:', mobileNavItems.length);
        
        mobileNavItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Mobile nav clicked:', this.dataset.section);
                
                if (this.classList.contains('profile-logout-mobile')) return;
                
                const section = this.dataset.section;
                if (section) {
                    setActiveSection(section);
                    
                    // Update active states
                    mobileNavItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });

        // Desktop sidebar navigation
        const sidebarItems = document.querySelectorAll('.profile-sidebar-item');
        console.log('Desktop sidebar items found:', sidebarItems.length);
        
        sidebarItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Desktop nav clicked:', this.dataset.section);
                
                const section = this.dataset.section;
                if (section) {
                    setActiveSection(section);
                    
                    // Update active states
                    sidebarItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });
    }

    // Set active section
    function setActiveSection(sectionId) {
        profileState.activeSection = sectionId;
        showActiveSection();
    }

    // Profile detail handlers
    window.handleEditProfile = function() {
        showToast('Edit profile feature coming soon!', 'info');
    };

    window.handlePhoneUpdate = function() {
        showToast('Phone update feature coming soon!', 'info');
    };

    window.handleEmailUpdate = function() {
        showToast('Email update feature coming soon!', 'info');
    };

    window.handlePhotoUpdate = function() {
        showToast('Photo upload feature coming soon!', 'info');
    };

    // Logout function
    window.logout = function() {
        localStorage.removeItem('driver');
        localStorage.removeItem('driverLoggedIn');
        showToast('Logged out successfully', 'success');
        setTimeout(() => {
            window.location.href = 'login.html';
        }, 1000);
    };

    // Initialize the page
    function initializePage() {
        updateProfileData();
        showActiveSection();
        handleNavigation();
    }

    // Start the app
    initializePage();
});