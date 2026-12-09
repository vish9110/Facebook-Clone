<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id']))
{
    $post_id = $_GET['id'];

    mysqli_query(
        $conn,
        "DELETE FROM posts
         WHERE id='$post_id'
         AND user_id='$user_id'"
    );
}

header("Location: profile.php");
exit();
?>