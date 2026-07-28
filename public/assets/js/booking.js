// Booking Form JavaScript - Replicating React functionality

// Global state management
window.BookingState = {
    activeTab: 'hourly',
    tripType: {
        hourly: 'round-trip',
        daily: 'round-trip',
        outstation: 'round-trip'
    },
    selectedDates: {
        daily: []
    },
    formData: {
        hourly: {
            city: 'Dhaka',
            hours: '1',
            carType: { transmission: 'manual', category: 'sedan' },
            pickupLocation: '',
            destination: '',
            name: '',
            phone: '',
            paymentMethod: 'cash',
            offer: 'No Discount',
            date: new Date(),
            time: getCurrentTime()
        },
        daily: {
            city: 'Dhaka',
            dailyHours: '1',
            carType: { transmission: 'manual', category: 'sedan' },
            pickupLocation: '',
            pickupTime: '',
            name: '',
            phone: '',
            paymentMethod: 'cash',
            offer: 'No Discount'
        },
        outstation: {
            city: 'Dhaka',
            carType: { transmission: 'manual', category: 'sedan' },
            pickupLocation: '',
            destination: '',
            name: '',
            phone: '',
            paymentMethod: 'cash',
            offer: 'No Discount',
            departureDate: null,
            arrivalDate: null,
            pickupTime: '',
            hours: null
        }
    },
    currentModal: null,
    currentField: null,
    selectedCoupon: null
};


// Sync Daily Dates to Hidden Input
function syncDailyDatesInput() {
    const input = document.getElementById('daily-dates-input');
    if (!input) return;

    let dates = [];
    if (BookingState.formData.daily.dateRange && BookingState.formData.daily.dateRange.start) {
        const start = new Date(BookingState.formData.daily.dateRange.start);
        const end = new Date(BookingState.formData.daily.dateRange.end);
        let curr = new Date(start);
        // Safety: limit loop to 60 days
        let count = 0;
        while (curr <= end && count < 60) {
            dates.push(curr.toISOString().split('T')[0]);
            curr.setDate(curr.getDate() + 1);
            count++;
        }
    } else if (BookingState.selectedDates.daily && BookingState.selectedDates.daily.length > 0) {
        dates = BookingState.selectedDates.daily.map(d => {
            try { return new Date(d).toISOString().split('T')[0]; } catch (e) { return null; }
        }).filter(Boolean);
    }
    input.value = JSON.stringify(dates);
}

// Utility Functions
function getCurrentTime() {
    const now = new Date();
    const minutes = now.getMinutes();
    const roundedMinutes = minutes <= 30 ? 30 : 60;
    now.setMinutes(roundedMinutes, 0, 0);
    if (roundedMinutes === 60) {
        now.setHours(now.getHours() + 1, 0, 0, 0);
    }
    return now.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
}

function generateTimeSlots() {
    const slots = [];
    const now = new Date();
    const minTime = new Date(now.getTime() + 60 * 60 * 1000); // 1 hour ahead

    for (let hour = 0; hour < 24; hour++) {
        for (let minute = 0; minute < 60; minute += 30) {
            const timeSlot = new Date();
            timeSlot.setHours(hour, minute, 0, 0);

            // Format time as "h:mm a" (no spaces)
            const timeString = timeSlot.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });

            slots.push({
                value: timeString,
                display: timeString,
                time: timeSlot
            });
        }
    }

    return slots;
}

function generateDates() {
    const dates = [];
    const now = new Date();

    for (let i = 0; i < 7; i++) {
        const date = new Date(now);
        date.setDate(date.getDate() + i);

        let displayText;
        if (i === 0) {
            displayText = 'Today';
        } else if (i === 1) {
            displayText = 'Tomorrow';
        } else {
            const options = { weekday: 'short', day: 'numeric', month: 'short' };
            displayText = date.toLocaleDateString('en-US', options);
        }

        dates.push({
            date: date,
            display: displayText,
            value: date.toISOString().split('T')[0]
        });
    }

    return dates;
}

function formatDate(date) {
    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit'
    });
}

function formatDateFull(date) {
    return date.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function addDays(date, days) {
    const result = new Date(date);
    result.setDate(result.getDate() + days);
    return result;
}

// Parse time strings like "1:30 PM" into { hours: 13, minutes: 30 }
function parseTimeStringToHM(timeStr) {
    if (!timeStr || typeof timeStr !== 'string') return null;
    const m = timeStr.trim().match(/^(\d{1,2}):(\d{2})\s*(AM|PM)?$/i);
    if (!m) return null;
    let h = parseInt(m[1], 10);
    const min = parseInt(m[2], 10);
    const ampm = m[3] ? m[3].toUpperCase() : null;
    if (ampm) {
        if (ampm === 'PM' && h !== 12) h += 12;
        if (ampm === 'AM' && h === 12) h = 0;
    }
    return { hours: h, minutes: min };
}

// Normalize a raw DB datetime or time string to "h:mm AM/PM"
function normalizeTimeDisplay(raw) {
    if (!raw) return '';
    try {
        const trimmed = String(raw).trim();
        // If it's already in h:mm AM/PM format
        if (/^\d{1,2}:\d{2}\s?(AM|PM)$/i.test(trimmed)) {
            // Ensure single space before AM/PM
            return trimmed.replace(/\s*(AM|PM)$/i, ' $1').toUpperCase();
        }
        // If ISO or SQL datetime
        if (/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}(:\d{2})?/.test(trimmed)) {
            const d = new Date(trimmed.replace(' ', 'T'));
            if (isNaN(d.getTime())) return '';
            return d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
        }
        // If only HH:MM:SS
        if (/^\d{2}:\d{2}:\d{2}$/.test(trimmed)) {
            const [H, M] = trimmed.split(':');
            let hours = parseInt(H, 10);
            const minutes = parseInt(M, 10);
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12; if (hours === 0) hours = 12;
            return `${hours}:${String(minutes).padStart(2, '0')} ${ampm}`;
        }
        // If only HH:MM 24h
        if (/^\d{2}:\d{2}$/.test(trimmed)) {
            const [H, M] = trimmed.split(':');
            let hours = parseInt(H, 10);
            const minutes = parseInt(M, 10);
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12; if (hours === 0) hours = 12;
            return `${hours}:${String(minutes).padStart(2, '0')} ${ampm}`;
        }
    } catch (e) { return ''; }
    return '';
}

// Build display like "Today at 2:30 PM" for hourly/outstation button spans
function buildPickupDisplay(raw, includeDate = true) {
    const norm = normalizeTimeDisplay(raw);
    if (!norm) return 'Select pickup time';
    try {
        // Attempt to extract date from raw if datetime
        let d = null;
        if (/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}/.test(raw)) {
            d = new Date(raw.replace(' ', 'T'));
        }
        if (!d) {
            // Default to today for pure time values
            d = new Date();
        }
        const today = new Date();
        const tomorrow = new Date();
        tomorrow.setDate(today.getDate() + 1);
        let prefix = '';
        if (!includeDate) return norm;
        if (d.toDateString() === today.toDateString()) prefix = 'Today';
        else if (d.toDateString() === tomorrow.toDateString()) prefix = 'Tomorrow';
        else prefix = d.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' });
        return `${prefix} at ${norm}`;
    } catch (e) {
        return norm;
    }
}

// Toast Messages
function showToast(title, description, type = 'success') {
    const toastContainer = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;

    toast.innerHTML = `
        <h4>${title}</h4>
        <p>${description}</p>
    `;

    toastContainer.appendChild(toast);

    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 100);

    // Remove after 4 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toastContainer.removeChild(toast), 300);
    }, 4000);
}

// Pricing Calculations
function calculatePrice(serviceType, data, ignoreCoupon = false) {
    if (typeof window === 'undefined' || !window.FARE_SETTINGS) {
        return null;
    }

    let basePrice = 0;
    const cfg = window.FARE_SETTINGS;
    const hourlyRates = Array.isArray(cfg?.hourly_rates) ? cfg.hourly_rates.map(r => Number(r)) : null;
    const multiplier = 1;

    // 1. Calculate Base Price
    switch (serviceType) {
        case 'hourly':
            const hours = parseInt(data.hours || 1, 10) || 1;
            if (hourlyRates && hourlyRates.length > 0) {
                const idx = Math.max(0, Math.min(hourlyRates.length - 1, hours - 1));
                basePrice = Number(hourlyRates[idx]) * multiplier;
                if (BookingState.tripType.hourly === 'one-way') {
                    basePrice *= 1.30;
                }
            } else {
                basePrice = 200 * hours * multiplier;
                if (BookingState.tripType.hourly === 'one-way') {
                    basePrice *= 1.30;
                }
            }
            break;

        case 'daily':
            let days = 1;
            if (data.dateRange && data.dateRange.days) {
                days = data.dateRange.days;
            } else if (BookingState.selectedDates.daily.length > 0) {
                days = BookingState.selectedDates.daily.length;
            }
            const dailyHours = parseInt(data.dailyHours || 1, 10) || 1;

            if (hourlyRates && hourlyRates.length > 0) {
                const idx = Math.max(0, Math.min(hourlyRates.length - 1, dailyHours - 1));
                const perDay = Number(hourlyRates[idx]);
                basePrice = perDay * days * multiplier;
                if (BookingState.tripType.daily === 'one-way') {
                    basePrice *= 1.30;
                }
            } else {
                basePrice = (cfg?.base?.daily ?? 200) * dailyHours * days * multiplier;
                if (BookingState.tripType.daily === 'one-way') {
                    basePrice *= 1.30;
                }
            }
            break;

        case 'outstation':
            const perDayRaw = cfg?.outstation_per_day;
            const perDay = (perDayRaw !== undefined && perDayRaw !== null) ? Number(perDayRaw) : null;
            const oneWayCharge = Number(cfg?.outstation_one_way_charge ?? 0);

            if (perDay === null || Number.isNaN(perDay)) {
                return null;
            }

            if (data.departureDate && data.arrivalDate) {
                const dep = new Date(data.departureDate);
                const arr = new Date(data.arrivalDate);
                const depDateOnly = new Date(dep.getFullYear(), dep.getMonth(), dep.getDate());
                const arrDateOnly = new Date(arr.getFullYear(), arr.getMonth(), arr.getDate());
                const msPerDay = 1000 * 60 * 60 * 24;
                let diffDays = Math.round((arrDateOnly - depDateOnly) / msPerDay);
                let outDays = diffDays + 1;
                if (!Number.isFinite(outDays) || outDays < 1) outDays = 1;

                if (BookingState.tripType.outstation === 'one-way') {
                    const hours = parseInt(data.hours || 0, 10);
                    if (hours === 18) {
                        const overtimeRate = Number(cfg?.outstation_overtime_rate ?? 2.50);
                        const overtimeCharge = 6 * 60 * overtimeRate; // 360 mins
                        basePrice = (perDay + oneWayCharge) * multiplier + overtimeCharge;
                    } else {
                        basePrice = (perDay * outDays * multiplier) + oneWayCharge;
                    }
                } else {
                    basePrice = perDay * outDays * multiplier;
                }
            } else {
                basePrice = perDay * multiplier;
            }
            break;

        default:
            return null;
    }

    // 2. Apply Coupon Discount if exists
    let finalPrice = Math.round(basePrice);
    if (BookingState.selectedCoupon && !ignoreCoupon) {
        const coupon = BookingState.selectedCoupon;
        let discount = 0;
        if (coupon.type === 'percentage') {
            discount = (basePrice * Number(coupon.value)) / 100;
            if (coupon.max_discount) {
                discount = Math.min(discount, Number(coupon.max_discount));
            }
        } else {
            discount = Number(coupon.value);
        }
        finalPrice = Math.max(0, Math.round(basePrice - discount));
    }

    return finalPrice;
}

/**
 * Handles applying a coupon by code
 */
window.applyCoupon = function(code) {
    if (!code) {
        showToast('Invalid Code', 'Please enter a coupon code.', 'error');
        return;
    }

    const coupon = (window.availableCoupons || []).find(c => c.code.toUpperCase() === code.toUpperCase());
    
    if (!coupon) {
        showToast('Invalid Coupon', 'This coupon code is not valid or has expired.', 'error');
        return;
    }

    // Update global state
    BookingState.selectedCoupon = coupon;
    
    // UI Feedback
    showToast('Success!', `Coupon ${coupon.code} applied successfully.`, 'success');
    
    // Update UI elements in welcome.blade.php
    updateCouponUI(coupon);
    
    // Close modal if open
    const modal = document.getElementById('coupon-modal');
    if (modal) modal.classList.remove('active');

    // Recalculate all pricing
    updatePricing('hourly');
    updatePricing('daily');
    if (BookingState.formData.outstation.departureDate) {
        updatePricing('outstation');
    }
};

/**
 * Removes the currently applied coupon
 */
window.removeCoupon = function() {
    BookingState.selectedCoupon = null;
    showToast('Coupon Removed', 'The coupon has been removed.', 'info');
    
    // Update UI elements back to default
    updateCouponUI(null);
    
    // Recalculate
    updatePricing('hourly');
    updatePricing('daily');
    if (BookingState.formData.outstation.departureDate) {
        updatePricing('outstation');
    }
};

/**
 * Updates the coupon card UI in the main booking form
 */
