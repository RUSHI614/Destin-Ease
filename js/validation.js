// Form validation functions
document.addEventListener('DOMContentLoaded', function() {
    // Login form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('loginUsername').value.trim();
            const password = document.getElementById('loginPassword').value.trim();

            if (username === '') {
                e.preventDefault();
                alert('Please enter your username');
                return;
            }

            if (password === '') {
                e.preventDefault();
                alert('Please enter your password');
                return;
            }
        });
    }

    // Signup form validation
    const signinForm = document.getElementById('signinForm');
    if (signinForm) {
        signinForm.addEventListener('submit', function(e) {
            const username = document.getElementById('signinUsername').value.trim();
            const mobile = document.getElementById('signinMobile').value.trim();
            const email = document.getElementById('signinEmail').value.trim();
            const password = document.getElementById('signinPassword').value.trim();
            const confirmPassword = document.getElementById('signinConPassword').value.trim();

            if (username === '') {
                e.preventDefault();
                alert('Please enter a username');
                return;
            }

            if (username.length < 3) {
                e.preventDefault();
                alert('Username must be at least 3 characters long');
                return;
            }

            if (mobile === '') {
                e.preventDefault();
                alert('Please enter your mobile number');
                return;
            }

            if (!/^\d{10}$/.test(mobile)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit mobile number');
                return;
            }

            if (email === '') {
                e.preventDefault();
                alert('Please enter your email');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return;
            }

            if (password === '') {
                e.preventDefault();
                alert('Please enter a password');
                return;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long');
                return;
            }

            if (confirmPassword === '') {
                e.preventDefault();
                alert('Please confirm your password');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match');
                return;
            }
        });
    }

    // Forgot password form validation
    const forgotPassForm = document.getElementById('ForgotPassForm');
    if (forgotPassForm) {
        forgotPassForm.addEventListener('submit', function(e) {
            const email = document.getElementById('ForgotPassEmail').value.trim();
            const otp = document.getElementById('ForgotPassotp');
            const newPassword = document.getElementById('ForgotPassPassword');
            const confirmPassword = document.getElementById('ForgotPassConPassword');

            if (email === '') {
                e.preventDefault();
                alert('Please enter your email');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return;
            }

            // Only validate OTP and password fields if they are visible
            if (otp && !otp.classList.contains('hidden')) {
                if (otp.value.trim() === '') {
                    e.preventDefault();
                    alert('Please enter the OTP');
                    return;
                }
            }

            if (newPassword && !newPassword.classList.contains('hidden')) {
                if (newPassword.value.trim() === '') {
                    e.preventDefault();
                    alert('Please enter a new password');
                    return;
                }

                if (newPassword.value.trim().length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long');
                    return;
                }

                if (confirmPassword.value.trim() === '') {
                    e.preventDefault();
                    alert('Please confirm your new password');
                    return;
                }

                if (newPassword.value.trim() !== confirmPassword.value.trim()) {
                    e.preventDefault();
                    alert('Passwords do not match');
                    return;
                }
            }
        });
    }

    // Main booking form validation
    const bookingForm = document.querySelector('.fromto');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            const from = document.querySelector('input[name="from"]').value.trim();
            const to = document.querySelector('input[name="to"]').value.trim();
            const departureDate = document.querySelector('input[name="departure_date"]').value.trim();
            const returnDate = document.querySelector('input[name="return_date"]').value.trim();
            const members = document.querySelector('input[name="members"]').value.trim();

            let hasError = false;
            let errorMessage = '';

            if (from === '') {
                errorMessage += 'Please enter departure location.\n';
                hasError = true;
            }

            if (to === '') {
                errorMessage += 'Please enter destination.\n';
                hasError = true;
            }

            if (departureDate === '') {
                errorMessage += 'Please enter departure date.\n';
                hasError = true;
            }

            if (returnDate === '') {
                errorMessage += 'Please enter return date.\n';
                hasError = true;
            }

            if (members === '') {
                errorMessage += 'Please enter number of members.\n';
                hasError = true;
            } else if (isNaN(members) || members < 1 || members > 100) {
                errorMessage += 'Please enter a valid number of members (1-100).\n';
                hasError = true;
            }

            if (hasError) {
                e.preventDefault();
                alert(errorMessage);
                return false;
            }
        });
    }
}); 