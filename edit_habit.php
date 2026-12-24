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


/* ==============================
   GET HABIT ID
============================== */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    header("Location: dashboard.php");
    exit();

}

$habit_id = intval($_GET["id"]);

$message = "";
$message_type = "";


/* ==============================
   UPDATE HABIT
============================== */

if (isset($_POST["update_habit"])) {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $frequency = $_POST["frequency"];
    $target_days = intval($_POST["target_days"]);


    if (empty($name)) {

        $message = "Please enter habit name.";
        $message_type = "error";

    } elseif ($target_days < 1 || $target_days > 7) {

        $message = "Target days must be between 1 and 7.";
        $message_type = "error";

    } else {

        /*
         * Update only the habit belonging
         * to the logged-in user.
         */

        $sql = "UPDATE habits
                SET name = ?,
                    description = ?,
                    frequency = ?,
                    target_days = ?
                WHERE habit_id = ?
                AND user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssiii",
            $name,
            $description,
            $frequency,
            $target_days,
            $habit_id,
            $user_id
        );


        if (mysqli_stmt_execute($stmt)) {

            if (mysqli_stmt_affected_rows($stmt) > 0) {

                $message =
                    "Habit updated successfully.";

                $message_type = "success";

            } else {

                /*
                 * It may be unchanged or
                 * habit may not belong to user.
                 */

                $message =
                    "No changes were made.";

                $message_type = "error";

            }

        } else {

            $message =
                "Unable to update habit.";

            $message_type = "error";

        }

        mysqli_stmt_close($stmt);

    }

}


/* ==============================
   GET HABIT DETAILS
============================== */

$sql = "SELECT habit_id,
               name,
               description,
               frequency,
               target_days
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


/* Habit Not Found */

if (mysqli_num_rows($result) != 1) {

    mysqli_stmt_close($stmt);

    header("Location: dashboard.php");
    exit();

}

$habit = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Habit | Habit Tracker</title>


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
   MAIN CONTAINER
============================== */

.container {

    width: 90%;

    max-width: 650px;

    margin: 45px auto;

}


/* ==============================
   PAGE TITLE
============================== */

.page-title {

    text-align: center;

    margin-bottom: 25px;

}


.page-title h1 {

    color: #1b5e20;

    font-size: 32px;

    margin-bottom: 8px;

}


.page-title p {

    color: #777;

}


/* ==============================
   FORM CARD
============================== */

.form-card {

    background: white;

    padding: 35px;

    border-radius: 18px;

    box-shadow:
        0 8px 25px
        rgba(0, 0, 0, 0.10);

}


/* ==============================
   MESSAGE
============================== */

.message {

    padding: 13px;

    border-radius: 8px;

    margin-bottom: 20px;

    text-align: center;

    font-weight: bold;

}


.success {

    background: #e8f5e9;

    color: #2e7d32;

}


.error {

    background: #ffebee;

    color: #c62828;

}


/* ==============================
   FORM GROUP
============================== */

.form-group {

    margin-bottom: 20px;

}


label {

    display: block;

    font-weight: bold;

    margin-bottom: 8px;

    color: #444;

}


input,
textarea,
select {

    width: 100%;

    padding: 13px;

    border: 1px solid #ccc;

    border-radius: 9px;

    font-size: 15px;

    font-family: Arial;

}


input:focus,
textarea:focus,
select:focus {

    outline: none;

    border-color: #4caf50;

    box-shadow:
        0 0 5px
        rgba(76, 175, 80, 0.25);

}


textarea {

    min-height: 110px;

    resize: vertical;

}


/* ==============================
   BUTTONS
============================== */

.buttons {

    display: flex;

    gap: 12px;

    margin-top: 25px;

}


.btn {

    flex: 1;

    padding: 13px;

    border: none;

    border-radius: 9px;

    text-align: center;

    text-decoration: none;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

}


.update-btn {

    background: #4caf50;

    color: white;

}


.update-btn:hover {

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
   HABIT ICON
============================== */

.habit-icon {

    width: 75px;

    height: 75px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #e8f5e9;

    display: flex;

    justify-content: center;

    align-items: center;

    font-size: 40px;

}


/* ==============================
   FOOTER
============================== */

footer {

    text-align: center;

    padding: 25px;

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

        margin: 25px auto;

    }


    .form-card {

        padding: 25px 20px;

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


    <div class="page-title">

        <h1>
            ✏️ Edit Habit
        </h1>

        <p>
            Update your habit details below.
        </p>

    </div>


    <div class="form-card">


        <div class="habit-icon">

            🌱

        </div>


        <!-- MESSAGE -->

        <?php if ($message != "") { ?>

            <div class="message
            <?php echo $message_type; ?>">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php } ?>


        <!-- FORM -->

        <form method="POST">


            <!-- Habit Name -->

            <div class="form-group">

                <label for="name">

                    Habit Name

                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php
                    echo htmlspecialchars(
                        $habit["name"]
                    );
                    ?>"
                    placeholder="Example: Exercise"
                    required
                >

            </div>


            <!-- Description -->

            <div class="form-group">

                <label for="description">

                    Description

                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter habit description..."
                ><?php
                echo htmlspecialchars(
                    $habit["description"]
                );
                ?></textarea>

            </div>


            <!-- Frequency -->

            <div class="form-group">

                <label for="frequency">

                    Frequency

                </label>

                <select
                    id="frequency"
                    name="frequency"
                    required
                >

                    <option
                        value="Daily"
                        <?php
                        if (
                            $habit["frequency"]
                            == "Daily"
                        ) {
                            echo "selected";
                        }
                        ?>
                    >
                        Daily
                    </option>


                    <option
                        value="Weekly"
                        <?php
                        if (
                            $habit["frequency"]
                            == "Weekly"
                        ) {
                            echo "selected";
                        }
                        ?>
                    >
                        Weekly
                    </option>


                    <option
                        value="Monthly"
                        <?php
                        if (
                            $habit["frequency"]
                            == "Monthly"
                        ) {
                            echo "selected";
                        }
                        ?>
                    >
                        Monthly
                    </option>

                </select>

            </div>


            <!-- Target Days -->

            <div class="form-group">

                <label for="target_days">

                    Target Days Per Week

                </label>

                <input
                    type="number"
                    id="target_days"
                    name="target_days"
                    min="1"
                    max="7"
                    value="<?php
                    echo $habit["target_days"];
                    ?>"
                    required
                >

            </div>


            <!-- Buttons -->

            <div class="buttons">


                <a
                    href="dashboard.php"
                    class="btn cancel-btn">

                    Cancel

                </a>


                <button
                    type="submit"
                    name="update_habit"
                    class="btn update-btn">

                    💾 Update Habit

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