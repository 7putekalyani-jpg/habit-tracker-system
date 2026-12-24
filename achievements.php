<?php

session_start();
include "db.php";

/* ==========================================
   CHECK LOGIN
========================================== */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION["user_id"];


/* ==========================================
   GET ACHIEVEMENTS
========================================== */

$sql = "SELECT
            a.achievement_id,
            a.achievement_name,
            a.description,
            a.required_days,
            a.icon,

            ua.achieved_date

        FROM achievements a

        LEFT JOIN user_achievements ua
        ON a.achievement_id = ua.achievement_id
        AND ua.user_id = ?

        ORDER BY a.required_days ASC";


$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


/* ==========================================
   COUNT ACHIEVEMENTS
========================================== */

$total_achievements = 0;
$earned_achievements = 0;


/* Store achievements */

$achievements = [];

while ($row = mysqli_fetch_assoc($result)) {

    $achievements[] = $row;

    $total_achievements++;

    if (!empty($row["achieved_date"])) {

        $earned_achievements++;

    }

}

mysqli_stmt_close($stmt);


/* ==========================================
   CALCULATE PERCENTAGE
========================================== */

if ($total_achievements > 0) {

    $achievement_percentage =
        round(
            ($earned_achievements /
            $total_achievements) * 100
        );

} else {

    $achievement_percentage = 0;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Achievements | Habit Tracker</title>


<style>

/* ==========================================
   RESET
========================================== */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* ==========================================
   BODY
========================================== */

body {

    font-family: Arial, sans-serif;

    background: #f1f8f3;

    color: #263238;

    min-height: 100vh;

}


/* ==========================================
   NAVBAR
========================================== */

.navbar {

    background: white;

    padding: 17px 7%;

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

    color: #d70edeb8;

}


.nav-links {

    display: flex;

    gap: 8px;

    align-items: center;

}


.nav-links a {

    text-decoration: none;

    color: #555;

    font-weight: bold;

    padding: 9px 12px;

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


/* ==========================================
   CONTAINER
========================================== */

.container {

    width: 90%;

    max-width: 1100px;

    margin: 35px auto;

}


/* ==========================================
   PAGE HEADER
========================================== */

.page-header {

    text-align: center;

    margin-bottom: 30px;

}


.page-header h1 {

    color: #0f0f0f;

    font-size: 32px;

    margin-bottom: 8px;

}


.page-header p {

    color: #777;

}


/* ==========================================
   SUMMARY
========================================== */

.summary {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 30px;

}


.summary-card {

    background: white;

    padding: 22px;

    border-radius: 15px;

    text-align: center;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

}


.summary-icon {

    font-size: 32px;

    margin-bottom: 8px;

}


.summary-number {

    font-size: 30px;

    font-weight: bold;

    color: #121212;

}


.summary-title {

    color: #777;

    margin-top: 5px;

}


/* ==========================================
   PROGRESS
========================================== */

.progress-card {

    background: white;

    padding: 22px;

    border-radius: 15px;

    margin-bottom: 30px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

}


.progress-title {

    display: flex;

    justify-content: space-between;

    margin-bottom: 12px;

}


.progress-title h2 {

    color: #0f0f0f;

    font-size: 20px;

}


.progress-title span {

    color: #181a19;

    font-weight: bold;

}


.progress-bar {

    width: 100%;

    height: 18px;

    background: #e0e0e0;

    border-radius: 20px;

    overflow: hidden;

}


.progress-fill {

    height: 100%;

    width: <?php
        echo $achievement_percentage;
    ?>%;

    background: #26a731;

    border-radius: 20px;

}


/* ==========================================
   ACHIEVEMENT GRID
========================================== */

.achievement-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

}


/* ==========================================
   ACHIEVEMENT CARD
========================================== */

.achievement-card {

    background: white;

    padding: 25px;

    border-radius: 16px;

    text-align: center;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

    border-top: 5px solid #4caf50;

    transition: 0.2s;

}


.achievement-card:hover {

    transform: translateY(-3px);

}


/* ==========================================
   LOCKED CARD
========================================== */

.achievement-card.locked {

    border-top-color: #bdbdbd;

    opacity: 0.75;

}


/* ==========================================
   ICON
========================================== */

.achievement-icon {

    width: 80px;

    height: 80px;

    margin: 0 auto 15px;

    border-radius: 50%;

    background: #e8f5e9;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 40px;

}


.locked .achievement-icon {

    background: #eeeeee;

}


/* ==========================================
   NAME
========================================== */

.achievement-card h2 {

    color: #2e7d32;

    font-size: 20px;

    margin-bottom: 8px;

}


.locked h2 {

    color: #757575;

}


/* ==========================================
   DESCRIPTION
========================================== */

.description {

    color: #777;

    font-size: 14px;

    line-height: 1.5;

    min-height: 42px;

}


/* ==========================================
   REQUIRED DAYS
========================================== */

.required {

    margin-top: 15px;

    color: #555;

    font-size: 13px;

}


/* ==========================================
   STATUS
========================================== */

.status {

    display: inline-block;

    margin-top: 15px;

    padding: 7px 14px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;

}


.earned {

    background: #e8f5e9;

    color: #2e7d32;

}


.locked-status {

    background: #eeeeee;

    color: #757575;

}


/* ==========================================
   DATE
========================================== */

.achieved-date {

    margin-top: 10px;

    color: #777;

    font-size: 12px;

}


/* ==========================================
   EMPTY
========================================== */

.empty {

    background: white;

    padding: 50px 20px;

    text-align: center;

    border-radius: 15px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

}


.empty-icon {

    font-size: 55px;

    margin-bottom: 15px;

}


/* ==========================================
   FOOTER
========================================== */

footer {

    text-align: center;

    padding: 30px;

    color: #777;

    font-size: 13px;

}


/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 900px) {

    .achievement-grid {

        grid-template-columns:
            repeat(2, 1fr);

    }

}


