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

$comment_id = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id FROM comment_likes WHERE user_id = ? AND comment_id = ?"
);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $comment_id);
mysqli_stmt_execute($stmt);
$check = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($check) == 0) {

    // Insert Like
    $insert = mysqli_prepare(
        $conn,
        "INSERT INTO comment_likes (user_id, comment_id) VALUES (?, ?)"
    );
    mysqli_stmt_bind_param($insert, "ii", $user_id, $comment_id);
    mysqli_stmt_execute($insert);
    mysqli_stmt_close($insert);

    // Find the comment owner + which post it's on, to notify + redirect back to it
    $ownerStmt = mysqli_prepare(
        $conn,
        "SELECT user_id, post_id FROM comments WHERE id = ?"
    );
    mysqli_stmt_bind_param($ownerStmt, "i", $comment_id);
    mysqli_stmt_execute($ownerStmt);
    $comment = mysqli_fetch_assoc(mysqli_stmt_get_result($ownerStmt));
    mysqli_stmt_close($ownerStmt);

    if ($comment) {

        $receiver = $comment['user_id'];

        // Don't notify yourself
        if ($receiver != $user_id) {

            $notifStmt = mysqli_prepare(
                $conn,
                "INSERT INTO notifications
                (sender_id, receiver_id, type, post_id)
                VALUES
                (?, ?, 'comment_like', ?)"
            );
            mysqli_stmt_bind_param($notifStmt, "iii", $user_id, $receiver, $comment['post_id']);
            mysqli_stmt_execute($notifStmt);
            mysqli_stmt_close($notifStmt);
        }
    }
}

mysqli_stmt_close($stmt);

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();