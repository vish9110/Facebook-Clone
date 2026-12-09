<?php

session_start();
include("config.php");


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include("navbar.php");

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

/*
Get all posts:
- My posts
- Friends' posts
*/

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        posts.*,
        users.first_name,
        users.last_name,
        users.profile_pic,
        MAX(CASE WHEN likes.user_id = ? THEN 1 ELSE 0 END) AS liked_by_me

     FROM posts

     JOIN users
     ON posts.user_id = users.id

     LEFT JOIN likes
     ON likes.post_id = posts.id

     WHERE

     posts.user_id = ?

     OR

     posts.user_id IN
     (
        SELECT
        CASE

            WHEN sender_id = ?
            THEN receiver_id

            ELSE sender_id

        END

        FROM friends

        WHERE
        (
            sender_id = ?
            OR receiver_id = ?
        )

        AND status = 'accepted'
     )

     GROUP BY posts.id

     ORDER BY posts.id DESC"
);
mysqli_stmt_bind_param($stmt, "iiiii", $user_id, $user_id, $user_id, $user_id, $user_id);
mysqli_stmt_execute($stmt);
$posts = mysqli_stmt_get_result($stmt);

/* Sidebar Counts */

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS cnt FROM friends
     WHERE (sender_id = ? OR receiver_id = ?) AND status = 'accepted'"
);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$friendsCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS cnt FROM posts WHERE user_id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$postCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS cnt FROM friends
     WHERE receiver_id = ? AND status = 'pending'"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$requestCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/home.css">

</head>

