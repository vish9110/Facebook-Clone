<?php

session_start();
include("config.php");

$user_id = $_SESSION['user_id'];

$post_id = $_POST['post_id'];

$comment = trim($_POST['comment']);

if(!empty($comment))
{
    // Insert Comment
    mysqli_query(
        $conn,
        "INSERT INTO comments
        (user_id, post_id, comment)
        VALUES
        ('$user_id','$post_id','$comment')"
    );

    // Find the owner of the post
    $post = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT user_id
             FROM posts
             WHERE id='$post_id'"
        )
    );

    $receiver = $post['user_id'];

    // Don't notify yourself
    if($receiver != $user_id)
    {
        mysqli_query(
            $conn,
            "INSERT INTO notifications
            (sender_id, receiver_id, type, post_id)
            VALUES
            ('$user_id','$receiver','comment','$post_id')"
        );
    }
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();