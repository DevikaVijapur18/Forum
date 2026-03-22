<style>
    .idiscuss-modal .modal-content {
        background: #0f172a;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        color: #f1f5f9;
        font-family: 'Poppins', sans-serif;
    }
    .idiscuss-modal .modal-header {
        border-bottom: 1px solid rgba(255,255,255,0.07);
        padding: 1.5rem 1.75rem 1.25rem;
    }
    .idiscuss-modal .modal-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .idiscuss-modal .modal-title i { color: #4f46e5; }
    .idiscuss-modal .modal-subtitle {
        font-size: 0.78rem;
        color: #64748b;
        margin: 0.25rem 0 0;
    }
    .idiscuss-modal .btn-close {
        filter: invert(1);
        opacity: 0.5;
    }
    .idiscuss-modal .btn-close:hover { opacity: 1; }
    .idiscuss-modal .modal-body { padding: 1.5rem 1.75rem 1.75rem; }
    .idiscuss-form-group { margin-bottom: 1rem; }
    .idiscuss-form-group label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: #94a3b8;
        margin-bottom: 0.45rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .idiscuss-form-group input {
        width: 100%;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 8px;
        padding: 0.65rem 0.9rem;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.875rem;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }
    .idiscuss-form-group input:focus { border-color: #4f46e5; }
    .idiscuss-form-group input::placeholder { color: #475569; }
    .idiscuss-form-group input:-webkit-autofill,
    .idiscuss-form-group input:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0 30px #1e293b inset !important;
        -webkit-text-fill-color: #fff !important;
    }
    .idiscuss-forgot-link {
        display: block;
        text-align: right;
        font-size: 0.78rem;
        color: #4f46e5;
        text-decoration: none;
        margin-top: 0.3rem;
        margin-bottom: 1.25rem;
        font-weight: 500;
    }
    .idiscuss-forgot-link:hover { color: #818cf8; }
    .idiscuss-btn-primary {
        width: 100%;
        background: #4f46e5;
        border: none;
        border-radius: 8px;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.7rem;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
        letter-spacing: 0.2px;
    }
    .idiscuss-btn-primary:hover { background: #4338ca; }
    .idiscuss-btn-primary:active { transform: scale(0.98); }
    .idiscuss-modal-footer-note {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.8rem;
        color: #475569;
    }
    .idiscuss-modal-footer-note a {
        color: #4f46e5;
        font-weight: 600;
        text-decoration: none;
    }
    .idiscuss-modal-footer-note a:hover { color: #818cf8; }
    .idiscuss-form-alert {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.82rem;
        border-radius: 8px;
        padding: 0.6rem 0.9rem;
        margin-bottom: 1rem;
    }
    .idiscuss-alert-danger {
        background: rgba(239,68,68,0.1);
        border: 1px solid rgba(239,68,68,0.25);
        color: #fca5a5;
    }
</style>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered idiscuss-modal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
            <h5 class="modal-title" id="loginModalLabel">
                <i class="bi bi-box-arrow-in-right"></i> Welcome Back
            </h5>
            <p class="modal-subtitle">Login to access your account.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="loginErrorAlert"></div>
        <form action="/partials/_handleLogin.php" method="post">
          <input type="hidden" name="redirectURL" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
          <div class="idiscuss-form-group">
            <label for="loginEmail">Email</label>
            <input type="text" id="loginEmail" name="loginEmail" placeholder="you@example.com" required>
          </div>
          <div class="idiscuss-form-group">
            <label for="loginPass">Password</label>
            <input type="password" id="loginPass" name="loginPass" placeholder="••••••••" required>
          </div>
          <a class="idiscuss-forgot-link" href="forgot_password.php">Forgot Password?</a>
          <button type="submit" class="idiscuss-btn-primary">Login</button>
          <p class="idiscuss-modal-footer-note">
              New to iDiscuss? <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal" data-bs-dismiss="modal">Create an account</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
