<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("User not found");
}

$id = (int) $_GET['id'];
$current_user = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$user) {
    die("User not found");
}

/* Own profile -> just go to profile.php */
if ($current_user == $id) {
    header("Location: profile.php");
    exit();
}

/* Friendship status between viewer and this user */
$is_friend = false;
$friendRow = null;

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM friends
     WHERE (sender_id = ? AND receiver_id = ?)
        OR (sender_id = ? AND receiver_id = ?)"
);
mysqli_stmt_bind_param($stmt, "iiii", $current_user, $id, $id, $current_user);
mysqli_stmt_execute($stmt);
$check = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($check) > 0) {
    $friendRow = mysqli_fetch_assoc($check);
    if ($friendRow['status'] == 'accepted') {
        $is_friend = true;
    }
}
mysqli_stmt_close($stmt);

/* Counts for this user's profile header */

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS cnt FROM friends
     WHERE (sender_id = ? OR receiver_id = ?) AND status = 'accepted'"
);
mysqli_stmt_bind_param($stmt, "ii", $id, $id);
mysqli_stmt_execute($stmt);
$friendsCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM posts WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$postCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS cnt FROM posts
     WHERE user_id = ? AND image IS NOT NULL AND image != ''"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$photoCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/user_profile.css">

</head>

<body>

    <?php include("navbar.php"); ?>

    <div class="container">

        <!--
            PROFILE HEADER
    -->

        <div class="profile-section">

            <div class="cover">
                <?php
                if (!empty($user['cover_photo'])) {
                ?>
                    <img src="uploads/<?php echo htmlspecialchars($user['cover_photo']); ?>">
                <?php
                } else {
                ?>
                    <img src="uploads/default-cover.jpg">
                <?php
                }
                ?>
            </div>

            <div class="profile-content">

                <img
                    src="uploads/<?php echo htmlspecialchars(!empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png'); ?>"
                    class="profile-pic"
                    alt="Profile Picture">

                <div class="profile-name">
                    <?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?>
                </div>

                <div class="profile-stats">

                    <div>
                        <strong><?php echo (int) $friendsCount; ?></strong>
                        <span>Friends</span>
                    </div>

                    <div>
                        <strong><?php echo (int) $postCount; ?></strong>
                        <span>Posts</span>
                    </div>

                    <div>
                        <strong><?php echo (int) $photoCount; ?></strong>
                        <span>Photos</span>
                    </div>

                </div>

                <div class="profile-action">

                    <?php

                    if ($friendRow === null) {

                    ?>
                        <a href="send_request.php?id=<?php echo $id; ?>">
                            <button><i class="fa-solid fa-user-plus"></i> Add Friend</button>
                        </a>
                        <?php

                    } elseif ($friendRow['status'] == 'pending') {

                        if ($friendRow['receiver_id'] == $current_user) {

                        ?>
                            <a href="accept_request.php?id=<?php echo $friendRow['id']; ?>">
                                <button><i class="fa-solid fa-check"></i> Accept Request</button>
                            </a>
                        <?php

                        } else {

                        ?>
                            <button disabled><i class="fa-solid fa-clock"></i> Request Sent</button>
                        <?php

                        }
                    } elseif ($friendRow['status'] == 'accepted') {

                        ?>
                        <a
                            href="unfriend.php?id=<?php echo $friendRow['id']; ?>"
                            onclick="return confirm('Are you sure you want to unfriend this user?');">
                            <button class="secondary"><i class="fa-solid fa-user-xmark"></i> Unfriend</button>
                        </a>
                    <?php

                    }

                    ?>

                </div>

            </div>

        </div>

        <!-- 
            MAIN LAYOUT
  -->

        <div class="profile-layout">

            <!-- LEFT -->

            <div class="left-column">

                <!-- ABOUT -->

                <div class="box">

                    <h3>About</h3>

                   

                    <p>
                        <strong>Gender:</strong>
                        <?php echo htmlspecialchars($user['gender']); ?>
                    </p>

                    <p>
                        <strong>Date of Birth:</strong>
                        <?php echo htmlspecialchars($user['dob']); ?>
                    </p>

                    <?php if (!empty($user['city'])) { ?>
                        <p>
                            <strong>City:</strong>
                            <?php echo htmlspecialchars($user['city']); ?>
                        </p>
                    <?php } ?>

                    <?php if (!empty($user['education'])) { ?>
                        <p>
                            <strong>Education:</strong>
                            <?php echo htmlspecialchars($user['education']); ?>
                        </p>
                    <?php } ?>

                    <?php if (!empty($user['workplace'])) { ?>
                        <p>
                            <strong>Workplace:</strong>
                            <?php echo htmlspecialchars($user['workplace']); ?>
                        </p>
                    <?php } ?>

                    <?php if (!empty($user['bio'])) { ?>
                        <p>
                            <strong>Bio:</strong>
                            <?php echo htmlspecialchars($user['bio']); ?>
                        </p>
                    <?php } ?>

                </div>

                <!-- FRIENDS -->

                <div class="box">

                    <h3>Friends</h3>

                    <?php

                    $stmt = mysqli_prepare(
                        $conn,
                        "SELECT users.*
                         FROM friends
                         JOIN users
                         ON users.id = CASE
                            WHEN friends.sender_id = ? THEN friends.receiver_id
                            ELSE friends.sender_id
                         END
                         WHERE (friends.sender_id = ? OR friends.receiver_id = ?)
                         AND friends.status = 'accepted'
                         LIMIT 6"
                    );
                    mysqli_stmt_bind_param($stmt, "iii", $id, $id, $id);
                    mysqli_stmt_execute($stmt);
                    $friends = mysqli_stmt_get_result($stmt);

                    if (mysqli_num_rows($friends) > 0) {

                        while ($friend = mysqli_fetch_assoc($friends)) {

                    ?>

                            <div class="friend-row">

                                <img src="uploads/<?php echo htmlspecialchars(!empty($friend['profile_pic']) ? $friend['profile_pic'] : 'default.png'); ?>">

                                <a href="user_profile.php?id=<?php echo (int) $friend['id']; ?>">
                                    <?php echo htmlspecialchars($friend['first_name'] . " " . $friend['last_name']); ?>
                                </a>

                            </div>

                    <?php

                        }
                    } else {

                        echo '<p class="empty-note">No friends yet.</p>';
                    }

                    mysqli_stmt_close($stmt);

                    ?>

                </div>

            </div>
            <!-- END LEFT COLUMN -->

            <!-- RIGHT -->

            <div class="right-column">

                <?php if (!$is_friend) { ?>

                    <div class="post">

                        <div class="private-note">

                            <i class="fa-solid fa-lock"></i>
                            <h3>Private Profile</h3>
                            <p>Only friends can view this user's posts.</p>

                        </div>

                    </div>

                    <?php } else {

                    $stmt = mysqli_prepare(
                        $conn,
                        "SELECT * FROM posts WHERE user_id = ? ORDER BY id DESC"
                    );
                    mysqli_stmt_bind_param($stmt, "i", $id);
                    mysqli_stmt_execute($stmt);
                    $posts = mysqli_stmt_get_result($stmt);

                    if (mysqli_num_rows($posts) > 0) {

                        while ($post = mysqli_fetch_assoc($posts)) {

                            $likeStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM likes WHERE post_id = ?");
                            mysqli_stmt_bind_param($likeStmt, "i", $post['id']);
                            mysqli_stmt_execute($likeStmt);
                            $like_count = mysqli_fetch_assoc(mysqli_stmt_get_result($likeStmt))['cnt'];
                            mysqli_stmt_close($likeStmt);

                            $likedStmt = mysqli_prepare(
                                $conn,
                                "SELECT * FROM likes WHERE user_id = ? AND post_id = ?"
                            );
                            mysqli_stmt_bind_param($likedStmt, "ii", $current_user, $post['id']);
                            mysqli_stmt_execute($likedStmt);
                            $already_liked = mysqli_num_rows(mysqli_stmt_get_result($likedStmt)) > 0;
                            mysqli_stmt_close($likedStmt);

                            $commentStmt = mysqli_prepare(
                                $conn,
                                "SELECT comments.*, users.first_name, users.last_name, users.profile_pic,
                                        COUNT(comment_likes.id) AS like_count,
                                        MAX(CASE WHEN comment_likes.user_id = ? THEN 1 ELSE 0 END) AS liked_by_me
                                 FROM comments
                                 JOIN users ON comments.user_id = users.id
                                 LEFT JOIN comment_likes ON comment_likes.comment_id = comments.id
                                 WHERE comments.post_id = ?
                                 GROUP BY comments.id
                                 ORDER BY like_count DESC, comments.id DESC"
                            );
                            mysqli_stmt_bind_param($commentStmt, "ii", $current_user, $post['id']);
                            mysqli_stmt_execute($commentStmt);
                            $commentsResult = mysqli_stmt_get_result($commentStmt);
                            $comment_count = mysqli_num_rows($commentsResult);

                    ?>

                            <div class="post" id="post-<?php echo (int) $post['id']; ?>">

                                <div class="post-header">

                                    <div class="avatar-ring">
                                        <img src="uploads/<?php echo htmlspecialchars(!empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png'); ?>">
                                    </div>

                                    <div>

                                        <div class="post-user">
                                            <?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?>
                                        </div>

                                        <div class="post-date">

                                            <i class="fa-regular fa-clock"></i>

                                            <?php
                                            echo isset($post['created_at']) ? htmlspecialchars($post['created_at']) : date("d M Y");
                                            ?>

                                        </div>

                                    </div>

                                </div>

                                <div class="post-content">
                                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                                </div>
                                <?php if (!empty($post['image'])) { ?>
                                    <div class="post-image-wrap">
                                        <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="post-image">
                                    </div>
                                <?php } ?>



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

                                   <a class="like-action <?php echo $already_liked ? 'liked' : ''; ?>" href="like_post.php?id=<?php echo (int) $post['id']; ?>#post-<?php echo (int) $post['id']; ?>">
                                        <i class="fa-solid fa-heart"></i> <?php echo $already_liked ? "Liked" : "Like"; ?>
                                    </a>

                                    <a class="comment-action" href="#comment<?php echo (int) $post['id']; ?>">
                                        <i class="fa-solid fa-comment"></i> Comment
                                    </a>

                                </div>

                                <form class="comment-form" method="POST" action="comment.php" id="comment<?php echo (int) $post['id']; ?>">

                                    <input type="hidden" name="post_id" value="<?php echo (int) $post['id']; ?>">

                                    <input type="text" name="comment" placeholder="Write a comment..." required>

                                    <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>

                                </form>

                                <?php while ($comment = mysqli_fetch_assoc($commentsResult)) { ?>

                                    <div class="comment" id="comment-<?php echo (int) $comment['id']; ?>">

                                        <img src="uploads/<?php echo htmlspecialchars(!empty($comment['profile_pic']) ? $comment['profile_pic'] : 'default.png'); ?>">

                                        <div class="comment-bubble-wrap">

                                            <div class="comment-bubble">

                                                <div class="comment-name">
                                                    <?php echo htmlspecialchars($comment['first_name'] . " " . $comment['last_name']); ?>
                                                </div>

                                                <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>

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
                                                
                                                  <a  class="comment-delete-btn"
                                                    href="delete_comment.php?id=<?php echo (int) $comment['id']; ?>"
                                                    onclick="return confirm('Delete this comment?');">
                                                    Delete
                                                </a>
                                            <?php } ?>

                                        </div>

                                        </div>

                                    </div>

                                <?php }

                                mysqli_stmt_close($commentStmt);

                                ?>

                            </div>

                        <?php
                        }
                    } else {
                        ?>

                        <div class="post">

                            <div class="no-posts">

                                <i class="fa-regular fa-note-sticky"></i>
                                <div>This user hasn't shared any posts.</div>

                            </div>

                        </div>

                <?php
                    }

                    mysqli_stmt_close($stmt);
                } ?>

            </div>
            <!-- END RIGHT COLUMN -->

        </div>
        <!-- END PROFILE LAYOUT -->

    </div>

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