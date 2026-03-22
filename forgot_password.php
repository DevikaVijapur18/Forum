<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - iDiscuss</title>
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
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.82rem;
            color: #475569;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover { color: #818cf8; }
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
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="auth-card">
            <div class="auth-card-icon"><i class="bi bi-key-fill"></i></div>
            <h3>Forgot Password?</h3>
            <p>Enter your email address below and we'll send you a verification code to reset your password.</p>

            <?php
            if(isset($_SESSION['reset_error'])){
                echo '<div class="auth-alert-danger"><i class="bi bi-exclamation-circle-fill"></i>' . $_SESSION['reset_error'] . '</div>';
                unset($_SESSION['reset_error']);
            }
            ?>

            <form action="partials/_handleForgotPassword.php" method="post">
                <div class="idiscuss-form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>
                <button type="submit" name="send_otp" class="btn-submit">Send Verification Code</button>
            </form>
            <a href="index.php" class="back-link"><i class="bi bi-arrow-left" style="margin-right:0.3rem;"></i>Back to Home</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
