/**
 * Auto Spa / Car Wash Website - Main JavaScript
 */

// ===== Mobile Menu Toggle =====
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('nav')) {
                navLinks.classList.remove('active');
            }
        });
    }

    // ===== Set Active Navigation Link =====
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    const navLinksItems = document.querySelectorAll('.nav-links a');
    
    navLinksItems.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.html')) {
            link.classList.add('active');
        }
    });

    // ===== Booking Form Validation =====
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        initializeBookingForm();
    }

    // ===== Contact Form Validation =====
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        initializeContactForm();
    }

    // ===== Smooth Scrolling for Anchor Links =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});

/**
 * Initialize Booking Form
 */
function initializeBookingForm() {
    const form = document.getElementById('bookingForm');
    const serviceSelect = document.getElementById('service');
    const dateInput = document.getElementById('date');
    const timeSlotsContainer = document.getElementById('timeSlots');

    // Set minimum date to today
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);

        // Generate time slots when date is selected
        dateInput.addEventListener('change', function() {
            generateTimeSlots(this.value);
        });
    }

    // Load services dynamically (if needed)
    if (serviceSelect) {
        loadServices();
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (validateBookingForm()) {
            // Form will submit normally, validation is handled server-side too
            form.submit();
        }
    });

    // Real-time validation
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
}

/**
 * Generate Time Slots
 */
function generateTimeSlots(selectedDate) {
    const container = document.getElementById('timeSlots');
    if (!container || !selectedDate) return;

    // Generate time slots from 9 AM to 5 PM (hourly)
    const slots = [];
    for (let hour = 9; hour <= 17; hour++) {
        const timeString = hour.toString().padStart(2, '0') + ':00';
        slots.push(timeString);
    }

    // Clear previous slots
    container.innerHTML = '';

    // Create time slot buttons
    slots.forEach(slot => {
        const slotButton = document.createElement('button');
        slotButton.type = 'button';
        slotButton.className = 'time-slot';
        slotButton.textContent = slot;
        slotButton.value = slot;
        
        slotButton.addEventListener('click', function() {
            // Remove selected class from all slots
            container.querySelectorAll('.time-slot').forEach(s => {
                s.classList.remove('selected');
            });
            
            // Add selected class to clicked slot
            this.classList.add('selected');
            
            // Set hidden input value
            const timeInput = document.getElementById('time');
            if (timeInput) {
                timeInput.value = this.value;
            }
        });

        container.appendChild(slotButton);
    });

    // Show container
    container.style.display = 'grid';
}

/**
 * Load Services from API (optional - for dynamic loading)
 */
async function loadServices() {
    // This can be used if you want to load services dynamically
    // For now, services are hardcoded in HTML
}

/**
 * Validate Booking Form
 */
function validateBookingForm() {
    const form = document.getElementById('bookingForm');
    let isValid = true;

    // Required fields
    const requiredFields = ['customer_name', 'customer_email', 'customer_phone', 'service', 'date', 'time'];
    
    requiredFields.forEach(fieldName => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (field && !validateField(field)) {
            isValid = false;
        }
    });

    // Validate email format
    const emailField = form.querySelector('[name="customer_email"]');
    if (emailField && !validateEmail(emailField.value)) {
        showFieldError(emailField, 'Please enter a valid email address');
        isValid = false;
    }

    // Validate phone format
    const phoneField = form.querySelector('[name="customer_phone"]');
    if (phoneField && !validatePhone(phoneField.value)) {
        showFieldError(phoneField, 'Please enter a valid phone number');
        isValid = false;
    }

    // Validate date (must be future date)
    const dateField = form.querySelector('[name="date"]');
    if (dateField && dateField.value) {
        const selectedDate = new Date(dateField.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            showFieldError(dateField, 'Please select a future date');
            isValid = false;
        }
    }

    return isValid;
}

/**
 * Validate Contact Form
 */
function initializeContactForm() {
    const form = document.getElementById('contactForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (validateContactForm()) {
            // Form will submit normally
            form.submit();
        }
    });

    // Real-time validation
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
}

/**
 * Validate Contact Form
 */
function validateContactForm() {
    const form = document.getElementById('contactForm');
    let isValid = true;

    // Required fields
    const requiredFields = ['name', 'email', 'message'];
    
    requiredFields.forEach(fieldName => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (field && !validateField(field)) {
            isValid = false;
        }
    });

    // Validate email format
    const emailField = form.querySelector('[name="email"]');
    if (emailField && !validateEmail(emailField.value)) {
        showFieldError(emailField, 'Please enter a valid email address');
        isValid = false;
    }

    return isValid;
}

/**
 * Validate Individual Field
 */
function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.name;
    
    // Check if required field is empty
    if (field.hasAttribute('required') && !value) {
        showFieldError(field, 'This field is required');
        return false;
    }

    // Clear any previous errors
    clearFieldError(field);
    return true;
}

/**
 * Show Field Error
 */
function showFieldError(field, message) {
    const formGroup = field.closest('.form-group');
    if (formGroup) {
        formGroup.classList.add('error');
        let errorElement = formGroup.querySelector('.error');
        
        if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.className = 'error';
            formGroup.appendChild(errorElement);
        }
        
        errorElement.textContent = message;
    }
}

/**
 * Clear Field Error
 */
function clearFieldError(field) {
    const formGroup = field.closest('.form-group');
    if (formGroup) {
        formGroup.classList.remove('error');
        const errorElement = formGroup.querySelector('.error');
        if (errorElement) {
            errorElement.textContent = '';
        }
    }
}

/**
 * Validate Email Format
 */
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate Phone Format
 */
function validatePhone(phone) {
    const phoneRegex = /^[\d\s\-\+\(\)]+$/;
    return phoneRegex.test(phone) && phone.replace(/\D/g, '').length >= 10;
}

/**
 * Show Success Message
 */
function showSuccessMessage(message) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-success';
    alert.textContent = message;
    
    const form = document.querySelector('form');
    if (form) {
        form.insertBefore(alert, form.firstChild);
        
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }
}

/**
 * Show Error Message
 */
function showErrorMessage(message) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-error';
    alert.textContent = message;
    
    const form = document.querySelector('form');
    if (form) {
        form.insertBefore(alert, form.firstChild);
        
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }
}