function updateCouponUI(coupon) {
    const triggers = document.querySelectorAll('.coupon-trigger-container');
    const appliedCards = document.querySelectorAll('.coupon-applied-container');
    
    if (coupon) {
        // Show all applied cards, hide all triggers
        triggers.forEach(t => t.style.display = 'none');
        appliedCards.forEach(c => c.style.display = 'block');
        
        // Update all card details
        document.querySelectorAll('.applied-coupon-code').forEach(el => {
            el.textContent = coupon.code;
        });
        document.querySelectorAll('.applied-coupon-desc').forEach(el => {
            const discountTxt = coupon.type === 'flat' ? `৳${formatPrice(coupon.value)}` : `${parseInt(coupon.value)}%`;
            el.textContent = `${discountTxt} discount applied`;
        });
    } else {
        // Show all triggers, hide all applied cards
        triggers.forEach(t => t.style.display = 'block');
        appliedCards.forEach(c => c.style.display = 'none');
        
        // Reset labels on the buttons themselves for consistency
        document.querySelectorAll('[id$="-selected-coupon"]').forEach(el => {
            el.textContent = 'Apply Promocode';
        });
    }
}

// Legacy calculatePrice version was replaced above. Adding formatPrice helper for reuse.
function legacy_calculatePrice_content() { // This is just a comment-like block to help the replace tool identify the end of my logic if needed.
}


// Utility to safely get hourly rates from window.FARE_SETTINGS at any time
function getHourlyRates() {
    try {
        const cfg = (typeof window !== 'undefined' && window.FARE_SETTINGS) ? window.FARE_SETTINGS : null;
        if (!cfg || !Array.isArray(cfg.hourly_rates)) return null;
        return cfg.hourly_rates.map(r => Number(r));
    } catch (e) {
        return null;
    }
}

// Format number with thousands separator for display, e.g. 3000 -> 3,000
function formatPrice(n) {
    if (n === null || n === undefined || n === '—') return '—';
    const num = Number(n);
    if (!Number.isFinite(num)) return '—';
    return num.toLocaleString('en-US');
}

function updatePricing(serviceType) {
    const data = BookingState.formData[serviceType];
    const classicElement = document.getElementById(`${serviceType}-classic-price`);
    const plusElement = document.getElementById(`${serviceType}-plus-price`);
    const classicSub = document.getElementById(`${serviceType}-classic-sub`);
    const plusSub = document.getElementById(`${serviceType}-plus-sub`);

    if (typeof window !== 'undefined' && window.FARE_SETTINGS) {
        const classicPrice = calculatePrice(serviceType, data);
        const classicOriginal = calculatePrice(serviceType, data, true);
        
        const plusMarkup = (typeof window !== 'undefined' && window.FARE_SETTINGS && typeof window.FARE_SETTINGS.plusMarkup === 'number') ? window.FARE_SETTINGS.plusMarkup : 0.10;
        
        const plusPrice = classicPrice !== null ? Math.round(classicPrice * (1 + plusMarkup)) : null;
        const plusOriginal = classicOriginal !== null ? Math.round(classicOriginal * (1 + plusMarkup)) : null;

        if (classicElement) {
            if (classicPrice !== classicOriginal && classicPrice !== null) {
                classicElement.innerHTML = `<span class="price-original">৳${formatPrice(classicOriginal)}</span> ৳${formatPrice(classicPrice)}`;
            } else {
                classicElement.textContent = classicPrice !== null ? formatPrice(classicPrice) : '—';
            }
        }
        
        if (plusElement) {
            if (plusPrice !== plusOriginal && plusPrice !== null) {
                plusElement.innerHTML = `<span class="price-original">৳${formatPrice(plusOriginal)}</span> ৳${formatPrice(plusPrice)}`;
            } else {
                plusElement.textContent = plusPrice !== null ? formatPrice(plusPrice) : '—';
            }
        }

        // Subtitle text: hours or days depending on service
        let subtitleText = '';
        if (serviceType === 'hourly') {
            const hours = parseInt(data.hours || 1, 10) || 1;
            subtitleText = `For ${hours} hour${hours > 1 ? 's' : ''}`;
        } else if (serviceType === 'daily') {
            const days = data.dateRange && data.dateRange.days ? data.dateRange.days : (BookingState.selectedDates.daily.length || 1);
            subtitleText = days === 1 ? 'For 12 hours' : `For ${days} days`;
        } else if (serviceType === 'outstation') {
            // inclusive day count if departure/arrival present
            let days = 1;
            try {
                if (data.departureDate && data.arrivalDate) {
                    const dep = new Date(data.departureDate);
                    const arr = new Date(data.arrivalDate);
                    const depOnly = new Date(dep.getFullYear(), dep.getMonth(), dep.getDate());
                    const arrOnly = new Date(arr.getFullYear(), arr.getMonth(), arr.getDate());
                    const msPerDay = 1000 * 60 * 60 * 24;
                    const diffDays = Math.round((arrOnly - depOnly) / msPerDay);
                    days = diffDays + 1;
                    if (!Number.isFinite(days) || days < 1) days = 1;
                }
            } catch (e) {
                days = 1;
            }
            if (BookingState.tripType.outstation === 'one-way' && data.hours == 18) {
                subtitleText = 'For 18 hours';
            } else {
                subtitleText = days === 1 ? 'For 12 hours' : `For ${days} days`;
            }
        }

        if (classicSub) classicSub.textContent = subtitleText;
        if (plusSub) plusSub.textContent = subtitleText;

        // Special note for outstation short return (today -> tomorrow)
        if (serviceType === 'outstation') {
            const noteEl = document.getElementById('outstation-note');
            try {
                if (data.departureDate && data.arrivalDate) {
                    const dep = new Date(data.departureDate);
                    const arr = new Date(data.arrivalDate);
                    const depOnly = new Date(dep.getFullYear(), dep.getMonth(), dep.getDate());
                    const arrOnly = new Date(arr.getFullYear(), arr.getMonth(), arr.getDate());
                    const msPerDay = 1000 * 60 * 60 * 24;
                    const diffDays = Math.round((arrOnly - depOnly) / msPerDay);
                    // If arrival is exactly next calendar day (diffDays === 1)
                    if (diffDays === 1) {
                        // Determine which tier is selected in the outstation form
                        const cfg = (typeof window !== 'undefined' && window.FARE_SETTINGS) ? window.FARE_SETTINGS : null;
                        const perDayRaw = cfg?.outstation_per_day;
                        const perDayBase = (perDayRaw !== undefined && perDayRaw !== null) ? Number(perDayRaw) : null;
                        const plusMarkup = cfg && typeof cfg.plusMarkup === 'number' ? cfg.plusMarkup : 0.10;
                        // Read selected tier from the form (default classic)
                        let selectedTier = 'classic';
                        const outForm = document.getElementById('outstation-form');
                        if (outForm) {
                            const tierInput = outForm.querySelector('input[name="pricing_tier"]');
                            if (tierInput && tierInput.value) selectedTier = tierInput.value;
                        }

                        let perDayAmount = null;
                        if (perDayBase !== null && !Number.isNaN(perDayBase)) {
                            // Base per-day (classic) or plus-modified per-day
                            perDayAmount = selectedTier === 'plus' ? Math.round(perDayBase * (1 + plusMarkup)) : Math.round(perDayBase);

                            // If the trip type is one-way, the note should show the one-day cost for a one-way trip
                            if (BookingState.tripType.outstation === 'one-way') {
                                const oneWayCharge = Number(cfg?.outstation_one_way_charge ?? 0);
                                // Add flat one-way charge to the per-day amount
                                perDayAmount = Math.round(perDayAmount + oneWayCharge);
                            }
                        }

                        const amountText = perDayAmount !== null ? formatPrice(perDayAmount) : '—';
                        if (noteEl) {
                            noteEl.style.display = 'block';
                            noteEl.innerHTML = `If you return / complete the trip within 12 hours after pickup, you will be charged for only one day = <span class="note-amount">${amountText} BDT</span>`;
                        }
                    } else {
                        if (noteEl) {
                            noteEl.style.display = 'none';
                            noteEl.innerHTML = '';
                        }
                    }
                } else if (noteEl) {
                    noteEl.style.display = 'none';
                    noteEl.innerHTML = '';
                }
            } catch (e) {
                if (noteEl) {
                    noteEl.style.display = 'none';
                    noteEl.innerHTML = '';
                }
            }
            
        const outLabel = document.getElementById('outstation-arrival-label');
        const outArrivalBtn = document.getElementById('outstation-arrival');
        const outDurationDropdown = document.getElementById('outstation-duration-dropdown');
        const currentService = BookingState.activeTab;
        const outTripType = BookingState.tripType.outstation;

        if (outLabel && outArrivalBtn && outDurationDropdown) {
            if (currentService === 'outstation' && outTripType === 'one-way') {
                outLabel.textContent = 'Duration';
                outArrivalBtn.style.display = 'none';
                outDurationDropdown.style.display = 'block';
            } else if (currentService === 'outstation') {
                outLabel.textContent = 'Arrival';
                outArrivalBtn.style.display = 'block';
                outDurationDropdown.style.display = 'none';
            }
        }
            
            // Update mini amounts displayed to the right of the price (compact UI)
            try {
                const classicMini = document.getElementById('outstation-classic-mini-amount');
                const plusMini = document.getElementById('outstation-plus-mini-amount');
                const cfg = (typeof window !== 'undefined' && window.FARE_SETTINGS) ? window.FARE_SETTINGS : null;
                const perDayRaw = cfg?.outstation_per_day;
                const perDayBase = (perDayRaw !== undefined && perDayRaw !== null) ? Number(perDayRaw) : null;
                const plusMarkup = cfg && typeof cfg.plusMarkup === 'number' ? cfg.plusMarkup : 0.10;

                // Determine whether we should show the short-return note (arrival is next calendar day)
                let showShortReturnMini = false;
                let showOvertimeNote = false;
                try {
                    if (data.departureDate && data.arrivalDate) {
                        const dep = new Date(data.departureDate);
                        const arr = new Date(data.arrivalDate);
                        const depOnly = new Date(dep.getFullYear(), dep.getMonth(), dep.getDate());
                        const arrOnly = new Date(arr.getFullYear(), arr.getMonth(), arr.getDate());
                        const msPerDay = 1000 * 60 * 60 * 24;
                        const diffDays = Math.round((arrOnly - depOnly) / msPerDay);
                        if (diffDays === 1) showShortReturnMini = true;
                        // show overtime note only when departure and arrival are the same calendar day and equal to today
                        const today = new Date();
                        const todayOnly = new Date(today.getFullYear(), today.getMonth(), today.getDate());
                        if (depOnly.getTime() === arrOnly.getTime() && depOnly.getTime() === todayOnly.getTime()) {
                            showOvertimeNote = true;
                        }
                    }
                } catch (e) {
                    showShortReturnMini = false;
                }

                // Only display mini amounts when the short-return condition is met (same logic as outstation-note)
                if (!showShortReturnMini) {
                    if (classicMini && classicMini.parentElement) classicMini.parentElement.style.display = 'none';
                    if (plusMini && plusMini.parentElement) plusMini.parentElement.style.display = 'none';
                } else {
                    // compute mini amount for classic (single-day base)
                    if (classicMini) {
                        if (perDayBase !== null && !Number.isNaN(perDayBase)) {
                            let amt = Math.round(perDayBase);
                            if (BookingState.tripType.outstation === 'one-way') {
                                const oneWayCharge = Number(cfg?.outstation_one_way_charge ?? 0);
                                amt = Math.round(amt + oneWayCharge);
                            }
                            classicMini.textContent = `${formatPrice(amt)}`;
                            classicMini.parentElement.style.display = '';
                        } else {
                            classicMini.textContent = '—';
                            classicMini.parentElement.style.display = 'none';
                        }
                    }

                    if (plusMini) {
                        if (perDayBase !== null && !Number.isNaN(perDayBase)) {
                            let amt = Math.round(perDayBase * (1 + plusMarkup));
                            if (BookingState.tripType.outstation === 'one-way') {
                                const oneWayCharge = Number(cfg?.outstation_one_way_charge ?? 0);
                                amt = Math.round(amt + oneWayCharge);
                            }
                            plusMini.textContent = `${formatPrice(amt)}`;
                            plusMini.parentElement.style.display = '';
                        } else {
                            plusMini.textContent = '—';
                            plusMini.parentElement.style.display = 'none';
                        }
                    }
                }

                // Overtime note: show independently when departure === arrival === today
                const classicOver = document.getElementById('outstation-classic-overtime');
                const plusOver = document.getElementById('outstation-plus-overtime');
                // Determine overtime rate text based on trip type: one-way = 3 taka/min, round-trip = 2.5 taka/min
                const overtimeRate = (BookingState.tripType.outstation === 'one-way') ? '3 taka/min' : '2.5 taka/min';
                if (classicOver) {
                    classicOver.textContent = `For more than 12 hours, ${overtimeRate} applicable for overtime`;
                    classicOver.style.display = showOvertimeNote ? '' : 'none';
                }
                if (plusOver) {
                    plusOver.textContent = `For more than 12 hours, ${overtimeRate} applicable for overtime`;
                    plusOver.style.display = showOvertimeNote ? '' : 'none';
                }
            } catch (err) {
                // silent
            }
        }
    } else {
        const placeholder = '—';
        if (classicElement) classicElement.textContent = placeholder;
        if (plusElement) plusElement.textContent = placeholder;
    }
}

