<?php
session_start();
include("config.php");

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "Not logged in"]);
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_POST['id']) || !ctype_digit((string)$_POST['id'])) {
    echo json_encode(["success" => false, "error" => "Invalid notification id"]);
    exit();
}

$notification_id = (int) $_POST['id'];

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM notifications WHERE id = ? AND receiver_id = ?"
);
mysqli_stmt_bind_param($stmt, "ii", $notification_id, $user_id);
$success = mysqli_stmt_execute($stmt);

echo json_encode(["success" => $success]);