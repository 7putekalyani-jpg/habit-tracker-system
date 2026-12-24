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

$message = "";
$message_type = "";


/* ==============================
   GET HABIT ID
============================== */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    header("Location: dashboard.php");
    exit();

}

$habit_id = intval($_GET["id"]);


/* ==============================
   GET HABIT DETAILS
============================== */

$sql = "SELECT habit_id, name, description,
               frequency, target_days
        FROM habits
        WHERE habit_id = ?
        AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $habit_id,
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) != 1) {

    mysqli_stmt_close($stmt);

    header("Location: dashboard.php");
    exit();

}

$habit = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


/* ==============================
   TODAY'S DATE
============================== */

$today = date("Y-m-d");


/* ==============================
   CHECK IF ALREADY COMPLETED
============================== */

$sql = "SELECT log_id
        FROM habit_logs
        WHERE habit_id = ?
        AND log_date = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $habit_id,
    $today
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$already_completed =
    mysqli_num_rows($result) > 0;

mysqli_stmt_close($stmt);


/* ==============================
   COMPLETE HABIT
============================== */

if (isset($_POST["complete_habit"])) {

    if ($already_completed) {

        $message =
            "This habit is already completed today.";

        $message_type = "error";

    } else {

        $sql = "INSERT INTO habit_logs
                (habit_id, log_date, completed)
                VALUES (?, ?, TRUE)";

        $stmt = mysqli_prepare(
            $conn,
            $sql
        );

        mysqli_stmt_bind_param(
            $stmt,
            "is",
            $habit_id,
            $today
        );


        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            header(
                "Location: dashboard.php?completed=1"
            );

            exit();

        } else {

            $message =
                "Unable to complete habit.";

            $message_type = "error";

        }

        mysqli_stmt_close($stmt);

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Complete Habit | Habit Tracker</title>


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

    min-height: 100vh;

    background: #f1f8f3;

    color: #263238;

    display: flex;

    flex-direction: column;

}


/* ==============================
   NAVBAR
============================== */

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

    color: #2e7d32;

}


.nav-links {

    display: flex;

    gap: 10px;

}


