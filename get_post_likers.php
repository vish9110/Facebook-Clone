<?php
session_start();
include("config.php");

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Not authenticated"]);
    exit();
}

if (!isset($_GET['post_id'])) {
    echo json_encode(["error" => "Missing post_id"]);
    exit();
}

$post_id = (int) $_GET['post_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT users.id, users.first_name, users.last_name, users.profile_pic
     FROM likes
     JOIN users ON likes.user_id = users.id
     WHERE likes.post_id = ?
     ORDER BY likes.id DESC"
);
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$likers = [];

while ($row = mysqli_fetch_assoc($result)) {
    $likers[] = [
        "id" => (int) $row['id'],
        "name" => $row['first_name'] . " " . $row['last_name'],
        "profile_pic" => !empty($row['profile_pic']) ? $row['profile_pic'] : "default.png"
    ];
}

mysqli_stmt_close($stmt);

echo json_encode(["likers" => $likers]);