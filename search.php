<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results - iDiscuss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .search-hero {
            padding: 3.5rem 1.5rem 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .search-hero-inner { max-width: 760px; margin: 0 auto; }
        .search-hero h2 {
            font-size: clamp(1.4rem, 3vw, 2rem);
            font-weight: 700;
            color: #fff;
            margin-bottom: 1.25rem;
        }
        .search-hero h2 span { color: #818cf8; }
        .search-bar {
            display: flex;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            overflow: hidden;
            max-width: 540px;
            transition: border-color 0.2s;
        }
        .search-bar:focus-within { border-color: #4f46e5; }
        .search-bar input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            padding: 0.75rem 1rem;
        }
        .search-bar input::placeholder { color: #475569; }
        .search-bar button {
            background: #4f46e5;
            border: none;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0 1.25rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-bar button:hover { background: #4338ca; }

        .results-wrap {
            max-width: 760px;
            margin: 2.5rem auto;
            padding: 0 1.5rem 5rem;
        }

        .result-section {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .result-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #4f46e5;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            margin-bottom: 1.25rem;
        }

        .result-item { margin-bottom: 1.25rem; padding-bottom: 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .result-item:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
        .result-item h5 { font-size: 0.95rem; font-weight: 700; margin-bottom: 0.35rem; }
        .result-item h5 a { color: #f1f5f9; text-decoration: none; transition: color 0.2s; }
        .result-item h5 a:hover { color: #818cf8; }
        .result-item p { font-size: 0.8rem; color: #475569; margin: 0; line-height: 1.6; }
        .result-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 9999px;
            padding: 0.25rem 0.75rem;
            margin-top: 0.6rem;
            transition: color 0.2s, border-color 0.2s;
        }
        .result-link:hover { color: #818cf8; border-color: rgba(79,70,229,0.4); }
        .highlight-text {
            color: #818cf8;
            font-weight: 700;
            background-color: rgba(79,70,229,0.1);
            border-radius: 3px;
            padding: 0 2px;
        }
        .comment-quote {
            background: rgba(255,255,255,0.03);
            border-left: 2px solid #4f46e5;
            border-radius: 0 8px 8px 0;
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
            color: #64748b;
            font-style: italic;
            margin-bottom: 0.6rem;
        }
        .comment-source {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
        }
        .comment-source-label { color: #334155; }
        .comment-source-label strong { color: #64748b; }

        .no-results {
            text-align: center;
            padding: 5rem 1rem;
            color: #475569;
        }
        .no-results i { font-size: 3.5rem; opacity: 0.2; display: block; margin-bottom: 1.25rem; }
        .no-results h3 { color: #64748b; font-size: 1.25rem; margin-bottom: 0.5rem; }
        .no-results p { font-size: 0.85rem; }
        .no-results ul { list-style: none; padding: 0; margin-top: 0.5rem; color: #475569; font-size: 0.82rem; }

        .empty-query {
            background: rgba(234,179,8,0.08);
            border: 1px solid rgba(234,179,8,0.2);
            color: #fbbf24;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <?php include "partials/_header.php"; ?>
    <?php include "partials/_dbconnect.php"; ?>

    <?php
    function highlightText($text, $query) {
        if(trim($query) == '') return $text;
        $safe_query = preg_quote($query, '/');
        return preg_replace("/($safe_query)/i", '<span class="highlight-text">$1</span>', $text);
    }
    ?>

    <?php
    $query = isset($_GET["search"]) ? $_GET["search"] : "";
    $query_display = htmlspecialchars($query);
    $search = mysqli_real_escape_string($conn, $query);
    ?>

    <div class="search-hero">
        <div class="search-hero-inner">
            <h2>Search Results for <span>"<?php echo $query_display; ?>"</span></h2>
            <form action="search.php" method="get" class="search-bar">
                <input name="search" type="search" placeholder="Search again..." value="<?php echo $query_display; ?>">
                <button type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <div class="results-wrap">
        <?php
        $has_results = false;

        if(empty($search)){
            echo '<div class="empty-query"><i class="bi bi-exclamation-triangle-fill"></i> Please enter a search term.</div>';
        } else {

            $sql = "SELECT * FROM `categories` WHERE category_name LIKE '%$search%' OR category_description LIKE '%$search%'";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0){
                $has_results = true;
                echo '<div class="result-section">
                        <div class="result-section-title"><i class="bi bi-grid-fill"></i> Matching Categories</div>';
                while($row = mysqli_fetch_assoc($result)){
                    $catid = $row['category_id'];
                    $catname = htmlspecialchars($row['category_name']);
                    $catdesc = htmlspecialchars($row['category_description']);
                    echo '<div class="result-item">
                            <h5><a href="threadlist.php?catid='.$catid.'">'.highlightText($catname, $query_display).'</a></h5>
                            <p>'.highlightText(substr($catdesc, 0, 150), $query_display).'...</p>
                          </div>';
                }
                echo '</div>';
            }

            $sql = "SELECT * FROM `threads` WHERE thread_title LIKE '%$search%' OR thread_desc LIKE '%$search%'";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0){
                $has_results = true;
                echo '<div class="result-section">
                        <div class="result-section-title"><i class="bi bi-question-circle-fill"></i> Discussions</div>';
                while($row = mysqli_fetch_assoc($result)){
                    $thread_id = $row['thread_id'];
                    $title = htmlspecialchars($row['thread_title']);
                    $desc_clean = strip_tags($row['thread_desc']);
                    $desc_safe = htmlspecialchars(substr($desc_clean, 0, 200));
                    $url = "thread.php?threadid=".$thread_id;
                    echo '<div class="result-item">
                            <h5><a href="'.$url.'">'.highlightText($title, $query_display).'</a></h5>
                            <p>'.highlightText($desc_safe, $query_display).'...</p>
                            <a href="'.$url.'" class="result-link">View Thread <i class="bi bi-arrow-right" style="font-size:0.65rem;"></i></a>
                          </div>';
                }
                echo '</div>';
            }

            $sql = "SELECT comments.*, threads.thread_title 
                    FROM `comments` 
                    JOIN `threads` ON comments.thread_id = threads.thread_id
                    WHERE comment_content LIKE '%$search%'";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0){
                $has_results = true;
                echo '<div class="result-section">
                        <div class="result-section-title"><i class="bi bi-chat-text-fill"></i> Related Comments</div>';
                while($row = mysqli_fetch_assoc($result)){
                    $thread_id = $row['thread_id'];
                    $content_clean = strip_tags($row['comment_content']);
                    $content_safe = htmlspecialchars(substr($content_clean, 0, 250));
                    $parent_title = htmlspecialchars($row['thread_title']);
                    $url = "thread.php?threadid=".$thread_id;
                    echo '<div class="result-item">
                            <div class="comment-quote">'.highlightText($content_safe, $query_display).'...</div>
                            <div class="comment-source">
                                <span class="comment-source-label">in <strong>'.$parent_title.'</strong></span>
                                <a href="'.$url.'" class="result-link">View Discussion <i class="bi bi-arrow-right" style="font-size:0.65rem;"></i></a>
                            </div>
                          </div>';
                }
                echo '</div>';
            }

            if(!$has_results){
                echo '<div class="no-results">
                        <i class="bi bi-search"></i>
                        <h3>No Results Found</h3>
                        <p>We couldn\'t find any matches for "'.$query_display.'".</p>
                        <ul>
                            <li>Check your spelling.</li>
                            <li>Try using broader terms (e.g., "Python" instead of "py").</li>
                        </ul>
                      </div>';
            }
        }
        ?>
    </div>

    <?php include "partials/_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
