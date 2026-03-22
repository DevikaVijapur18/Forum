<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .contact-hero {
            position: relative;
            text-align: center;
            padding: 4.5rem 1.5rem 7rem;
            overflow: hidden;
        }
        .contact-hero-radial {
            position: absolute; inset: 0;
            background: radial-gradient(ellipse 70% 80% at 50% 0%, rgba(79,70,229,0.35) 0%, transparent 70%);
            pointer-events: none;
        }
        .contact-hero-content { position: relative; z-index: 1; max-width: 500px; margin: 0 auto; }
        .page-badge {
            display: inline-block;
            background: rgba(79,70,229,0.15);
            border: 1px solid rgba(79,70,229,0.35);
            color: #818cf8;
            border-radius: 9999px;
            padding: 0.3rem 1rem;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.25rem;
        }
        .contact-hero h1 {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: 0.75rem;
        }
        .contact-hero p { color: #64748b; font-size: 0.875rem; }

        .contact-wrap {
            max-width: 880px;
            margin: -3rem auto 0;
            padding: 0 1.5rem 6rem;
            position: relative;
            z-index: 2;
        }
        .contact-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }
        @media(max-width: 640px) { .contact-card { grid-template-columns: 1fr; } }

        .info-panel {
            background: linear-gradient(160deg, rgba(79,70,229,0.3) 0%, rgba(15,23,42,0.8) 100%);
            border-right: 1px solid rgba(255,255,255,0.06);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        .info-panel::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 120px; height: 120px;
            background: rgba(79,70,229,0.15);
            border-radius: 50%;
        }
        .info-panel h3 { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 0.4rem; }
        .info-panel > p { font-size: 0.8rem; color: #475569; margin-bottom: 2rem; }
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .contact-item .icon-box {
            width: 36px; height: 36px; flex-shrink: 0;
            background: rgba(79,70,229,0.2);
            border: 1px solid rgba(79,70,229,0.25);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; color: #818cf8;
        }
        .contact-item .item-label { font-size: 0.68rem; color: #334155; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.1rem; }
        .contact-item .item-value { font-size: 0.85rem; font-weight: 600; color: #e2e8f0; }
        .social-links { display: flex; gap: 0.75rem; margin-top: auto; padding-top: 1.5rem; }
        .social-link {
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s, color 0.2s;
        }
        .social-link:hover { background: rgba(79,70,229,0.2); color: #818cf8; }

        .form-panel { padding: 2.5rem; }
        .form-panel h3 { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 1.5rem; }
        .idiscuss-form-group { margin-bottom: 1rem; }
        .idiscuss-form-group label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
        }
        .idiscuss-form-group input,
        .idiscuss-form-group textarea {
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
        .idiscuss-form-group input:focus,
        .idiscuss-form-group textarea:focus { border-color: #4f46e5; }
        .idiscuss-form-group input::placeholder,
        .idiscuss-form-group textarea::placeholder { color: #334155; }
        .idiscuss-form-group textarea { resize: vertical; }
        .btn-submit {
            background: #4f46e5;
            border: none;
            border-radius: 9999px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.65rem 2rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-submit:hover { background: #4338ca; }
        .btn-submit:active { transform: scale(0.98); }

        .success-toast {
            position: fixed;
            top: 1.25rem; left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            color: #6ee7b7;
            border-radius: 10px;
            padding: 0.65rem 1.25rem;
            font-size: 0.85rem;
            display: flex; align-items: center; gap: 0.5rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <?php include 'partials/_dbconnect.php'; ?>
    <?php include 'partials/_header.php'; ?>

    <?php
    $showAlert = false;
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $subject = mysqli_real_escape_string($conn, $_POST['subject']);
        $desc = mysqli_real_escape_string($conn, $_POST['desc']);

        $sql = "INSERT INTO `contacts` (`contact_email`, `contact_subject`, `contact_desc`, `dt`) 
                VALUES ('$email', '$subject', '$desc', current_timestamp())";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $showAlert = true;
        }
    }
    ?>

    <?php if ($showAlert): ?>
        <div class="success-toast" id="successToast">
            <i class="bi bi-check-circle-fill"></i> Message sent successfully!
        </div>
        <script>setTimeout(() => { const t = document.getElementById('successToast'); if(t) t.style.opacity='0'; }, 3500);</script>
    <?php endif; ?>

    <div class="contact-hero">
        <div class="contact-hero-radial"></div>
        <div class="contact-hero-content">
            <span class="page-badge">Reach Out</span>
            <h1>Get in Touch</h1>
            <p>We'd love to hear from you. Fill out the form and we'll get back to you.</p>
        </div>
    </div>

    <div class="contact-wrap">
        <div class="contact-card">
            <div class="info-panel">
                <h3>Contact Info</h3>
                <p>Fill up the form and our team will get back to you within 24 hours.</p>

                <div class="contact-item">
                    <div class="icon-box"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <div class="item-label">Phone</div>
                        <div class="item-value">+1 234 567 890</div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="icon-box"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <div class="item-label">Email</div>
                        <div class="item-value">help@idiscuss.com</div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="item-label">Location</div>
                        <div class="item-value">Tech City, USA</div>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="form-panel">
                <h3>Send Message</h3>
                <form action="contact.php" method="post">
                    <div class="idiscuss-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required>
                    </div>
                    <div class="idiscuss-form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="How can we help?" required>
                    </div>
                    <div class="idiscuss-form-group" style="margin-bottom:1.5rem;">
                        <label for="desc">Your Message</label>
                        <textarea id="desc" name="desc" rows="4" placeholder="Write your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        Send <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php include 'partials/_footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
