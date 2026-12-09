<?php

session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* CSRF token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

/* User */

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    // user_id in session no longer exists in DB
    session_destroy();
    header("Location: login.php");
    exit();
}

/* Create Post */
if (isset($_POST['create_post'])) {

    // CSRF check
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Invalid request.");
    }

    $content = trim($_POST['content']);
    $image = "";

    if (!empty($_FILES['post_image']['name']) && $_FILES['post_image']['error'] === UPLOAD_ERR_OK) {

        $tmpName = $_FILES['post_image']['tmp_name'];

        $extension = strtolower(pathinfo(
            $_FILES['post_image']['name'],
            PATHINFO_EXTENSION
        ));

        $allowed = array("jpg", "jpeg", "png", "gif", "webp");
        $maxSize = 5 * 1024 * 1024; // 5MB

        // Verify it's a real image, not just a renamed file
        $imageInfo = @getimagesize($tmpName);

        if (
            in_array($extension, $allowed) &&
            $imageInfo !== false &&
            $_FILES['post_image']['size'] <= $maxSize
        ) {

            $image = bin2hex(random_bytes(8)) . "." . $extension;

            $uploadDir = "uploads/";
            $destination = $uploadDir . $image;

            if (!move_uploaded_file($tmpName, $destination)) {
                $image = ""; // upload failed, don't store a bad filename
            }
        }
    }

    if ($content != "" || $image != "") {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $content, $image);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: profile.php");
        exit();
    }
}

/* Counts */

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
    "SELECT COUNT(*) AS cnt FROM posts
     WHERE user_id = ? AND image IS NOT NULL AND image != ''"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$photoCount = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/profile.css">

</head>

<body>
     <?php include("navbar.php"); ?>
    <div class="container">

        <!--
            PROFILE HEADER -->

        <div class="profile-section">

            <!-- Cover Photo -->

            <div class="cover">

                <?php
                if (!empty($user['cover_photo'])) {
                ?>

                    <img
                        src="uploads/<?php echo htmlspecialchars($user['cover_photo']); ?>">

                <?php
                } else {
                ?>

                    <img
                        src="uploads/default-cover.jpg">

                <?php
                }
                ?>

                <a
                    href="upload_cover.php"
                    class="cover-edit">

                    <i class="fa-solid fa-camera"></i> Change Cover

                </a>

            </div>

            <!-- Profile -->

            <div class="profile-content">

                <img
                    src="uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>"
                    class="profile-pic"
                    id="profilePic">

                <div class="profile-name">

                    <?php
                    echo htmlspecialchars($user['first_name'] . " " . $user['last_name']);
                    ?>

                </div>

                <!-- Statistics -->

                <div class="profile-stats">

                    <div>

                        <strong>

                            <?php
                            echo (int) $friendsCount;
                            ?>

                        </strong>

                        Friends

                    </div>

                    <div>

                        <strong>

                            <?php
                            echo (int) $postCount;
                            ?>

                        </strong>

                        Posts

                    </div>

                    <div>

                        <strong>

                            <?php
                            echo (int) $photoCount;
                            ?>

                        </strong>

                        Photos

                    </div>

                </div>

                <a
                    href="edit_profile.php"
                    class="edit-btn">

                    Edit Profile

                </a>

            </div>

        </div>

        <!--
            MAIN LAYOUT
     -->

        <div class="profile-layout">

            <!-- LEFT -->

            <div class="left-column">


                <!-- 
        ABOUT
 -->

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

                <!--
        FRIENDS
 -->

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
                    mysqli_stmt_bind_param($stmt, "iii", $user_id, $user_id, $user_id);
                    mysqli_stmt_execute($stmt);
                    $friends = mysqli_stmt_get_result($stmt);

                    if (mysqli_num_rows($friends) > 0) {

                        while ($friend = mysqli_fetch_assoc($friends)) {

                    ?>

                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:15px;">

                                <img
                                    src="uploads/<?php echo htmlspecialchars($friend['profile_pic']); ?>"
                                    style="width:45px;height:45px;border-radius:50%;object-fit:cover;">

                                <a
                                    href="user_profile.php?id=<?php echo (int) $friend['id']; ?>"
                                    style="text-decoration:none;color:#333;font-weight:bold;">

                                    <?php
                                    echo htmlspecialchars(
                                        $friend['first_name'] . " " . $friend['last_name']
                                    );
                                    ?>

                                </a>

                            </div>

                    <?php

                        }
                    } else {

                        echo "<p>No friends yet.</p>";
                    }

                    mysqli_stmt_close($stmt);

                    ?>

                </div>

                <!--
        PHOTOS
