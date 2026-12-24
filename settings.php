<?php

session_start();
include "db.php";

/* Check Login */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION["user_id"];

$message = "";
$message_type = "";


/* =================================
   UPDATE PROFILE
================================= */

if (isset($_POST["update_profile"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);

    if (empty($name) || empty($email)) {

        $message = "Please fill all fields.";
        $message_type = "error";

    } else {

        /* Check email */

        $check_sql =
            "SELECT user_id
             FROM users
             WHERE email = ?
             AND user_id != ?";

        $stmt =
            mysqli_prepare($conn, $check_sql);

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $email,
            $user_id
        );

        mysqli_stmt_execute($stmt);

        $result =
            mysqli_stmt_get_result($stmt);


        if (mysqli_num_rows($result) > 0) {

            $message =
                "Email is already used by another account.";

            $message_type = "error";

        } else {

            $update_sql =
                "UPDATE users
                 SET name = ?, email = ?
                 WHERE user_id = ?";

            $stmt =
                mysqli_prepare($conn, $update_sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssi",
                $name,
                $email,
                $user_id
            );


            if (mysqli_stmt_execute($stmt)) {

                $_SESSION["name"] = $name;

                $message =
                    "Profile updated successfully.";

                $message_type = "success";

            } else {

                $message =
                    "Unable to update profile.";

                $message_type = "error";

            }

        }

        mysqli_stmt_close($stmt);
    }
}


/* =================================
   CHANGE PASSWORD
================================= */

if (isset($_POST["change_password"])) {

    $current_password =
        $_POST["current_password"];

    $new_password =
        $_POST["new_password"];

    $confirm_password =
        $_POST["confirm_password"];


    /* Get current password */

    $sql =
        "SELECT password
         FROM users
         WHERE user_id = ?";

    $stmt =
        mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $user_id
    );

    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);

    $user =
        mysqli_fetch_assoc($result);


    if (!password_verify(
        $current_password,
        $user["password"]
    )) {

        $message =
            "Current password is incorrect.";

        $message_type = "error";

    } elseif (strlen($new_password) < 6) {

        $message =
            "New password must be at least 6 characters.";

        $message_type = "error";

    } elseif ($new_password !== $confirm_password) {

        $message =
            "New passwords do not match.";

        $message_type = "error";

    } else {

        $hashed_password =
            password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );


        $update_sql =
            "UPDATE users
             SET password = ?
             WHERE user_id = ?";

        $stmt =
            mysqli_prepare(
                $conn,
                $update_sql
            );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $hashed_password,
            $user_id
        );


        if (mysqli_stmt_execute($stmt)) {

            $message =
                "Password changed successfully.";

            $message_type = "success";

        } else {

            $message =
                "Unable to change password.";

            $message_type = "error";

        }

    }

    mysqli_stmt_close($stmt);
}


/* =================================
   GET USER DATA
================================= */

$sql =
    "SELECT name, email, created_at
     FROM users
     WHERE user_id = ?";

$stmt =
    mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$user =
    mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Settings | Habit Tracker</title>


<style>

/* =================================
   RESET
================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* =================================
   BODY
================================= */

body {

    font-family: Arial, sans-serif;

    background: #f1f8f3;

    color: #263238;

    min-height: 100vh;

}


/* =================================
   NAVBAR
================================= */

.navbar {

    background: white;

    padding: 18px 7%;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
    0 2px 10px
    rgba(0,0,0,0.08);

}


.logo {

    font-size: 24px;

    font-weight: bold;

    color: #d70edeb8;

}


.nav-links {

    display: flex;

    gap: 10px;

}


.nav-links a {

    text-decoration: none;

    color: #555;

    font-weight: bold;

    padding: 9px 15px;

    border-radius: 8px;

}


.nav-links a:hover {

    background: #e8f5e9;

    color: #2e7d32;

}


.logout {

    background: #e53935 !important;

    color: white !important;

}


/* =================================
   CONTAINER
================================= */

.container {

    width: 90%;

    max-width: 900px;

    margin: 40px auto;

}


.page-title {

    margin-bottom: 25px;

}


.page-title h1 {

    color: #090909;

    font-size: 32px;

    margin-bottom: 8px;

}


.page-title p {

    color: #777;

}


/* =================================
   MESSAGE
================================= */

.message {

    padding: 13px;

    border-radius: 8px;

    margin-bottom: 20px;

    font-weight: bold;

}


.success {

    background: #e8f5e9;

    color: #258123;

}


.error {

    background: #ffebee;

    color: #c62828;

}


/* =================================
   SETTINGS CARD
================================= */

.settings-card {

    background: white;

    padding: 30px;

    border-radius: 15px;

    margin-bottom: 25px;

    box-shadow:
    0 5px 18px
    rgba(0,0,0,0.08);

}


.settings-card h2 {

    color: #fb1823;

    margin-bottom: 20px;

    font-size: 22px;

}


/* =================================
   FORM
================================= */

.form-group {

    margin-bottom: 18px;

}


label {

    display: block;

    font-weight: bold;

    margin-bottom: 7px;

    color: #444;

}


input {

    width: 100%;

    padding: 13px;

    border: 1px solid #ccc;

    border-radius: 9px;

    font-size: 15px;

}


input:focus {

    outline: none;

    border-color: #4caf50;

    box-shadow:
    0 0 5px
    rgba(76,175,80,0.25);

}


