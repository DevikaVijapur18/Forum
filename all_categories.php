<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Topics - iDiscuss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .page-hero {
            position: relative;
            text-align: center;
            padding: 5rem 1.5rem 7rem;
            overflow: hidden;
        }
        .page-hero-radial {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 70% 80% at 50% 0%, rgba(79,70,229,0.35) 0%, transparent 70%);
            pointer-events: none;
        }
        .page-hero-content { position: relative; z-index: 1; max-width: 640px; margin: 0 auto; }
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
        .page-hero h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: 0.75rem;
        }
        .page-hero p { color: #64748b; font-size: 0.9rem; max-width: 520px; margin: 0 auto; line-height: 1.7; }

        .search-wrap {
            max-width: 540px;
            margin: -2rem auto 3rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 2;
        }
        .cat-search-bar {
            display: flex;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            transition: border-color 0.2s;
        }
        .cat-search-bar:focus-within { border-color: #4f46e5; }
        .cat-search-bar input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            padding: 0.85rem 1.1rem;
        }
        .cat-search-bar input::placeholder { color: #475569; }
        .cat-search-bar button {
            background: #4f46e5;
            border: none;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0 1.4rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .cat-search-bar button:hover { background: #4338ca; }

        .topics-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem 6rem;
        }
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
        .topic-card-img { height: 130px; overflow: hidden; }
        .topic-card-img img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .topic-card:hover .topic-card-img img { transform: scale(1.1); }
        .topic-card-body { padding: 1.1rem; flex: 1; display: flex; flex-direction: column; }
        .topic-card-title {
            font-size: 0.95rem; font-weight: 700; color: #f1f5f9;
            margin-bottom: 0.4rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .topic-card-desc {
            font-size: 0.78rem; color: #475569; margin-bottom: 1rem; flex: 1;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .topic-card-btn {
            display: inline-flex; align-items: center; gap: 0.3rem;
            font-size: 0.75rem; font-weight: 600; color: #94a3b8;
            text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.2s;
        }
        .topic-card:hover .topic-card-btn { color: #818cf8; }
        .topic-card-btn::after { content: ''; position: absolute; inset: 0; }

        .empty-state { grid-column: 1/-1; text-align: center; padding: 5rem 1rem; color: #475569; }
        .empty-state i { font-size: 3rem; opacity: 0.25; display: block; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <?php include "partials/_header.php"; ?>
    <?php include "partials/_dbconnect.php"; ?>

    <div class="page-hero">
        <div class="page-hero-radial"></div>
        <div class="page-hero-content">
            <span class="page-badge">Community Categories</span>
            <h1>Explore Forums</h1>
            <p>Dive into diverse discussions. Find your niche, ask questions, and share your expertise.</p>
        </div>
    </div>

    <div class="search-wrap">
        <form action="all_categories.php" method="get" class="cat-search-bar">
            <input type="text" name="cat_search" placeholder="Filter forums (e.g. Python)..."
                   value="<?php echo isset($_GET['cat_search']) ? htmlspecialchars($_GET['cat_search']) : ''; ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="topics-section">
        <div class="topic-grid">
            <?php
            if(isset($_GET['cat_search']) && !empty($_GET['cat_search'])){
                $search = mysqli_real_escape_string($conn, $_GET['cat_search']);
                $sql = "SELECT * FROM `categories` WHERE category_name LIKE '%$search%' OR category_description LIKE '%$search%'";
            } else {
                $sql = "SELECT * FROM `categories`";
            }

            $result = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($result);

            if($count > 0){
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
                        <i class="bi bi-search"></i>
                        <h4 style="color:#64748b;">No Forums Found</h4>
                        <p>Try searching for a different topic.</p>
                      </div>';
            }
            ?>
        </div>
    </div>

    <?php include "partials/_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
