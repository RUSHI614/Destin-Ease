// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get the modal elements
    const loginModal = document.getElementById("loginModal");
    const signinModal = document.getElementById("signinModal");
    const forgotPassModal = document.getElementById("ForgotPassModal");

    // Get the buttons that open the modals
    const loginLink = document.getElementById("loginLink");
    const logsignin = document.getElementById("logsignin");
    const signlogin = document.getElementById("signlogin");
    const ForgotPassbtn = document.getElementById("ForgotPassbtn");

    // Get the close buttons
    const closeButtons = document.getElementsByClassName("close");

    // Only set up event handlers if elements exist
    if (loginLink && loginModal) {
        // Function to open login modal
        loginLink.onclick = function(e) {
            e.preventDefault();
            loginModal.style.display = "block";
        }
    }

    if (logsignin && loginModal && signinModal) {
        // Function to switch to signin modal
        logsignin.onclick = function(e) {
            e.preventDefault();
            loginModal.style.display = "none";
            signinModal.style.display = "block";
        }
    }

    if (signlogin && signinModal && loginModal) {
        // Function to switch to login modal
        signlogin.onclick = function(e) {
            e.preventDefault();
            signinModal.style.display = "none";
            loginModal.style.display = "block";
        }
    }

    if (ForgotPassbtn && loginModal && forgotPassModal) {
        // Function to open forgot password modal
        ForgotPassbtn.onclick = function(e) {
            e.preventDefault();
            loginModal.style.display = "none";
            forgotPassModal.style.display = "block";
        }
    }

    // Close modals when clicking the X
    if (closeButtons) {
        for(let closeButton of closeButtons) {
            closeButton.onclick = function() {
                if (loginModal) loginModal.style.display = "none";
                if (signinModal) signinModal.style.display = "none";
                if (forgotPassModal) forgotPassModal.style.display = "none";
            }
        }
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        if (loginModal && event.target == loginModal) {
            loginModal.style.display = "none";
        }
        if (signinModal && event.target == signinModal) {
            signinModal.style.display = "none";
        }
        if (forgotPassModal && event.target == forgotPassModal) {
            forgotPassModal.style.display = "none";
        }
    }
}); 