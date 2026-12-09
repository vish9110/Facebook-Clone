<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_FILES['profile_pic']))
{
    $fileName = time() . "_" . $_FILES['profile_pic']['name'];

    $tmpName = $_FILES['profile_pic']['tmp_name'];

    $uploadPath = "uploads/" . $fileName;

    if(move_uploaded_file($tmpName, $uploadPath))
    {
        mysqli_query(
            $conn,
            "UPDATE users
             SET profile_pic='$fileName'
             WHERE id='$user_id'"
        );

        header("Location: profile.php");
        exit();
    }
    else
    {
        echo "Upload failed";
    }
}
?>