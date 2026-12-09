<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "facebook_database",
    3306
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}