// Tab Management
function initializeTabs() {
    // Tab Management (Dropdown)
    // function initializeTabs() { <--- Removed nested declaration
    const dropdown = document.getElementById('service-dropdown');
    const trigger = document.getElementById('service-dropdown-trigger');
    const menu = document.getElementById('service-dropdown-menu');
    const labelSpan = document.getElementById('service-dropdown-label');
    const items = document.querySelectorAll('#service-dropdown-menu .dropdown-item');
    const tabContents = document.querySelectorAll('.tab-content');

    // Toggle Dropdown
    if (trigger) {
        trigger.addEventListener('click', (e) => {
            e.stopPropagation(); // prevent document click from closing immediately
            dropdown.classList.toggle('active');
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.remove('active');
        }
    });

    items.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.getAttribute('data-tab');

            // Update active states
            items.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            button.classList.add('active');
            const targetContent = document.getElementById(`${targetTab}-tab`);
            if (targetContent) targetContent.classList.add('active');

            BookingState.activeTab = targetTab;

            // Sync to localStorage
            localStorage.setItem('selected_service', targetTab);

            // Update Trigger Label
            // Remove check icon for the label display if we just want icon + text
            const clone = button.cloneNode(true);
            const check = clone.querySelector('.check-icon');
            if (check) check.remove();

            if (labelSpan) {
                // Clear and append cloned content (icon + text)
                labelSpan.innerHTML = clone.innerHTML;
            }

            // Update styling attribute on trigger
            if (trigger) {
                trigger.setAttribute('data-selected', targetTab);
            }

            // Close dropdown
            dropdown.classList.remove('active');

            updatePricing(targetTab);

            // Sync Global Trip Dropdown
            const storedTripType = BookingState.tripType[targetTab] || 'round-trip';
            if (window.updateTripDropdownVisuals) {
                window.updateTripDropdownVisuals(storedTripType);
            }
            if (window.handleTripTypeSideEffects) {
                window.handleTripTypeSideEffects(targetTab, storedTripType);
            }

            // Sync Global Location Fields using stored state
            const pickupInput = document.getElementById('global-pickup');
            const destInput = document.getElementById('global-destination');
            const currentData = BookingState.formData[targetTab] || {};

            if (pickupInput) pickupInput.value = currentData.pickupLocation || '';
            if (destInput) destInput.value = currentData.destination || '';
        });
    });
}


// Trip Type Management
function initializeTripTypes() {
    const dropdown = document.getElementById('global-trip-dropdown');
    const trigger = document.getElementById('global-trip-trigger');
    const menu = document.getElementById('global-trip-menu');

    if (!dropdown || !trigger || !menu) return;

    // Toggle
    trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        // Close service dropdown if open
        const svcDropdown = document.getElementById('service-dropdown');
        if (svcDropdown) svcDropdown.classList.remove('active');
        dropdown.classList.toggle('active');
    });

    // Item Selection
    const items = menu.querySelectorAll('.dropdown-item');
    items.forEach(item => {
        item.addEventListener('click', (e) => {
            e.stopPropagation(); // Stop propagation
            const tripType = item.getAttribute('data-trip');
            const currentService = BookingState.activeTab; // Get currently active service

            // Update UI Visuals for Dropdown
            updateTripDropdownVisuals(tripType);

            // Close Dropdown
            dropdown.classList.remove('active');

            // Update State
            BookingState.tripType[currentService] = tripType;

            // Sync to localStorage
            localStorage.setItem('selected_trip_type', tripType); // added to keep persistence

            // Handle Specific Service Logic
            handleTripTypeSideEffects(currentService, tripType);

            // Update Pricing
            updatePricing(currentService);
        });
    });

    // Helper: Update Dropdown Look (Active Item, Trigger Text/Color)
    window.updateTripDropdownVisuals = (tripType) => {
        if (!dropdown || !trigger) return;

        // Active Item
        const items = dropdown.querySelectorAll('.dropdown-item');
        items.forEach(i => i.classList.remove('active'));
        const target = Array.from(items).find(i => i.getAttribute('data-trip') === tripType);
        if (target) {
            target.classList.add('active');

            // Trigger Text
            const clone = target.cloneNode(true);
            const check = clone.querySelector('.check-icon');
            if (check) check.remove();

            const triggerSpan = trigger.querySelector('span');
            if (triggerSpan) triggerSpan.innerHTML = clone.innerHTML;

            // Trigger Color
            trigger.setAttribute('data-selected', tripType);
        }
    };

    // Helper: Side Effects (Destination field, etc.)
    window.handleTripTypeSideEffects = (service, tripType) => {
        const globalDestGroup = document.getElementById('global-destination-group');
        const globalDestInput = document.getElementById('global-destination');

        if (globalDestGroup && globalDestInput) {
            // Destination needed for Outstation ALWAYS, or if Trip Type is One Way (for other services)
            if (service === 'outstation' || tripType === 'one-way') {
                globalDestGroup.style.display = 'block';
                globalDestInput.required = true;
            } else {
                globalDestGroup.style.display = 'none';
                globalDestInput.required = false;
            }
        }

        const outLabel = document.getElementById('outstation-arrival-label');
        const outArrivalBtn = document.getElementById('outstation-arrival');
        const outDurationDropdown = document.getElementById('outstation-duration-dropdown');
        const outTripType = BookingState.tripType.outstation;

        if (outLabel && outArrivalBtn && outDurationDropdown) {
            if (outTripType === 'one-way') {
                outLabel.textContent = 'Duration';
                outArrivalBtn.style.display = 'none';
                outDurationDropdown.style.display = 'block';
            } else {
                outLabel.textContent = 'Arrival';
                outArrivalBtn.style.display = 'block';
                outDurationDropdown.style.display = 'none';
                // Reset hours when switching to round trip
                const hoursInput = document.getElementById('outstation-hours-input');
                if (hoursInput) hoursInput.value = '';
                BookingState.formData.outstation.hours = null;
            }
        }
    };

    // Initial Sync for default active tab (usually Hourly)
    if (BookingState.activeTab) {
        const initialType = BookingState.tripType[BookingState.activeTab] || 'round-trip';
        updateTripDropdownVisuals(initialType);
        handleTripTypeSideEffects(BookingState.activeTab, initialType);
    }

    // Global click to close all dropdowns
    document.addEventListener('click', (e) => {
        if (dropdown.classList.contains('active') && !dropdown.contains(e.target)) {
            dropdown.classList.remove('active');
        }
    });
}

// City Selection (Deprecated)
function initializeCitySelection() {
    /*
    const citySelects = document.querySelectorAll('[id$="-city"]');

    citySelects.forEach(select => {
        select.addEventListener('change', () => {
            // Only Dhaka and Chittagong are supported
            if (select.value && select.value !== 'Dhaka' && select.value !== 'Chittagong') {
                showToast(
                    'Service Unavailable',
                    'We are currently available only in Dhaka and Chittagong.',
                    'error'
                );
                select.value = 'Dhaka';
                return;
            }
            console.log(`City changed to: ${select.value}`);

            const serviceType = select.id.replace('-city', '');
            BookingState.formData[serviceType].city = select.value;
        });
    });
    */
}

// Hours Selection
function initializeHoursSelection() {
    // Hourly hours
    const hourlyHoursElems = document.querySelectorAll('#hourly-hours');
    hourlyHoursElems.forEach(hourlyHours => {
        const handler = () => {
            const raw = hourlyHours.value;
            const val = parseInt(raw || '1', 10) || 1;
            BookingState.formData.hourly.hours = String(val);
            // Update UI
            console.debug('hourly-hours changed ->', val);
            updatePricing('hourly');
        };
        hourlyHours.addEventListener('change', handler);
        hourlyHours.addEventListener('input', handler);
    });

    // Daily hours
    const dailyHours = document.getElementById('daily-hours');
    if (dailyHours) {
        dailyHours.addEventListener('change', () => {
            BookingState.formData.daily.dailyHours = dailyHours.value;
            updatePricing('daily');
        });
    }
}

// Global Location Fields
function initializeGlobalLocationFields() {
    const pickup = document.getElementById('global-pickup');
    const destination = document.getElementById('global-destination');

    if (pickup) {
        pickup.addEventListener('input', (e) => {
            const currentService = BookingState.activeTab;
            if (BookingState.formData[currentService]) {
                BookingState.formData[currentService].pickupLocation = e.target.value;
            }
        });
    }

    if (destination) {
        destination.addEventListener('input', (e) => {
            const currentService = BookingState.activeTab;
            if (BookingState.formData[currentService]) {
                BookingState.formData[currentService].destination = e.target.value;
            }
        });
    }
}

// Modal Management
function openModal(modalId, field = null) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        BookingState.currentModal = modalId;
        BookingState.currentField = field;

        // Initialize modal content based on type
        if (modalId === 'time-modal') {
            initializeTimeModal();
        } else if (modalId === 'car-modal') {
            initializeCarModal();
        } else if (modalId === 'payment-modal') {
            initializePaymentModal();
        } else if (modalId === 'coupon-modal') {
            initializeCouponModal();
        } else if (modalId === 'date-modal') {
            initializeDateModal();
        }
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        BookingState.currentModal = null;
        BookingState.currentField = null;
        // If date-modal was used as bottom-sheet, remove the modifier class and restore any hidden controls
        if (modalId === 'date-modal') {
            const mc = modal.querySelector('.modal-content');
            if (mc && mc.classList.contains('bottom-sheet')) {
                mc.classList.remove('bottom-sheet');
            }
            const confirmBtn = document.getElementById('confirm-date');
            if (confirmBtn) confirmBtn.style.display = '';
            // Restore confirm onclick handler to default (null means calendar handler will reattach when opened)
            if (confirmBtn) confirmBtn.onclick = null;
            // Restore calendar nav visibility
            const prevBtn = document.getElementById('prev-month');
            const nextBtn = document.getElementById('next-month');
            if (prevBtn) prevBtn.style.display = '';
            if (nextBtn) nextBtn.style.display = '';
            // Reset modal header title to default
            const titleEl = document.getElementById('date-modal-title');
            if (titleEl) titleEl.textContent = 'Select Date';
        }
    }
}

function initializeModals() {
    // Close buttons
    document.querySelectorAll('.close-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const modalId = btn.getAttribute('data-modal');
            closeModal(modalId);
        });
    });

    // Modal background clicks
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal.id);
            }
        });
    });

    // Modal trigger buttons
    document.querySelectorAll('[id$="-time-picker"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const serviceType = btn.id.replace('-time-picker', '');
            BookingState.currentField = serviceType;
            openModal('time-modal', serviceType);
        });
    });

    document.querySelectorAll('[id$="-car-type"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const serviceType = btn.id.replace('-car-type', '');
            BookingState.currentField = serviceType;
            openModal('car-modal', serviceType);
        });
    });

    document.querySelectorAll('[id$="-payment"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const serviceType = btn.id.replace('-payment', '');
            BookingState.currentField = serviceType;
            openModal('payment-modal', serviceType);
        });
    });

    document.querySelectorAll('[id$="-coupon"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const serviceType = btn.id.replace('-coupon', '');
            BookingState.currentField = serviceType;
            openModal('coupon-modal', serviceType);
        });
    });

    document.querySelectorAll('[id$="-departure"], [id$="-arrival"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const serviceType = 'outstation';
            const dateType = btn.id.includes('departure') ? 'departure' : 'arrival';
            BookingState.currentField = `${serviceType}-${dateType}`;
            // Set modal header title depending on which field opened it
            const titleEl = document.getElementById('date-modal-title');
            if (titleEl) {
                titleEl.textContent = dateType === 'departure' ? 'Select departure date' : 'Select arrival date';
            }
            openModal('date-modal', `${serviceType}-${dateType}`);
        });
    });
}

// Time Modal
function initializeTimeModal() {
    const dates = generateDates();
    const timeSlots = generateTimeSlots();
    const dateList = document.getElementById('date-list');
    const timeList = document.getElementById('time-list');
    const confirmBtn = document.getElementById('confirm-time');
    const now = new Date();

    let selectedDate = null;
    let selectedTime = null;

    // Clear containers
    dateList.innerHTML = '';
    timeList.innerHTML = '';

    // Generate date items
    dates.forEach((dateOption, index) => {
        const dateItem = document.createElement('div');
        dateItem.className = 'date-item';
        dateItem.textContent = dateOption.display;

        dateItem.addEventListener('click', () => {
            dateList.querySelectorAll('.date-item').forEach(item => item.classList.remove('selected'));
            dateItem.classList.add('selected');
            selectedDate = dateOption.date;

            // Regenerate time slots based on selected date
            generateTimeItems();
            checkConfirmButton();
        });

        dateList.appendChild(dateItem);

        // Auto-select today
        if (index === 0) {
            dateItem.classList.add('selected');
            selectedDate = dateOption.date;
        }
    });

    function generateTimeItems() {
        timeList.innerHTML = '';
        selectedTime = null;

        timeSlots.forEach(timeSlot => {
            const timeItem = document.createElement('div');
            timeItem.className = 'time-item';
            timeItem.textContent = timeSlot.display;

            // Check if this time is disabled (less than 1 hour from now and is today)
            // Outstation bookings allow all times to be selected
            const isToday = selectedDate && selectedDate.toDateString() === now.toDateString();
            const isDisabled = isToday && timeSlot.time <= new Date(now.getTime() + 60 * 60 * 1000) && BookingState.currentField !== 'outstation';

            if (isDisabled) {
                timeItem.classList.add('disabled');
            }

            timeItem.addEventListener('click', () => {
                if (!isDisabled) {
                    timeList.querySelectorAll('.time-item').forEach(item => item.classList.remove('selected'));
                    timeItem.classList.add('selected');
                    selectedTime = timeSlot.value;
                    checkConfirmButton();
                    if (confirmBtn && !confirmBtn.disabled && typeof confirmBtn.onclick === 'function') {
                        confirmBtn.onclick();
                    }
                }
            });

            timeList.appendChild(timeItem);
        });
    }

    function checkConfirmButton() {
        confirmBtn.disabled = !selectedDate || !selectedTime;
    }

    // Initialize time items for today
    generateTimeItems();
    checkConfirmButton();

    confirmBtn.onclick = () => {
        if (selectedDate && selectedTime && BookingState.currentField) {
            const serviceType = BookingState.currentField;
            const timeDisplay = document.getElementById(`${serviceType}-selected-time`);
            if (timeDisplay) {
                // Format the display text like React component: "Today at 2:00 PM"
                const today = new Date();
                const tomorrow = new Date(today);
                tomorrow.setDate(today.getDate() + 1);

                let dateText;
                if (selectedDate.toDateString() === today.toDateString()) {
                    dateText = 'Today';
                } else if (selectedDate.toDateString() === tomorrow.toDateString()) {
                    dateText = 'Tomorrow';
                } else {
                    const options = { weekday: 'short', day: 'numeric', month: 'short' };
                    dateText = selectedDate.toLocaleDateString('en-US', options);
                }

                timeDisplay.textContent = `${dateText} at ${selectedTime}`;
            }

            // Update state
            if (serviceType === 'hourly') {
                BookingState.formData.hourly.time = selectedTime;
                BookingState.formData.hourly.date = selectedDate;
            } else if (serviceType === 'outstation') {
                BookingState.formData.outstation.pickupTime = selectedTime;
                BookingState.formData.outstation.pickupDate = selectedDate;
                
                // Unify pickup and departure concepts
                const formattedDate = selectedDate.toISOString().split('T')[0];
                BookingState.formData.outstation.departureDate = formattedDate;
                
                // Update hidden input used for form submission
                const depInput = document.getElementById('outstation-departure-date-input');
                if (depInput) depInput.value = formattedDate;

                const pickupTimeInput = document.getElementById('outstation-pickup-time');
                if (pickupTimeInput) pickupTimeInput.value = selectedTime;
                
                // Ensure pricing updates correctly if both dates (pickup and arrival) are present
                calculateOutstationArrival();
                updatePricing('outstation');
            }

            closeModal('time-modal');
        }
    };
}