.nav-links a {

    text-decoration: none;

    color: #555;

    font-weight: bold;

    padding: 9px 14px;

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


/* ==============================
   MAIN CONTAINER
============================== */

.container {

    width: 90%;

    max-width: 600px;

    margin: auto;

}


/* ==============================
   CARD
============================== */

.complete-card {

    background: white;

    padding: 40px;

    border-radius: 20px;

    text-align: center;

    box-shadow:
        0 10px 30px
        rgba(0,0,0,0.12);

}


/* ==============================
   ICON
============================== */

.complete-icon {

    width: 95px;

    height: 95px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #e8f5e9;

    display: flex;

    justify-content: center;

    align-items: center;

    font-size: 48px;

}


/* ==============================
   TITLE
============================== */

h1 {

    color: #2e7d32;

    font-size: 30px;

    margin-bottom: 10px;

}


.description {

    color: #777;

    line-height: 1.6;

    margin-bottom: 25px;

}


/* ==============================
   HABIT DETAILS
============================== */

.habit-details {

    background: #f8fff8;

    border: 1px solid #dcedc8;

    padding: 20px;

    border-radius: 12px;

    margin-bottom: 20px;

}


.habit-details h2 {

    color: #2e7d32;

    font-size: 22px;

    margin-bottom: 8px;

}


.habit-description {

    color: #777;

    font-size: 14px;

    margin-bottom: 15px;

}


.habit-info {

    display: flex;

    justify-content: center;

    gap: 20px;

    flex-wrap: wrap;

}


.info-item {

    background: white;

    padding: 10px 15px;

    border-radius: 8px;

    border: 1px solid #eee;

    font-size: 13px;

}


.info-item strong {

    color: #2e7d32;

}


/* ==============================
   DATE
============================== */

.today {

    color: #777;

    font-size: 14px;

    margin-bottom: 20px;

}


/* ==============================
   MESSAGE
============================== */

.message {

    padding: 13px;

    border-radius: 8px;

    margin-bottom: 20px;

    font-weight: bold;

}


.error {

    background: #ffebee;

    color: #c62828;

}


/* ==============================
   BUTTONS
============================== */

.buttons {

    display: flex;

    gap: 12px;

}


.btn {

    flex: 1;

    padding: 13px;

    border: none;

    border-radius: 9px;

    text-decoration: none;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

    text-align: center;

}


.complete-btn {

    background: #4caf50;

    color: white;

}


.complete-btn:hover {

    background: #388e3c;

}


.cancel-btn {

    background: #eceff1;

    color: #455a64;

}


.cancel-btn:hover {

    background: #cfd8dc;

}


/* ==============================
   COMPLETED STATE
============================== */

.completed-box {

    background: #e8f5e9;

    border: 1px solid #a5d6a7;

    color: #2e7d32;

    padding: 15px;

    border-radius: 10px;

    margin-bottom: 20px;

    font-weight: bold;

}


/* ==============================
   FOOTER
============================== */

footer {

    text-align: center;

    padding: 20px;

    color: #777;

    font-size: 13px;

}


/* ==============================
   RESPONSIVE
============================== */

@media(max-width:600px) {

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


    .complete-card {

        padding: 30px 20px;

    }


    .buttons {

        flex-direction: column;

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
            Dashboard
        </a>


        <a href="profile.php">
            Profile
        </a>


        <a href="progress.php">
            Progress
        </a>


        <a
            href="logout.php"
            class="logout">

            Logout

        </a>


    </div>


</nav>


<!-- ==============================
     MAIN
============================== -->

<div class="container">


    <div class="complete-card">


        <div class="complete-icon">

            <?php

            if ($already_completed) {

                echo "✅";

            } else {

                echo "🎯";

            }

            ?>

        </div>


        <?php if ($already_completed) { ?>


            <h1>

                Already Completed!

            </h1>


            <div class="completed-box">

                ✅ You have already completed this
                habit today.

            </div>


        <?php } else { ?>


            <h1>

                Complete Habit

            </h1>


            <p class="description">

                Great job! Mark this habit as
                completed for today.

            </p>


        <?php } ?>


        <!-- HABIT DETAILS -->

        <div class="habit-details">


            <h2>

                <?php

                echo htmlspecialchars(
                    $habit["name"]
                );

                ?>

            </h2>


            <p class="habit-description">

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

            </p>


            <div class="habit-info">


                <div class="info-item">

                    Frequency:

                    <strong>

                        <?php

                        echo htmlspecialchars(
                            $habit["frequency"]
                        );

                        ?>

                    </strong>

                </div>


                <div class="info-item">

                    Target:

                    <strong>

                        <?php

                        echo $habit["target_days"];

                        ?>

                        days/week

                    </strong>

                </div>


            </div>


        </div>


        <div class="today">

            📅 Today:

            <strong>

                <?php

                echo date(
                    "d M Y"
                );

                ?>

            </strong>

        </div>


        <!-- ERROR MESSAGE -->

        <?php if ($message != "") { ?>

            <div class="message error">

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php } ?>


        <!-- BUTTONS -->

        <div class="buttons">


            <a
                href="dashboard.php"
                class="btn cancel-btn">

                ← Back

            </a>


            <?php if (!$already_completed) { ?>


                <form
                    method="POST"
                    style="flex:1;">

                    <button
                        type="submit"
                        name="complete_habit"
                        class="btn complete-btn"
                        style="width:100%;">

                        ✅ Mark as Complete

                    </button>

                </form>


            <?php } else { ?>


                <a
                    href="dashboard.php"
                    class="btn complete-btn">

                    ✅ Done

                </a>


            <?php } ?>


        </div>


    </div>

</div>


<footer>

    © 2026 Habit Tracker 🌱

</footer>


</body>

</html>