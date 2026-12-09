<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
    include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

}

if(isset($_SESSION['user_id']))
{
    include("config.php");

    $user_id = $_SESSION['user_id'];
    $result = mysqli_query(
    $conn,
    "SELECT profile_pic
     FROM users
     WHERE id='$user_id'"
);
$navbar_user = mysqli_fetch_assoc($result);


    $unread = mysqli_query(
        $conn,
        "SELECT *
         FROM notifications
         WHERE receiver_id='$user_id'
         AND is_read='0'"
    );

    $notification_count = mysqli_num_rows($unread);
}
else
{
    $notification_count = 0;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link rel="stylesheet" href="css/navbar.css">

</head>
<body>

<div class="navbar" id="navbar">

    <div style="display:flex; align-items:center; gap:15px;">

        <div class="logo">
            <a href="home.php"><i class="fa-brands fa-facebook"></i></a>
        </div>

    </div>

   

    <!-- Search -->
    <form style="position:relative;">
        <input
            type="text"
            id="searchInput"
            placeholder="Search Facebook"
            autocomplete="off"
        >

        <div id="results"></div>
    </form>
     <button class="burger" id="burgerBtn" aria-label="Toggle menu">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="nav-links">

        <a href="home.php"><i class="fa-solid fa-house"></i> <span class="link-label">Home</span></a>

        <a href="friends.php"><i class="fa-solid fa-user-group"></i> <span class="link-label">Friends</span></a>

        <a href="notifications.php">
            <i class="fa-regular fa-bell"></i>
            <span class="link-label">Notifications</span>
            <?php
            if($notification_count > 0)
            {
                echo "(".$notification_count.")";
            }
            ?>
        </a>

        <!-- Profile dropdown -->
        <div class="profile-menu" id="profileMenu">

            <button type="button" class="profile-trigger" id="profileTrigger">

                <img
                    src="uploads/<?php echo !empty($navbar_user['profile_pic']) ? htmlspecialchars($navbar_user['profile_pic']) : 'default.png'; ?>">

                <span class="link-label">Profile</span>

                <i class="fa-solid fa-chevron-down caret"></i>

            </button>

            <div class="profile-dropdown" id="profileDropdown">

                <a href="profile.php">
                    <i class="fa-solid fa-user"></i> View Profile
                </a>

                <a href="help_support.php">
                    <i class="fa-solid fa-circle-question"></i> Help &amp; Support
                </a>

                <hr>

                <a href="logout.php" class="logout-link">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>

            </div>

        </div>

    </div>

</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {

    let search = this.value;

    fetch("search.php?search=" + search)
    .then(response => response.text())
    .then(data => {
        document.getElementById("results").innerHTML = data;
    });

});

const burgerBtn = document.getElementById("burgerBtn");
const navbar = document.getElementById("navbar");

burgerBtn.addEventListener("click", function() {
    navbar.classList.toggle("menu-open");
    const icon = burgerBtn.querySelector("i");
    if (navbar.classList.contains("menu-open")) {
        icon.classList.remove("fa-bars");
        icon.classList.add("fa-xmark");
    } else {
        icon.classList.remove("fa-xmark");
        icon.classList.add("fa-bars");
    }
});


/* Profile dropdown open/close */

const profileMenu = document.getElementById("profileMenu");
const profileTrigger = document.getElementById("profileTrigger");
 const results = document.getElementById("results");
    const searchInput = document.getElementById("searchInput");

profileTrigger.addEventListener("click", function(e) {
    e.stopPropagation();
    profileMenu.classList.toggle("open");
});


/* Close the dropdown if the user clicks anywhere else on the page */
document.addEventListener("click", function(e) {
    if (!profileMenu.contains(e.target)) {
        profileMenu.classList.remove("open");
    }
   
    if (!searchInput.contains(e.target) && !results.contains(e.target)) {
        results.innerHTML = "";
    }
});
</script>

</body>
</html>