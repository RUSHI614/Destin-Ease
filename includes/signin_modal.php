<div id="signinModal" class="modal">
  <div class="signinModal-content">
    <span class="close">&times;</span>
    <h2>Sign up</h2>
    <form id="signinForm" action="process_signup.php" method="POST">
      <input type="text" id="signinUsername" name="username" placeholder="User name" required /><br />
      <input type="tel" id="signinMobile" name="mobile" placeholder="Mobile No." required /><br />
      <input type="email" id="signinEmail" name="email" placeholder="Email ID" required /><br />
      <input type="password" id="signinPassword" name="password" placeholder="Password" required /><br />
      <input type="password" id="signinConPassword" name="conpassword" placeholder="Confirm Password" required /><br />
      <button id="SigninSubmit" type="submit">Sign in</button>
      <a href="#" class="forgot" id="signlogin">Already Have Account. Login</a>
    </form>
  </div>
</div> 