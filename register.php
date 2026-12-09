<?php
session_start();

include("config.php");

$fnameErr = '';
$lnameErr = '';
$dobErr = '';
$emailErr = '';
$genderErr = '';
$passwordErr = '';

$fname = '';
$lname = '';
$dob = '';
$email = '';
$password = '';
$gender = '';


if (isset($_POST['signup'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $dob = $_POST['dob'];
    $gender = trim($_POST['gender']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($fname)) {
        $fnameErr = "First Name is Required";
    }

    if (empty($lname)) {
        $lnameErr = "Surname is Required";
    }

    if (empty($dob)) {
        $dobErr = "Date of Birth is Required";
    }
    if (empty($gender)) {
        $genderErr = "Please select a Gender";
    }
    if (empty($email)) {
        $emailErr = "Email is Required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid Email Format";
    }

    if (empty($password)) {
        $passwordErr = "Password is Required";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be atleast 6 charatcers";
    } elseif (strlen($password) > 16) {
        $passwordErr = "Password must be at most 16 characters";
    }

    if (empty($emailErr)) {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $emailErr = "Email Already Registered!";
        }

        mysqli_stmt_close($stmt);
    }

    if (
        empty($fnameErr) &&
        empty($lnameErr) &&
        empty($dobErr) &&
        empty($genderErr) &&
        empty($emailErr) &&
        empty($passwordErr)
    ) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (first_name, last_name, dob, gender, email, password) VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $fname,
            $lname,
            $dob,
            $gender,
            $email,
            $hashedPassword
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?registered=1");
            exit();
        } else {
            $emailErr = "Something went wrong. Please try again.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register.css">
</head>

<body>
    <div class="container">

        <div class="form-box">
            <h1>Create a new Account</h1>
            <p>It's quick and easy.</p>


            <form method="POST">


                <!-- //fname// -->
                <input type="text"
                    name="fname"
                    placeholder="First Name"
                    value="<?php echo htmlspecialchars($fname); ?>"
                    class="<?php echo !empty($fnameErr) ? 'input-error' : ''; ?>">


                <?php if ($fnameErr) { ?>
                    <div class="error"><?php echo $fnameErr; ?></div>

                <?php } ?>

                <!-- //lname -->
                <input type="text"
                    name="lname"
                    placeholder="Surname"
                    value="<?php echo  htmlspecialchars($lname) ?>"
                    class="<?php echo !empty($lnameErr) ? "input-error" : ''; ?>">


                <?php if ($lnameErr) { ?>
                    <div class='error'><?php echo $lnameErr; ?></div>
                <?php } ?>


                <!-- //dob -->
                <input type="date"
                    name="dob"
                    value="<?php echo htmlspecialchars($dob); ?>"
                    class="<?php echo !empty($dobErr) ? "input-error" : '' ?>">


                <?php if ($dobErr) { ?>
                    <div class="error"><?php echo $dobErr; ?></div>

                <?php } ?>




                <!-- //Gender -->
                <select
                    name="gender"
                    class="<?php echo !empty($genderErr) ? "input-error" : ""; ?>">

                    <option value="Male"
                        <?php if ($gender == "Male") echo "selected"; ?>>
                        Male
                    </option>

                    <option value="Female"
                        <?php if ($gender == "Female") echo "selected"; ?>>
                        Female
                    </option>

                </select>

                <?php if ($genderErr) { ?>
                    <div class="error"><?php echo $genderErr; ?> </div>
                <?php } ?>



                <!-- //email  -->
                <input
                    type="email"
                    name="email"
                    placeholder="abc@gmail.com"
                    value="<?php echo htmlspecialchars($email) ?>"
                    class="<?php echo !empty($emailErr) ? 'input-error' : ''; ?>">


                <?php if ($emailErr) { ?>
                    <div class="error"><?php echo $emailErr; ?></div>
                <?php } ?>




                <!-- //password -->
                <input type="password"
                    name="password"
                    placeholder="New Password"
                    value="<?php echo htmlspecialchars($password); ?>"
                    class="<?php echo !empty($passwordErr) ? 'input-error' : ''; ?> ">


                <?php if ($passwordErr) { ?>
                    <div class="error"><?php echo $passwordErr; ?></div>

                <?php } ?>



                <button type="submit"
                    name="signup">
                    Sign Up
                </button>



            </form>

            <div class="login-link">
                <a href="index.php">
                    Already have an account?
                </a>
            </div>
        </div>




    </div>
</body>

</html>