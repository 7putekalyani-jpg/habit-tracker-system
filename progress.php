<?php

session_start();
include "db.php";

/* Check Login */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["name"];


/* --------------------------------
   TOTAL HABITS
-------------------------------- */

$sql = "SELECT COUNT(*) AS total
        FROM habits
        WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

$total_habits = $data["total"];


/* --------------------------------
   COMPLETED HABITS
-------------------------------- */

$sql = "SELECT COUNT(*) AS completed
        FROM habit_logs hl
        INNER JOIN habits h
        ON hl.habit_id = h.habit_id
        WHERE h.user_id = ?
        AND hl.completed = TRUE";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

$completed = $data["completed"];


/* --------------------------------
   TODAY'S COMPLETED
-------------------------------- */

$today = date("Y-m-d");

$sql = "SELECT COUNT(*) AS today_completed
        FROM habit_logs hl
        INNER JOIN habits h
        ON hl.habit_id = h.habit_id
        WHERE h.user_id = ?
        AND hl.log_date = ?
        AND hl.completed = TRUE";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $user_id,
    $today
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

$today_completed = $data["today_completed"];


/* --------------------------------
   CALCULATE OVERALL PROGRESS
-------------------------------- */

if ($total_habits > 0) {

    $progress =
        round(
            ($today_completed / $total_habits) * 100
        );

} else {

    $progress = 0;

}


/* --------------------------------
   WEEKLY DATA
-------------------------------- */

$weekly_data = [];

for ($i = 6; $i >= 0; $i--) {

    $date = date(
        "Y-m-d",
        strtotime("-$i days")
    );

    $sql = "SELECT COUNT(*) AS completed
            FROM habit_logs hl
            INNER JOIN habits h
            ON hl.habit_id = h.habit_id
            WHERE h.user_id = ?
            AND hl.log_date = ?
            AND hl.completed = TRUE";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $user_id,
        $date
    );

    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);

    $data =
        mysqli_fetch_assoc($result);

    $weekly_data[] = [
        "date" => date("D", strtotime($date)),
        "completed" => $data["completed"]
    ];

}


/* --------------------------------
   CLOSE CONNECTION
-------------------------------- */

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Progress | Habit Tracker</title>


<style>

/* ------------------------------
   RESET
------------------------------ */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* ------------------------------
   BODY
------------------------------ */

body {

    font-family: Arial, sans-serif;

    background: #f1f8f3;

    color: #263238;

}


/* ------------------------------
   NAVBAR
------------------------------ */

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


/* ------------------------------
   MAIN CONTAINER
------------------------------ */

.container {

    width: 90%;

    max-width: 1100px;

    margin: 40px auto;

}


/* ------------------------------
   HEADER
------------------------------ */

.page-header {

    margin-bottom: 30px;

}


.page-header h1 {

    color: #0a0a0a;

    font-size: 32px;

    margin-bottom: 8px;

}


.page-header p {

    color: #777;

}


/* ------------------------------
   STAT CARDS
------------------------------ */

.stats {

    display: grid;

    grid-template-columns:
    repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 30px;

}


.stat-card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    text-align: center;

    box-shadow:
    0 5px 18px
    rgba(0,0,0,0.08);

}


.stat-icon {

    font-size: 38px;

    margin-bottom: 10px;

}


.stat-number {

    font-size: 32px;

    font-weight: bold;

    color: #121312;

}


.stat-title {

    color: #777;

    margin-top: 5px;

}


/* ------------------------------
   PROGRESS CARD
------------------------------ */

.progress-card {

    background: white;

    padding: 30px;

    border-radius: 15px;

    margin-bottom: 30px;

    box-shadow:
    0 5px 18px
    rgba(0,0,0,0.08);

}


.progress-card h2 {

    color: #0f0d0e;

    margin-bottom: 20px;

}


/* Progress Circle */

.circle {

    width: 180px;

    height: 180px;

    margin: 20px auto;

    border-radius: 50%;

    background:
    conic-gradient(
        #b536a8 <?php echo $progress; ?>%,
        #e0e0e0 <?php echo $progress; ?>%
    );

    display: flex;

    justify-content: center;

    align-items: center;

}


