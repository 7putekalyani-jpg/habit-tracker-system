<?php

session_start();
include "db.php";


/* ==============================
   CHECK LOGIN
============================== */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION["user_id"];

$user_name = $_SESSION["name"] ?? "User";


/* ==============================
   TODAY'S DATE
============================== */

$today = date("Y-m-d");


/* ==============================
   TOTAL HABITS
============================== */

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

mysqli_stmt_close($stmt);


/* ==============================
   TODAY COMPLETED
============================== */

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
    $today
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

$today_completed = $data["completed"];

mysqli_stmt_close($stmt);


/* ==============================
   TODAY PROGRESS
============================== */

if ($total_habits > 0) {

    $progress = round(
        ($today_completed / $total_habits) * 100
    );

} else {

    $progress = 0;

}


/* ==============================
   GET ALL HABITS
============================== */

$sql = "SELECT
            h.habit_id,
            h.name,
            h.description,
            h.frequency,
            h.target_days,

            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM habit_logs hl
                    WHERE hl.habit_id = h.habit_id
                    AND hl.log_date = ?
                    AND hl.completed = TRUE
                )
                THEN 1
                ELSE 0
            END AS completed_today

        FROM habits h

        WHERE h.user_id = ?

        ORDER BY h.habit_id DESC";


$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $today,
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard | Habit Tracker</title>


<style>

/* ==============================
   RESET
============================== */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* ==============================
   BODY
============================== */

body {

    font-family: Arial, sans-serif;

    background: #f1f8f3;

    color: #263238;

    min-height: 100vh;

}


/* ==============================
   NAVBAR
============================== */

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

    color: #0c7534;

}


.logout {

    background: #e53935 !important;

    color: white !important;

}


/* ==============================
   MAIN CONTAINER
============================== */

.container {

    width: 90%;

    max-width: 1150px;

    margin: 35px auto;

}


/* ==============================
   WELCOME
============================== */

.welcome {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 30px;

}


.welcome h1 {

    color: #5a189a;

    font-size: 32px;

    margin-bottom: 8px;

}


.welcome p {

    color: #777;

}


.add-habit-btn {

    display: inline-block;

    padding: 13px 22px;

    background: #6e60d8;

    color: white;

    text-decoration: none;

    border-radius: 9px;

    font-weight: bold;

}


.add-habit-btn:hover {

    background: #0b0a0b;

}


/* ==============================
   STATISTICS
============================== */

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

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

}


.stat-top {

    display: flex;

    justify-content: space-between;

    align-items: center;

}


.stat-icon {

    font-size: 35px;

}


.stat-number {

    font-size: 32px;

    font-weight: bold;

    color: #f15b5b;

}


.stat-title {

    color: #777;

    margin-top: 8px;

}


/* ==============================
   TODAY PROGRESS
============================== */

.progress-card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    margin-bottom: 30px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

}


.progress-header {

    display: flex;

    justify-content: space-between;

    margin-bottom: 12px;

}


.progress-header h2 {

    color: #000000;

    font-size: 21px;

}


.progress-percent {

    font-weight: bold;

    color: #030303;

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

    width: <?php echo $progress; ?>%;

    background: #3a9a3a;

    border-radius: 20px;

    transition: width 0.5s;

}


/* ==============================
   HABITS HEADER
============================== */

.habits-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 20px;

}


.habits-header h2 {

    color: #161716;

}


.view-progress {

    text-decoration: none;

    color: #f04f57;

    font-weight: bold;

}


.view-progress:hover {

    text-decoration: underline;

}


/* ==============================
   HABITS GRID
============================== */

.habits-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 20px;

}


/* ==============================
   HABIT CARD
============================== */

.habit-card {

    background: white;

    padding: 22px;

    border-radius: 15px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

    border-left: 5px solid #4caf50;

}


.habit-card.completed {

    border-left-color: #81c784;

    background: #f8fff8;

}


/* ==============================
   HABIT TOP
============================== */

.habit-top {

    display: flex;

    justify-content: space-between;

    align-items: flex-start;

    gap: 15px;

}


.habit-name {

    color: #523af0;

    font-size: 21px;

    font-weight: bold;

}


