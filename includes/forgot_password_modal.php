<div id="ForgotPassModal" class="modal">
  <div class="ForgotPassModal-content">
    <span class="close">&times;</span>
    <h2>Forgot Password</h2>
    <div id="forgotPassMessage" class="message" style="display: none;"></div>
    <form id="ForgotPassForm" action="process_forgot_password.php" method="POST">
      <div class="step step-1 active" id="ForgotPassFirst">
        <input type="email" id="ForgotPassEmail" name="email" placeholder="Enter your email" required />
        <button type="submit" id="ForgotPassSend">Send OTP</button>
      </div>

      <div class="step step-2" id="ForgotPassSecond" style="display: none;">
        <input type="text" id="ForgotPassotp" name="otp" placeholder="Enter OTP" required />
        <button type="submit" id="ForgotPassVerify">Verify OTP</button>
        <button type="button" id="ForgotPassResend" class="resend-btn">Resend OTP</button>
      </div>

      <div class="step step-3" id="ForgotPassThird" style="display: none;">
        <input type="password" id="ForgotPassPassword" name="new_password" placeholder="New Password" required />
        <input type="password" id="ForgotPassConPassword" name="confirm_password" placeholder="Confirm Password" required />
        <button type="submit" id="ForgotPassChangePass">Reset Password</button>
      </div>
      <a href="#" class="forgot" id="logsignin">Create New Account. Sign up</a>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('ForgotPassForm');
    const messageDiv = document.getElementById('forgotPassMessage');
    const step1 = document.getElementById('ForgotPassFirst');
    const step2 = document.getElementById('ForgotPassSecond');
    const step3 = document.getElementById('ForgotPassThird');
    const resendBtn = document.getElementById('ForgotPassResend');

    function showMessage(message, isError = false) {
        messageDiv.textContent = message;
        messageDiv.style.display = 'block';
        messageDiv.style.backgroundColor = isError ? '#ffebee' : '#e8f5e9';
        messageDiv.style.color = isError ? '#c62828' : '#2e7d32';
        messageDiv.style.padding = '10px';
        messageDiv.style.marginBottom = '15px';
        messageDiv.style.borderRadius = '4px';
    }

    function showStep(step) {
        step1.style.display = 'none';
        step2.style.display = 'none';
        step3.style.display = 'none';
        step.style.display = 'block';
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        
        fetch('process_forgot_password.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showMessage(data.message, !data.success);
            
            if (data.success) {
                if (data.step === 2) {
                    showStep(step2);
                } else if (data.step === 3) {
                    showStep(step3);
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                }
            }
        })
        .catch(error => {
            showMessage('An error occurred. Please try again.', true);
        });
    });

    resendBtn.addEventListener('click', function() {
        const email = document.getElementById('ForgotPassEmail').value;
        const formData = new FormData();
        formData.append('email', email);
        
        fetch('process_forgot_password.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showMessage(data.message, !data.success);
        })
        .catch(error => {
            showMessage('An error occurred. Please try again.', true);
        });
    });

    // Close modal when clicking the X
    document.querySelector('.close').addEventListener('click', function() {
        document.getElementById('ForgotPassModal').style.display = 'none';
        // Reset form and steps
        form.reset();
        showStep(step1);
        messageDiv.style.display = 'none';
    });

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('ForgotPassModal');
        if (event.target == modal) {
            modal.style.display = 'none';
            // Reset form and steps
            form.reset();
            showStep(step1);
            messageDiv.style.display = 'none';
        }
    });
});
</script>

<style>
.message {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 4px;
    text-align: center;
}

.resend-btn {
    background: none;
    border: none;
    color: #2196F3;
    cursor: pointer;
    margin-top: 10px;
    text-decoration: underline;
}

.resend-btn:hover {
    color: #1976D2;
}

.step {
    display: none;
}

.step.active {
    display: block;
}
</style> 