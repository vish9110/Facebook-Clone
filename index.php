<?php
session_start();
include("config.php");


// IF already Logged in

if (isset($_SESSION['user_id'])) {
    header("Location:profile.php");
    exit();
}

$emailErr = "";
$passwordErr = "";
$error = "";

$email = "";


if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];



    if (empty($email)) {
        $emailErr = "Email is required";
    }

    if (empty($password)) {
        $passwordErr = "Password is required";
    }


    //Login

    if (empty($emailErr) && empty($passwordErr)) {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'];

                header("Location:profile.php");
                exit();
            } else {
                $passwordErr = "Incorrect Password";
            }
        } else {
            $emailErr = "Email not found";
        }
        mysqli_stmt_close($stmt);
    }
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Login</title>
    <link rel="stylesheet" href="css/login.css">

</head>

<body>

    <div class="hero">

        <div class="left">
            <h1>facebook</h1>
            <p>
                Facebook helps you connect and share
                with the people in your life.
            </p>
        </div>

        <div class="form-box">

            <?php
            if (isset($_GET['registered'])) {
                echo "<div class='success'>
                    Registration Successful. Please Login.
                  </div>";
            }
            ?>

            <?php
            if (!empty($error)) {
                echo "<div class='error'>$error</div>";
            }
            ?>

            <form method="POST">

                <input
                    type="email"
                    name="email"
                    placeholder="Email address"
                    value="<?php echo htmlspecialchars($email); ?>"
                    class="<?php echo !empty($emailErr) ? 'input-error' : ''; ?>">
                <?php if ($emailErr) { ?>
                    <div class="error"><?php echo $emailErr; ?></div>
                <?php } ?>

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="<?php echo !empty($passwordErr) ? 'input-error' : ''; ?>">

                <?php if ($passwordErr) { ?>
                    <div class="error"><?php echo $passwordErr; ?></div>
                <?php } ?>


                <button
                    type="submit"
                    name="login"
                    class="login-btn">
                    Log In
                </button>

            </form>

            <a href="#" class="forgot">
                Forgotten password?
            </a>

            <hr>

            <a href="register.php" class="signup-btn">
                Create New Account
            </a>

        </div>

    </div>

</body>

</html>