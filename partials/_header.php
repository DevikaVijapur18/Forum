<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($conn)){
    include dirname(__FILE__) . '/_dbconnect.php'; 
}

$displayName = "Guest";
if(isset($_SESSION['useremail'])){
    $displayName = explode('@', $_SESSION['useremail'])[0];
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    *, *::before, *::after { box-sizing: border-box; }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #000;
        color: #f1f5f9;
        margin: 0;
        -webkit-font-smoothing: antialiased;
    }

    :root {
        --indigo: #4f46e5;
        --indigo-hover: #4338ca;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-400: #94a3b8;
        --slate-300: #cbd5e1;
        --slate-200: #e2e8f0;
    }

    #idiscuss-nav {
        position: sticky;
        top: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 72px;
        padding: 0 2rem;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        animation: slideDown 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) both;
    }

    @keyframes slideDown {
        from { transform: translateY(-100%); opacity: 0; }
        to   { transform: translateY(0);     opacity: 1; }
    }

    .nav-brand {
        font-size: 1.35rem;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        letter-spacing: -0.5px;
    }
    .nav-brand i { color: var(--indigo); font-size: 1.5rem; }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .nav-links a {
        color: var(--slate-400);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 0.4rem 0.85rem;
        border-radius: 6px;
        transition: color 0.2s, background 0.2s;
    }
    .nav-links a:hover { color: #fff; background: rgba(255,255,255,0.07); }

    .nav-links .dropdown { position: relative; }
    .nav-links .dropdown-toggle { cursor: pointer; }
    .nav-links .dropdown-menu-custom {
        display: none;
        position: absolute;
        top: calc(100% + 12px);
        left: 50%;
        transform: translateX(-50%);
        background: var(--slate-900);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        padding: 0.5rem;
        min-width: 200px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        z-index: 200;
    }
    .nav-links .dropdown:hover .dropdown-menu-custom { display: block; }
    .nav-links .dropdown-menu-custom a {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 0.85rem;
        border-radius: 8px;
        color: var(--slate-400);
        font-size: 0.85rem;
    }
    .nav-links .dropdown-menu-custom a:hover { color: #fff; background: rgba(255,255,255,0.07); }
    .nav-links .dropdown-menu-custom .divider {
        border: none;
        border-top: 1px solid rgba(255,255,255,0.07);
        margin: 0.4rem 0;
    }
    .nav-links .dropdown-menu-custom .view-all {
        color: var(--indigo) !important;
        font-weight: 600;
    }
    .nav-links .dropdown-menu-custom .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--slate-700);
        padding: 0.5rem 0.85rem 0.2rem;
        display: block;
        font-weight: 600;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .nav-search-form {
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 8px;
        overflow: hidden;
        transition: border-color 0.2s;
    }
    .nav-search-form:focus-within { border-color: var(--indigo); }
    .nav-search-form input {
        background: transparent;
        border: none;
        outline: none;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.8rem;
        padding: 0.4rem 0.75rem;
        width: 140px;
    }
    .nav-search-form input::placeholder { color: var(--slate-400); }
    .nav-search-form button {
        background: transparent;
        border: none;
        color: var(--slate-400);
        padding: 0.4rem 0.65rem;
        cursor: pointer;
        transition: color 0.2s;
    }
    .nav-search-form button:hover { color: #fff; }

    .btn-nav-login {
        background: transparent;
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.8rem;
        font-weight: 500;
        padding: 0.45rem 1.1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-nav-login:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.3); color: #fff; }

    .btn-nav-signup {
        background: var(--indigo);
        border: 1px solid var(--indigo);
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.45rem 1.1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-nav-signup:hover { background: var(--indigo-hover); color: #fff; }

    .user-avatar-nav {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--indigo), #818cf8);
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 2px solid rgba(255,255,255,0.15);
        transition: border-color 0.2s;
    }
    .user-avatar-nav:hover { border-color: var(--indigo); }

    .user-dropdown-wrap { position: relative; }
    .user-dropdown-wrap .user-dd-menu {
        display: none;
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        background: var(--slate-900);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        padding: 0.5rem;
        min-width: 180px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        z-index: 200;
    }
    .user-dropdown-wrap:hover .user-dd-menu { display: block; }
    .user-dd-menu .username-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #fff;
        padding: 0.5rem 0.85rem 0.2rem;
    }
    .user-dd-menu .divider {
        border: none;
        border-top: 1px solid rgba(255,255,255,0.07);
        margin: 0.4rem 0;
    }
    .user-dd-menu a {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 0.85rem;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #ef4444;
        text-decoration: none;
        transition: background 0.2s;
    }
    .user-dd-menu a:hover { background: rgba(239,68,68,0.1); }

    .mobile-menu-btn {
        display: none;
        background: transparent;
        border: 1px solid rgba(255,255,255,0.15);
        color: #fff;
        border-radius: 8px;
        padding: 0.4rem 0.6rem;
        cursor: pointer;
        font-size: 1.1rem;
    }

    #mobile-nav {
        display: none;
        flex-direction: column;
        background: rgba(0,0,0,0.95);
        backdrop-filter: blur(16px);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        gap: 0.35rem;
        position: sticky;
        top: 72px;
        z-index: 999;
    }
    #mobile-nav a {
        color: var(--slate-400);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        padding: 0.6rem 0.75rem;
        border-radius: 8px;
        transition: color 0.2s, background 0.2s;
    }
    #mobile-nav a:hover { color: #fff; background: rgba(255,255,255,0.07); }
    #mobile-nav .mobile-auth {
        display: flex;
        gap: 0.75rem;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid rgba(255,255,255,0.06);
    }
    #mobile-nav .mobile-auth .btn-nav-login,
    #mobile-nav .mobile-auth .btn-nav-signup { flex: 1; justify-content: center; }
    #mobile-nav .mobile-search {
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 0.25rem;
    }
    #mobile-nav .mobile-search input {
        flex: 1;
        background: transparent;
        border: none;
        outline: none;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 0.875rem;
        padding: 0.6rem 0.85rem;
    }
    #mobile-nav .mobile-search input::placeholder { color: var(--slate-400); }
    #mobile-nav .mobile-search button {
        background: transparent;
        border: none;
        color: var(--slate-400);
        padding: 0.6rem 0.75rem;
        cursor: pointer;
        font-size: 1rem;
    }

    @media (max-width: 991px) {
        .nav-links, .nav-search-form, .nav-actions { display: none !important; }
        .mobile-menu-btn { display: inline-flex; align-items: center; justify-content: center; }
        #mobile-nav.open { display: flex; }
    }

    .agentix-alert-bar {
        padding: 0.75rem 1.5rem;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        animation: fadeIn 0.4s ease;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
    .agentix-alert-bar.success { background: rgba(16,185,129,0.12); border-bottom: 1px solid rgba(16,185,129,0.25); color: #6ee7b7; }
    .agentix-alert-bar.danger  { background: rgba(239,68,68,0.12);  border-bottom: 1px solid rgba(239,68,68,0.25);  color: #fca5a5; }
    .agentix-alert-bar .close-alert {
        margin-left: auto;
        background: transparent;
        border: none;
        color: inherit;
        cursor: pointer;
        opacity: 0.7;
        font-size: 1rem;
        padding: 0;
        line-height: 1;
    }
    .agentix-alert-bar .close-alert:hover { opacity: 1; }
</style>

<nav id="idiscuss-nav">
    <a class="nav-brand" href="index.php">
        <i class="bi bi-code-square"></i>iDiscuss
    </a>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li class="dropdown">
            <a class="dropdown-toggle" href="#">Topics <i class="bi bi-chevron-down" style="font-size:0.65rem;"></i></a>
            <div class="dropdown-menu-custom">
                <span class="label">Browse Categories</span>
                <?php
                if(isset($conn)){
                    $sql = "SELECT category_name, category_id FROM `categories` LIMIT 4";
                    $result = mysqli_query($conn, $sql);
                    if($result && mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            echo '<a href="threadlist.php?catid=' . $row['category_id'] . '"><i class="bi bi-chevron-right" style="font-size:0.65rem;opacity:0.5;"></i>' . $row['category_name'] . '</a>';
                        }
                    } else {
                        echo '<a style="pointer-events:none;opacity:0.5;">No Categories Found</a>';
                    }
                }
                ?>
                <hr class="divider">
                <a class="view-all" href="all_categories.php"><i class="bi bi-grid-fill"></i> View All Topics</a>
            </div>
        </li>
        <li><a href="contact.php">Contact</a></li>
    </ul>

    <div class="nav-actions">
        <form class="nav-search-form" action="search.php" method="get">
            <input name="search" type="search" placeholder="Search...">
            <button type="submit"><i class="bi bi-search"></i></button>
        </form>

        <?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true): ?>
            <div class="user-dropdown-wrap">
                <div class="user-avatar-nav" title="Hi, <?php echo ucfirst($displayName); ?>">
                    <?php echo strtoupper(substr($displayName, 0, 1)); ?>
                </div>
                <div class="user-dd-menu">
                    <div class="username-label"><?php echo ucfirst($displayName); ?></div>
                    <hr class="divider">
                    <a href="partials/_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>
        <?php else: ?>
            <button class="btn-nav-login" data-bs-toggle="modal" data-bs-target="#loginModal">Log In</button>
            <button class="btn-nav-signup" data-bs-toggle="modal" data-bs-target="#signupModal">Sign Up</button>
        <?php endif; ?>
    </div>

    <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
        <i class="bi bi-list" id="mobileMenuIcon"></i>
    </button>
</nav>

<div id="mobile-nav">
    <form class="mobile-search" action="search.php" method="get">
        <input name="search" type="search" placeholder="Search forums...">
        <button type="submit"><i class="bi bi-search"></i></button>
    </form>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="all_categories.php">Topics</a>
    <a href="contact.php">Contact</a>
    <?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true): ?>
        <div class="mobile-auth">
            <a href="partials/_logout.php" class="btn-nav-login" style="color:#ef4444;border-color:rgba(239,68,68,0.3);">
                <i class="bi bi-box-arrow-right" style="margin-right:0.4rem;"></i>Logout (<?php echo ucfirst($displayName); ?>)
            </a>
        </div>
    <?php else: ?>
        <div class="mobile-auth">
            <button class="btn-nav-login" data-bs-toggle="modal" data-bs-target="#loginModal">Log In</button>
            <button class="btn-nav-signup" data-bs-toggle="modal" data-bs-target="#signupModal">Sign Up</button>
        </div>
    <?php endif; ?>
