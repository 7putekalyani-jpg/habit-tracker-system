<?php
session_start();
include "db.php";

/* Check Login */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

/* Get User Details */
$sql = "SELECT user_id, name, email, created_at
        FROM users
        WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}

/* Get Total Habits */
$habit_sql = "SELECT COUNT(*) AS total_habits
              FROM habits
              WHERE user_id = ?";

$habit_stmt = mysqli_prepare($conn, $habit_sql);
mysqli_stmt_bind_param($habit_stmt, "i", $user_id);
mysqli_stmt_execute($habit_stmt);

$habit_result = mysqli_stmt_get_result($habit_stmt);
$habit_data = mysqli_fetch_assoc($habit_result);

$total_habits = $habit_data["total_habits"];


/* Get Completed Habits */
$complete_sql = "SELECT COUNT(*) AS completed_habits
                 FROM habit_logs hl
                 INNER JOIN habits h
                 ON hl.habit_id = h.habit_id
                 WHERE h.user_id = ?
                 AND hl.completed = TRUE";

$complete_stmt = mysqli_prepare($conn, $complete_sql);
mysqli_stmt_bind_param($complete_stmt, "i", $user_id);
mysqli_stmt_execute($complete_stmt);

$complete_result = mysqli_stmt_get_result($complete_stmt);
$complete_data = mysqli_fetch_assoc($complete_result);

$completed_habits = $complete_data["completed_habits"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Profile | Habit Tracker</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;

            min-height: 100vh;

            background: linear-gradient(
                135deg,
                #e8f5e9,
                #c8e6c9
            );

            color: #263238;
        }

        /* Navbar */

        .navbar {
            background: white;

            padding: 18px 7%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow:
                0 2px 10px
                rgba(0, 0, 0, 0.08);
        }

        .logo {
            font-size: 24px;

            font-weight: bold;

            color: #d70eb8;
        }

        .nav-links {
            display: flex;

            gap: 10px;

            align-items: center;
        }

        .nav-links a {
            text-decoration: none;

            padding: 9px 15px;

            border-radius: 8px;

            color: #555;

            font-weight: bold;
        }

        .nav-links a:hover {
            background: #e8f5e9;

            color: #2e7d32;
        }

        .logout {
            background: #e53935 !important;

            color: white !important;
        }

        /* Main */

        .container {
            width: 90%;

            max-width: 900px;

            margin: 45px auto;
        }

        .profile-card {
            background: white;

            border-radius: 20px;

            padding: 40px;

            box-shadow:
                0 12px 35px
                rgba(0, 0, 0, 0.12);
        }

        /* Profile Header */

        .profile-header {
            text-align: center;

            border-bottom: 1px solid #eee;

            padding-bottom: 30px;

            margin-bottom: 30px;
        }

        .profile-icon {
            width: 100px;

            height: 100px;

            margin: auto;

            border-radius: 50%;

            background: #e8f5e9;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 55px;
        }

        .profile-header h1 {
            margin-top: 15px;

            color: #361fca;

            font-size: 30px;
        }

        .profile-header p {
            color: #777;

            margin-top: 7px;
        }

        /* Information */

        .info-section h2 {
            color: #333;

            margin-bottom: 20px;

            font-size: 22px;
        }

        .info-grid {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 20px;
        }

        .info-box {
            background: #f8fff8;

            padding: 18px;

            border-radius: 12px;

            border: 1px solid #dcedc8;
        }

        .info-box .label {
            color: #777;

            font-size: 13px;

            margin-bottom: 6px;
        }

        .info-box .value {
            font-size: 17px;

            font-weight: bold;

            color: #333;
        }

        /* Statistics */

        .stats {
            margin-top: 35px;

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 20px;
        }

        .stat-card {
            padding: 25px;

            text-align: center;

            background: #f8fff8;

            border-radius: 15px;

            border: 1px solid #dcedc8;
        }

        .stat-icon {
            font-size: 35px;

            margin-bottom: 8px;
        }

        .stat-number {
            font-size: 30px;

            font-weight: bold;

            color: #0a0a0a;
        }

        .stat-title {
            color: #777;

            margin-top: 5px;
        }

        /* Buttons */

        .actions {
            margin-top: 35px;

            text-align: center;
        }

        .btn {
            display: inline-block;

            padding: 12px 25px;

            margin: 5px;

            border-radius: 9px;

            text-decoration: none;

            font-weight: bold;
        }

        .dashboard-btn {
            background: #6c6ef9;

            color: white;
        }

        .dashboard-btn:hover {
            background: #388e3c;
        }

        .logout-btn {
            background: #e53935;

            color: white;
        }

        .logout-btn:hover {
            background: #c62828;
        }

        /* Footer */

        footer {
            text-align: center;

            padding: 20px;

            color: #777;

            font-size: 13px;
        }

        /* Responsive */

        @media (max-width: 600px) {

            .navbar {
                padding: 15px 5%;
            }

            .nav-links a {
                padding: 7px 9px;

                font-size: 13px;
            }

            .container {
                width: 94%;

                margin: 25px auto;
            }

            .profile-card {
                padding: 25px 20px;
            }

            .info-grid,
            .stats {
                grid-template-columns: 1fr;
            }

            .profile-header h1 {
                font-size: 25px;
            }

        }

    </style>

</head>


<body>


<!-- Navigation -->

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

        <a href="logout.php"
           class="logout">
            Logout
        </a>

    </div>

</nav>


<!-- Main Container -->

<div class="container">

    <div class="profile-card">


        <!-- Profile Header -->

        <div class="profile-header">

            <div class="profile-icon">
                👤
            </div>

            <h1>
                <?php
                echo htmlspecialchars($user["name"]);
                ?>
            </h1>

            <p>
                Habit Tracker Member
            </p>

        </div>


        <!-- User Information -->

        <div class="info-section">

            <h2>
                Personal Information
            </h2>


            <div class="info-grid">


                <div class="info-box">

                    <div class="label">
                        Full Name
                    </div>

                    <div class="value">
                        <?php
                        echo htmlspecialchars(
                            $user["name"]
                        );
                        ?>
                    </div>

                </div>


                <div class="info-box">

                    <div class="label">
                        Email Address
                    </div>

                    <div class="value">
                        <?php
                        echo htmlspecialchars(
                            $user["email"]
                        );
                        ?>
                    </div>

                </div>


                <div class="info-box">

                    <div class="label">
                        User ID
                    </div>

                    <div class="value">
                        #<?php
                        echo $user["user_id"];
                        ?>
                    </div>

                </div>


                <div class="info-box">

                    <div class="label">
                        Member Since
                    </div>

                    <div class="value">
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


        <!-- Statistics -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-icon">
                    📋
                </div>

                <div class="stat-number">
                    <?php
                    echo $total_habits;
                    ?>
                </div>

                <div class="stat-title">
                    Total Habits
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ✅
                </div>

                <div class="stat-number">
                    <?php
                    echo $completed_habits;
                    ?>
                </div>

                <div class="stat-title">
                    Completed Habits
                </div>

            </div>


        </div>


        <!-- Actions -->

        <div class="actions">

            <a
                href="dashboard.php"
                class="btn dashboard-btn">

                ← Back to Dashboard

            </a>


            <a
                href="logout.php"
                class="btn logout-btn">

                🚪 Logout

            </a>

        </div>


    </div>

</div>


<footer>

    © 2026 Habit Tracker 🌱

</footer>


</body>

</html>