.btn {

    border: none;

    padding: 12px 25px;

    border-radius: 8px;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

}


.update-btn {

    background: #4c28c4;

    color: white;

}


.update-btn:hover {

    background: #6cc9e6;

}


/* =================================
   ACCOUNT INFO
================================= */

.account-info {

    display: grid;

    grid-template-columns:
    repeat(2, 1fr);

    gap: 15px;

}


.info-box {

    background: #f8fff8;

    border: 1px solid #dcedc8;

    padding: 18px;

    border-radius: 10px;

}


.info-label {

    font-size: 13px;

    color: #777;

    margin-bottom: 6px;

}


.info-value {

    font-weight: bold;

    color: #333;

}


/* =================================
   DANGER ZONE
================================= */

.danger-zone {

    border: 1px solid #ffcdd2;

    background: #fffafa;

}


.danger-zone h2 {

    color: #c62828;

}


.logout-large {

    display: inline-block;

    text-decoration: none;

    padding: 12px 25px;

    background: #e53935;

    color: white;

    border-radius: 8px;

    font-weight: bold;

}


.logout-large:hover {

    background: #c62828;

}


/* =================================
   BACK BUTTON
================================= */

.back-btn {

    display: inline-block;

    margin-top: 5px;

    padding: 12px 25px;

    background: #607d8b;

    color: white;

    text-decoration: none;

    border-radius: 8px;

    font-weight: bold;

}


.back-btn:hover {

    background: #455a64;

}


/* =================================
   FOOTER
================================= */

footer {

    text-align: center;

    padding: 25px;

    color: #777;

    font-size: 13px;

}


/* =================================
   RESPONSIVE
================================= */

@media(max-width:650px) {

    .navbar {

        padding: 15px 5%;

    }


    .logo {

        font-size: 19px;

    }


    .nav-links a {

        font-size: 12px;

        padding: 7px 8px;

    }


    .container {

        width: 94%;

        margin: 25px auto;

    }


    .settings-card {

        padding: 22px;

    }


    .account-info {

        grid-template-columns: 1fr;

    }

}

</style>

</head>


<body>


<!-- =================================
     NAVBAR
================================= -->

<nav class="navbar">


    <div class="logo">

        🌱 Habit Tracker

    </div>


    <div class="nav-links">

        <a href="dashboard.php">

           🏠 Dashboard


        </a>


        <a href="profile.php">

           👤 Profile

        </a>


        <a href="progress.php">

          📊 Progress

        </a>


        <a
            href="logout.php"
            class="logout">

            Logout

        </a>

    </div>


</nav>


<!-- =================================
     MAIN
================================= -->

<div class="container">


    <div class="page-title">

        <h1>
            ⚙️ Settings
        </h1>

        <p>
            Manage your account and preferences.
        </p>

    </div>


    <!-- Message -->

    <?php if ($message != "") { ?>

        <div class="message
        <?php echo $message_type; ?>">

            <?php
            echo htmlspecialchars($message);
            ?>

        </div>

    <?php } ?>


    <!-- =================================
         PROFILE SETTINGS
    ================================= -->

    <div class="settings-card">

        <h2>
            👤 Profile Settings
        </h2>


        <form method="POST">


            <div class="form-group">

                <label>
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="<?php
                    echo htmlspecialchars(
                        $user["name"]
                    );
                    ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="<?php
                    echo htmlspecialchars(
                        $user["email"]
                    );
                    ?>"
                    required
                >

            </div>


            <button
                type="submit"
                name="update_profile"
                class="btn update-btn">

                Save Changes

            </button>


        </form>

    </div>


    <!-- =================================
         PASSWORD SETTINGS
    ================================= -->

    <div class="settings-card">

        <h2>
            🔐 Change Password
        </h2>


        <form method="POST">


            <div class="form-group">

                <label>
                    Current Password
                </label>

                <input
                    type="password"
                    name="current_password"
                    placeholder="Enter current password"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    New Password
                </label>

                <input
                    type="password"
                    name="new_password"
                    placeholder="Enter new password"
                    minlength="6"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Confirm New Password
                </label>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm new password"
                    minlength="6"
                    required
                >

            </div>


            <button
                type="submit"
                name="change_password"
                class="btn update-btn">

                Change Password

            </button>


        </form>

    </div>


    <!-- =================================
         ACCOUNT INFORMATION
    ================================= -->

    <div class="settings-card">

        <h2>
            📋 Account Information
        </h2>


        <div class="account-info">


            <div class="info-box">

                <div class="info-label">
                    User ID
                </div>

                <div class="info-value">

                    #
                    <?php
                    echo $user_id;
                    ?>

                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    Member Since
                </div>

                <div class="info-value">

                    <?php
                    echo date(
                        "d M Y",
                        strtotime(
                            $user["created_at"]
                        )
                    );
                    ?>

                </div>

            </div>


        </div>

    </div>


    <!-- =================================
         LOGOUT
    ================================= -->

    <div class="settings-card danger-zone">

        <h2>
            🚪 Logout
        </h2>

        <p style="color:#777;margin-bottom:20px;">

            Logout from your Habit Tracker account.

        </p>


        <a
            href="logout.php"
            class="logout-large">

            Logout

        </a>

    </div>


    <!-- Back -->

    <a
        href="dashboard.php"
        class="back-btn">

        ← Back to Dashboard

    </a>


</div>


<footer>

    © 2026 Habit Tracker 🌱

</footer>


</body>

</html>