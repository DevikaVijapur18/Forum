<?php session_start(); 
if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - iDiscuss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #000;
            color: #f1f5f9;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }
        .page-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .page-wrap::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(79,70,229,0.25) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }
        .auth-card {
            position: relative;
            z-index: 1;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }
        .auth-card-icon {
            width: 52px; height: 52px;
            background: rgba(79,70,229,0.15);
            border: 1px solid rgba(79,70,229,0.25);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #818cf8;
            margin-bottom: 1.25rem;
        }
        .auth-card h3 { font-size: 1.3rem; font-weight: 700; color: #fff; margin-bottom: 0.35rem; }
        .auth-card p { font-size: 0.82rem; color: #475569; margin-bottom: 1.75rem; line-height: 1.6; }
        .auth-card p strong { color: #818cf8; }
        .idiscuss-form-group { margin-bottom: 1.1rem; }
        .idiscuss-form-group label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
        }
        .idiscuss-form-group input {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 0.7rem 0.9rem;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s;
        }
        .idiscuss-form-group input:focus { border-color: #4f46e5; }
        .idiscuss-form-group input::placeholder { color: #334155; }
        .otp-input { text-align: center; letter-spacing: 6px; font-size: 1.1rem; font-weight: 700; }
        .idiscuss-form-group input:-webkit-autofill,
        .idiscuss-form-group input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 30px #1e293b inset !important;
            -webkit-text-fill-color: #fff !important;
        }
        .btn-submit {
            width: 100%;
            background: #4f46e5;
            border: none;
            border-radius: 9999px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.75rem;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-submit:hover { background: #4338ca; }
        .btn-submit:active { transform: scale(0.98); }
        .auth-alert-danger {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            font-size: 0.82rem;
            display: flex; align-items: center; gap: 0.5rem;
            margin-bottom: 1.25rem;
        }
        .auth-alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.25);
            color: #6ee7b7;
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            font-size: 0.82rem;
            display: flex; align-items: center; gap: 0.5rem;
            margin-bottom: 1.25rem;
        }
        .divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.07);
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="auth-card">
            <div class="auth-card-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h3>Verify & Reset</h3>
            <p>Enter the code sent to <strong><?php echo htmlspecialchars($_SESSION['reset_email']); ?></strong>, then set your new password.</p>

            <?php
            if(isset($_SESSION['otp_error'])){
                echo '<div class="auth-alert-danger"><i class="bi bi-exclamation-circle-fill"></i>' . $_SESSION['otp_error'] . '</div>';
                unset($_SESSION['otp_error']);
            }
            if(isset($_SESSION['otp_sent'])){
                echo '<div class="auth-alert-success"><i class="bi bi-check-circle-fill"></i>OTP sent! Check your inbox (and spam folder).</div>';
                unset($_SESSION['otp_sent']);
            }
            ?>

            <form action="partials/_handleResetPassword.php" method="post">
                <div class="idiscuss-form-group">
                    <label for="otp">Verification Code (OTP)</label>
                    <input type="text" id="otp" name="otp" class="otp-input" placeholder="XXXXXX" required>
                </div>
                <hr class="divider">
                <div class="idiscuss-form-group">
                    <label for="new_pass">New Password</label>
                    <input type="password" id="new_pass" name="new_pass" placeholder="••••••••" required>
                </div>
                <div class="idiscuss-form-group" style="margin-bottom:1.4rem;">
                    <label for="cnew_pass">Confirm Password</label>
                    <input type="password" id="cnew_pass" name="cnew_pass" placeholder="••••••••" required>
                </div>
                <button type="submit" name="reset_pass" class="btn-submit">
                    <i class="bi bi-shield-check" style="margin-right:0.4rem;"></i>Change Password
                </button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
