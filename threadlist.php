<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Threads</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .page-hero {
            position: relative;
            text-align: center;
            padding: 4.5rem 1.5rem 6rem;
            overflow: hidden;
        }
        .page-hero-radial {
            position: absolute; inset: 0;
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
            margin-bottom: 1rem;
        }
        .page-hero h1 {
            font-size: clamp(1.8rem, 5vw, 3rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: 0.75rem;
        }
        .page-hero p { color: #64748b; font-size: 0.875rem; max-width: 600px; margin: 0 auto; line-height: 1.7; }

        .main-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem 6rem;
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 2rem;
        }
        @media(max-width: 991px) { .main-wrap { grid-template-columns: 1fr; } .sidebar { display: none; } }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .section-header h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .section-header h4 i { color: #4f46e5; }
        .latest-badge {
            font-size: 0.7rem;
            font-weight: 600;
            color: #475569;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 6px;
            padding: 0.25rem 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .thread-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 0.85rem;
            display: flex;
            gap: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
            position: relative;
        }
        .thread-card:hover {
            border-color: rgba(79,70,229,0.35);
            box-shadow: 0 8px 30px rgba(79,70,229,0.1);
            transform: translateY(-3px);
        }
        .thread-avatar img {
            width: 44px; height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        .thread-body { flex: 1; min-width: 0; }
        .thread-title-link {
            font-size: 0.95rem;
            font-weight: 700;
            color: #f1f5f9;
            text-decoration: none;
            display: block;
            margin-bottom: 0.35rem;
            transition: color 0.2s;
        }
        .thread-title-link::after { content: ''; position: absolute; inset: 0; }
        .thread-title-link:hover { color: #818cf8; }
        .thread-desc { font-size: 0.78rem; color: #475569; margin-bottom: 0.5rem; }
        .thread-meta { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }
        .thread-author-badge {
            font-size: 0.72rem;
            color: #64748b;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 9999px;
            padding: 0.2rem 0.65rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .thread-time { font-size: 0.72rem; color: #334155; }

        .empty-threads {
            text-align: center;
            padding: 4rem 1rem;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            color: #475569;
        }
        .empty-threads i { font-size: 3rem; opacity: 0.2; display: block; margin-bottom: 1rem; }

        .pagination-wrap { display: flex; justify-content: center; gap: 0.4rem; margin: 1.5rem 0; flex-wrap: wrap; }
        .page-btn {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            color: #94a3b8;
            border-radius: 8px;
            padding: 0.45rem 0.9rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s, color 0.2s;
        }
        .page-btn:hover { background: rgba(79,70,229,0.15); border-color: rgba(79,70,229,0.4); color: #818cf8; }
        .page-btn.active { background: #4f46e5; border-color: #4f46e5; color: #fff; }
        .page-btn.disabled { opacity: 0.3; pointer-events: none; }

        .post-form-wrap {
            margin-top: 2.5rem;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 2rem;
        }
        .post-form-wrap h3 { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 0.35rem; }
        .post-form-wrap p { font-size: 0.8rem; color: #475569; margin-bottom: 1.5rem; }
        .idiscuss-input {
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
            margin-bottom: 1rem;
        }
        .idiscuss-input:focus { border-color: #4f46e5; }
        .idiscuss-input::placeholder { color: #334155; }
        .idiscuss-form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
        }
        .idiscuss-help { font-size: 0.72rem; color: #334155; margin-top: -0.75rem; margin-bottom: 1rem; }
        .btn-post {
            background: #4f46e5;
            border: none;
            border-radius: 9999px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.65rem 2rem;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            width: 100%;
        }
        .btn-post:hover { background: #4338ca; }
        .btn-post:active { transform: scale(0.98); }
        .login-cta {
            text-align: center;
            padding: 2rem;
        }
        .login-cta p { color: #475569; font-size: 0.85rem; margin-bottom: 1rem; }
        .btn-login-cta {
            background: #4f46e5;
            border: none;
            border-radius: 9999px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.65rem 2rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-login-cta:hover { background: #4338ca; }

        .success-alert {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.25);
            color: #6ee7b7;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .sidebar-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 1.25rem;
        }
        .sidebar-card-header {
            padding: 0.9rem 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 0.8rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .sidebar-card-header i { color: #4f46e5; }
        .sidebar-card-body { padding: 1rem 1.1rem; }
        .guideline-item {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 0.75rem;
            line-height: 1.5;
        }
        .guideline-item:last-child { margin-bottom: 0; }
        .guideline-item i { color: #4f46e5; font-size: 0.7rem; margin-top: 0.2rem; flex-shrink: 0; }
        .sidebar-promo {
            background: linear-gradient(135deg, rgba(79,70,229,0.2), rgba(129,140,248,0.1));
            border: 1px solid rgba(79,70,229,0.25);
            border-radius: 14px;
            padding: 1.5rem 1.1rem;
            text-align: center;
        }
        .sidebar-promo i { font-size: 2rem; color: rgba(129,140,248,0.5); display: block; margin-bottom: 0.75rem; }
        .sidebar-promo h5 { font-size: 0.9rem; color: #fff; font-weight: 700; margin-bottom: 0.4rem; }
        .sidebar-promo p { font-size: 0.75rem; color: #475569; margin: 0; }
    </style>
</head>
<body>
    <?php include "partials/_header.php"; ?>
    <?php include "partials/_dbconnect.php"; ?>

    <?php
    $id = isset($_GET['catid']) ? intval($_GET['catid']) : 0;

    $sql = "SELECT * FROM `categories` WHERE category_id=$id";
    $result = mysqli_query($conn, $sql);

    $catname = "Category Not Found";
    $catdesc = "No description available.";

    if(mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_assoc($result)) {
            $catname = $row['category_name'];
            $catdesc = $row['category_description'];
        }
    } else {
        echo '<div style="text-align:center;padding:5rem 1rem;color:#64748b;">
                <h3 style="color:#fff;">Category not found.</h3>
                <a href="index.php" style="color:#4f46e5;">Go Home</a>
              </div>';
        include "partials/_footer.php";
        exit();
    }
    ?>

    <div class="page-hero">
        <div class="page-hero-radial"></div>
        <div class="page-hero-content">
            <span class="page-badge">Topic Discussion</span>
            <h1><?php echo htmlspecialchars($catname); ?></h1>
            <p><?php echo htmlspecialchars($catdesc); ?></p>
        </div>
    </div>

    <div class="main-wrap">
        <div class="main-col">
            <?php
            $showAlert = false;
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $th_title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
                $th_desc = htmlspecialchars($_POST['desc'], ENT_QUOTES, 'UTF-8');
                $sno = $_POST['sno'];

                $sql = "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) 
                        VALUES ('$th_title', '$th_desc', '$id', '$sno', current_timestamp())";
                $result = mysqli_query($conn, $sql);
                $showAlert = true;
            }

            if ($showAlert) {
                echo '<div class="success-alert"><i class="bi bi-check-circle-fill"></i> Your question has been posted successfully.</div>';
            }
            ?>

            <div class="section-header">
                <h4><i class="bi bi-layers-fill"></i> Discussions</h4>
                <span class="latest-badge">Latest First</span>
            </div>

            <?php
            $limit = 10;
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $start_from = ($page - 1) * $limit;

            $sql = "SELECT * FROM `threads` WHERE thread_cat_id=$id ORDER BY timestamp DESC LIMIT $start_from, $limit";
            $result = mysqli_query($conn, $sql);
            $noResult = true;

            while ($row = mysqli_fetch_assoc($result)) {
                $noResult = false;
                $thread_id = $row['thread_id'];
                $title = $row['thread_title'];
                $desc = $row['thread_desc'];
                $thread_time = date("M j, Y", strtotime($row['timestamp']));

                $thread_user_id = $row['thread_user_id'];
                $sql2 = "SELECT user_email FROM `users` WHERE sno='$thread_user_id'";
                $result2 = mysqli_query($conn, $sql2);
                $row2 = mysqli_fetch_assoc($result2);
                $email = $row2 ? $row2['user_email'] : "Unknown";

                $cleanName = explode('@', $email)[0];
                $avatar_url = "https://ui-avatars.com/api/?name=" . $cleanName . "&background=4f46e5&color=fff&size=128";

                echo '
                <div class="thread-card">
                    <div class="thread-avatar">
                        <img src="' . $avatar_url . '" alt="' . htmlspecialchars($cleanName) . '">
                    </div>
                    <div class="thread-body">
                        <a href="thread.php?threadid=' . $thread_id . '" class="thread-title-link">' . htmlspecialchars($title) . '</a>
                        <p class="thread-desc">' . htmlspecialchars(substr($desc, 0, 120)) . '...</p>
                        <div class="thread-meta">
                            <span class="thread-author-badge"><i class="bi bi-person-fill"></i> ' . htmlspecialchars($cleanName) . '</span>
                            <span class="thread-time"><i class="bi bi-clock" style="margin-right:0.25rem;"></i>' . $thread_time . '</span>
                        </div>
                    </div>
                </div>';
            }

            if ($noResult && $page == 1) {
                echo '<div class="empty-threads">
                        <i class="bi bi-chat-square-dots"></i>
                        <h4 style="color:#64748b;font-size:1rem;">No Threads Found</h4>
                        <p style="font-size:0.8rem;">Be the first person to ask a question in this category.</p>
                      </div>';
            }
            ?>

            <?php
            $sql_count = "SELECT COUNT(*) as total FROM `threads` WHERE thread_cat_id=$id";
            $result_count = mysqli_query($conn, $sql_count);
            $row_count = mysqli_fetch_assoc($result_count);
            $total_records = $row_count['total'];
            $total_pages = ceil($total_records / $limit);

            if ($total_records > $limit) {
                echo '<div class="pagination-wrap">';
                if($page > 1){
                    echo '<a class="page-btn" href="threadlist.php?catid='.$id.'&page='.($page-1).'"><i class="bi bi-chevron-left"></i> Prev</a>';
                } else {
                    echo '<span class="page-btn disabled"><i class="bi bi-chevron-left"></i> Prev</span>';
                }
                for($i=1; $i<=$total_pages; $i++){
                    $active = ($i == $page) ? " active" : "";
                    echo '<a class="page-btn'.$active.'" href="threadlist.php?catid='.$id.'&page='.$i.'">'.$i.'</a>';
                }
                if($page < $total_pages){
                    echo '<a class="page-btn" href="threadlist.php?catid='.$id.'&page='.($page+1).'">Next <i class="bi bi-chevron-right"></i></a>';
                } else {
                    echo '<span class="page-btn disabled">Next <i class="bi bi-chevron-right"></i></span>';
                }
                echo '</div>';
            }
            ?>

            <div class="post-form-wrap">
                <h3>Can't find what you're looking for?</h3>
                <p>Start a new discussion and get help from the community.</p>

                <?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true): ?>
                    <form action="<?php echo $_SERVER["REQUEST_URI"]; ?>" method="post">
                        <label class="idiscuss-form-label">Problem Title</label>
                        <input type="text" class="idiscuss-input" name="title" placeholder="e.g., How to center a div in CSS?" required>
                        <p class="idiscuss-help">Keep it short and descriptive.</p>
                        <input type="hidden" name="sno" value="<?php echo $_SESSION["id"]; ?>">
                        <label class="idiscuss-form-label">Details</label>
                        <textarea class="idiscuss-input" name="desc" rows="5" placeholder="Describe your problem in detail..." required style="resize:vertical;"></textarea>
                        <button type="submit" class="btn-post">Post Question</button>
                    </form>
                <?php else: ?>
                    <div class="login-cta">
                        <p>You need to be logged in to post a question.</p>
                        <button class="btn-login-cta" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right" style="margin-right:0.4rem;"></i>Login to Post
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="sidebar">
            <div class="sidebar-card">
                <div class="sidebar-card-header">
                    <i class="bi bi-shield-check"></i> Community Guidelines
                </div>
                <div class="sidebar-card-body">
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> Respect other members.</div>
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> Keep content relevant.</div>
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> No spam or advertising.</div>
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> Report inappropriate content.</div>
                </div>
            </div>
            <div class="sidebar-promo">
                <i class="bi bi-stars"></i>
                <h5>Go Premium?</h5>
                <p>Just kidding! This forum is free and open source.</p>
            </div>
        </aside>
    </div>

    <?php include "partials/_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
