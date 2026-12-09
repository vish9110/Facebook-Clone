<?php
session_start();
include("config.php");

$sender = $_SESSION['user_id'];
$receiver = $_GET['id'];

mysqli_query(
    $conn,
    "INSERT INTO friends(sender_id, receiver_id)
     VALUES('$sender','$receiver')"
     
);

mysqli_query(
    $conn,
    "INSERT INTO notifications(sender_id,receiver_id,type)
     VALUES('$sender','$receiver','friend_request')"
);

header("Location: friends.php?id=$receiver");
exit();
