<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Include the header file (likely contains HTML head, CSS, etc.)
include 'includess/headerr.php';
?>

<!-- ===================== REGISTER SECTION ===================== -->
<section data-page="register" id="register" class="active">
  <div class="glass" id="adduserprofile">

    <!-- Registration Form -->
    <form action="auth_register.php" method="POST">
      <h2>REGISTER</h2>
      <p>Please fill in the form below</p>

      <!-- Full Name Input -->
      <div class="input-field">
        <input type="text" name="fullname" required>
        <label for="fullname">Enter your full name</label>
      </div>

      <!-- Full Name Input -->
      <div class="input-field">
        <input type="text" name="id" required>
        <label for="fullname">Enter your ID No. </label>
      </div>

      <!-- Phone Number Input -->
      <div class="input-field">
        <input type="tel" name="phonenumber" required>
        <label for="phonenumber">Enter your phone number</label>
      </div>

      <!-- Email Input -->
      <div class="input-field">
        <input type="email" name="registerEmail" required>
        <label for="registerEmail">Enter your email</label>
      </div>
      
      <!-- Password Input -->
      <div class="input-field">
        <input type="password" name="registerPassword" required>
        <label for="registerPassword">Enter your password</label>
      </div>
      
      <!-- Confirm Password Input -->
      <div class="input-field">
        <input type="password" name="confirmPassword" required>
        <label for="confirmPassword">Confirm your password</label>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn btn-primary" name="registerbtn">Register</button>

      <!-- Link to go back to Login -->
      <a href="login.php" class="button-link">Back to Login</a>
    </form>
  </div>

<!-- ===================== MODALS ===================== -->
<!-- These modals will show depending on server-side validation in code.php -->

<!-- Duplicate Email Modal (when email already exists in DB) -->
<div class="modal fade" id="registerDuplicateModal" tabindex="-1" aria-labelledby="registerDuplicateModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="registerDuplicateModalLabel">Duplicate Email</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        This email is already registered.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Password Mismatch Modal (when passwords don’t match) -->
<div class="modal fade" id="registerMismatchModal" tabindex="-1" aria-labelledby="registerMismatchModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="registerMismatchModalLabel">Password Mismatch</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Passwords do not match.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Invalid Password Modal (password too weak) -->
<div class="modal fade" id="registerPwInvalidModal" tabindex="-1" aria-labelledby="registerPwInvalidModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="registerPwInvalidModalLabel">Invalid Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Password must be at least 8 characters and contain at least one number.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Email Verification Modal (after successful registration) -->
<div class="modal fade" id="registerVerifyEmailModal" tabindex="-1" aria-labelledby="registerVerifyEmailModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="registerVerifyEmailModalLabel">Verify Your Email</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Registration successful! Please check your email for a verification link before logging in.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="window.location.href='login.php'">Back to Login</button>
      </div>
    </div>
  </div>
</div>

<!-- Duplicate ID Modal (when ID No. already exists in DB) -->
<div class="modal fade" id="registerDuplicateIdModal" tabindex="-1" aria-labelledby="registerDuplicateIdModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog">
    <div class="modal-content glass">
      <div class="modal-header">
        <h5 class="modal-title" id="registerDuplicateIdModalLabel">Duplicate ID No.</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        This ID No. is already registered.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- ===================== END OF REGISTER SECTION ===================== -->

<?php
  // Include additional scripts (like Bootstrap JS, custom JS, etc.)
  include 'includess/scriptt.php';
  
  // Include any global modals (if present in modal.php file)
  include 'includess/modal.php';
?>
