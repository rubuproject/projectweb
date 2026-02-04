/* =====================================================
   PROFESSIONAL LOGIN PAGE JAVASCRIPT
   ===================================================== */

document.addEventListener('DOMContentLoaded', function() {
    initializeLoginForm();
    setupEventListeners();
});

/**
 * Initialize login form
 */
function initializeLoginForm() {
    const form = document.getElementById('loginForm');
    if (!form) return;

    // Remove browser autocomplete on page load for password field
    const passwordInput = document.querySelector('input[type="password"]');
    if (passwordInput) {
        passwordInput.value = '';
    }
}

/**
 * Setup event listeners for form elements
 */
function setupEventListeners() {
    const usernameInput = document.querySelector('input[name="username"]');
    const passwordInput = document.querySelector('input[name="password"]');
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.querySelector('.login-btn');

    // Real-time input validation
    if (usernameInput) {
        usernameInput.addEventListener('input', function() {
            validateUsername(this);
        });

        usernameInput.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        usernameInput.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            validatePassword(this);
        });

        passwordInput.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        passwordInput.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    }

    // Form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showAlert('Silakan isi semua field dengan benar', 'error');
            } else {
                // Show loading state
                if (loginBtn) {
                    loginBtn.disabled = true;
                    loginBtn.innerHTML = '<span class="btn-text">Memproses...</span>';
                }
            }
        });
    }

    // Clear error on focus
    if (usernameInput && passwordInput) {
        usernameInput.addEventListener('focus', clearAlert);
        passwordInput.addEventListener('focus', clearAlert);
    }
}

/**
 * Validate username field
 */
function validateUsername(input) {
    const value = input.value.trim();
    const isValid = value.length >= 3;

    if (isValid) {
        input.classList.remove('error');
        input.classList.add('valid');
    } else if (value.length > 0) {
        input.classList.remove('valid');
        input.classList.add('error');
    } else {
        input.classList.remove('valid', 'error');
    }

    return isValid || value.length === 0;
}

/**
 * Validate password field
 */
function validatePassword(input) {
    const value = input.value;
    const isValid = value.length >= 6;

    if (isValid) {
        input.classList.remove('error');
        input.classList.add('valid');
    } else if (value.length > 0) {
        input.classList.remove('valid');
        input.classList.add('error');
    } else {
        input.classList.remove('valid', 'error');
    }

    return isValid || value.length === 0;
}

/**
 * Validate entire form
 */
function validateForm() {
    const usernameInput = document.querySelector('input[name="username"]');
    const passwordInput = document.querySelector('input[name="password"]');

    const usernameValid = usernameInput && usernameInput.value.trim().length >= 3;
    const passwordValid = passwordInput && passwordInput.value.length >= 6;

    if (!usernameValid) {
        usernameInput.classList.add('error');
    }
    if (!passwordValid) {
        passwordInput.classList.add('error');
    }

    return usernameValid && passwordValid;
}

/**
 * Show alert message
 */
function showAlert(message, type = 'error') {
    // Remove existing alert
    const existingAlert = document.querySelector('.alert');
    if (existingAlert) {
        existingAlert.remove();
    }

    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.setAttribute('role', 'alert');

    const form = document.getElementById('loginForm');
    if (form) {
        form.parentElement.insertBefore(alertDiv, form);
    }

    // Auto-remove alert after 5 seconds
    setTimeout(() => {
        alertDiv.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

/**
 * Clear alert message
 */
function clearAlert() {
    const alert = document.querySelector('.alert');
    if (alert) {
        alert.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }
}

/**
 * Toggle password visibility
 */
function togglePasswordVisibility() {
    const passwordInput = document.querySelector('input[name="password"]');
    const toggleBtn = document.querySelector('.toggle-password');

    if (passwordInput) {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            if (toggleBtn) {
                toggleBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
            }
        } else {
            passwordInput.type = 'password';
            if (toggleBtn) {
                toggleBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';
            }
        }
    }
}

/**
 * Add fade out animation
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }

    input.valid {
        border-color: #4caf50 !important;
    }

    input.error {
        border-color: #f44336 !important;
    }
`;
document.head.appendChild(style);