@media (max-width: 700px) {

    .navbar {

        padding: 15px 5%;

        flex-direction: column;

        gap: 12px;

    }


    .nav-links {

        flex-wrap: wrap;

        justify-content: center;

    }


    .nav-links a {

        font-size: 12px;

        padding: 7px 8px;

    }


    .container {

        width: 94%;

    }


    .summary {

        grid-template-columns: 1fr;

    }


    .achievement-grid {

        grid-template-columns: 1fr;

    }


    .page-header h1 {

        font-size: 27px;

    }

}

</style>

</head>


<body>


<!-- ==========================================
     NAVBAR
========================================== -->

<nav class="navbar">


    <div class="logo">

        🌱 Habit Tracker

    </div>


    <div class="nav-links">


        <a href="dashboard.php">

           🏠 Dashboard

        </a>


        <a href="progress.php">

           📊 Progress

        </a>


        <a href="goals.php">

           🎯Goals

        </a>


        <a href="profile.php">

           👤Profile

        </a>


        <a href="settings.php">

           ⚙️ Settings

        </a>


        <a
            href="logout.php"
            class="logout">

            Logout

        </a>


    </div>


</nav>


<!-- ==========================================
     MAIN
========================================== -->

<div class="container">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <h1>

            🏆 Achievements

        </h1>

        <p>

            Complete your habits and unlock
            new achievements!

        </p>

    </div>


    <!-- ======================================
         SUMMARY
    ======================================= -->

    <div class="summary">


        <div class="summary-card">

            <div class="summary-icon">

                🏆

            </div>

            <div class="summary-number">

                <?php
                echo $earned_achievements;
                ?>

            </div>

            <div class="summary-title">

                Achievements Earned

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">

                🎯

            </div>

            <div class="summary-number">

                <?php
                echo $total_achievements;
                ?>

            </div>

            <div class="summary-title">

                Total Achievements

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">

                📊

            </div>

            <div class="summary-number">

                <?php
                echo $achievement_percentage;
                ?>%

            </div>

            <div class="summary-title">

                Completion

            </div>

        </div>


    </div>


    <!-- ======================================
         PROGRESS
    ======================================= -->

    <div class="progress-card">


        <div class="progress-title">

            <h2>

                🏆 Achievement Progress

            </h2>


            <span>

                <?php
                echo $achievement_percentage;
                ?>%

            </span>

        </div>


        <div class="progress-bar">


            <div class="progress-fill">

            </div>


        </div>


    </div>


    <!-- ======================================
         ACHIEVEMENTS
    ======================================= -->

    <?php if ($total_achievements > 0) { ?>


        <div class="achievement-grid">


            <?php foreach (
                $achievements as $achievement
            ) {


                $is_earned =
                    !empty(
                        $achievement["achieved_date"]
                    );

            ?>


                <div class="achievement-card
                    <?php

                    if (!$is_earned) {

                        echo "locked";

                    }

                    ?>">


                    <!-- ICON -->

                    <div class="achievement-icon">

                        <?php

                        if ($is_earned) {

                            echo htmlspecialchars(
                                $achievement["icon"]
                            );

                        } else {

                            echo "🔒";

                        }

                        ?>

                    </div>


                    <!-- NAME -->

                    <h2>

                        <?php

                        echo htmlspecialchars(
                            $achievement[
                                "achievement_name"
                            ]
                        );

                        ?>

                    </h2>


                    <!-- DESCRIPTION -->

                    <p class="description">

                        <?php

                        echo htmlspecialchars(
                            $achievement[
                                "description"
                            ]
                        );

                        ?>

                    </p>


                    <!-- REQUIRED DAYS -->

                    <div class="required">

                        🎯 Required:

                        <strong>

                            <?php

                            echo $achievement[
                                "required_days"
                            ];

                            ?>

                            days

                        </strong>

                    </div>


                    <!-- STATUS -->

                    <?php if ($is_earned) { ?>


                        <span class="status earned">

                            ✓ Achievement Earned

                        </span>


                        <div class="achieved-date">

                            Achieved on:

                            <?php

                            echo date(
                                "d M Y",
                                strtotime(
                                    $achievement[
                                        "achieved_date"
                                    ]
                                )
                            );

                            ?>

                        </div>


                    <?php } else { ?>


                        <span
                            class="status locked-status">

                            🔒 Locked

                        </span>


                    <?php } ?>


                </div>


            <?php } ?>


        </div>


    <?php } else { ?>


        <!-- EMPTY STATE -->

        <div class="empty">

            <div class="empty-icon">

                🏆

            </div>


            <h2>

                No Achievements Available

            </h2>


            <p>

                Keep using Habit Tracker to
                unlock achievements.

            </p>

        </div>


    <?php } ?>


</div>


<!-- ==========================================
     FOOTER
========================================== -->

<footer>

    © 2026 Habit Tracker 🌱
    

</footer>


</body>

</html>