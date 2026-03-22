<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .about-hero {
            position: relative;
            padding: 5rem 1.5rem 6rem;
            overflow: hidden;
        }
        .about-hero-radial {
            position: absolute; inset: 0;
            background: radial-gradient(ellipse 70% 80% at 50% 0%, rgba(79,70,229,0.35) 0%, transparent 70%);
            pointer-events: none;
        }
        .about-hero-inner {
            position: relative; z-index: 1;
            max-width: 1100px; margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 4rem;
        }
        @media(max-width: 768px) { .about-hero-inner { grid-template-columns: 1fr; gap: 2.5rem; } .hero-img-wrap { display: none; } }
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
        .about-hero h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            line-height: 1.15;
            margin-bottom: 1.25rem;
        }
        .about-hero p { color: #64748b; font-size: 0.9rem; line-height: 1.8; margin-bottom: 2rem; }
        .about-hero-cta { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .btn-hero-primary {
            background: #4f46e5; color: #fff; border: none;
            border-radius: 9999px; padding: 0.65rem 1.5rem;
            font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.875rem;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;
            transition: background 0.2s;
        }
        .btn-hero-primary:hover { background: #4338ca; color: #fff; }
        .btn-hero-secondary {
            background: transparent; color: #e2e8f0;
            border: 1px solid rgba(255,255,255,0.2); border-radius: 9999px;
            padding: 0.65rem 1.5rem; font-family: 'Poppins', sans-serif;
            font-weight: 500; font-size: 0.875rem; text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,0.07); border-color: rgba(255,255,255,0.35); color: #fff; }
        .hero-img-wrap img {
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            animation: floatAnim 6s ease-in-out infinite;
        }
        @keyframes floatAnim {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .stats-section {
            max-width: 900px;
            margin: 0 auto 5rem;
            padding: 0 1.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }
        @media(max-width: 576px) { .stats-section { grid-template-columns: 1fr; } }
        .stat-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 2rem;
            text-align: center;
            transition: transform 0.25s, border-color 0.25s;
        }
        .stat-card:hover { transform: translateY(-5px); border-color: rgba(79,70,229,0.35); }
        .stat-icon { font-size: 2.25rem; color: #4f46e5; display: block; margin-bottom: 0.75rem; }
        .stat-number { font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: 0.35rem; }
        .stat-label {
            display: flex; justify-content: center; align-items: center; gap: 0.5rem;
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #475569;
        }
        .live-dot {
            width: 8px; height: 8px;
            background: #22c55e; border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
            50% { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }

        .features-section {
            max-width: 1100px;
            margin: 0 auto 6rem;
            padding: 0 1.5rem;
        }
        .features-header { text-align: center; margin-bottom: 3rem; }
        .section-label {
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 2px; color: #4f46e5; margin-bottom: 0.5rem;
        }
        .features-header h2 {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700; color: #fff; letter-spacing: -0.5px; margin-bottom: 0.5rem;
        }
        .features-header p { color: #475569; font-size: 0.875rem; max-width: 500px; margin: 0 auto; }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        .feature-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 2rem;
            transition: transform 0.25s, border-color 0.25s, box-shadow 0.25s;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #4f46e5, #818cf8);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(79,70,229,0.3);
            box-shadow: 0 16px 40px rgba(79,70,229,0.12);
        }
        .feature-icon-box {
            width: 52px; height: 52px;
            background: rgba(79,70,229,0.1);
            border: 1px solid rgba(79,70,229,0.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: #818cf8;
            margin-bottom: 1.25rem;
            transition: background 0.2s, color 0.2s;
        }
        .feature-card:hover .feature-icon-box { background: #4f46e5; color: #fff; }
        .feature-card h3 { font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 0.6rem; }
        .feature-card p { font-size: 0.82rem; color: #475569; line-height: 1.7; margin: 0; }
    </style>
</head>
<body>
    <?php include 'partials/_header.php'; ?>

    <section class="about-hero">
        <div class="about-hero-radial"></div>
        <div class="about-hero-inner">
            <div>
                <span class="page-badge">Our Story</span>
                <h1>Empowering Developers Worldwide</h1>
                <p>iDiscuss is a community-driven platform designed for developers to share knowledge, troubleshoot code, and stay updated with the latest technologies. Whether you are a beginner starting with Python or an expert in Machine Learning, iDiscuss has a place for you.</p>
                <div class="about-hero-cta">
                    <a href="index.php" class="btn-hero-primary">Browse Forums <i class="bi bi-arrow-right"></i></a>
                    <a href="contact.php" class="btn-hero-secondary">Contact Us</a>
                </div>
            </div>
            <div class="hero-img-wrap">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team collaborating">
            </div>
        </div>
    </section>

    <div class="stats-section">
        <div class="stat-card">
            <i class="bi bi-people-fill stat-icon"></i>
            <div class="stat-number">10,000+</div>
            <div class="stat-label"><span class="live-dot"></span> Active Members Online</div>
        </div>
        <div class="stat-card">
            <i class="bi bi-chat-square-text-fill stat-icon"></i>
            <div class="stat-number">50,000+</div>
            <div class="stat-label"><span class="live-dot"></span> Live Discussions</div>
        </div>
    </div>

    <section class="features-section">
        <div class="features-header">
            <p class="section-label">Why Join Us</p>
            <h2>Everything You Need to Grow</h2>
            <p>We provide the tools and community you need to grow as a developer.</p>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon-box"><i class="bi bi-code-slash"></i></div>
                <h3>Learn & Share</h3>
                <p>Access thousands of discussion threads on various programming languages. Share your expertise or learn from others' experiences.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-box"><i class="bi bi-people-fill"></i></div>
                <h3>Global Community</h3>
                <p>We believe in a friendly and inclusive environment. Connect with developers from around the globe and expand your professional network.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-box"><i class="bi bi-shield-check"></i></div>
                <h3>Safe & Secure</h3>
                <p>We prioritize your privacy and security. Our platform is built with modern standards to ensure a safe and spam-free browsing experience.</p>
            </div>
        </div>
    </section>

    <?php include 'partials/_footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
