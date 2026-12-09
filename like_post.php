<?php

session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$post_id = (int) $_GET['id'];

// Check if this user already liked the post
$stmt = mysqli_prepare(
    $conn,
    "SELECT id FROM likes WHERE user_id = ? AND post_id = ?"
);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $post_id);
mysqli_stmt_execute($stmt);
$check = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($check) > 0) {

    // Already liked -> unlike (delete the like)
    $existing = mysqli_fetch_assoc($check);

    $delete = mysqli_prepare($conn, "DELETE FROM likes WHERE id = ?");
    mysqli_stmt_bind_param($delete, "i", $existing['id']);
    mysqli_stmt_execute($delete);
    mysqli_stmt_close($delete);

    // Optional: remove the notification that was created for this like
    $delNotif = mysqli_prepare(
        $conn,
        "DELETE FROM notifications
         WHERE sender_id = ? AND post_id = ? AND type = 'like'"
    );
    mysqli_stmt_bind_param($delNotif, "ii", $user_id, $post_id);
    mysqli_stmt_execute($delNotif);
    mysqli_stmt_close($delNotif);

} else {

    // Not liked yet -> insert like
    $insert = mysqli_prepare(
        $conn,
        "INSERT INTO likes (user_id, post_id) VALUES (?, ?)"
    );
    mysqli_stmt_bind_param($insert, "ii", $user_id, $post_id);
    mysqli_stmt_execute($insert);
    mysqli_stmt_close($insert);

    // Find the owner of the post
    $ownerStmt = mysqli_prepare($conn, "SELECT user_id FROM posts WHERE id = ?");
    mysqli_stmt_bind_param($ownerStmt, "i", $post_id);
    mysqli_stmt_execute($ownerStmt);
    $post = mysqli_fetch_assoc(mysqli_stmt_get_result($ownerStmt));
    mysqli_stmt_close($ownerStmt);

    if ($post) {

        $receiver = $post['user_id'];

        // Don't notify yourself
        if ($receiver != $user_id) {

            $notifStmt = mysqli_prepare(
                $conn,
                "INSERT INTO notifications
                (sender_id, receiver_id, type, post_id)
                VALUES
                (?, ?, 'like', ?)"
            );
            mysqli_stmt_bind_param($notifStmt, "iii", $user_id, $receiver, $post_id);
            mysqli_stmt_execute($notifStmt);
            mysqli_stmt_close($notifStmt);
        }
    }
}

mysqli_stmt_close($stmt);

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();