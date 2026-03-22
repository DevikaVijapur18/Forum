<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Coding Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            position: relative;
            min-height: 85vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 1.5rem 4rem;
            overflow: hidden;
            margin-top: -72px;
        }
        .hero-radial {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(79,70,229,0.45) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        .hero-content { 
            position: relative; 
            z-index: 1; 
            max-width: 700px; 
            margin-top: 80px; 
        }
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 9999px;
            padding: 0.35rem 1rem;
            font-size: 0.8rem;
            color: #e2e8f0;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.6s ease both;
        }
        .hero-pill .dot {
            width: 8px; height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
            50%      { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }
        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1.5px;
            color: #fff;
            margin-bottom: 1rem;
            animation: fadeInUp 0.6s 0.1s ease both;
        }
        .hero-subtitle {
            font-size: 1rem;
            color: #94a3b8;
            max-width: 520px;
            margin: 0 auto 2rem;
            line-height: 1.7;
            animation: fadeInUp 0.6s 0.2s ease both;
        }
        .hero-cta {
            display: flex;
            gap: 0.85rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 3rem;
            animation: fadeInUp 0.6s 0.3s ease both;
        }
        .btn-hero-primary {
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1.75rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-hero-primary:hover { background: #4338ca; color: #fff; transform: translateY(-2px); }
        .btn-hero-secondary {
            background: transparent;
            color: #e2e8f0;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            padding: 0.7rem 1.75rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,0.07); border-color: rgba(255,255,255,0.35); color: #fff; }

        .hero-search-wrap {
            width: 100%;
            max-width: 560px;
            margin: 0 auto;
            animation: fadeInUp 0.6s 0.4s ease both;
        }
        .hero-search-bar {
            display: flex;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s;
        }
        .hero-search-bar:focus-within { border-color: #4f46e5; }
        .hero-search-bar input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            padding: 0.85rem 1.1rem;
        }
        .hero-search-bar input::placeholder { color: #475569; }
        .hero-search-bar button {
            background: #4f46e5;
            border: none;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0 1.4rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .hero-search-bar button:hover { background: #4338ca; }

        .section-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #4f46e5;
            margin-bottom: 0.5rem;
        }
        .section-title {
            font-size: clamp(1.5rem, 3vw, 2.1rem);
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.5px;
        }
        .section-desc { color: #64748b; font-size: 0.875rem; margin-top: 0.4rem; }

        .topics-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem 6rem;
        }
        .topics-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .view-all-link {
            font-size: 0.8rem;
            font-weight: 600;
            color: #4f46e5;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: color 0.2s;
        }
        .view-all-link:hover { color: #818cf8; }

        .topic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.25rem;
        }
        .topic-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.25s, border-color 0.25s, box-shadow 0.25s;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .topic-card:hover {
            transform: translateY(-6px);
            border-color: rgba(79,70,229,0.4);
            box-shadow: 0 12px 40px rgba(79,70,229,0.15);
        }
        .topic-card-img {
            height: 130px;
            overflow: hidden;
        }
        .topic-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .topic-card:hover .topic-card-img img { transform: scale(1.1); }
        .topic-card-body {
            padding: 1.1rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .topic-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 0.4rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .topic-card-desc {
            font-size: 0.78rem;
            color: #475569;
            margin-bottom: 1rem;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .topic-card-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.2s;
        }
        .topic-card:hover .topic-card-btn { color: #818cf8; }
        .topic-card-btn::after {
            content: '';
            position: absolute;
            inset: 0;
        }

        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            padding: 4rem 1rem;
            color: #475569;
        }
        .empty-state i { font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <?php include "partials/_header.php"; ?>
    <?php include "partials/_dbconnect.php"; ?>

    <section class="hero-section">
        <div class="hero-radial"></div>
        <div class="hero-content">
            <div class="hero-pill">
                <span class="dot"></span>
                Code. Discuss. Solve.
            </div>
            <h1 class="hero-title">Welcome to iDiscuss</h1>
            <p class="hero-subtitle">A community-driven forum for developers — ask questions, share knowledge, and grow together.</p>
            <div class="hero-cta">
                <a href="all_categories.php" class="btn-hero-primary">
                    Browse Topics <i class="bi bi-arrow-right"></i>
                </a>
                <a href="about.php" class="btn-hero-secondary">Learn More</a>
            </div>
            <div class="hero-search-wrap">
                <form action="search.php" method="get" class="hero-search-bar">
                    <input name="search" type="search" placeholder="Search forums (e.g. Python, React...)">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>
    </section>

    <section class="topics-section">
        <div class="topics-header">
            <div>
                <p class="section-label">Explore</p>
                <h2 class="section-title">Popular Topics</h2>
                <p class="section-desc">Jump into a category and start the conversation.</p>
            </div>
            <a href="all_categories.php" class="view-all-link">View All <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="topic-grid">
            <?php
            $sql = "SELECT * FROM `categories` LIMIT 8";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['category_id'];
                    $cat = $row['category_name'];
                    $desc = $row['category_description'];

                    $img_path = "img/" . $cat . ".jpg";
                    if (!file_exists($img_path)) {
                        $img_path = "https://placehold.co/400x300/1e293b/4f46e5?text=" . urlencode($cat);
                    }

                    echo '
                    <div class="topic-card">
                        <div class="topic-card-img">
                            <img src="' . $img_path . '" alt="' . htmlspecialchars($cat) . '">
                        </div>
                        <div class="topic-card-body">
                            <div class="topic-card-title" title="' . htmlspecialchars($cat) . '">' . htmlspecialchars($cat) . '</div>
                            <p class="topic-card-desc">' . htmlspecialchars(substr($desc, 0, 80)) . '</p>
                            <a href="threadlist.php?catid=' . $id . '" class="topic-card-btn">
                                View Threads <i class="bi bi-arrow-right" style="font-size:0.7rem;"></i>
                            </a>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="empty-state">
                        <i class="bi bi-grid"></i>
                        <h4 style="color:#64748b;">No Categories Found</h4>
                        <p>Please insert categories into your database.</p>
                      </div>';
            }
            ?>
        </div>
    </section>

    <?php include "partials/_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>