<?php
session_start();
include("config.php");



if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include("navbar.php");
$user_id = $_SESSION['user_id'];

/* Mark all notifications as read */

mysqli_query(
    $conn,
    "UPDATE notifications
     SET is_read='1'
     WHERE receiver_id='$user_id'"
);

/* Get Notifications */

$notifications = mysqli_query(
    $conn,
    "SELECT notifications.*,
            users.first_name,
            users.last_name,
            users.profile_pic
     FROM notifications
     JOIN users
     ON notifications.sender_id = users.id
     WHERE notifications.receiver_id='$user_id'
     ORDER BY notifications.id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifications</title>

   <link rel="stylesheet" href="css/notifications.css">

</head>

<body>

    <div class="container">

        <div class="page-header">
            <h2>Notifications</h2>
        </div>

        <div id="notif-list">

        <?php

        if (mysqli_num_rows($notifications) > 0) {
            while ($notification = mysqli_fetch_assoc($notifications)) {

                $type = $notification['type'];
                $iconChar = $type == "friend_request" ? "&#128100;" : ($type == "like" ? "&#128077;" : "&#128172;");
                $link = $type == "friend_request" ? "friends.php" : "home.php";
                $unreadClass = ($notification['is_read'] == '0') ? "unread" : "";

        ?>

                <div class="card <?php echo $unreadClass; ?>" id="notif-<?php echo $notification['id']; ?>">

                    <a class="left" href="<?php echo $link; ?>">

                        <div class="avatar-wrap">
                            <img src="uploads/<?php echo htmlspecialchars($notification['profile_pic']); ?>">
                            <div class="type-icon <?php echo $type; ?>"><?php echo $iconChar; ?></div>
                        </div>

                        <div class="text-block">

                            <div class="name-line">
                                <span class="name">
                                    <?php echo htmlspecialchars($notification['first_name'] . " " . $notification['last_name']); ?>
                                </span>
                                <?php

                                if ($type == "friend_request") {
                                    echo " sent you a friend request.";
                                } elseif ($type == "like") {
                                    echo " liked your post.";
                                } elseif ($type == "comment") {
                                    echo " commented on your post.";
                                }

                                ?>
                            </div>

                            <div class="time">
                                <?php echo htmlspecialchars($notification['created_at']); ?>
                            </div>

                        </div>

                    </a>

                    <div class="right-actions">

                        <a class="view-btn" href="<?php echo $link; ?>">View</a>

                        <button
                            class="remove-btn"
                            title="Remove this notification"
                            onclick="removeNotification(<?php echo (int)$notification['id']; ?>)">
                            &times;
                        </button>

                    </div>

                </div>

        <?php

            }
        } else {
            echo '<div class="empty-state">No notifications yet.</div>';
        }

        ?>

        </div>

    </div>

    <script>
        function removeNotification(id) {
            const card = document.getElementById('notif-' + id);

            fetch('delete_notification.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    card.style.transition = 'opacity 0.2s ease';
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.remove();

                        const list = document.getElementById('notif-list');
                        if (!list.querySelector('.card')) {
                            list.innerHTML = '<div class="empty-state">No notifications yet.</div>';
                        }
                    }, 200);
                } else {
                    alert('Could not remove notification. Please try again.');
                }
            })
            .catch(() => {
                alert('Something went wrong. Please try again.');
            });
        }
    </script>

</body>

</html>