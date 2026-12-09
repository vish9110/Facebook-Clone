<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Load current user
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Update profile
if(isset($_POST['update']))
{
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $bio = trim($_POST['bio']);
    $city = trim($_POST['city']);
    $education = trim($_POST['education']);
    $workplace = trim($_POST['workplace']);

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE users
         SET
         first_name = ?,
         last_name = ?,
         bio = ?,
         city = ?,
         education = ?,
         workplace = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $fname,
        $lname,
        $bio,
        $city,
        $education,
        $workplace,
        $user_id
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>
<link rel="stylesheet" href="css/edit_profile.css">

</head>

<body>

<div class="container">

<h2>Edit Profile</h2>

<form method="POST">

<input
type="text"
name="fname"
value="<?php echo htmlspecialchars($user['first_name']); ?>"
placeholder="First Name"
required>

<input
type="text"
name="lname"
value="<?php echo htmlspecialchars($user['last_name']); ?>"
placeholder="Last Name"
required>

<textarea
name="bio"
placeholder="Bio"><?php echo htmlspecialchars($user['bio']); ?></textarea>

<input
type="text"
name="city"
value="<?php echo htmlspecialchars($user['city']); ?>"
placeholder="City">

<input
type="text"
name="education"
value="<?php echo htmlspecialchars($user['education']); ?>"
placeholder="Education">

<input
type="text"
name="workplace"
value="<?php echo htmlspecialchars($user['workplace']); ?>"
placeholder="Workplace">

<button
type="submit"
name="update">
Save Changes
</button>

</form>

<a href="profile.php" class="back">← Back to Profile</a>

</div>

</body>
</html>