// Car Modal
function initializeCarModal() {
    const carTypesContainer = document.getElementById('car-types');
    const confirmBtn = document.getElementById('confirm-car');
    const transmissionTabs = document.querySelectorAll('.transmission-tab');
    
    // Fallback to manual if no categories injected
    const allCategories = window.allCarCategories || [];

    let selectedTransmission = 'manual';
    let selectedCategory = null;
    let selectedCarName = '';

    // Initialize current selection from state
    if (BookingState.currentField) {
        const currentData = BookingState.formData[BookingState.currentField];
        if (currentData && currentData.carType) {
            selectedTransmission = currentData.carType.transmission;
            selectedCategory = currentData.carType.category;
        }
    }

    function renderCarTypes(transmission) {
        if (!carTypesContainer) return;
        carTypesContainer.innerHTML = '';
        
        const filtered = allCategories.filter(cat => cat.transmission === transmission);
        
        if (filtered.length === 0) {
            carTypesContainer.innerHTML = '<div class="text-muted p-3">No categories available for this transmission.</div>';
            return;
        }

        filtered.forEach(cat => {
            const option = document.createElement('div');
            option.className = 'car-type-option';
            if (selectedCategory === cat.slug) {
                option.classList.add('active');
                selectedCarName = cat.name;
            }
            
            const imgPath = cat.image_path ? `/storage/${cat.image_path}` : 'https://via.placeholder.com/200x120/f0f0f0/666?text=' + cat.name;
            
            option.innerHTML = `
                <img src="${imgPath}" alt="${cat.name}">
                <h4>${cat.name}</h4>
                <p>${cat.description || ''}</p>
            `;
            
            option.onclick = () => {
                document.querySelectorAll('.car-type-option').forEach(el => el.classList.remove('active'));
                option.classList.add('active');
                selectedCategory = cat.slug;
                selectedCarName = cat.name;
            };
            
            carTypesContainer.appendChild(option);
        });
    }

    // Set active transmission tab and handle clicks
    transmissionTabs.forEach(tab => {
        tab.classList.toggle('active', tab.getAttribute('data-transmission') === selectedTransmission);
        tab.onclick = () => {
            transmissionTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            selectedTransmission = tab.getAttribute('data-transmission');
            renderCarTypes(selectedTransmission);
        };
    });

    // Initial render
    renderCarTypes(selectedTransmission);

    confirmBtn.onclick = () => {
        if (!selectedCategory) {
            alert('Please select a car type');
            return;
        }
        
        if (BookingState.currentField) {
            const serviceType = BookingState.currentField;
            const carDisplay = document.getElementById(`${serviceType}-selected-car`);
            const transmissionText = selectedTransmission.charAt(0).toUpperCase() + selectedTransmission.slice(1);
            const displayText = `${transmissionText} ${selectedCarName}`;
            
            if (carDisplay) carDisplay.textContent = displayText;
            
            BookingState.formData[serviceType].carType = {
                transmission: selectedTransmission,
                category: selectedCategory
            };
            
            updatePricing(serviceType);
            closeModal('car-modal');
        }
    };
}



// Payment Modal
function initializePaymentModal() {
    const paymentOptions = document.querySelectorAll('.payment-option');

    paymentOptions.forEach(option => {
        option.addEventListener('click', () => {
            paymentOptions.forEach(opt => opt.classList.remove('active'));
            option.classList.add('active');

            const method = option.getAttribute('data-method');
            const methodText = option.querySelector('h4').textContent;

            if (BookingState.currentField) {
                const serviceType = BookingState.currentField;
                const paymentDisplay = document.getElementById(`${serviceType}-selected-payment`);

                if (paymentDisplay) {
                    paymentDisplay.textContent = methodText;
                }

                BookingState.formData[serviceType].paymentMethod = method;
            }

            closeModal('payment-modal');
        });
    });
}

// Coupon Modal (Redesigned)
function initializeCouponModal() {
    const listApplyBtns = document.querySelectorAll('.apply-coupon-btn');
    const manualApplyBtn = document.getElementById('apply_manual_coupon');
    const manualInput = document.getElementById('manual_coupon_input');

    // Handle clicks from the list of offers
    listApplyBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const code = btn.getAttribute('data-code');
            applySelectedCoupon(code);
        });
    });

    // Handle manual entry
    if (manualApplyBtn && manualInput) {
        manualApplyBtn.addEventListener('click', () => {
            const code = manualInput.value.trim().toUpperCase();
            if (code) {
                applySelectedCoupon(code);
            } else {
                alert('Please enter a coupon code.');
            }
        });

        // Allow 'Enter' key in input
        manualInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                manualApplyBtn.click();
            }
        });
    }

    function applySelectedCoupon(code) {
        // Validate against available coupons (exposed via window.availableCoupons)
        const coupons = window.availableCoupons || [];
        const coupon = coupons.find(c => c.code.toUpperCase() === code.toUpperCase());

        if (code.toUpperCase() === 'NO DISCOUNT') {
             updateBookingOffer('No Discount', 'No Discount');
             closeModal('coupon-modal');
             return;
        }

        if (coupon) {
            const discountText = coupon.type === 'flat' ? `Flat ৳${coupon.value} OFF` : `${parseInt(coupon.value)}% OFF`;
            updateBookingOffer(coupon.code, `${coupon.code} (${discountText})`);
            closeModal('coupon-modal');
        } else {
            // Check if it's one of the legacy ones if window.availableCoupons is empty
            const legacyMap = {
                'First Time User (10%)': '10% off for new customers',
                'Student Discount (5%)': '5% discount for students',
                'Senior Citizen (15%)': '15% off for senior citizens',
                'Corporate (20%)': '20% discount for corporate'
            };
            if (legacyMap[code]) {
                updateBookingOffer(code, code);
                closeModal('coupon-modal');
            } else {
                alert('Invalid or expired coupon code.');
            }
        }
    }

    function updateBookingOffer(code, displayLabel) {
        if (BookingState.currentField) {
            const serviceType = BookingState.currentField;
            const couponDisplay = document.getElementById(`${serviceType}-selected-coupon`);

            if (couponDisplay) {
                couponDisplay.textContent = displayLabel;
            }

            BookingState.formData[serviceType].offer = code;
            
            // Trigger price calculation update if applicable
            if (typeof updatePriceUI === 'function') {
                updatePriceUI(serviceType);
            }
        }
    }
}

// Date Modal (for outstation)
function initializeDateModal() {
    const calendarContainer = document.getElementById('calendar-grid');
    const monthYearDisplay = document.getElementById('calendar-month-year');
    const prevBtn = document.getElementById('prev-month');
    const nextBtn = document.getElementById('next-month');
    const confirmBtn = document.getElementById('confirm-date');

    let currentDate = new Date();
    let selectedDate = null;

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        monthYearDisplay.textContent = currentDate.toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric'
        });

        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const firstDayOfWeek = firstDay.getDay();

        calendarContainer.innerHTML = '';

        // Add day headers
        const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        dayHeaders.forEach(day => {
            const header = document.createElement('div');
            header.textContent = day;
            header.style.fontWeight = '600';
            header.style.textAlign = 'center';
            header.style.padding = '0.5rem';
            header.style.fontSize = '0.75rem';
            header.style.color = 'hsl(var(--muted-foreground))';
            calendarContainer.appendChild(header);
        });

        // Add empty cells for days before month starts
        for (let i = 0; i < firstDayOfWeek; i++) {
            const emptyDay = document.createElement('div');
            emptyDay.className = 'calendar-day other-month';
            calendarContainer.appendChild(emptyDay);
        }

        // Add days of the month
        for (let day = 1; day <= lastDay.getDate(); day++) {
            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';
            dayElement.textContent = day;

            const dayDate = new Date(year, month, day);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (dayDate < today) {
                dayElement.classList.add('disabled');
            } else {
                dayElement.addEventListener('click', () => {
                    calendarContainer.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('selected'));
                    dayElement.classList.add('selected');
                    selectedDate = new Date(year, month, day);
                    confirmBtn.disabled = false;
                });
            }

            calendarContainer.appendChild(dayElement);
        }
    }

    prevBtn.onclick = () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    };

    nextBtn.onclick = () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    };

    confirmBtn.disabled = true;
    confirmBtn.onclick = () => {
        if (selectedDate && BookingState.currentField) {
            const [serviceType, dateType] = BookingState.currentField.split('-');
            const dateDisplay = document.getElementById(`${serviceType}-${dateType}-date`);

            if (dateDisplay) {
                const compact = formatDisplayDate(selectedDate);
                dateDisplay.innerHTML = `<i class="fas fa-calendar-alt" style="margin-right:10px;"></i> ${compact}`;
            }

            // Update state
            if (dateType === 'departure') {
                BookingState.formData.outstation.departureDate = selectedDate.toISOString().split('T')[0];
            } else if (dateType === 'arrival') {
                BookingState.formData.outstation.arrivalDate = selectedDate.toISOString().split('T')[0];
            }

            // Sync hidden inputs
            const depInput = document.getElementById('outstation-departure-date-input');
            const arrInput = document.getElementById('outstation-arrival-date-input');
            if (depInput && BookingState.formData.outstation.departureDate) depInput.value = BookingState.formData.outstation.departureDate;
            if (arrInput && BookingState.formData.outstation.arrivalDate) arrInput.value = BookingState.formData.outstation.arrivalDate;

            calculateOutstationArrival();
            updatePricing('outstation');


            // Show pricing if both dates are selected
            const outstationPricing = document.getElementById('outstation-pricing');
            if (BookingState.formData.outstation.departureDate && BookingState.formData.outstation.arrivalDate) {
                outstationPricing.style.display = 'block';
            }

            closeModal('date-modal');
        }
    };

    // If this modal was opened specifically for outstation departure/arrival, render bottom-sheet quick list
    if (BookingState.currentField && BookingState.currentField.startsWith('outstation-')) {
        // Make modal content look like bottom-sheet
        const modal = document.getElementById('date-modal');
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) modalContent.classList.add('bottom-sheet');

        // Hide calendar nav and grid and instead render the next 30 days list
        calendarContainer.innerHTML = '';
        monthYearDisplay.textContent = '';
        prevBtn.style.display = 'none';
        nextBtn.style.display = 'none';

        const listWrap = document.createElement('div');
        listWrap.className = 'bottom-date-list single-select';

        let baseDate = new Date();
        baseDate.setHours(0, 0, 0, 0);

        if (BookingState.currentField === 'outstation-arrival' && BookingState.formData.outstation.departureDate) {
            const depParts = BookingState.formData.outstation.departureDate.split('-');
            if (depParts.length === 3) {
                const depDate = new Date(depParts[0], depParts[1] - 1, depParts[2]);
                depDate.setHours(0, 0, 0, 0);
                if (depDate > baseDate) {
                    baseDate = depDate;
                }
            }
        }

        let selectedIndex = null;
        // read stored ISO for departure/arrival so we can persist selection
        const storedIso = (function () {
            if (!BookingState.currentField) return null;
            const parts = BookingState.currentField.split('-');
            if (parts.length !== 2) return null;
            const dateType = parts[1];
            if (dateType === 'departure') return BookingState.formData.outstation.departureDate;
            if (dateType === 'arrival') return BookingState.formData.outstation.arrivalDate;
            return null;
        })();

        const todayNorm = new Date();
        todayNorm.setHours(0, 0, 0, 0);
        const tomorrowNorm = addDays(todayNorm, 1);

        for (let i = 0; i < 30; i++) {
            const d = addDays(baseDate, i);
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'bottom-date-item row-item';

            const left = document.createElement('div');
            left.className = 'left-col';
            const title = document.createElement('div');
            title.className = 'bottom-date-title';
            
            if (d.getTime() === todayNorm.getTime()) title.textContent = 'Today';
            else if (d.getTime() === tomorrowNorm.getTime()) title.textContent = 'Tomorrow';
            else title.textContent = d.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' });

            const subtitle = document.createElement('div');
            subtitle.className = 'bottom-date-sub';
            subtitle.textContent = d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });

            left.appendChild(title);
            left.appendChild(subtitle);

            item.appendChild(left);

            // Persist selection if this date matches stored ISO
            const iso = d.toISOString().split('T')[0];
            if (storedIso && storedIso === iso) {
                item.classList.add('selected');
            }

            // Helper to keep list item visuals consistent: always show subtitle and remove any leftover icons
            const renderItemVisual = (el) => {
                const subEl = el.querySelector('.bottom-date-sub');
                // always ensure subtitle visible so selected item text matches other items
                if (subEl) subEl.style.display = '';
                // remove any leftover icon nodes (from earlier versions)
                const existingIcon = el.querySelector('.selected-icon');
                if (existingIcon) existingIcon.remove();
            };

            // initial render for persisted selection
            renderItemVisual(item);

            item.addEventListener('click', () => {
                // clear previous selection classes and visuals
                listWrap.querySelectorAll('.row-item').forEach((el) => {
                    el.classList.remove('selected');
                    // restore subtitle and remove icons
                    const sub = el.querySelector('.bottom-date-sub');
                    if (sub) sub.style.display = '';
                    const ic = el.querySelector('.selected-icon');
                    if (ic) ic.remove();
                });
                item.classList.add('selected');
                selectedIndex = i;
                // update visuals for the newly selected item
                renderItemVisual(item);
                // enable the confirm button (if ever used)
                if (confirmBtn) confirmBtn.disabled = false;
            });

            // store the date on the element for later
            item.dataset.iso = iso;
            item.dataset.pretty = formatDateFull(d);

            listWrap.appendChild(item);
        }

        calendarContainer.appendChild(listWrap);
        // Hide the confirm button for this quick-select bottom-sheet
        if (confirmBtn) {
            confirmBtn.style.display = 'none';
            confirmBtn.disabled = true;
            // ensure no lingering onclick
            confirmBtn.onclick = null;
        }

        // Make each item select immediately on click: set the field, update pricing, show pricing and close modal
        listWrap.querySelectorAll('.row-item').forEach(item => {
            item.addEventListener('click', () => {
                if (!BookingState.currentField) return;
                const iso = item.dataset.iso;
                const pretty = item.dataset.pretty;
                const [serviceType, dateType] = BookingState.currentField.split('-');
                const dateDisplay = document.getElementById(`${serviceType}-${dateType}-date`);
                if (dateDisplay) {
                    // Use the item's title if possible for compact display (Today/Tomorrow/Mon 20 Oct)
                    const titleEl = item.querySelector('.bottom-date-title');
                    const compact = (titleEl && titleEl.textContent.trim()) ? titleEl.textContent.trim() : formatDisplayDate(new Date(iso));
                    dateDisplay.innerHTML = `<i class="fas fa-calendar-alt" style="margin-right:10px;"></i> ${compact}`;
                }
                if (dateType === 'departure') {
                    BookingState.formData.outstation.departureDate = iso;
                } else if (dateType === 'arrival') {
                    BookingState.formData.outstation.arrivalDate = iso;
                }
                updatePricing('outstation');

                // Sync hidden inputs
                const depInput = document.getElementById('outstation-departure-date-input');
                const arrInput = document.getElementById('outstation-arrival-date-input');
                if (depInput && BookingState.formData.outstation.departureDate) depInput.value = BookingState.formData.outstation.departureDate;
                if (arrInput && BookingState.formData.outstation.arrivalDate) arrInput.value = BookingState.formData.outstation.arrivalDate;

                const outstationPricing = document.getElementById('outstation-pricing');
                if (BookingState.formData.outstation.departureDate && BookingState.formData.outstation.arrivalDate) {
                    outstationPricing.style.display = 'block';
                }
                // close modal after selecting
                closeModal('date-modal');
            });
        });
    } else {
        renderCalendar();
    }
}

