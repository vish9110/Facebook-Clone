<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];
$request_id = $_GET['id'];

mysqli_query(
    $conn,
    "UPDATE friends
     SET status='accepted'
     WHERE id='$request_id'
     AND receiver_id='$user_id'"
);

header("Location: friends.php");
exit();