<?php
  // Include header (HTML head, styles, navigation, etc.)
  include 'includess/headerr.php';

  // Include code.php (may contain backend logic or session handling)
  include 'auth_login.php';
?>

<!-- ===================== LOGIN SECTION ===================== -->
<section data-page="home" id="home" class="active">
  <div class="glass">
    <!-- Login Form -->
    <!-- Uses JavaScript function handleLogin(event) for validation and login logic -->
    <form method="POST" >

      <!-- Title -->
      <h2>Login</h2>

      <!-- Email Input -->
      <div class="input-field">
        <input type="email" id="email" name="email" required>
        <label for="email">Enter your email</label>
      </div>
      
      <!-- Password Input -->
      <div class="input-field">
        <input type="password" id="password" name="password" required>
        <label for="password">Enter your password</label>
      </div>

      <!-- Remember Me + Forgot Password Link -->
      <div class="forget">
        <label for="remember">
          <input type="checkbox" id="remember"> Remember me
        </label>
        <!-- Link to password recovery page (not yet implemented) -->
        <a href="#">Forgot password?</a>
      </div>

      <!-- Submit Button -->
      <button type="submit" name="login_user">Log In</button>

      <!-- Redirect to Register Page -->
      <div class="register">
        <p>Don't have an account? 
          <a href="register.php" data-role="button-link">Register</a>
        </p>
      </div>

    </form>
  </div>
</section>

<!-- Login Success Modal -->
<div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-labelledby="loginSuccessModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="loginSuccessModalLabel">Login Successful</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        You have successfully logged in!
      </div>
    </div>
  </div>
</div>

<!-- Login Error Modal -->
<div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="loginErrorModalLabel">Login Failed</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Invalid email or password. Please try again.
      </div>
    </div>
  </div>
</div>

<!-- Not Verified Modal -->
<div class="modal fade" id="loginNotVerifiedModal" tabindex="-1" aria-labelledby="loginNotVerifiedModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="loginNotVerifiedModalLabel">Account Not Verified</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Please check your email and verify your account before logging in.
      </div>
    </div>
  </div>
</div>

<!-- ===================== END OF LOGIN SECTION ===================== -->

<?php
  // Include scripts (Bootstrap, JS, custom scripts, etc.)
  include 'includess/loginModal.php';
?>
