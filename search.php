<?php
include("config.php");

$search = trim($_GET['search'] ?? '');

if ($search == "") {
    exit();
}

$search_escaped = mysqli_real_escape_string($conn, $search);

$result = mysqli_query(
    $conn,
    "SELECT id, first_name, last_name, profile_pic
     FROM users
     WHERE first_name LIKE '%$search_escaped%'
     OR last_name LIKE '%$search_escaped%'
     OR email LIKE '%$search_escaped%'"
);

while ($row = mysqli_fetch_assoc($result)) {
    $pic = !empty($row['profile_pic']) ? htmlspecialchars($row['profile_pic']) : 'default.png';
?>
   
    <a href="user_profile.php?id=<?php echo (int) $row['id']; ?>"
    style="
        text-decoration:none;
        color:black;
        display:block;
    "
>
    <div style="
        display:flex;
        align-items:center;
        gap:12px;
        padding:12px 15px;
        border-bottom:1px solid #ddd;
        cursor:pointer;
    ">
        <img
            src="uploads/<?php echo $pic; ?>"
            style="
                width:38px;
                height:38px;
                border-radius:50%;
                object-fit:cover;
                flex-shrink:0;
            "
        >

        <strong>
            <?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?>
        </strong>
    </div>
</a>
<?php
}
?>