.habit-description {

    color: #777;

    font-size: 14px;

    margin-top: 7px;

    line-height: 1.5;

}


/* ==============================
   COMPLETED BADGE
============================== */

.completed-badge {

    background: #e8f5e9;

    color: #2e7d32;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;

    white-space: nowrap;

}


/* ==============================
   HABIT INFO
============================== */

.habit-info {

    display: flex;

    gap: 10px;

    flex-wrap: wrap;

    margin-top: 18px;

}


.info {

    background: #f5f5f5;

    padding: 7px 10px;

    border-radius: 7px;

    color: #666;

    font-size: 12px;

}


/* ==============================
   ACTION BUTTONS
============================== */

.actions {

    display: flex;

    gap: 8px;

    margin-top: 20px;

    flex-wrap: wrap;

}


.action-btn {

    text-decoration: none;

    padding: 9px 12px;

    border-radius: 7px;

    font-size: 13px;

    font-weight: bold;

}


.complete {

    background: #4caf50;

    color: white;

}


.complete:hover {

    background: #388e3c;

}


.edit {

    background: #e3f2fd;

    color: #1565c0;

}


.edit:hover {

    background: #bbdefb;

}


.delete {

    background: #ffebee;

    color: #c62828;

}


.delete:hover {

    background: #ffcdd2;

}


/* ==============================
   EMPTY STATE
============================== */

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


.empty h2 {

    color: #2e7d32;

    margin-bottom: 8px;

}


.empty p {

    color: #777;

    margin-bottom: 20px;

}


/* ==============================
   FOOTER
============================== */

footer {

    text-align: center;

    padding: 30px;

    color: #777;

    font-size: 13px;

}


/* ==============================
   RESPONSIVE
============================== */

@media(max-width:850px) {

    .habits-grid {

        grid-template-columns: 1fr;

    }

}


@media(max-width:700px) {

    .navbar {

        padding: 15px 5%;

    }


    .logo {

        font-size: 19px;

    }


    .nav-links a {

        padding: 7px 8px;

        font-size: 12px;

    }


    .container {

        width: 94%;

    }


    .welcome {

        flex-direction: column;

        align-items: flex-start;

        gap: 18px;

    }


    .welcome h1 {

        font-size: 27px;

    }


    .stats {

        grid-template-columns: 1fr;

    }


    .habits-header {

        flex-direction: column;

        align-items: flex-start;

        gap: 10px;

    }

}


</style>

</head>


<body>


<!-- ==============================
     NAVBAR
============================== -->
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

<a href="messages.php">
    📩 Messages
</a>
<a href="achievements.php">
    🏆 Achievements
</a>
<a href="goals.php">
    🎯 Goals
</a>
<a href="reminders.php">
    ⏰ Reminders
</a>

<a href="settings.php">
  ⚙️ Settings
</a>

        <a href="logout.php" class="logout">
           Logout
        </a>

    </div>

</nav>
                                                        

<!-- ==============================
     MAIN
============================== -->