</div>

<?php 
$base_path = dirname(__FILE__);
if(file_exists($base_path . '/_loginModal.php')) include $base_path . '/_loginModal.php';
if(file_exists($base_path . '/_signupModal.php')) include $base_path . '/_signupModal.php';
?>

<?php
$modalErrors = ["Invalid Credentials", "Invalid Password", "Invalid Username"];
if(isset($_GET['error']) && $_GET['error'] != "false" && !in_array($_GET['error'], $modalErrors)){
    echo '<div class="agentix-alert-bar danger" id="globalAlert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>' . htmlspecialchars($_GET['error']) . '</span>
            <button class="close-alert" onclick="document.getElementById(\'globalAlert\').remove()"><i class="bi bi-x-lg"></i></button>
          </div>';
}
if(isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == "true"){
    echo '<div class="agentix-alert-bar success" id="globalAlert">
            <i class="bi bi-check-circle-fill"></i>
            <span>Account created successfully. Please log in.</span>
            <button class="close-alert" onclick="document.getElementById(\'globalAlert\').remove()"><i class="bi bi-x-lg"></i></button>
          </div>';
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('mobileMenuBtn');
    const icon = document.getElementById('mobileMenuIcon');
    const nav = document.getElementById('mobile-nav');
    if(btn){
        btn.addEventListener('click', () => {
            nav.classList.toggle('open');
            icon.className = nav.classList.contains('open') ? 'bi bi-x-lg' : 'bi bi-list';
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const loginErrors = ["Invalid Password", "Invalid Username", "Invalid Credentials"];
    if(loginErrors.includes(error)){
        const modalEl = document.getElementById('loginModal');
        if(modalEl && typeof bootstrap !== 'undefined'){
            const myModal = new bootstrap.Modal(modalEl);
            myModal.show();
            const alertHTML = `<div class="idiscuss-form-alert idiscuss-alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i> ${error}
            </div>`;
            const alertTarget = document.getElementById('loginErrorAlert');
            if(alertTarget) alertTarget.innerHTML = alertHTML;
        }
        const newUrl = window.location.href.split('?')[0];
        window.history.replaceState({}, document.title, newUrl);
    }
});
</script>