-->
                <div class="box">

                    <h3>Photos</h3>

                    <div class="photo-grid">

                        <?php

                        $stmt = mysqli_prepare(
                            $conn,
                            "SELECT image FROM posts
                             WHERE user_id = ? AND image IS NOT NULL AND image != ''
                             ORDER BY id DESC
                             LIMIT 9"
                        );
                        mysqli_stmt_bind_param($stmt, "i", $user_id);
                        mysqli_stmt_execute($stmt);
                        $photos = mysqli_stmt_get_result($stmt);

                        if (mysqli_num_rows($photos) > 0) {

                            while ($photo = mysqli_fetch_assoc($photos)) {

                        ?>

                                <div class="photo-item">

                                    <img
                                        src="uploads/<?php echo htmlspecialchars($photo['image']); ?>"
                                        alt="">

                                </div>

                        <?php

                            }
                        } else {

                            echo "<p>No photos uploaded.</p>";
                        }

                        mysqli_stmt_close($stmt);

                        ?>

                    </div>

                </div>

            </div>
            <!-- END LEFT COLUMN -->

            <!--
        RIGHT COLUMN STARTS
-->

            <div class="right-column">

                <!-- 
        CREATE POST
 -->

                <div class="post-form">

                    <form
                        method="POST"
                        enctype="multipart/form-data">

                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                        <div class="post-form-top">

                            <img
                                src="uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>">

                            <textarea
                                name="content"
                                placeholder="What's on your mind, <?php echo htmlspecialchars($user['first_name']); ?>?"
                                required></textarea>

                        </div>

                        <div class="post-form-attach">

                            <label for="post_image" class="attach-btn">
                                <i class="fa-solid fa-image"></i> Add Photo
                            </label>

                            <span class="attach-filename" id="attachFilename">No image selected</span>

                            <input
                                type="file"
                                name="post_image"
                                id="post_image"
                                accept="image/*"
                                hidden>

                        </div>

                        <hr>

                        <button
                            type="submit"
                            name="create_post">

                            <i class="fa-solid fa-paper-plane"></i> Post

                        </button>

                    </form>
                </div>



                <div class="posts">
                    <?php

                    $stmt = mysqli_prepare(
                        $conn,
                        "SELECT * FROM posts WHERE user_id = ? ORDER BY id DESC"
                    );
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $posts = mysqli_stmt_get_result($stmt);
                    $totalPosts = mysqli_num_rows($posts);

                    while ($post = mysqli_fetch_assoc($posts)) {

                        /* Likes */

                        $likeStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM likes WHERE post_id = ?");
                        mysqli_stmt_bind_param($likeStmt, "i", $post['id']);
                        mysqli_stmt_execute($likeStmt);
                        $like_count = mysqli_fetch_assoc(mysqli_stmt_get_result($likeStmt))['cnt'];
                        mysqli_stmt_close($likeStmt);
                        
                        $likedStmt = mysqli_prepare($conn, "SELECT * FROM likes WHERE user_id = ? AND post_id = ?");
                        mysqli_stmt_bind_param($likedStmt, "ii", $user_id, $post['id']);
                        mysqli_stmt_execute($likedStmt);
                        $already_liked = mysqli_num_rows(mysqli_stmt_get_result($likedStmt)) > 0;
                        mysqli_stmt_close($likedStmt);
                        /* Comments (fetched once, used for both count and listing) */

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
                        mysqli_stmt_bind_param($commentStmt, "ii", $user_id, $post['id']);
                        mysqli_stmt_execute($commentStmt);
                        $commentsResult = mysqli_stmt_get_result($commentStmt);
                        $comment_count = mysqli_num_rows($commentsResult);

                    ?>

                        <div class="post" id="post-<?php echo (int) $post['id']; ?>">

                            <div class="post-header">

                                <div class="avatar-ring">
                                    <img
                                        src="uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>">
                                </div>

                                <div>

                                    <div class="post-user">

                                        <?php
                                        echo htmlspecialchars(
                                            $user['first_name'] . " " . $user['last_name']
                                        );
                                        ?>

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


                            <div class="post-stats">

                                <button
                                    type="button"
                                    class="stat-pill likes-trigger"
                                    onclick="showLikers(<?php echo (int) $post['id']; ?>)">
                                    <span class="stat-icon like-icon"><i class="fa-solid fa-heart"></i></span>
                                    <?php echo (int) $like_count; ?> <?php echo $like_count == 1 ? "Like" : "Likes"; ?>
                                </button>

                                <span class="stat-pill">
                                    <span class="stat-icon comment-icon"><i class="fa-solid fa-comment"></i></span>
                                    <?php echo (int) $comment_count; ?> <?php echo $comment_count == 1 ? "Comment" : "Comments"; ?>
                                </span>

                            </div>

                            <div class="post-actions">

                               <a class="like-action <?php echo $already_liked ? 'liked' : ''; ?>" href="like_post.php?id=<?php echo (int) $post['id']; ?>&csrf_token=<?php echo urlencode($csrf_token); ?>#post-<?php echo (int) $post['id']; ?>">

                                    <i class="fa-solid fa-heart"></i> <?php echo $already_liked ? 'Liked' : 'Like'; ?>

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
                                    name="csrf_token"
                                    value="<?php echo htmlspecialchars($csrf_token); ?>">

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

                            while ($comment = mysqli_fetch_assoc($commentsResult)) {

                            ?>

                                <div class="comment" id="comment-<?php echo (int) $comment['id']; ?>">

                                    <img
                                        src="uploads/<?php echo htmlspecialchars($comment['profile_pic']); ?>">

                                    <div class="comment-bubble-wrap">

                                        <div class="comment-bubble">

                                            <div class="comment-name">

                                                <?php
                                                echo htmlspecialchars(
                                                    $comment['first_name'] . " " . $comment['last_name']
                                                );
                                                ?>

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

                            <a
                                class="delete-btn"
                                href="delete_post.php?id=<?php echo (int) $post['id']; ?>&csrf_token=<?php echo urlencode($csrf_token); ?>"
                                onclick="return confirm('Delete this post?');">

                                <i class="fa-solid fa-trash"></i> Delete Post

                            </a>

                        </div>


                    <?php

                    }

                    mysqli_stmt_close($stmt);

                    if ($totalPosts == 0) {

                    ?>

                        <div class="post">

                            <div class="no-posts">

                                <i class="fa-regular fa-note-sticky"></i>

                                <div>You haven't posted anything yet.</div>

                            </div>

                        </div>

                    <?php

                    }

                    ?>

                </div>

                <!-- END POSTS -->

            </div>

            <!-- END RIGHT COLUMN -->

        </div>

        <!-- END PROFILE LAYOUT -->

        <!-- 
        PROFILE PICTURE MODAL
-->

        <div class="modal" id="profileModal">

            <div class="modal-content">

                <span class="close" id="closeProfile">&times;</span>

                <h2>Change Profile Picture</h2>

                <form
                    action="upload.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($csrf_token); ?>">

                    <input
                        type="file"
                        name="profile_pic"
                        required>

                    <br><br>

                    <button type="submit">

                        Upload

                    </button>

                </form>

            </div>

        </div>

        <!-- 
        COVER PHOTO MODAL
-->

        <div class="modal" id="coverModal">

            <div class="modal-content">

                <span class="close" id="closeCover">&times;</span>

                <h2>Change Cover Photo</h2>

                <form
                    action="upload_cover.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($csrf_token); ?>">

                    <input
                        type="file"
                        name="cover_photo"
                        required>

                    <br><br>

                    <button type="submit">

                        Upload

                    </button>

                </form>

            </div>

        </div>

        <!-- 
        LIKERS MODAL ("Liked by" list)
-->

        <div class="modal" id="likersModal">

            <div class="modal-content likers-modal-content">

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

            /* Post image attach filename preview */

            const postImageInput = document.getElementById("post_image");
            const attachFilename = document.getElementById("attachFilename");

            if (postImageInput) {
                postImageInput.onchange = function() {
                    if (postImageInput.files && postImageInput.files.length > 0) {
                        attachFilename.textContent = postImageInput.files[0].name;
                    } else {
                        attachFilename.textContent = "No image selected";
                    }
                }
            }

            /* Profile Picture */

            const profileModal = document.getElementById("profileModal");

            const profilePic = document.getElementById("profilePic");

            const closeProfile = document.getElementById("closeProfile");

            profilePic.onclick = function() {

                profileModal.style.display = "flex";

            }

            closeProfile.onclick = function() {

                profileModal.style.display = "none";

            }

            /* Cover */

            const coverModal = document.getElementById("coverModal");

            const coverBtn = document.querySelector(".cover-edit");

            const closeCover = document.getElementById("closeCover");

            coverBtn.onclick = function(e) {

                e.preventDefault();

                coverModal.style.display = "flex";

            }

            closeCover.onclick = function() {

                coverModal.style.display = "none";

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

            /* Close outside */

            window.onclick = function(event) {

                if (event.target == profileModal) {

                    profileModal.style.display = "none";

                }

                if (event.target == coverModal) {

                    coverModal.style.display = "none";

                }

                if (event.target == likersModal) {

                    likersModal.style.display = "none";

                }

            }
        </script>

    </div>

</body>

</html>