<div class="container">


    <!-- WELCOME -->

    <div class="welcome">


        <div>

            <h1>

                Welcome,
                <?php
                echo htmlspecialchars(
                    $user_name
                );
                ?>
                👋

            </h1>


            <p>

                Build good habits,
                one day at a time.

            </p>

        </div>


        <a
            href="add_habit.php"
            class="add-habit-btn">

        Add New Habit

        </a>


    </div>



    <!-- ==========================
         STATISTICS
    =========================== -->

    <div class="stats">


        <div class="stat-card">


            <div class="stat-top">

                <div>

                    <div class="stat-number">

                        <?php
                        echo $total_habits;
                        ?>

                    </div>

                    <div class="stat-title">

                        Total Habits

                    </div>

                </div>


                <div class="stat-icon">

                    📋

                </div>

            </div>


        </div>


        <div class="stat-card">


            <div class="stat-top">

                <div>

                    <div class="stat-number">

                        <?php
                        echo $today_completed;
                        ?>

                    </div>

                    <div class="stat-title">

                        Completed Today

                    </div>

                </div>


                <div class="stat-icon">

                    ✅

                </div>

            </div>


        </div>


        <div class="stat-card">


            <div class="stat-top">

                <div>

                    <div class="stat-number">

                        <?php
                        echo $progress;
                        ?>%

                    </div>

                    <div class="stat-title">

                        Today's Progress

                    </div>

                </div>


                <div class="stat-icon">

                    📊

                </div>

            </div>


        </div>


    </div>



    <!-- ==========================
         PROGRESS
    =========================== -->

    <div class="progress-card">


        <div class="progress-header">


            <h2>

                📈 Today's Progress

            </h2>


            <span class="progress-percent">

                <?php
                echo $today_completed;
                ?>

                /

                <?php
                echo $total_habits;
                ?>

                Completed

            </span>


        </div>


        <div class="progress-bar">


            <div class="progress-fill">

            </div>


        </div>


    </div>



    <!-- ==========================
         HABITS
    =========================== -->

    <div class="habits-header">


        <h2>

            🌱 My Habits

        </h2>


        <a
            href="progress.php"
            class="view-progress">

            View Full Progress →

        </a>


    </div>



    <?php

    if (mysqli_num_rows($result) > 0) {

    ?>


        <div class="habits-grid">


        <?php while ($habit =
            mysqli_fetch_assoc($result)) {

        ?>


            <div class="habit-card
                <?php
                if (
                    $habit["completed_today"]
                    == 1
                ) {
                    echo "completed";
                }
                ?>">


                <div class="habit-top">


                    <div>


                        <div class="habit-name">

                            <?php

                            echo htmlspecialchars(
                                $habit["name"]
                            );

                            ?>

                        </div>


                        <div class="habit-description">

                            <?php

                            if (
                                !empty(
                                    $habit["description"]
                                )
                            ) {

                                echo htmlspecialchars(
                                    $habit["description"]
                                );

                            } else {

                                echo "No description";

                            }

                            ?>

                        </div>


                    </div>


                    <?php

                    if (
                        $habit["completed_today"]
                        == 1
                    ) {

                    ?>

                        <span
                            class="completed-badge">

                            ✓ Completed

                        </span>


                    <?php } ?>


                </div>



                <!-- HABIT INFORMATION -->

                <div class="habit-info">


                    <span class="info">

                        🔄
                        <?php

                        echo htmlspecialchars(
                            $habit["frequency"]
                        );

                        ?>

                    </span>


                    <span class="info">

                        🎯
                        <?php

                        echo $habit["target_days"];

                        ?>

                        days/week

                    </span>


                    <span class="info">

                        📅
                        Today

                    </span>


                </div>



                <!-- ACTIONS -->

                <div class="actions">


                    <?php

                    if (
                        $habit["completed_today"]
                        == 0
                    ) {

                    ?>


                        <a
                            href="complete_habit.php?id=<?php
                            echo $habit["habit_id"];
                            ?>"
                            class="action-btn complete">

                            ✅ Complete

                        </a>


                    <?php

                    } else {

                    ?>


                        <span
                            class="action-btn complete">

                            ✓ Completed

                        </span>


                    <?php

                    }

                    ?>


                    <a
                        href="edit_habit.php?id=<?php
                        echo $habit["habit_id"];
                        ?>"
                        class="action-btn edit">

                        ✏️ Edit

                    </a>


                    <a
                        href="delete_habit.php?id=<?php
                        echo $habit["habit_id"];
                        ?>"
                        class="action-btn delete">

                        🗑️ Delete

                    </a>


                </div>


            </div>


        <?php

        }

        ?>


        </div>


    <?php

    } else {

    ?>


        <!-- EMPTY STATE -->

        <div class="empty">


            <div class="empty-icon">

                🌱

            </div>


            <h2>

                No Habits Yet

            </h2>


            <p>

                Start your journey by adding
                your first habit.

            </p>


            <a
                href="add_habit.php"
                class="add-habit-btn">

                ➕ Add Your First Habit

            </a>


        </div>


    <?php

    }

    ?>


</div>


<!-- ==============================
     FOOTER
============================== -->

<footer>

    © 2026 Habit Tracker 🌱

</footer>


    

</body>

</html>