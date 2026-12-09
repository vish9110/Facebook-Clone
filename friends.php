<?php
session_start();
include("config.php");


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include("navbar.php");
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Friends</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/friends.css">

</head>


<body>



<div class="wrapper">

    <!--
         FRIEND REQUESTS-->

    <div class="section">

        <?php

        $stmt = mysqli_prepare(
            $conn,
            "SELECT friends.id,
                    users.first_name,
                    users.last_name,
                    users.profile_pic
             FROM friends
             JOIN users
             ON friends.sender_id = users.id
             WHERE friends.receiver_id = ?
             AND friends.status = 'pending'"
        );
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $requests = mysqli_stmt_get_result($stmt);
        $requestCount = mysqli_num_rows($requests);

        ?>

        <h2>
            <i class="fa-solid fa-user-clock"></i>
            Friend Requests
            <?php if ($requestCount > 0) { ?>
                <span class="count-badge"><?php echo $requestCount; ?></span>
            <?php } ?>
        </h2>

        <?php

        if ($requestCount > 0) {
            while ($request = mysqli_fetch_assoc($requests)) {
        ?>

        <div class="card">

            <div class="user-info">

                <div class="avatar-ring">
                    <img
                        src="uploads/<?php echo htmlspecialchars(!empty($request['profile_pic']) ? $request['profile_pic'] : 'default.png'); ?>"
                        alt="">
                </div>

                <div style="min-width:0;">

                    <div class="user-name">
                        <?php echo htmlspecialchars($request['first_name'] . " " . $request['last_name']); ?>
                    </div>

                    <div class="user-sub">
                        <i class="fa-solid fa-user-plus"></i> Sent you a friend request
                    </div>

                </div>

            </div>

            <div class="buttons">

                <a href="accept_request.php?id=<?php echo (int) $request['id']; ?>">
                    <button class="confirm"><i class="fa-solid fa-check"></i> Confirm</button>
                </a>

                <a
                    href="delete_request.php?id=<?php echo (int) $request['id']; ?>"
                    onclick="return confirm('Delete request?');">
                    <button class="delete"><i class="fa-solid fa-xmark"></i> Delete</button>
                </a>

            </div>

        </div>

        <?php
            }
        } else {
        ?>
            <div class="empty">
                <i class="fa-regular fa-bell"></i>
                No friend requests.
            </div>
        <?php
        }

        mysqli_stmt_close($stmt);
        ?>

    </div>


    <!-- 
         PEOPLE YOU MAY KNOW -->

    <div class="section">

    <h2><i class="fa-solid fa-user-group"></i> People You May Know</h2>

    <div class="people-grid">

    <?php

    $stmt = mysqli_prepare(
        $conn,
        "SELECT *
         FROM users
         WHERE id != ?
         AND id NOT IN
         (
            SELECT sender_id
            FROM friends
            WHERE receiver_id = ?

            UNION

            SELECT receiver_id
            FROM friends
            WHERE sender_id = ?
         )
         ORDER BY id DESC"
    );
    mysqli_stmt_bind_param($stmt, "iii", $user_id, $user_id, $user_id);
    mysqli_stmt_execute($stmt);
    $suggestions = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($suggestions) > 0) {
        while ($person = mysqli_fetch_assoc($suggestions)) {
    ?>

     <div class="person-card">

            <a href="user_profile.php?id=<?php echo (int) $person['id']; ?>">
                <img
                    src="uploads/<?php echo htmlspecialchars(!empty($person['profile_pic']) ? $person['profile_pic'] : 'default.png'); ?>"
                    alt="">
            </a>

            <div class="person-body">

                <a href="user_profile.php?id=<?php echo (int) $person['id']; ?>" class="person-name-link">
                    <div class="person-name">
                        <?php echo htmlspecialchars($person['first_name'] . " " . $person['last_name']); ?>
                    </div>
                </a>

                <a href="send_request.php?id=<?php echo (int) $person['id']; ?>">
                    <button class="add"><i class="fa-solid fa-user-plus"></i> Add Friend</button>
                </a>

            </div>

        </div>

    <?php
        }
    } else {
    ?>
        <div class="empty" style="grid-column:1/-1;">
            <i class="fa-solid fa-magnifying-glass"></i>
            No suggestions available.
        </div>
    <?php
    }

    mysqli_stmt_close($stmt);
    ?>

    </div>

</div>

    <!--
         MY FRIENDS -->

    <div class="section">

        <?php

        $stmt = mysqli_prepare(
            $conn,
            "SELECT users.*
             FROM users
             JOIN friends
             ON (
                    users.id = friends.sender_id
                    OR users.id = friends.receiver_id
                )
             WHERE
             (
                friends.sender_id = ?
                OR friends.receiver_id = ?
             )
             AND friends.status = 'accepted'
             AND users.id != ?"
        );
        mysqli_stmt_bind_param($stmt, "iii", $user_id, $user_id, $user_id);
        mysqli_stmt_execute($stmt);
        $friends = mysqli_stmt_get_result($stmt);
        $friendCount = mysqli_num_rows($friends);

        ?>

        <h2>
            <i class="fa-solid fa-users"></i>
            My Friends
            <?php if ($friendCount > 0) { ?>
                <span class="count-badge"><?php echo $friendCount; ?></span>
            <?php } ?>
        </h2>

        <?php

        if ($friendCount > 0) {
            while ($friend = mysqli_fetch_assoc($friends)) {
        ?>

        <div class="card">

            <div class="user-info">

                <div class="avatar-ring">
                    <img
                        src="uploads/<?php echo htmlspecialchars(!empty($friend['profile_pic']) ? $friend['profile_pic'] : 'default.png'); ?>"
                        alt="">
                </div>

                <div class="user-name">
                    <?php echo htmlspecialchars($friend['first_name'] . " " . $friend['last_name']); ?>
                </div>

            </div>

            <div class="buttons">

                <a href="user_profile.php?id=<?php echo (int) $friend['id']; ?>">
                    <button class="confirm"><i class="fa-solid fa-id-card"></i> View Profile</button>
                </a>

            </div>

        </div>

        <?php
            }
        } else {
        ?>
            <div class="empty">
                <i class="fa-solid fa-user-group"></i>
                You don't have any friends yet.
            </div>
        <?php
        }

        mysqli_stmt_close($stmt);
        ?>

    </div>

</div>

</body>
</html>