// Daily Date Selection
function initializeDailyDateSelection() {
    const dateGrid = document.getElementById('daily-date-grid');
    const customRangeBtn = document.getElementById('daily-custom-range');

    // Generate next 10 days
    function generateDates() {
        dateGrid.innerHTML = '';
        const today = new Date();
        const selectedIso = (BookingState.selectedDates.daily || []).map(d => {
            try { return new Date(d).toISOString().split('T')[0]; } catch (e) { return null; }
        }).filter(Boolean);
        for (let i = 0; i < 10; i++) {
            const date = addDays(today, i);
            const iso = date.toISOString().split('T')[0];
            const dateBtn = document.createElement('button');
            dateBtn.type = 'button';
            dateBtn.className = 'date-btn';
            dateBtn.dataset.iso = iso;
            if (selectedIso.includes(iso)) {
                dateBtn.classList.add('selected');
            }
            dateBtn.innerHTML = `
                <span class="date-month">${formatDate(date)}</span>
                <span class="date-day">${date.toLocaleDateString('en-US', { weekday: 'short' })}</span>
            `;
            dateBtn.addEventListener('click', () => {
                const isCurrentlySelected = dateBtn.classList.contains('selected');
                if (isCurrentlySelected) {
                    dateBtn.classList.remove('selected');
                    BookingState.selectedDates.daily = BookingState.selectedDates.daily.filter(d => {
                        try { return new Date(d).toISOString().split('T')[0] !== iso; } catch (e) { return true; }
                    });
                } else {
                    dateBtn.classList.add('selected');
                    BookingState.selectedDates.daily.push(new Date(iso));
                    BookingState.selectedDates.daily.sort((a, b) => new Date(a) - new Date(b));
                }
                updatePricing('daily');
                syncDailyDatesInput();
                initializeDailyPickupTime();
            });
            dateGrid.appendChild(dateBtn);
        }
    }

    generateDates();

    // Hydrate edit-mode dates after initial render if payload exists and service is daily
    try {
        if (typeof window !== 'undefined' && window.EDIT_BOOKING && (window.EDIT_BOOKING.service_type === 'daily' || window.EDIT_BOOKING_SERVICE === 'daily')) {
            const payload = window.EDIT_BOOKING;
            if (payload && payload.dates) {
                let arr = [];
                if (Array.isArray(payload.dates)) arr = payload.dates;
                else {
                    try { arr = JSON.parse(payload.dates || '[]'); } catch (e) { arr = []; }
                }
                BookingState.selectedDates.daily = arr.map(d => new Date(d));
                // Re-render with selections
                generateDates();
                updatePricing('daily');
                syncDailyDatesInput();
            }
        }
    } catch (e) { }

    // Custom range button
    customRangeBtn.addEventListener('click', () => {
        openModal('date-range-modal');
        initializeDateRange();
    });
}

// Date Range Picker Variables
let rangeStartDate = null;
let rangeEndDate = null;
let rangeCurrentMonth1 = new Date();
let rangeCurrentMonth2 = new Date();

// Initialize Date Range Picker
function initializeDateRange() {
    rangeStartDate = null;
    rangeEndDate = null;
    rangeCurrentMonth1 = new Date();
    rangeCurrentMonth2 = new Date();
    rangeCurrentMonth2.setMonth(rangeCurrentMonth1.getMonth() + 1);

    updateRangeDisplay();
    generateDualRangeCalendar();

    // Event listeners for navigation
    document.getElementById('range-prev-month').onclick = () => {
        rangeCurrentMonth1.setMonth(rangeCurrentMonth1.getMonth() - 1);
        rangeCurrentMonth2.setMonth(rangeCurrentMonth2.getMonth() - 1);
        generateDualRangeCalendar();
    };

    document.getElementById('range-next-month').onclick = () => {
        rangeCurrentMonth1.setMonth(rangeCurrentMonth1.getMonth() + 1);
        rangeCurrentMonth2.setMonth(rangeCurrentMonth2.getMonth() + 1);
        generateDualRangeCalendar();
    };

    // Quick select event listeners
    document.querySelectorAll('.quick-select-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            const days = parseInt(this.dataset.days);
            handleQuickSelect(days);

            // Update active state
            document.querySelectorAll('.quick-select-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Confirm and cancel buttons
    document.getElementById('confirm-range').onclick = confirmDateRange;
    document.getElementById('cancel-range').onclick = () => {
        closeModal('date-range-modal');
        // Reset state
        rangeStartDate = null;
        rangeEndDate = null;
        document.querySelectorAll('.quick-select-pill').forEach(p => p.classList.remove('active'));
        updateRangeDisplay();
    };
}

// Generate Dual Range Calendar
function generateDualRangeCalendar() {
    generateRangeCalendarMonth(rangeCurrentMonth1, 'range-calendar-month-year-1', 'range-calendar-grid-1');
    generateRangeCalendarMonth(rangeCurrentMonth2, 'range-calendar-month-year-2', 'range-calendar-grid-2');
}

// Generate Range Calendar Month
function generateRangeCalendarMonth(currentMonth, monthYearId, gridId) {
    const grid = document.getElementById(gridId);
    const months = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];

    document.getElementById(monthYearId).textContent =
        `${months[currentMonth.getMonth()]} ${currentMonth.getFullYear()}`;

    grid.innerHTML = '';

    const year = currentMonth.getFullYear();
    const month = currentMonth.getMonth();
    const today = new Date();

    // First day of month and days in month
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    // Add empty cells for days before month starts
    for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'calendar-day other-month';
        grid.appendChild(emptyDay);
    }

    // Add days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day';
        dayElement.textContent = day;

        const currentDateObj = new Date(year, month, day);

        // Disable past dates
        if (currentDateObj < today.setHours(0, 0, 0, 0)) {
            dayElement.classList.add('disabled');
        } else {
            dayElement.addEventListener('click', () => handleRangeDateClick(currentDateObj));
        }

        // Check if this date is selected - fix the date comparison
        if (rangeStartDate && rangeEndDate) {
            const currentDateStr = currentDateObj.toDateString();
            const startDateStr = rangeStartDate.toDateString();
            const endDateStr = rangeEndDate.toDateString();

            if (currentDateStr === startDateStr && currentDateStr === endDateStr) {
                dayElement.classList.add('range-start', 'range-end');
            } else if (currentDateStr === startDateStr) {
                dayElement.classList.add('range-start');
            } else if (currentDateStr === endDateStr) {
                dayElement.classList.add('range-end');
            } else if (currentDateObj > rangeStartDate && currentDateObj < rangeEndDate) {
                dayElement.classList.add('range-middle');
            }
        } else if (rangeStartDate && !rangeEndDate && currentDateObj.toDateString() === rangeStartDate.toDateString()) {
            dayElement.classList.add('selected');
        }

        grid.appendChild(dayElement);
    }

    // Fill remaining cells if needed
    const totalCells = grid.children.length;
    const remainingCells = 42 - totalCells; // 6 rows * 7 days
    for (let i = 0; i < remainingCells; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'calendar-day other-month';
        grid.appendChild(emptyDay);
    }
}

// Handle Range Date Click
function handleRangeDateClick(date) {
    if (!rangeStartDate || (rangeStartDate && rangeEndDate)) {
        // Start new selection
        rangeStartDate = new Date(date);
        rangeEndDate = null;
        document.querySelectorAll('.quick-select-pill').forEach(p => p.classList.remove('active'));
    } else if (rangeStartDate && !rangeEndDate) {
        // Set end date
        if (date >= rangeStartDate) {
            rangeEndDate = new Date(date);
        } else {
            // If clicked date is before start date, swap them
            rangeEndDate = new Date(rangeStartDate);
            rangeStartDate = new Date(date);
        }
    }

    updateRangeDisplay();
    generateDualRangeCalendar();

    // Auto-confirm the range after a tiny delay so the user sees the visual selection
    if (rangeStartDate && rangeEndDate) {
        setTimeout(confirmDateRange, 250);
    }
}

// Handle Quick Select
function handleQuickSelect(days) {
    const today = new Date();
    rangeStartDate = new Date(today);
    rangeEndDate = new Date(today);
    rangeEndDate.setDate(today.getDate() + days - 1);

    updateRangeDisplay();
    generateDualRangeCalendar();
    
    // Auto-confirm the range
    confirmDateRange();
}

// Update Range Display
function updateRangeDisplay() {
    const startElement = document.getElementById('range-start-date');
    const endElement = document.getElementById('range-end-date');
    const separator = document.querySelector('.range-separator');
    const confirmButton = document.getElementById('confirm-range');

    if (rangeStartDate && rangeEndDate) {
        startElement.textContent = rangeStartDate.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
        endElement.textContent = rangeEndDate.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
        separator.style.display = 'inline';
        confirmButton.disabled = false;
    } else if (rangeStartDate) {
        startElement.textContent = rangeStartDate.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
        endElement.textContent = '';
        separator.style.display = 'none';
        confirmButton.disabled = true;
    } else {
        startElement.textContent = 'Pick a date';
        endElement.textContent = '';
        separator.style.display = 'none';
        confirmButton.disabled = true;
    }
}

// Format Display Date
function formatDisplayDate(date) {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);

    if (isSameDate(date, today)) {
        return 'Today';
    } else if (isSameDate(date, tomorrow)) {
        return 'Tomorrow';
    } else {
        const options = { weekday: 'short', month: 'short', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }
}

// Check if two dates are the same
function isSameDate(date1, date2) {
    return date1.getFullYear() === date2.getFullYear() &&
        date1.getMonth() === date2.getMonth() &&
        date1.getDate() === date2.getDate();
}

