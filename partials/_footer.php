<style>
    .agentix-footer {
        margin-top: 6rem;
        padding: 3.5rem 2rem 0;
        border-top: 1px solid rgba(255,255,255,0.07);
        font-size: 0.875rem;
        color: #64748b;
        animation: fadeInUp 0.6s ease both;
    }
    .agentix-footer-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 3rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    @media(max-width: 768px){
        .agentix-footer-grid { grid-template-columns: 1fr; gap: 2rem; }
    }
    .footer-brand a {
        font-size: 1.2rem;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .footer-brand a i { color: #4f46e5; }
    .footer-brand p { margin-top: 1rem; line-height: 1.8; font-size: 0.82rem; }
    .footer-col h4 {
        font-size: 0.85rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 1.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .footer-col ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.7rem; }
    .footer-col ul a {
        color: #64748b;
        text-decoration: none;
        font-size: 0.83rem;
        transition: color 0.2s;
    }
    .footer-col ul a:hover { color: #cbd5e1; }
    .footer-newsletter p { line-height: 1.7; font-size: 0.82rem; margin-bottom: 1rem; }
    .footer-newsletter-form {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #0f172a;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 8px;
        padding: 0.3rem 0.3rem 0.3rem 0.75rem;
    }
    .footer-newsletter-form input {
        flex: 1;
        background: transparent;
        border: none;
        outline: none;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.8rem;
    }
    .footer-newsletter-form input::placeholder { color: #475569; }
    .footer-newsletter-form button {
        background: #4f46e5;
        border: none;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.5rem 0.9rem;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.2s;
        white-space: nowrap;
    }
    .footer-newsletter-form button:hover { background: #4338ca; }
    .footer-bottom {
        max-width: 1200px;
        margin: 2.5rem auto 0;
        padding: 1.25rem 0 1.5rem;
        border-top: 1px solid rgba(255,255,255,0.06);
        text-align: center;
        font-size: 0.78rem;
        color: #475569;
    }
    .footer-bottom strong { color: #94a3b8; }
</style>

<footer class="agentix-footer">
    <div class="agentix-footer-grid">
        <div class="footer-brand">
            <a href="index.php"><i class="bi bi-code-square"></i>iDiscuss</a>
            <p>The developer community for solving errors, sharing knowledge, and growing together.</p>
        </div>
        <div class="footer-col">
            <h4>Navigate</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="all_categories.php">All Topics</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        <div class="footer-col footer-newsletter">
            <h4>Stay Updated</h4>
            <p>The latest threads, topics, and resources — in your inbox.</p>
            <div class="footer-newsletter-form">
                <input type="email" placeholder="Enter your email">
                <button type="button">Subscribe</button>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; 2026 <strong>iDiscuss</strong>. All Rights Reserved.
    </div>
</footer>
