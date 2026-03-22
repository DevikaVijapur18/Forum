<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered idiscuss-modal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
            <h5 class="modal-title" id="signupModalLabel">
                <i class="bi bi-person-plus-fill"></i> Join iDiscuss
            </h5>
            <p class="modal-subtitle">Create an account to start discussing.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="signupErrorAlert"></div>
        <form action="partials/_handleSignup.php" method="post">
          <input type="hidden" name="redirectURL" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
          <div class="idiscuss-form-group">
            <label for="signupEmail">Email Address</label>
            <input type="email" id="signupEmail" name="signupEmail" placeholder="you@example.com" required>
          </div>
          <div class="idiscuss-form-group">
            <label for="signupPassword">Password</label>
            <input type="password" id="signupPassword" name="signupPassword" placeholder="••••••••" required>
          </div>
          <div class="idiscuss-form-group" style="margin-bottom:1.4rem;">
            <label for="signupcPassword">Confirm Password</label>
            <input type="password" id="signupcPassword" name="signupcPassword" placeholder="••••••••" required>
          </div>
          <button type="submit" class="idiscuss-btn-primary">Create Account</button>
          <p class="idiscuss-modal-footer-note">
              Already have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Login</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
