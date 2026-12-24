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

$sql = "SELECT habit_id, name, description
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
   DELETE HABIT
============================== */

if (isset($_POST["delete_habit"])) {

    /*
     * First delete habit logs
     */

    $log_sql =
        "DELETE FROM habit_logs
         WHERE habit_id = ?";

    $log_stmt =
        mysqli_prepare(
            $conn,
            $log_sql
        );

    mysqli_stmt_bind_param(
        $log_stmt,
        "i",
        $habit_id
    );

    mysqli_stmt_execute($log_stmt);

    mysqli_stmt_close($log_stmt);


    /*
     * Then delete habit
     */

    $delete_sql =
        "DELETE FROM habits
         WHERE habit_id = ?
         AND user_id = ?";

    $delete_stmt =
        mysqli_prepare(
            $conn,
            $delete_sql
        );

    mysqli_stmt_bind_param(
        $delete_stmt,
        "ii",
        $habit_id,
        $user_id
    );


    if (mysqli_stmt_execute($delete_stmt)) {

        mysqli_stmt_close($delete_stmt);

        header("Location: dashboard.php?deleted=1");
        exit();

    } else {

        $message =
            "Unable to delete habit.";

        $message_type = "error";

    }

    mysqli_stmt_close($delete_stmt);

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Delete Habit | Habit Tracker</title>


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

    display: flex;

    flex-direction: column;

    color: #263238;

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
        rgba(0, 0, 0, 0.08);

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
   MAIN
============================== */

.container {

    width: 90%;

    max-width: 550px;

    margin: auto;

}


/* ==============================
   DELETE CARD
============================== */

.delete-card {

    background: white;

    padding: 40px;

    border-radius: 20px;

    text-align: center;

    box-shadow:
        0 10px 30px
        rgba(0, 0, 0, 0.12);

}


/* ==============================
   ICON
============================== */

.delete-icon {

    width: 90px;

    height: 90px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #ffebee;

    display: flex;

    justify-content: center;

    align-items: center;

    font-size: 45px;

}


/* ==============================
   TITLE
============================== */

h1 {

    color: #c62828;

    margin-bottom: 12px;

    font-size: 30px;

}


.description {

    color: #777;

    line-height: 1.6;

    margin-bottom: 20px;

}


/* ==============================
   HABIT DETAILS
============================== */

.habit-name {

    background: #f8fff8;

    border: 1px solid #dcedc8;

    padding: 18px;

    border-radius: 10px;

    margin-bottom: 25px;

}


.habit-name strong {

    display: block;

    color: #2e7d32;

    font-size: 20px;

    margin-bottom: 6px;

}


.habit-name span {

    color: #777;

    font-size: 14px;

}


/* ==============================
   WARNING
============================== */

.warning {

    background: #fff3e0;

    color: #e65100;

    padding: 13px;

    border-radius: 8px;

    font-size: 14px;

    margin-bottom: 25px;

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

    border-radius: 9px;

    border: none;

    text-decoration: none;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

    text-align: center;

}


.cancel-btn {

    background: #eceff1;

    color: #455a64;

}


.cancel-btn:hover {

    background: #cfd8dc;

}


.delete-btn {

    background: #e53935;

    color: white;

}


.delete-btn:hover {

    background: #c62828;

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


    .delete-card {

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


    <div class="delete-card">


        <div class="delete-icon">

            🗑️

        </div>


        <h1>

            Delete Habit?

        </h1>


        <p class="description">

            Are you sure you want to delete
            this habit?

        </p>


        <!-- Habit Details -->

        <div class="habit-name">


            <strong>

                <?php

                echo htmlspecialchars(
                    $habit["name"]
                );

                ?>

            </strong>


            <span>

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

            </span>


        </div>


        <!-- Warning -->

        <div class="warning">

            ⚠️ This action cannot be undone.
            All progress records for this habit
            will also be deleted.

        </div>


        <!-- Error Message -->

        <?php if ($message != "") { ?>

            <div class="message error">

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php } ?>


        <!-- Delete Form -->

        <form method="POST">


            <div class="buttons">


                <a
                    href="dashboard.php"
                    class="btn cancel-btn">

                    Cancel

                </a>


                <button
                    type="submit"
                    name="delete_habit"
                    class="btn delete-btn">

                    🗑️ Yes, Delete

                </button>


            </div>


        </form>


    </div>

</div>


<footer>

    © 2026 Habit Tracker 🌱

</footer>


</body>

</html>