.circle-inner {

    width: 140px;

    height: 140px;

    border-radius: 50%;

    background: white;

    display: flex;

    justify-content: center;

    align-items: center;

    font-size: 32px;

    font-weight: bold;

    color: #101110;

}


/* ------------------------------
   WEEKLY PROGRESS
------------------------------ */

.weekly-card {

    background: white;

    padding: 30px;

    border-radius: 15px;

    box-shadow:
    0 5px 18px
    rgba(0,0,0,0.08);

}


.weekly-card h2 {

    color: #0b0b0b;

    margin-bottom: 25px;

}


.day-row {

    display: flex;

    align-items: center;

    margin-bottom: 18px;

}


.day-name {

    width: 60px;

    font-weight: bold;

    color: #555;

}


.progress-bar {

    flex: 1;

    height: 15px;

    background: #e0e0e0;

    border-radius: 20px;

    overflow: hidden;

}


.progress-fill {

    height: 100%;

    background: #4caf50;

    border-radius: 20px;

}


.day-value {

    width: 70px;

    text-align: right;

    font-size: 13px;

    color: #777;

}


/* ------------------------------
   BUTTON
------------------------------ */

.back-btn {

    display: inline-block;

    margin-top: 30px;

    padding: 12px 25px;

    background: #7635d2;

    color: white;

    text-decoration: none;

    border-radius: 8px;

    font-weight: bold;

}


.back-btn:hover {

    background: #179b34;

}


/* ------------------------------
   FOOTER
------------------------------ */

footer {

    text-align: center;

    padding: 25px;

    color: #777;

    font-size: 13px;

}


/* ------------------------------
   RESPONSIVE
------------------------------ */

@media(max-width:700px) {

    .navbar {

        padding: 15px 5%;

    }


    .logo {

        font-size: 19px;

    }


    .nav-links a {

        padding: 7px 9px;

        font-size: 12px;

    }


    .stats {

        grid-template-columns: 1fr;

    }


    .container {

        width: 94%;

    }


    .progress-card,
    .weekly-card {

        padding: 20px;

    }

}

</style>

</head>


<body>


<!-- ==========================
     NAVBAR
========================== -->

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


        <a
            href="logout.php"
            class="logout">

            Logout

        </a>

    </div>


</nav>


<!-- ==========================
     MAIN
========================== -->

<div class="container">


    <!-- Header -->

    <div class="page-header">

        <h1>
            📊 My Progress
        </h1>

        <p>

            Hello
            <strong>
                <?php
                echo htmlspecialchars($user_name);
                ?>
            </strong>!
            Keep going and build better habits.

        </p>

    </div>


    <!-- ======================
         STATISTICS
    ======================= -->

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
                echo $completed;
                ?>

            </div>

            <div class="stat-title">

                Total Completions

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                📅
            </div>

            <div class="stat-number">

                <?php
                echo $today_completed;
                ?>

            </div>

            <div class="stat-title">

                Completed Today

            </div>

        </div>


    </div>


    <!-- ======================
         TODAY PROGRESS
    ======================= -->

    <div class="progress-card">

        <h2>
            Today's Progress
        </h2>


        <div class="circle">

            <div class="circle-inner">

                <?php
                echo $progress;
                ?>%

            </div>

        </div>


        <p style="text-align:center;color:#777;">

            <?php
            echo $today_completed;
            ?>

            of

            <?php
            echo $total_habits;
            ?>

            habits completed today.

        </p>

    </div>


    <!-- ======================
         WEEKLY PROGRESS
    ======================= -->

    <div class="weekly-card">

        <h2>
            📅 Last 7 Days
        </h2>


        <?php foreach ($weekly_data as $day) { ?>


            <?php

            if ($total_habits > 0) {

                $percentage =
                    round(
                        ($day["completed"]
                        / $total_habits) * 100
                    );

            } else {

                $percentage = 0;

            }

            ?>


            <div class="day-row">


                <div class="day-name">

                    <?php
                    echo $day["date"];
                    ?>

                </div>


                <div class="progress-bar">

                    <div
                        class="progress-fill"
                        style="width:
                        <?php
                        echo $percentage;
                        ?>%;">

                    </div>

                </div>


                <div class="day-value">

                    <?php
                    echo $percentage;
                    ?>%

                </div>


            </div>


        <?php } ?>


    </div>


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