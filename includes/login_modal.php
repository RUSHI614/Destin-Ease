<div id="loginModal" class="modal">
  <div class="loginModal-content">
    <span class="close">&times;</span>
    <h2>Login</h2>
    <div id="loginError" class="error-message" style="display: none; color: #ff0000; margin-bottom: 10px; text-align: center;"></div>
    <form id="loginForm" action="process_login.php" method="POST">
      <input type="text" id="loginUsername" name="username" placeholder="Username" required /><br />
      <input type="password" id="loginPassword" name="password" placeholder="Password" required /><br />
      <button type="submit" id="loginSubmit">Login</button>
      <a href="#" class="forgot" id="logsignin">Create New Account. Sign up</a>
      <a href="#" class="forgot" id="ForgotPassbtn">Forgot Password?</a>
    </form>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Clear any previous error messages
    const errorDiv = document.getElementById('loginError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
    
    const formData = new FormData(this);
    
    fetch('process_login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Server response:', text);
                throw new Error('Invalid JSON response from server');
            }
        });
    })
    .then(data => {
        if (data.success) {
            // Check if we have stored search data
            const hasStoredSearch = Object.keys(sessionStorage).some(key => 
                ['from', 'to', 'departure_date', 'return_date', 'members'].includes(key)
            );
            
            if (hasStoredSearch) {
                // Create a form and submit it with the stored data
                const searchForm = document.createElement('form');
                searchForm.method = 'POST';
                searchForm.action = 'process_search.php';
                
                // Add stored data to form
                for (let key of ['from', 'to', 'departure_date', 'return_date', 'members']) {
                    const value = sessionStorage.getItem(key);
                    if (value) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = value;
                        searchForm.appendChild(input);
                        // Clear the stored data
                        sessionStorage.removeItem(key);
                    }
                }
                
                document.body.appendChild(searchForm);
                searchForm.submit();
            } else {
                // Regular redirect after login
                window.location.href = data.redirect || 'index.php';
            }
        } else {
            // Show error message
            errorDiv.textContent = data.message || 'Login failed. Please try again.';
            errorDiv.style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        errorDiv.textContent = 'An error occurred. Please try again.';
        errorDiv.style.display = 'block';
    });
});

// Add click handlers for modal close button
document.querySelector('#loginModal .close').addEventListener('click', function() {
    document.getElementById('loginModal').style.display = 'none';
});

// Add click handler for sign up link
document.getElementById('logsignin').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('loginModal').style.display = 'none';
    document.getElementById('signinModal').style.display = 'block';
});

// Add click handler for forgot password link
document.getElementById('ForgotPassbtn').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('loginModal').style.display = 'none';
    document.getElementById('ForgotPassModal').style.display = 'block';
});
</script> 