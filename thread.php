<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Discussion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .thread-hero {
            position: relative;
            padding: 4.5rem 1.5rem 7rem;
            overflow: hidden;
        }
        .thread-hero-radial {
            position: absolute; inset: 0;
            background: radial-gradient(ellipse 70% 80% at 50% 0%, rgba(79,70,229,0.35) 0%, transparent 70%);
            pointer-events: none;
        }
        .thread-hero-content { position: relative; z-index: 1; max-width: 760px; margin: 0 auto; }
        .thread-badge {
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
        .thread-hero h1 {
            font-size: clamp(1.6rem, 4vw, 2.6rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        .thread-meta-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.8rem;
            color: #64748b;
        }
        .thread-meta-row .author-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 9999px;
            padding: 0.3rem 0.8rem;
            color: #94a3b8;
            font-size: 0.78rem;
        }

        .main-wrap {
            max-width: 1200px;
            margin: -3rem auto 0;
            padding: 0 1.5rem 6rem;
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 2rem;
            position: relative;
            z-index: 2;
        }
        @media(max-width: 991px) { .main-wrap { grid-template-columns: 1fr; } .sidebar { display: none; } }

        .question-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .question-body {
            padding: 2rem;
            font-size: 0.95rem;
            color: #cbd5e1;
            line-height: 1.85;
        }
        .question-footer {
            padding: 0.85rem 2rem;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            color: #334155;
        }

        .comments-header {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .comments-header i { color: #4f46e5; }

        .comment-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 0.85rem;
            display: flex;
            gap: 1rem;
            transition: border-color 0.2s, transform 0.2s;
        }
        .comment-card:hover {
            border-color: rgba(79,70,229,0.3);
            transform: translateY(-2px);
        }
        .comment-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            font-size: 1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-transform: uppercase;
            flex-shrink: 0;
        }
        .comment-body { flex: 1; min-width: 0; }
        .comment-username { font-size: 0.875rem; font-weight: 700; color: #f1f5f9; margin-bottom: 0.2rem; }
        .comment-time { font-size: 0.72rem; color: #334155; }
        .comment-content { font-size: 0.85rem; color: #94a3b8; margin-top: 0.5rem; line-height: 1.7; }

        .empty-comments {
            text-align: center;
            padding: 3.5rem 1rem;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            color: #475569;
        }
        .empty-comments i { font-size: 3rem; opacity: 0.2; display: block; margin-bottom: 1rem; }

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

        .reply-card {
            margin-top: 2rem;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 2rem;
        }
        .reply-card h4 { font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 1.25rem; }
        .idiscuss-textarea {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 0.75rem 0.9rem;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
            resize: vertical;
        }
        .idiscuss-textarea:focus { border-color: #4f46e5; }
        .idiscuss-textarea::placeholder { color: #334155; }
        .btn-post-comment {
            background: #4f46e5;
            border: none;
            border-radius: 9999px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.6rem 1.75rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background 0.2s, transform 0.1s;
            float: right;
            margin-top: 0.75rem;
        }
        .btn-post-comment:hover { background: #4338ca; }
        .btn-post-comment:active { transform: scale(0.98); }
        .login-cta-box {
            text-align: center;
            padding: 2rem;
            background: rgba(255,255,255,0.02);
            border-radius: 10px;
        }
        .login-cta-box p { color: #475569; font-size: 0.85rem; margin-bottom: 1rem; }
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

        .success-toast {
            position: fixed;
            top: 1.25rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            color: #6ee7b7;
            border-radius: 10px;
            padding: 0.65rem 1.25rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            animation: toastIn 0.35s ease both;
        }
        @keyframes toastIn { from { opacity:0; transform: translate(-50%,-12px); } to { opacity:1; transform: translate(-50%,0); } }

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
        .sidebar-card-header i { color: #eab308; }
        .sidebar-card-body { padding: 1rem 1.1rem; }
        .guideline-item {
            display: flex; align-items: flex-start; gap: 0.6rem;
            font-size: 0.78rem; color: #64748b; margin-bottom: 0.75rem; line-height: 1.5;
        }
        .guideline-item:last-child { margin-bottom: 0; }
        .guideline-item i { color: #22c55e; font-size: 0.7rem; margin-top: 0.2rem; flex-shrink: 0; }
    </style>
</head>
<body>
    <?php include 'partials/_dbconnect.php'; ?>
    <?php include 'partials/_header.php'; ?>

    <?php
    $id = isset($_GET['threadid']) ? intval($_GET['threadid']) : 0;

    $sql = "SELECT * FROM `threads` WHERE thread_id=$id";
    $result = mysqli_query($conn, $sql);

    $title = "";
    $desc = "";
    $posted_by = "Unknown";

    if(mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_assoc($result)) {
            $title = $row['thread_title'];
            $desc = $row['thread_desc'];
            $thread_user_id = $row['thread_user_id'];

            $sql2 = "SELECT user_email FROM `users` WHERE sno='$thread_user_id'";
            $result2 = mysqli_query($conn, $sql2);
            $row2 = mysqli_fetch_assoc($result2);
            if ($row2) {
                $posted_by = explode('@', $row2['user_email'])[0];
            }
        }
    } else {
        echo '<div style="text-align:center;padding:5rem 1rem;color:#64748b;">
                <h3 style="color:#fff;">Thread not found.</h3>
                <a href="index.php" style="color:#4f46e5;">Go Home</a>
              </div>';
        include 'partials/_footer.php';
        exit();
    }
    ?>

    <?php
    $showAlert = false;
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $comment = $_POST['comment'];
        $comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');
        $user_id = isset($_POST['sno']) ? $_POST['sno'] : 0;

        if ($user_id > 0 && !empty(trim($comment))) {
            $sql = "INSERT INTO `comments` (`comment_content`, `thread_id`, `comment_by`, `comment_time`) 
                    VALUES ('$comment', '$id', '$user_id', current_timestamp())";
            $result = mysqli_query($conn, $sql);
            $showAlert = true;
        }
    }
    ?>

    <?php if ($showAlert): ?>
        <div class="success-toast" id="successToast">
            <i class="bi bi-check-circle-fill"></i> Your answer has been posted.
        </div>
        <script>setTimeout(() => { const t = document.getElementById('successToast'); if(t) t.style.opacity='0'; }, 3500);</script>
    <?php endif; ?>

    <div class="thread-hero">
        <div class="thread-hero-radial"></div>
        <div class="thread-hero-content">
            <span class="thread-badge">Discussion Thread</span>
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <div class="thread-meta-row">
                <span class="author-pill"><i class="bi bi-person-circle"></i> Asked by <strong style="color:#fff;"><?php echo ucfirst(htmlspecialchars($posted_by)); ?></strong></span>
            </div>
        </div>
    </div>

    <div class="main-wrap">
        <div class="main-col">
            <div class="question-card">
                <div class="question-body"><?php echo nl2br(htmlspecialchars($desc)); ?></div>
                <div class="question-footer">
                    <span><i class="bi bi-clock" style="margin-right:0.3rem;"></i>Original Post</span>
                    <span><i class="bi bi-reply" style="margin-right:0.3rem;"></i>Scroll down to reply</span>
                </div>
            </div>

            <h4 class="comments-header"><i class="bi bi-chat-dots-fill"></i> Community Comments</h4>

            <?php
            $comments_per_page = 5;
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $start_from = ($page - 1) * $comments_per_page;

            $sql = "SELECT * FROM `comments` WHERE thread_id=$id ORDER BY comment_time DESC LIMIT $start_from, $comments_per_page";
            $result = mysqli_query($conn, $sql);
            $noResult = true;

            $palette = ['#4f46e5','#7c3aed','#db2777','#dc2626','#ea580c','#16a34a','#0891b2','#0284c7'];

            while ($row = mysqli_fetch_assoc($result)) {
                $noResult = false;
                $content = $row['comment_content'];
                $time = date("M j, Y • g:i a", strtotime($row['comment_time']));
                $user_id = $row['comment_by'];

                $sql2 = "SELECT user_email FROM `users` WHERE sno='$user_id'";
                $result2 = mysqli_query($conn, $sql2);
                $row2 = mysqli_fetch_assoc($result2);
                $email = $row2 ? $row2['user_email'] : "Unknown";
                $username = explode('@', $email)[0];

                $bg_color = $palette[rand(0, count($palette)-1)];

                echo '
                <div class="comment-card">
                    <div class="comment-avatar" style="background:'.$bg_color.';">'.strtoupper(substr($username,0,1)).'</div>
                    <div class="comment-body">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                            <span class="comment-username">'.ucfirst(htmlspecialchars($username)).'</span>
                            <span class="comment-time">'.htmlspecialchars($time).'</span>
                        </div>
                        <div class="comment-content">'.nl2br(htmlspecialchars($content)).'</div>
                    </div>
                </div>';
            }

            if ($noResult && $page == 1) {
                echo '<div class="empty-comments">
                        <i class="bi bi-chat-square-text"></i>
                        <h4 style="color:#64748b;font-size:1rem;">No Comments Yet</h4>
                        <p style="font-size:0.8rem;">Be the first one to post a reply.</p>
                      </div>';
            }
            ?>

            <?php
            $sql_count = "SELECT COUNT(*) as total FROM `comments` WHERE thread_id=$id";
            $result_count = mysqli_query($conn, $sql_count);
            $row_count = mysqli_fetch_assoc($result_count);
            $total_records = $row_count['total'];
            $total_pages = ceil($total_records / $comments_per_page);

            if ($total_records > $comments_per_page) {
                echo '<div class="pagination-wrap">';
                if($page > 1){
                    echo '<a class="page-btn" href="thread.php?threadid='.$id.'&page='.($page-1).'">Prev</a>';
                } else {
                    echo '<span class="page-btn disabled">Prev</span>';
                }
                for($i=1; $i<=$total_pages; $i++){
                    $active = ($i == $page) ? " active" : "";
                    echo '<a class="page-btn'.$active.'" href="thread.php?threadid='.$id.'&page='.$i.'">'.$i.'</a>';
                }
                if($page < $total_pages){
                    echo '<a class="page-btn" href="thread.php?threadid='.$id.'&page='.($page+1).'">Next</a>';
                } else {
                    echo '<span class="page-btn disabled">Next</span>';
                }
                echo '</div>';
            }
            ?>

            <div class="reply-card">
                <h4>Post Your Comment</h4>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
                    <form action="<?php echo $_SERVER["REQUEST_URI"]; ?>" method="post">
                        <textarea class="idiscuss-textarea" id="comment" name="comment" rows="5" placeholder="Type your solution or comment here..." required></textarea>
                        <input type="hidden" name="sno" value="<?php echo $_SESSION["id"]; ?>">
                        <button type="submit" class="btn-post-comment">
                            <i class="bi bi-send-fill"></i> Post Comment
                        </button>
                        <div style="clear:both;"></div>
                    </form>
                <?php else: ?>
                    <div class="login-cta-box">
                        <p>You need to be logged in to participate in this discussion.</p>
                        <button class="btn-login-cta" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right" style="margin-right:0.4rem;"></i>Login to Post
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="sidebar">
            <div class="sidebar-card">
                <div class="sidebar-card-header"><i class="bi bi-lightbulb-fill"></i> Guidelines</div>
                <div class="sidebar-card-body">
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> Be specific and clear.</div>
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> Provide code snippets.</div>
                    <div class="guideline-item"><i class="bi bi-check-circle-fill"></i> Be polite and respectful.</div>
                </div>
            </div>
        </aside>
    </div>

    <?php include 'partials/_footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