// Confirm Date Range
function confirmDateRange() {
    if (rangeStartDate && rangeEndDate) {
        // Calculate number of days
        const diffTime = Math.abs(rangeEndDate - rangeStartDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

        // Update BookingState with range info instead of individual dates
        BookingState.selectedDates.daily = [];
        BookingState.formData.daily.selectedDates = [];
        BookingState.formData.daily.dateRange = {
            start: new Date(rangeStartDate),
            end: new Date(rangeEndDate),
            days: diffDays
        };

        // Update the custom range button display
        const customRangeBtn = document.getElementById('daily-custom-range');
        const startText = rangeStartDate.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
        const endText = rangeEndDate.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
        customRangeBtn.innerHTML = `<i class="fas fa-calendar-alt"></i> ${startText} - ${endText} (${diffDays} days)`;

        // Clear individual date grid since we're using range
        const dateGrid = document.getElementById('daily-date-grid');
        dateGrid.innerHTML = '';

        // Create a range display element
        const rangeDisplay = document.createElement('div');
        rangeDisplay.className = 'selected-range-info';
        rangeDisplay.innerHTML = `
            <div class="range-summary">
                <i class="fas fa-calendar-check"></i>
                <span>Selected: ${startText} to ${endText}</span>
                <span class="range-days">${diffDays} days</span>
            </div>
        `;
        dateGrid.appendChild(rangeDisplay);

        // Update pricing based on number of days
        updatePricing('daily');
        syncDailyDatesInput();
        initializeDailyPickupTime();

        // Close the modal
        closeModal('date-range-modal');

        // Show success message
        showToast(`Date range selected: ${diffDays} days`, 'success');
    }
}

// Pickup Time for Daily Service
function initializeDailyPickupTime() {
    const pickupTimeSelect = document.getElementById('daily-pickup-time');
    if (!pickupTimeSelect) return;

    // Save current selection to restore it if it's still valid
    const currentSelection = pickupTimeSelect.value;
    
    const timeSlots = generateTimeSlots();
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];

    // Determine if today is selected
    let isTodaySelected = false;
    
    // Check individual dates
    const selectedDates = BookingState.selectedDates.daily || [];
    isTodaySelected = selectedDates.some(d => {
        try {
            const iso = (d instanceof Date ? d : new Date(d)).toISOString().split('T')[0];
            return iso === todayStr;
        } catch(e) { return false; }
    });
    
    // Check date range
    if (!isTodaySelected && BookingState.formData.daily.dateRange) {
        try {
            const startStr = (BookingState.formData.daily.dateRange.start instanceof Date ? BookingState.formData.daily.dateRange.start : new Date(BookingState.formData.daily.dateRange.start)).toISOString().split('T')[0];
            const endStr = (BookingState.formData.daily.dateRange.end instanceof Date ? BookingState.formData.daily.dateRange.end : new Date(BookingState.formData.daily.dateRange.end)).toISOString().split('T')[0];
            
            if (todayStr >= startStr && todayStr <= endStr) {
                isTodaySelected = true;
            }
        } catch(e) {}
    }

    // Clear existing options except the first placeholder
    pickupTimeSelect.innerHTML = '<option value="">Select pickup time</option>';

    timeSlots.forEach(timeSlot => {
        const option = document.createElement('option');
        option.value = timeSlot.value;
        option.textContent = timeSlot.display;

        // Disable options that are less than 1 hour from now ONLY if today is selected
        const isDisabled = isTodaySelected && timeSlot.time <= new Date(now.getTime() + 60 * 60 * 1000);
        if (isDisabled) {
            option.disabled = true;
        }

        pickupTimeSelect.appendChild(option);
    });

    // Restore selection if it still exists and is not disabled
    if (currentSelection) {
        const opt = Array.from(pickupTimeSelect.options).find(o => o.value === currentSelection);
        if (opt && !opt.disabled) {
            pickupTimeSelect.value = currentSelection;
        } else if (currentSelection !== '') {
             // reset state if selection became invalid
             BookingState.formData.daily.pickupTime = '';
        }
    }

    // Add listener only once using a flag or by checking if it exists
    if (!pickupTimeSelect.dataset.listenerAttached) {
        pickupTimeSelect.addEventListener('change', () => {
            BookingState.formData.daily.pickupTime = pickupTimeSelect.value;
        });
        pickupTimeSelect.dataset.listenerAttached = 'true';
    }
}

// Pricing Card Interactions
function initializePricingCards() {
    // Legacy small options (.pricing-option)
    document.querySelectorAll('.pricing-option').forEach(option => {
        option.addEventListener('click', () => {
            const parent = option.closest('.pricing-card');
            if (parent) parent.querySelectorAll('.pricing-option').forEach(opt => opt.classList.remove('active'));
            option.classList.add('active');
            // Sync pricing tier hidden input
            const card = option.closest('.tab-content');
            if (card) {
                const serviceType = card.id.replace('-tab', '');
                const form = document.getElementById(`${serviceType}-form`);
                if (form) {
                    const input = form.querySelector('input[name="pricing_tier"]');
                    if (input) input.value = option.getAttribute('data-tier') || 'classic';
                    // Trigger pricing update so notes and amounts refresh
                    updatePricing(serviceType);
                }
            }
        });
    });

    // New large pricing cards (.pricing-card-large)
    document.querySelectorAll('.pricing-card-large').forEach(card => {
        card.addEventListener('click', () => {
            const container = card.closest('.pricing-options');
            if (container) {
                container.querySelectorAll('.pricing-card-large').forEach(c => c.classList.remove('active'));
            }
            card.classList.add('active');

            // Sync pricing tier hidden input with the form for this tab
            const tab = card.closest('.tab-content');
            if (tab) {
                const serviceType = tab.id.replace('-tab', '');
                const form = document.getElementById(`${serviceType}-form`);
                if (form) {
                    const input = form.querySelector('input[name="pricing_tier"]');
                    if (input) input.value = card.getAttribute('data-tier') || 'classic';
                    // Update pricing now that tier changed
                    updatePricing(serviceType);
                }
            }
            // Update badges: reset siblings to default text and muted style
            if (container) {
                container.querySelectorAll('.pricing-card-large').forEach(c => {
                    const badge = c.querySelector('.pricing-badge');
                    if (!badge) return;
                    // Determine default based on tier
                    const tier = c.getAttribute('data-tier');
                    if (tier === 'classic') {
                        badge.innerHTML = 'Standard';
                        badge.classList.remove('active');
                        badge.classList.remove('muted');
                    } else if (tier === 'plus') {
                        badge.innerHTML = '<i class="fas fa-star" style="margin-right:6px;font-size:11px"></i>Premium';
                        badge.classList.remove('active');
                        badge.classList.add('muted');
                    }
                });

                // Set clicked card badge to Selected with active style
                const clickedBadge = card.querySelector('.pricing-badge');
                if (clickedBadge) {
                    clickedBadge.textContent = 'Selected';
                    clickedBadge.classList.add('active');
                    clickedBadge.classList.remove('muted');
                }
            }
        });
    });
}

// Legacy function - keeping for compatibility
function validateForm(serviceType) {
    return validateFormInputs(serviceType);
}

// Convert camelCase keys to snake_case for backend compatibility
function camelToSnake(str) {
    return str.replace(/([A-Z])/g, function ($1) { return "_" + $1.toLowerCase(); });
}

function initializeFormSubmission() {
    const forms = document.querySelectorAll('.booking-form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const serviceType = form.id.replace('-form', '');

            // Validate form before submission
            if (!validateFormInputs(serviceType)) {
                showToast('Validation Error', 'Please fill in all required fields correctly', 'error');
                return;
            }

            // Sync pickup_time from BookingState to hidden input for hourly and outstation
            if (serviceType === 'hourly') {
                const pickupTimeInput = document.getElementById('hourly-pickup-time');
                if (pickupTimeInput && BookingState.formData.hourly.date && BookingState.formData.hourly.time) {
                    const d = BookingState.formData.hourly.date;
                    const dateStr = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
                    pickupTimeInput.value = dateStr + ' ' + BookingState.formData.hourly.time;
                } else if (pickupTimeInput) {
                    pickupTimeInput.value = BookingState.formData.hourly.time || '';
                }
            }
            if (serviceType === 'outstation') {
                const pickupTimeInput = document.getElementById('outstation-pickup-time');
                // Use pickupDate if available from the time modal, otherwise fall back to departureDate
                // Note: outstation.pickupDate is set when user uses time modal, departureDate is set when using calendar directly
                const dSource = BookingState.formData.outstation.pickupDate || BookingState.formData.outstation.departureDate;
                if (pickupTimeInput && dSource && BookingState.formData.outstation.pickupTime) {
                    let dateStr = '';
                    if (dSource instanceof Date) {
                        dateStr = dSource.getFullYear() + '-' + String(dSource.getMonth() + 1).padStart(2, '0') + '-' + String(dSource.getDate()).padStart(2, '0');
                    } else {
                        dateStr = dSource; // already a string YYYY-MM-DD
                    }
                    pickupTimeInput.value = dateStr + ' ' + BookingState.formData.outstation.pickupTime;
                } else if (pickupTimeInput) {
                    pickupTimeInput.value = BookingState.formData.outstation.pickupTime || '';
                }
            }

            const formData = new FormData(form);

            // Add extra fields from BookingState if needed (convert camelCase to snake_case)
            if (BookingState.formData[serviceType]) {
                for (const key in BookingState.formData[serviceType]) {
                    let value = BookingState.formData[serviceType][key];
                    const snakeKey = camelToSnake(key);
                    if (typeof value === 'object' && value !== null) {
                        // For carType, flatten and convert subkeys
                        for (const subKey in value) {
                            const snakeSub = camelToSnake(subKey);
                            formData.append(`${snakeKey}_${snakeSub}`, value[subKey]);
                        }
                    } else if (value !== null && value !== undefined) {
                        formData.append(snakeKey, value);
                    }
                }
            }

            formData.append('service_type', serviceType);
            if (BookingState.tripType[serviceType]) {
                formData.append('trip_type', BookingState.tripType[serviceType]);
            }
            if (BookingState.selectedCoupon) {
                formData.append('coupon_code', BookingState.selectedCoupon.code);
            }

            // Append Global Location Fields
            const globalPickup = document.getElementById('global-pickup');
            const globalDest = document.getElementById('global-destination');
            if (globalPickup && globalPickup.value) {
                formData.append('pickup_location', globalPickup.value);
                const pickupLat = document.getElementById('pickup_lat');
                const pickupLng = document.getElementById('pickup_lng');
                if (pickupLat && pickupLat.value) formData.append('pickup_lat', pickupLat.value);
                if (pickupLng && pickupLng.value) formData.append('pickup_lng', pickupLng.value);
            }
            if (globalDest) {
                // Determine if destination is required/visible
                const isDestVisible = (document.getElementById('global-destination-group').style.display !== 'none');
                if (isDestVisible && globalDest.value) {
                    formData.append('destination', globalDest.value);
                    const destLat = document.getElementById('destination_lat');
                    const destLng = document.getElementById('destination_lng');
                    if (destLat && destLat.value) formData.append('destination_lat', destLat.value);
                    if (destLng && destLng.value) formData.append('destination_lng', destLng.value);
                }
            }

            // Handle daily dates
            if (serviceType === 'daily') {
                // Ensure daily_hours is posted according to backend validation name
                if (BookingState.formData.daily.dailyHours) {
                    formData.set('daily_hours', BookingState.formData.daily.dailyHours);
                }
                if (BookingState.formData.daily.dateRange) {
                    // Handle date range
                    formData.append('start_date', BookingState.formData.daily.dateRange.start.toISOString().split('T')[0]);
                    formData.append('end_date', BookingState.formData.daily.dateRange.end.toISOString().split('T')[0]);
                    formData.append('total_days', BookingState.formData.daily.dateRange.days);
                } else if (BookingState.selectedDates.daily.length > 0) {
                    // Handle individual selected dates
                    formData.append('selected_dates', JSON.stringify(BookingState.selectedDates.daily.map(d => d.toISOString().split('T')[0])));
                }
            }

            // Include selected driver if any (using select name="driver_id")
            const driverSelect = form.querySelector('select[name="driver_id"]');
            if (driverSelect && driverSelect.value) {
                formData.set('driver_id', driverSelect.value);
            }

            // Update button state
            const bookBtn = form.querySelector('.book-now-btn');
            const originalText = bookBtn.textContent;
            bookBtn.disabled = true;
            bookBtn.textContent = 'Processing...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
                .then(async response => {
                    const contentType = response.headers.get('content-type');

                    if (response.ok) {
                        if (contentType && contentType.includes('application/json')) {
                            const data = await response.json();

                            if (data.otp_required) {
                                showToast('OTP Sent', data.message || 'OTP has been sent to your phone.', 'success');
                                // Redirect to OTP verification page
                                setTimeout(() => {
                                    if (data.redirect) {
                                        window.location.href = data.redirect;
                                    } else {
                                        window.location.href = `/customer/verify-otp?phone=${encodeURIComponent(data.phone)}`;
                                    }
                                }, 1500);
                            } else if (data.redirect) {
                                // If server asks to redirect (OTP or other), clear ephemeral local data first.
                                localStorage.removeItem('selected_service');
                                localStorage.removeItem('selected_trip_type');
                                localStorage.removeItem('pickup_address');
                                localStorage.removeItem('destination_address');
                                window.location.href = data.redirect;
                            } else if (data.success) {
                                // Booking completed — clear locally cached booking inputs.
                                localStorage.removeItem('selected_service');
                                localStorage.removeItem('selected_trip_type');
                                localStorage.removeItem('pickup_address');
                                localStorage.removeItem('destination_address');
                                showToast('Booking Successful', 'Your booking has been submitted.', 'success');
                                setTimeout(() => {
                                    if (data.booking_id) {
                                        window.location.href = `/customer/booking/confirm/${data.booking_id}`;
                                    }
                                }, 2000);
                            }
                        } else {
                            // HTML response, likely a redirect to OTP page
                            const text = await response.text();
                            document.open();
                            document.write(text);
                            document.close();
                        }
                    } else {
                        if (contentType && contentType.includes('application/json')) {
                            const data = await response.json();
                            if (data.errors) {
                                let errorMsg = Object.values(data.errors).flat().join(' ');
                                showToast('Validation Error', errorMsg, 'error');
                            } else if (data.error) {
                                showToast('Error', data.error, 'error');
                            } else {
                                showToast('Error', 'Something went wrong. Please try again.', 'error');
                            }
                        } else {
                            showToast('Error', 'Booking failed. Please try again.', 'error');
                        }
                    }
                })
                .catch(error => {
                    console.error('Form submission error:', error);
                    showToast('Error', 'Network error. Please check your connection and try again.', 'error');
                })
                .finally(() => {
                    bookBtn.disabled = false;
                    bookBtn.textContent = originalText;
                });
        });
    });
}

