<?php

session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['cover_photo'])) {

    $file = $_FILES['cover_photo'];

    $name = $file['name'];
    $tmp = $file['tmp_name'];
    $size = $file['size'];

    if ($size > 0) {

        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        $allowed = array("jpg", "jpeg", "png", "gif");

        if (in_array($extension, $allowed)) {

            $newName = "cover_" . time() . "_" . rand(1000,9999) . "." . $extension;

            move_uploaded_file($tmp, "uploads/" . $newName);

            mysqli_query(
                $conn,
                "UPDATE users
                 SET cover_photo='$newName'
                 WHERE id='$user_id'"
            );

        }

    }

}

header("Location: profile.php");
exit();

?>