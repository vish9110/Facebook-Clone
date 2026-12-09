<?php

session_start();
include("config.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$friend_id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM friends
     WHERE id='$friend_id'
     AND (sender_id='$user_id' OR receiver_id='$user_id')"
);

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();

?>