function validateFormInputs(serviceType) {
    const form = document.getElementById(`${serviceType}-form`);

    // Check required text inputs (Name, Phone, etc inside the form)
    const requiredInputs = form.querySelectorAll('input[required], select[required]');
    for (let input of requiredInputs) {
        if (!input.value.trim()) {
            input.focus();
            return false;
        }
    }

    // Global Location Validation
    const globalPickup = document.getElementById('global-pickup');
    const globalDest = document.getElementById('global-destination');
    const globalDestGroup = document.getElementById('global-destination-group');

    if (globalPickup && !globalPickup.value.trim()) {
        globalPickup.focus();
        showToast('Missing Information', 'Please enter a pickup location.', 'error');
        return false;
    }

    // Check Destination if visible
    if (globalDestGroup && globalDestGroup.style.display !== 'none' && globalDest) {
        if (!globalDest.value.trim()) {
            globalDest.focus();
            showToast('Missing Information', 'Please enter a destination.', 'error');
            return false;
        }
    }

    // Service specific validation
    switch (serviceType) {
        case 'hourly':
            // Check if pickup time is selected
            if (!BookingState.formData.hourly.time) {
                showToast('Missing Information', 'Please select a pickup time.', 'error');
                return false;
            }
            break;

        case 'daily':
            // Check if dates are selected
            if (BookingState.selectedDates.daily.length === 0 && !BookingState.formData.daily.dateRange) {
                showToast('Missing Information', 'Please select dates for your daily service.', 'error');
                return false;
            }
            // Check pickup time
            const dailyPickupTime = document.getElementById('daily-pickup-time').value;
            if (!dailyPickupTime) {
                showToast('Missing Information', 'Please select a pickup time.', 'error');
                return false;
            }
            break;

        case 'outstation':
            // Check dates
            if (!BookingState.formData.outstation.departureDate || !BookingState.formData.outstation.arrivalDate) {
                showToast('Missing Information', 'Please select departure and arrival dates.', 'error');
                return false;
            }
            // Check pickup time
            if (!BookingState.formData.outstation.pickupTime) {
                showToast('Missing Information', 'Please select a pickup time.', 'error');
                return false;
            }
            break;
    }

    return true;
}


// Input Event Listeners
function initializeInputListeners() {
    // Name inputs
    document.querySelectorAll('[id$="-name"]').forEach(input => {
        input.addEventListener('input', () => {
            const serviceType = input.id.replace('-name', '');
            BookingState.formData[serviceType].name = input.value;
        });
    });

    // Phone inputs
    document.querySelectorAll('[id$="-phone"]').forEach(input => {
        input.addEventListener('input', () => {
            const serviceType = input.id.replace('-phone', '');
            BookingState.formData[serviceType].phone = input.value;
        });
    });

    // Pickup location inputs
    document.querySelectorAll('[id$="-pickup"]').forEach(input => {
        input.addEventListener('input', () => {
            const serviceType = input.id.replace('-pickup', '');
            BookingState.formData[serviceType].pickupLocation = input.value;
            // Sync to localStorage
            localStorage.setItem('pickup_address', input.value);
        });
    });

    // Destination inputs
    document.querySelectorAll('[id$="-destination"]').forEach(input => {
        input.addEventListener('input', () => {
            const serviceType = input.id.replace('-destination', '');
            BookingState.formData[serviceType].destination = input.value;
            // Sync to localStorage
            localStorage.setItem('destination_address', input.value);
        });
    });
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    initializeTabs();
    initializeTripTypes();
    initializeGlobalLocationFields();
    // initializeCitySelection();
    initializeHoursSelection();
    initializeModals();
    initializeDailyDateSelection();
    initializeDailyPickupTime();
    initializePricingCards();
    initializeFormSubmission();
    initializeInputListeners();

    // If server indicated edit payload, hydrate BookingState before pricing runs
    try {
        if (typeof window !== 'undefined' && window.EDIT_BOOKING) {
            var payload = window.EDIT_BOOKING;
            var svc = payload.service_type || window.EDIT_BOOKING_SERVICE || 'hourly';
            // ensure active tab matches
            BookingState.activeTab = svc;
            if (payload.trip_type) BookingState.tripType[svc] = payload.trip_type;

            // ensure target exists
            BookingState.formData[svc] = BookingState.formData[svc] || {};
            var target = BookingState.formData[svc];

            // simple mappings
            target.city = payload.city || target.city || 'Dhaka';
            if (payload.hours) target.hours = String(payload.hours);
            if (payload.daily_hours) target.dailyHours = String(payload.daily_hours);
            if (payload.pickup_location) target.pickupLocation = payload.pickup_location;
            if (payload.destination) target.destination = payload.destination;
            if (payload.customer_name) target.name = payload.customer_name;
            if (payload.customer_phone) target.phone = payload.customer_phone;
            if (payload.payment_method) target.paymentMethod = payload.payment_method;
            if (payload.coupon) target.offer = payload.coupon;
            if (payload.pricing_tier) target.pricing_tier = payload.pricing_tier;

            // car type
            if (payload.car_type) {
                target.carType = target.carType || {};
                var parts = String(payload.car_type).split(' ');
                if (parts.length >= 2) {
                    var transmission = parts[0].toLowerCase();
                    var category = parts.slice(1).join(' ').toLowerCase();
                    target.carType.transmission = (transmission === 'automatic') ? 'automatic' : 'manual';
                    target.carType.category = (category || 'sedan');
                }
            }

            // pickup time
            if (payload.pickup_time) {
                const norm = normalizeTimeDisplay(payload.pickup_time);
                if (svc === 'hourly') {
                    BookingState.formData.hourly.time = norm;
                    var el = document.getElementById('hourly-pickup-time');
                    if (el) el.value = norm;
                    var disp = document.getElementById('hourly-selected-time');
                    if (disp) disp.textContent = buildPickupDisplay(payload.pickup_time);
                } else if (svc === 'outstation') {
                    BookingState.formData.outstation.pickupTime = norm;
                    var el2 = document.getElementById('outstation-pickup-time');
                    if (el2) el2.value = norm;
                    var disp2 = document.getElementById('outstation-selected-time');
                    if (disp2) disp2.textContent = buildPickupDisplay(payload.pickup_time);
                } else if (svc === 'daily') {
                    BookingState.formData.daily.pickupTime = norm;
                    var el3 = document.getElementById('daily-pickup-time');
                    if (el3) {
                        // try to match option value by normalized time
                        el3.value = norm;
                        if (el3.value !== norm) {
                            // fallback: iterate options to find same hour/min ignoring AM/PM spacing
                            const hm = parseTimeStringToHM(norm);
                            if (hm) {
                                Array.from(el3.options).forEach(opt => {
                                    const p = parseTimeStringToHM(opt.value);
                                    if (p && p.hours === hm.hours && p.minutes === hm.minutes) {
                                        el3.value = opt.value;
                                    }
                                });
                            }
                        }
                        try { el3.dispatchEvent(new Event('change')); } catch (e) { }
                    }
                }
            }

            // dates: handle array or JSON string
            if (svc === 'daily') {
                if (payload.dates) {
                    try {
                        var arr = Array.isArray(payload.dates) ? payload.dates : JSON.parse(payload.dates || '[]');
                        BookingState.selectedDates.daily = (arr || []).map(function (d) { return new Date(d); });
                        if (arr && arr.length > 0) {
                            BookingState.formData.daily.dateRange = { days: arr.length, start: arr[0], end: arr[arr.length - 1] };
                        }
                    } catch (e) { }
                    initializeDailyPickupTime();
                }
            }
            if (svc === 'outstation') {
                if (payload.departure_date) BookingState.formData.outstation.departureDate = payload.departure_date;
                if (payload.arrival_date) BookingState.formData.outstation.arrivalDate = payload.arrival_date;
            }

            // sync some DOM selects/inputs so listeners pick them up
            try {
                /*
                var citySel = document.getElementById(svc + '-city');
                if (citySel && target.city) citySel.value = target.city;
                */
                var hoursSel = document.getElementById(svc + '-hours');
                if (hoursSel && (target.hours || target.dailyHours)) hoursSel.value = target.hours || target.dailyHours;
                var pickupEl = document.getElementById(svc + '-pickup');
                if (pickupEl && target.pickupLocation) pickupEl.value = target.pickupLocation;
                var destEl = document.getElementById(svc + '-destination');
                if (destEl && target.destination) destEl.value = target.destination;
            } catch (e) { }
        }
    } catch (e) { }

    // Ensure hourly hours default is taken from the DOM (customer page selects 4 hours by default)
    try {
        const hh = document.getElementById('hourly-hours');
        if (hh) {
            const val = hh.value || '4';
            BookingState.formData.hourly.hours = String(parseInt(val, 10) || 4);
            // Keep the select in sync with the state
            hh.value = String(BookingState.formData.hourly.hours);
        }
    } catch (e) {
        console.error('Failed to init hourly hours from DOM', e);
    }

    // Ensure daily hours default is taken from the DOM (customer page should default to 4 hours for daily driver)
    try {
        const dh = document.getElementById('daily-hours');
        if (dh) {
            // If the select already has a value use it, otherwise default to 4
            const dval = dh.value || '4';
            BookingState.formData.daily.dailyHours = String(parseInt(dval, 10) || 4);
            // Keep the select in sync with the state
            dh.value = String(BookingState.formData.daily.dailyHours);
        } else {
            // If the element is missing, ensure state still has a sensible default
            if (!BookingState.formData.daily.dailyHours) {
                BookingState.formData.daily.dailyHours = '4';
            }
        }
    } catch (e) {
        console.error('Failed to init daily hours from DOM', e);
    }

    // Update initial pricing
    updatePricing('hourly');
    updatePricing('daily');

    // Set initial time display for hourly only if not editing
    try {
        if (!(typeof window !== 'undefined' && window.EDIT_BOOKING && (window.EDIT_BOOKING.service_type === 'hourly' || window.EDIT_BOOKING_SERVICE === 'hourly') && window.EDIT_BOOKING.pickup_time)) {
            const hourlyTimeEl = document.getElementById('hourly-selected-time');
            if (hourlyTimeEl) hourlyTimeEl.textContent = getCurrentTime();
        }
    } catch (e) { }

    console.log('Booking form initialized successfully');

    // Helper: apply visual UI changes for edit payload
    function applyEditVisuals(svc, payload) {
        try {
            // Activate correct trip type button
            // Activate correct trip type button (Global Dropdown)
            if (payload.trip_type) {
                if (window.updateTripDropdownVisuals) {
                    window.updateTripDropdownVisuals(payload.trip_type);
                }

                BookingState.tripType[svc] = payload.trip_type;

                // Handle side effects (destination visibility etc)
                if (window.handleTripTypeSideEffects) {
                    window.handleTripTypeSideEffects(svc, payload.trip_type);
                }
            }
            // Pricing tier card activation
            if (payload.pricing_tier) {
                const optsScope = document.getElementById(svc + '-tab');
                if (optsScope) {
                    const cards = optsScope.querySelectorAll('.pricing-card-large');
                    cards.forEach(c => c.classList.remove('active'));
                    const active = optsScope.querySelector('.pricing-card-large[data-tier="' + payload.pricing_tier + '"]');
                    if (active) {
                        active.classList.add('active');
                        const hiddenTier = document.querySelector('#' + svc + '-form input[name="pricing_tier"]');
                        if (hiddenTier) hiddenTier.value = payload.pricing_tier;
                    }
                }
            }
            // Car type display
            if (payload.car_type) {
                const carEl = document.getElementById(svc + '-selected-car');
                if (carEl) carEl.textContent = payload.car_type;
            }

            // Global Location Inputs
            if (payload.pickup_location) {
                const gPickup = document.getElementById('global-pickup');
                if (gPickup) gPickup.value = payload.pickup_location;
            }
            if (typeof payload.destination !== 'undefined') { // can be empty string
                const gDest = document.getElementById('global-destination');
                if (gDest) gDest.value = payload.destination;
            }
            // Pickup time display
            if (payload.pickup_time) {
                if (svc === 'hourly') {
                    const disp = document.getElementById('hourly-selected-time');
                    if (disp) disp.textContent = payload.pickup_time;
                } else if (svc === 'outstation') {
                    const disp2 = document.getElementById('outstation-selected-time');
                    if (disp2) disp2.textContent = payload.pickup_time;
                } else if (svc === 'daily') {
                    const dailySel = document.getElementById('daily-pickup-time');
                    if (dailySel) dailySel.value = payload.pickup_time;
                }
            }
            // Outstation dates display formatting
            if (svc === 'outstation') {
                const formatCompact = (iso) => {
                    if (!iso) return '';
                    try {
                        const d = new Date(iso);
                        const today = new Date();
                        const tomorrow = new Date();
                        tomorrow.setDate(today.getDate() + 1);
                        if (d.toDateString() === today.toDateString()) return 'Today';
                        if (d.toDateString() === tomorrow.toDateString()) return 'Tomorrow';
                        return d.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' });
                    } catch (e) { return iso; }
                };
                if (payload.departure_date) {
                    const depSpan = document.getElementById('outstation-departure-date');
                    if (depSpan) depSpan.innerHTML = '<i class="fas fa-calendar-alt" style="margin-right:10px;"></i> ' + formatCompact(payload.departure_date);
                }
                if (payload.arrival_date) {
                    const arrSpan = document.getElementById('outstation-arrival-date');
                    if (arrSpan) arrSpan.innerHTML = '<i class="fas fa-calendar-alt" style="margin-right:10px;"></i> ' + formatCompact(payload.arrival_date);
                }
                // Show pricing card if both dates now present
                if (payload.departure_date && payload.arrival_date) {
                    const pr = document.getElementById('outstation-pricing');
                    if (pr) pr.style.display = 'block';
                }
            }
        } catch (e) { /* silent */ }
    }

    // If server indicated edit mode, activate the matching tab so required fields are visible
    try {
        if (typeof window !== 'undefined' && window.EDIT_BOOKING_SERVICE) {
            var svc = window.EDIT_BOOKING_SERVICE;
            var tabBtn = document.querySelector('.dropdown-item[data-tab="' + svc + '"]');
            if (tabBtn && !tabBtn.classList.contains('active')) tabBtn.click();
            BookingState.activeTab = svc;
            try { updatePricing(svc); } catch (e) { }
        }
    } catch (e) { }

    // If full edit payload provided, populate BookingState.formData for accurate pricing
    try {
        if (typeof window !== 'undefined' && window.EDIT_BOOKING) {
            var payload = window.EDIT_BOOKING;
            var svc = payload.service_type || window.EDIT_BOOKING_SERVICE || 'hourly';
            var target = BookingState.formData[svc] = BookingState.formData[svc] || {};

            // Map simple fields
            // target.city = payload.city || target.city || 'Dhaka';
            if (payload.hours) target.hours = String(payload.hours);
            if (payload.daily_hours) target.dailyHours = String(payload.daily_hours);
            if (payload.pickup_location) target.pickupLocation = payload.pickup_location;
            if (payload.destination) target.destination = payload.destination;
            if (payload.customer_name) target.name = payload.customer_name;
            if (payload.customer_phone) target.phone = payload.customer_phone;
            if (payload.payment_method) target.paymentMethod = payload.payment_method;
            if (payload.coupon) target.offer = payload.coupon;
            if (payload.pricing_tier) {
                target.pricing_tier = payload.pricing_tier;
                // sync hidden input if present
                try {
                    var form = document.getElementById(svc + '-form');
                    if (form) {
                        var pt = form.querySelector('input[name=\"pricing_tier\"]');
                        if (pt) pt.value = payload.pricing_tier;
                    }
                } catch (e) { }
            }

            // Car type: try to split into transmission/category if possible
            if (payload.car_type) {
                // payload.car_type like "Manual Sedan" or "Automatic SUV"
                var parts = String(payload.car_type).split(' ');
                target.carType = target.carType || {};
                if (parts.length >= 2) {
                    var transmission = parts[0].toLowerCase();
                    var category = parts.slice(1).join(' ').toLowerCase();
                    target.carType.transmission = (transmission === 'automatic') ? 'automatic' : 'manual';
                    target.carType.category = (category || 'sedan');
                } else {
                    target.carType.transmission = target.carType.transmission || 'manual';
                    target.carType.category = target.carType.category || 'sedan';
                }
                // sync hidden inputs
                try {
                    var form = document.getElementById(svc + '-form');
                    if (form) {
                        var tx = form.querySelector('input[name=\"car_type_transmission\"]');
                        var cat = form.querySelector('input[name=\"car_type_category\"]');
                        if (tx) tx.value = target.carType.transmission;
                        if (cat) cat.value = target.carType.category;
                    }
                } catch (e) { }
            }

            // Pickup time / dates
            if (payload.pickup_time) {
                const norm2 = normalizeTimeDisplay(payload.pickup_time);
                if (svc === 'hourly') {
                    BookingState.formData.hourly.time = norm2;
                    var el = document.getElementById('hourly-pickup-time');
                    if (el) el.value = norm2;
                    var disp = document.getElementById('hourly-selected-time');
                    if (disp) disp.textContent = buildPickupDisplay(payload.pickup_time);
                } else if (svc === 'outstation') {
                    BookingState.formData.outstation.pickupTime = norm2;
                    var el2 = document.getElementById('outstation-pickup-time');
                    if (el2) el2.value = norm2;
                    var disp2 = document.getElementById('outstation-selected-time');
                    if (disp2) disp2.textContent = buildPickupDisplay(payload.pickup_time);
                } else if (svc === 'daily') {
                    BookingState.formData.daily.pickupTime = norm2;
                    var el3 = document.getElementById('daily-pickup-time');
                    if (el3) {
                        el3.value = norm2;
                        if (el3.value !== norm2) {
                            const hm = parseTimeStringToHM(norm2);
                            if (hm) {
                                Array.from(el3.options).forEach(opt => {
                                    const p = parseTimeStringToHM(opt.value);
                                    if (p && p.hours === hm.hours && p.minutes === hm.minutes) {
                                        el3.value = opt.value;
                                    }
                                });
                            }
                        }
                    }
                }
            }

            // Dates handling for daily/outstation
            if (svc === 'daily') {
                if (payload.dates && Array.isArray(payload.dates)) {
                    BookingState.selectedDates.daily = payload.dates.map(d => new Date(d));
                }
                if (payload.total_days) {
                    BookingState.formData.daily.dateRange = { days: payload.total_days, start: payload.departure_date || null, end: payload.arrival_date || null };
                }
                syncDailyDatesInput();
                initializeDailyPickupTime();
            }
            if (svc === 'outstation') {
                if (payload.departure_date) BookingState.formData.outstation.departureDate = payload.departure_date;
                if (payload.arrival_date) BookingState.formData.outstation.arrivalDate = payload.arrival_date;
            }

            // Update UI displays
            try {
                var payDisp = document.getElementById(svc + '-selected-payment');
                if (payDisp && target.paymentMethod) payDisp.textContent = target.paymentMethod;
                var coupDisp = document.getElementById(svc + '-selected-coupon');
                if (coupDisp && target.offer) coupDisp.textContent = target.offer;
                var carDisp = document.getElementById(svc + '-selected-car');
                if (carDisp && payload.car_type) carDisp.textContent = payload.car_type;
            } catch (e) { }

            // Apply visual edits before pricing
            applyEditVisuals(svc, payload);
            // Recalculate pricing
            try { updatePricing(svc); } catch (e) { }
        }
    } catch (e) { }

    // Final force-refresh: ensure pricing UI updates for the edited service tab
    try {
        if (typeof window !== 'undefined' && window.EDIT_BOOKING) {
            var svcFinal = window.EDIT_BOOKING.service_type || window.EDIT_BOOKING_SERVICE || 'hourly';
            // Recompute client-side prices and update the DOM directly
            try {
                var classicEl = document.getElementById(svcFinal + '-classic-price');
                var plusEl = document.getElementById(svcFinal + '-plus-price');
                var classicPrice = calculatePrice(svcFinal, BookingState.formData[svcFinal] || {});
                var plusPrice = (classicPrice !== null && classicPrice !== undefined) ? Math.round(classicPrice * (1 + (window.FARE_SETTINGS?.plusMarkup || 0.1))) : null;
                if (classicEl) classicEl.textContent = (classicPrice !== null && classicPrice !== undefined) ? formatPrice(classicPrice) : '—';
                if (plusEl) plusEl.textContent = (plusPrice !== null && plusPrice !== undefined) ? formatPrice(plusPrice) : '—';
                // update subtitles
                var classicSub = document.getElementById(svcFinal + '-classic-sub');
                var plusSub = document.getElementById(svcFinal + '-plus-sub');
                if (classicSub || plusSub) {
                    var subtitleText = '';
                    if (svcFinal === 'hourly') {
                        var hrs = BookingState.formData.hourly?.hours || '1';
                        subtitleText = `For ${parseInt(hrs, 10)} hour${parseInt(hrs, 10) > 1 ? 's' : ''}`;
                    } else if (svcFinal === 'daily') {
                        var days = (BookingState.formData.daily?.dateRange?.days) || (BookingState.selectedDates?.daily?.length) || 1;
                        subtitleText = days === 1 ? 'For 12 hours' : `For ${days} days`;
                    } else if (svcFinal === 'outstation') {
                        // leave subtitle as-is for outstation
                    }
                    if (classicSub) classicSub.textContent = subtitleText;
                    if (plusSub) plusSub.textContent = subtitleText;
                }
            } catch (e) { /* silent */ }
        }
    } catch (e) { }

    // Retry loop: sometimes initialization order prevents immediate pricing render.
    try {
        if (typeof window !== 'undefined' && window.EDIT_BOOKING) {
            var svcRetry = window.EDIT_BOOKING.service_type || window.EDIT_BOOKING_SERVICE || 'hourly';
            var attempts = 0;
            var maxAttempts = 8;
            var retryInterval = setInterval(function () {
                attempts++;
                try {
                    updatePricing(svcRetry);
                    var classicElCheck = document.getElementById(svcRetry + '-classic-price');
                    if (classicElCheck && classicElCheck.textContent && classicElCheck.textContent.trim() !== '—') {
                        clearInterval(retryInterval);
                        return;
                    }
                } catch (e) { }
                if (attempts >= maxAttempts) {
                    clearInterval(retryInterval);
                }
            }, 300);
        }
    } catch (e) { }

    initializeOutstationDuration();
});

