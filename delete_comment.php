<?php

session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$comment_id = (int) ($_GET['id'] ?? 0);

if ($comment_id > 0) {

    // Only deletes if this comment actually belongs to the logged-in user
    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM comments WHERE id = ? AND user_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "ii", $comment_id, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();