<body>

    <div class="main-layout">

        <!-- LEFT SIDEBAR -->

        <div class="left-sidebar">

            <div class="sidebar-card sidebar-profile">

                <img src="uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>">

                <h2>

                    <?php
                    echo htmlspecialchars($user['first_name'] . " " . $user['last_name']);
                    ?>

                </h2>

               

                <hr>

                <p><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($user['city']); ?></p>

                <p><i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($user['education']); ?></p>

                <p><i class="fa-solid fa-briefcase"></i> <?php echo htmlspecialchars($user['workplace']); ?></p>

            </div>

        </div>

        <!-- CENTER FEED -->

        <div class="feed">
            <?php

            $totalPosts = mysqli_num_rows($posts);

            while ($post = mysqli_fetch_assoc($posts)) {

            ?>

                <div class="post" id="post-<?php echo (int) $post['id']; ?>">

                    <div class="post-header">

                        <a href="user_profile.php?id=<?php echo (int) $post['user_id']; ?>" class="avatar-ring">

                            <img
                                src="uploads/<?php echo htmlspecialchars($post['profile_pic']); ?>"
                                alt="">

                        </a>

                        <div>

                            <div class="post-user">

                                <a href="user_profile.php?id=<?php echo (int) $post['user_id']; ?>">

                                    <?php
                                    echo htmlspecialchars($post['first_name'] . " " . $post['last_name']);
                                    ?>

                                </a>

                            </div>

                            <div class="post-date">

                                <i class="fa-regular fa-clock"></i>

                                <?php

                                if (isset($post['created_at'])) {
                                    echo htmlspecialchars($post['created_at']);
                                } else {
                                    echo date("d M Y");
                                }

                                ?>

                            </div>

                        </div>

                    </div>

                    <div class="post-content">

                        <?php
                        echo nl2br(htmlspecialchars($post['content']));
                        ?>

                    </div>

                    <?php

                    if (!empty($post['image'])) {

                    ?>

                        <div class="post-image-wrap">

                            <img
                                src="uploads/<?php echo htmlspecialchars($post['image']); ?>"
                                class="post-image">

                        </div>

                    <?php

                    }

                    ?>

                    <?php

                    $likeStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM likes WHERE post_id = ?");
                    mysqli_stmt_bind_param($likeStmt, "i", $post['id']);
                    mysqli_stmt_execute($likeStmt);
                    $like_count = mysqli_fetch_assoc(mysqli_stmt_get_result($likeStmt))['cnt'];
                    mysqli_stmt_close($likeStmt);

                    $commentCountStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM comments WHERE post_id = ?");
                    mysqli_stmt_bind_param($commentCountStmt, "i", $post['id']);
                    mysqli_stmt_execute($commentCountStmt);
                    $comment_count = mysqli_fetch_assoc(mysqli_stmt_get_result($commentCountStmt))['cnt'];
                    mysqli_stmt_close($commentCountStmt);

                    ?>

                    <div class="post-stats">

                        <button type="button" class="stat-pill likes-trigger" onclick="showLikers(<?php echo (int) $post['id']; ?>)">
                            <span class="stat-icon like-icon"><i class="fa-solid fa-heart"></i></span>
                            <?php echo (int) $like_count; ?> <?php echo $like_count == 1 ? "Like" : "Likes"; ?>
                        </button>

                        <span class="stat-pill">
                            <span class="stat-icon comment-icon"><i class="fa-solid fa-comment"></i></span>
                            <?php echo (int) $comment_count; ?> <?php echo $comment_count == 1 ? "Comment" : "Comments"; ?>
                        </span>

                    </div>

                    <div class="post-actions">

                      <a class="like-action <?php echo $post['liked_by_me'] ? 'liked' : ''; ?>" href="like_post.php?id=<?php echo (int) $post['id']; ?>#post-<?php echo (int) $post['id']; ?>">
    <i class="fa-solid fa-heart"></i> <?php echo $post['liked_by_me'] ? 'Liked' : 'Like'; ?>
</a>
                        <a class="comment-action" href="#comment<?php echo (int) $post['id']; ?>">

                            <i class="fa-solid fa-comment"></i> Comment

                        </a>

                    </div>

                    <form
                        class="comment-form"
                        method="POST"
                        action="comment.php"
                        id="comment<?php echo (int) $post['id']; ?>">

                        <input
                            type="hidden"
                            name="post_id"
                            value="<?php echo (int) $post['id']; ?>">

                        <input
                            type="text"
                            name="comment"
                            placeholder="Write a comment..."
                            required>

                        <button type="submit">

                            <i class="fa-solid fa-paper-plane"></i>

                        </button>

                    </form>

                    <?php

                    $commentStmt = mysqli_prepare(
                        $conn,
                        "SELECT
            comments.*,
            users.first_name,
            users.last_name,
            users.profile_pic,
            COUNT(comment_likes.id) AS like_count,
            MAX(CASE WHEN comment_likes.user_id = ? THEN 1 ELSE 0 END) AS liked_by_me

         FROM comments

         JOIN users
         ON comments.user_id = users.id

         LEFT JOIN comment_likes
         ON comment_likes.comment_id = comments.id

         WHERE comments.post_id = ?

         GROUP BY comments.id

         ORDER BY like_count DESC, comments.id DESC"
                    );
                    mysqli_stmt_bind_param($commentStmt, "ii", $user_id, $post['id']);
                    mysqli_stmt_execute($commentStmt);
                    $comments = mysqli_stmt_get_result($commentStmt);

                    while ($comment = mysqli_fetch_assoc($comments)) {

                    ?>

                        <div class="comment" id="comment-<?php echo (int) $comment['id']; ?>">

                            <a href="user_profile.php?id=<?php echo (int) $comment['user_id']; ?>">

                                <img
                                    src="uploads/<?php echo htmlspecialchars($comment['profile_pic']); ?>">

                            </a>

                            <div class="comment-bubble-wrap">

                                <div class="comment-bubble">

                                    <div class="comment-name">

                                        <a href="user_profile.php?id=<?php echo (int) $comment['user_id']; ?>">

                                            <?php
                                            echo htmlspecialchars(
                                                $comment['first_name'] . " " . $comment['last_name']
                                            );
                                            ?>

                                        </a>

                                    </div>

                                    <?php
                                    echo nl2br(htmlspecialchars($comment['comment']));
                                    ?>

                                </div>

                               <div class="comment-meta">

                                            <a class="comment-like-btn <?php echo $comment['liked_by_me'] ? 'liked' : ''; ?>" href="like_comment.php?id=<?php echo (int) $comment['id']; ?>">
                                                <?php echo $comment['liked_by_me'] ? 'Liked' : 'Like'; ?>
                                            </a>

                                            <?php if ($comment['like_count'] > 0) { ?>
                                                <span class="comment-like-count">
                                                    <i class="fa-solid fa-heart"></i> <?php echo (int) $comment['like_count']; ?>
                                                </span>
                                            <?php } ?>

                                            <?php if ($comment['user_id'] == $user_id) { ?>
                                                
                                                <a class="comment-delete-btn"
                                                    href="delete_comment.php?id=<?php echo (int) $comment['id']; ?>"
                                                    onclick="return confirm('Delete this comment?');">
                                                    Delete
                                                </a>
                                            <?php } ?>

                                        </div>

                            </div>

                        </div>


                    <?php

                    }

                    mysqli_stmt_close($commentStmt);

                    ?>

                </div>

            <?php

            }

            if ($totalPosts == 0) {

            ?>

                <div class="post">

                    <div class="no-posts">

                        <i class="fa-regular fa-note-sticky"></i>

                        <div>No posts to show.</div>

                    </div>

                </div>

            <?php

            }

            ?>

        </div>
        <!-- END FEED -->


        <!-- RIGHT SIDEBAR -->

        <div class="right-sidebar">

            <!-- Statistics -->

            <div class="sidebar-card">

                <h3>Your Statistics</h3>

                <div class="stat-row">
                    <span><span class="icon">👥</span>Friends</span>
                    <strong><?php echo (int) $friendsCount; ?></strong>
                </div>

                <div class="stat-row">
                    <span><span class="icon">📝</span>Posts</span>
                    <strong><?php echo (int) $postCount; ?></strong>
                </div>

                <div class="stat-row">
                    <span><span class="icon">🔔</span>Requests</span>
                    <strong><?php echo (int) $requestCount; ?></strong>
                </div>

            </div>

            <!-- Date -->

            <div class="sidebar-card">

                <h3>Today</h3>

                <div class="stat-row">
                    <span><i class="fa-regular fa-calendar" style="color:var(--accent);margin-right:8px;"></i><?php echo date("d M Y"); ?></span>
                    <strong><?php echo date("l"); ?></strong>
                </div>

            </div>

            <!-- Quote -->

            <div class="sidebar-card quote-card">

                <h3>Quote of the Day</h3>

                <p>

                    The expert in anything was once a beginner.

                </p>

            </div>

        </div>

    </div>
    <!-- END MAIN LAYOUT -->

    <!-- LIKERS MODAL ("Liked by" list) -->
    <div class="modal" id="likersModal">
        <div class="modal-content">
            <span class="close" id="closeLikers">&times;</span>
            <h2>Liked by</h2>
            <div id="likersList">
                <p class="likers-loading">Loading...</p>
            </div>
        </div>
    </div>

    <script>
        if (window.location.hash.startsWith("#post-") || window.location.hash.startsWith("#comment-")) {
    const target = document.querySelector(window.location.hash);
    if (target) {
        target.classList.add("highlight");
        setTimeout(() => target.classList.remove("highlight"), 2500);
    }
}
        /* Likers modal ("who liked this post") */

        const likersModal = document.getElementById("likersModal");
        const closeLikers = document.getElementById("closeLikers");
        const likersList = document.getElementById("likersList");

        function escapeHtml(str) {
            const div = document.createElement("div");
            div.textContent = str;
            return div.innerHTML;
        }

        function showLikers(postId) {

            likersList.innerHTML = '<p class="likers-loading">Loading...</p>';
            likersModal.style.display = "flex";

            fetch("get_post_likers.php?post_id=" + postId)
                .then(response => response.json())
                .then(data => {

                    if (data.likers && data.likers.length > 0) {

                        likersList.innerHTML = data.likers.map(function(u) {
                            return '<div class="liker-row">' +
                                '<img src="uploads/' + escapeHtml(u.profile_pic) + '">' +
                                '<a href="user_profile.php?id=' + encodeURIComponent(u.id) + '">' + escapeHtml(u.name) + '</a>' +
                                '</div>';
                        }).join("");

                    } else {

                        likersList.innerHTML = '<p class="likers-empty">No likes yet.</p>';

                    }

                })
                .catch(() => {
                    likersList.innerHTML = '<p class="likers-empty">Could not load likes.</p>';
                });
        }

        closeLikers.onclick = function() {
            likersModal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == likersModal) {
                likersModal.style.display = "none";
            }
        }
    </script>

</body>

</html>