function initializeOutstationDuration() {
    const dropdown = document.getElementById('outstation-duration-dropdown');
    const btn = document.getElementById('outstation-duration-btn');
    const menu = document.getElementById('outstation-duration-menu');
    const display = document.getElementById('outstation-selected-duration');
    const hoursInput = document.getElementById('outstation-hours-input');

    if (!btn || !menu || !dropdown) return;

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('active');
    });

    // Close on outside click
    document.addEventListener('click', () => {
        dropdown.classList.remove('active');
    });

    menu.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', (e) => {
            e.stopPropagation();
            const duration = item.getAttribute('data-duration');
            const label = item.textContent;
            
            if (display) display.textContent = label;
            dropdown.classList.remove('active');
            BookingState.formData.outstation.duration = duration;
            
            // Handle Hours Column
            if (duration.endsWith('h')) {
                const hours = duration.replace('h', '');
                if (hoursInput) hoursInput.value = hours;
                BookingState.formData.outstation.hours = hours;
            } else {
                if (hoursInput) hoursInput.value = '';
                BookingState.formData.outstation.hours = null;
            }

            calculateOutstationArrival();
            updatePricing('outstation');
        });
    });
}

function calculateOutstationArrival() {
    const data = BookingState.formData.outstation;
    const tripType = BookingState.tripType.outstation;
    
    // Only auto-calculate for One Way trips with a duration selected
    if (tripType !== 'one-way' || !data.departureDate || !data.duration) return;

    const departure = new Date(data.departureDate);
    // Parse pickup time if exists
    if (data.pickupTime) {
        const hm = parseTimeStringToHM(data.pickupTime);
        if (hm) {
            departure.setHours(hm.hours, hm.minutes, 0, 0);
        }
    }

    let arrival = new Date(departure);
    const duration = data.duration;

    if (duration.endsWith('h')) {
        const hours = parseInt(duration.replace('h', ''), 10);
        arrival.setHours(arrival.getHours() + hours);
    } else if (duration.endsWith('d')) {
        const days = parseInt(duration.replace('d', ''), 10);
        // User says "2 Days", current logic does diffDays + 1.
        // So for 2 days, diffDays should be 1 day gap.
        arrival.setDate(arrival.getDate() + (days - 1));
    }

    // Format to YYYY-MM-DD HH:mm:ss for DB
    const year = arrival.getFullYear();
    const month = String(arrival.getMonth() + 1).padStart(2, '0');
    const date = String(arrival.getDate()).padStart(2, '0');
    const hh = String(arrival.getHours()).padStart(2, '0');
    const mm = String(arrival.getMinutes()).padStart(2, '0');
    const ss = String(arrival.getSeconds()).padStart(2, '0');
    
    const arrivalISO = `${year}-${month}-${date} ${hh}:${mm}:${ss}`;
    BookingState.formData.outstation.arrivalDate = arrivalISO;

    const arrivalInput = document.getElementById('outstation-arrival-date-input');
    if (arrivalInput) arrivalInput.value = arrivalISO;
    
    const arrSpan = document.getElementById('outstation-arrival-date');
    if (arrSpan) {
         arrSpan.innerHTML = `<i class="fas fa-calendar-alt" style="margin-right:10px;"></i> ${year}-${month}-${date}`;
    }

    // Show pricing if both dates are selected
    const outstationPricing = document.getElementById('outstation-pricing');
    if (outstationPricing && data.departureDate && BookingState.formData.outstation.arrivalDate) {
        outstationPricing.style.display = 'block';
    }
}