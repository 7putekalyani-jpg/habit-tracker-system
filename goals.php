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
$message = "";


/* ==========================================
   DELETE GOAL
========================================== */

if (isset($_GET["delete"])) {

    $goal_id = intval($_GET["delete"]);

    $sql = "DELETE FROM goals
            WHERE goal_id = ?
            AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $goal_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: goals.php");
    exit();
}


/* ==========================================
   ADD GOAL
========================================== */

if (isset($_POST["add_goal"])) {

    $goal_title = trim($_POST["goal_title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $target_value = intval($_POST["target_value"] ?? 0);
    $target_date = $_POST["target_date"] ?? "";


    if ($goal_title == "") {

        $message = "Please enter goal title.";

    } elseif ($target_value <= 0) {

        $message = "Target value must be greater than 0.";

    } else {

        $sql = "INSERT INTO goals
                (
                    user_id,
                    goal_title,
                    description,
                    target_value,
                    current_value,
                    target_date,
                    status
                )
                VALUES
                (?, ?, ?, ?, 0, ?, 'Active')";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "issis",
                $user_id,
                $goal_title,
                $description,
                $target_value,
                $target_date
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: goals.php");
                exit();

            } else {

                $message = "Unable to add goal.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Database error.";
        }
    }
}


/* ==========================================
   UPDATE GOAL PROGRESS
========================================== */

if (isset($_POST["update_goal"])) {

    $goal_id = intval($_POST["goal_id"] ?? 0);

    $current_value =
        intval($_POST["current_value"] ?? 0);


    /* GET TARGET VALUE */

    $sql = "SELECT target_value
            FROM goals
            WHERE goal_id = ?
            AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $goal_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $goal_data = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);


        if ($goal_data) {

            $target_value =
                intval($goal_data["target_value"]);


            /* PREVENT NEGATIVE VALUE */

            if ($current_value < 0) {
                $current_value = 0;
            }


            /* PREVENT VALUE GREATER THAN TARGET */

            if ($current_value > $target_value) {
                $current_value = $target_value;
            }


            /* SET STATUS */

            if ($current_value >= $target_value) {

                $status = "Completed";

            } else {

                $status = "Active";
            }


            /* UPDATE */

            $update_sql =
                "UPDATE goals
                 SET current_value = ?,
                     status = ?
                 WHERE goal_id = ?
                 AND user_id = ?";

            $stmt = mysqli_prepare(
                $conn,
                $update_sql
            );

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "isii",
                    $current_value,
                    $status,
                    $goal_id,
                    $user_id
                );

                mysqli_stmt_execute($stmt);

                mysqli_stmt_close($stmt);
            }
        }
    }


    header("Location: goals.php");
    exit();
}


/* ==========================================
   GET GOALS
========================================== */

$sql = "SELECT *
        FROM goals
        WHERE user_id = ?
        ORDER BY goal_id DESC";

$stmt = mysqli_prepare($conn, $sql);

$goals = [];

if ($stmt) {

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $user_id
    );

    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);


    while ($row = mysqli_fetch_assoc($result)) {

        $goals[] = $row;
    }

    mysqli_stmt_close($stmt);
}


/* ==========================================
   COUNT GOALS
========================================== */

$total_goals = count($goals);

$completed_goals = 0;
$active_goals = 0;


foreach ($goals as $goal) {

    if (
        isset($goal["status"]) &&
        $goal["status"] == "Completed"
    ) {

        $completed_goals++;

    } else {

        $active_goals++;
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Goals | Habit Tracker</title>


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
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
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
   HEADER
========================================== */

.page-header {
    text-align: center;
    margin-bottom: 30px;
}


.page-header h1 {
    color: #0e0f0e;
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
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}


.summary-card {
    background: white;
    padding: 22px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
}


.summary-icon {
    font-size: 32px;
    margin-bottom: 8px;
}


.summary-number {
    font-size: 30px;
    font-weight: bold;
    color: #0b0b0b;
}


.summary-title {
    color: #777;
    margin-top: 5px;
}


/* ==========================================
   FORM CARD
========================================== */

.form-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
}


.form-card h2 {
    color: #0f0f0f;
    margin-bottom: 20px;
}


.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}


.form-group {
    margin-bottom: 17px;
}


label {
    display: block;
    font-weight: bold;
    margin-bottom: 7px;
    color: #444;
}


input,
textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    font-family: Arial, sans-serif;
}


textarea {
    min-height: 80px;
    resize: vertical;
}


input:focus,
textarea:focus {
    outline: none;
    border-color: #4caf50;
}


/* ==========================================
   BUTTON
========================================== */

.btn {
    border: none;
    padding: 11px 18px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}


.add-btn {
    background: #4563ed;
    color: white;
}


.add-btn:hover {
    background: #388e3c;
}


/* ==========================================
   MESSAGE
========================================== */

.message {
    padding: 12px;
    background: #ffebee;
    color: #c62828;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
}


/* ==========================================
   GOAL GRID
========================================== */

.goal-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}


/* ==========================================
   GOAL CARD
========================================== */

.goal-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    border-left: 5px solid #4caf50;
}


.goal-card.completed {
    border-left-color: #1565c0;
    background: #f8fbff;
}


/* ==========================================
   TITLE
========================================== */

.goal-title {
    color: #0b0b0b;
    font-size: 21px;
    font-weight: bold;
    margin-bottom: 8px;
}


.goal-card.completed .goal-title {
    color: #1565c0;
}


/* ==========================================
   DESCRIPTION
========================================== */

.description {
    color: #777;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 18px;
}


/* ==========================================
   VALUES
========================================== */

.goal-values {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 14px;
    font-weight: bold;
}


/* ==========================================
   PROGRESS BAR
========================================== */

.progress-bar {
    width: 100%;
    height: 16px;
    background: #e0e0e0;
    border-radius: 20px;
    overflow: hidden;
}


.progress-fill {
    height: 100%;
    background: #4caf50;
    border-radius: 20px;
}


/* ==========================================
   DATE
========================================== */

.target-date {
    margin-top: 15px;
    color: #777;
    font-size: 13px;
}


/* ==========================================
   STATUS
========================================== */

.status {
    display: inline-block;
    margin-top: 15px;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}


.active {
    background: #fff8e1;
    color: #f57f17;
}


.completed-status {
    background: #e3f2fd;
    color: #1565c0;
}


/* ==========================================
   UPDATE FORM
========================================== */

.update-form {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}


.update-form input {
    width: 100px;
    margin-right: 8px;
}


.update-btn {
    padding: 9px 13px;
    border: none;
    border-radius: 7px;
    background: #2196f3;
    color: white;
    font-weight: bold;
    cursor: pointer;
}


.update-btn:hover {
    background: #1976d2;
}


/* ==========================================
   DELETE BUTTON
========================================== */

.delete-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 13px;
    background: #ffebee;
    color: #c62828;
    text-decoration: none;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
}


.delete-btn:hover {
    background: #ffcdd2;
}


/* ==========================================
   EMPTY
========================================== */

.empty {
    background: white;
    padding: 50px 20px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
}


.empty-icon {
    font-size: 55px;
    margin-bottom: 15px;
}


.empty h2 {
    color: #0e0f0e;
    margin-bottom: 10px;
}


.empty p {
    color: #777;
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

    .goal-grid {
        grid-template-columns: 1fr;
    }
}


@media (max-width: 700px) {

    .navbar {
        flex-direction: column;
        gap: 12px;
        padding: 15px 5%;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
    }

    .nav-links a {
        font-size: 11px;
        padding: 7px 8px;
    }

    .container {
        width: 94%;
    }

    .summary {
        grid-template-columns: 1fr;
    }

    .form-row {
        grid-template-columns: 1fr;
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
            🏠Dashboard
        </a>

        <a href="progress.php">
           📊Progress
        </a>

        <a href="categories.php">
            🏷️ Categories
        </a>

        <a href="goals.php">
            🎯 Goals
        </a>

        <a href="achievements.php">
            🏆 Achievements
        </a>

        <a href="reminders.php">
            🔔 Reminders
        </a>

        <a href="profile.php">
            👤 Profile
        </a>

        <a href="settings.php">
            ⚙️ Settings
        </a>

        <a href="logout.php" class="logout">
            🚪 Logout
        </a>

    </div>

</nav>


<!-- ==========================================
     MAIN
========================================== -->

<div class="container">


    <!-- HEADER -->

    <div class="page-header">

        <h1>
            🎯 My Goals
        </h1>

        <p>
            Set goals and track your progress.
        </p>

    </div>


    <!-- ======================================
         SUMMARY
    ======================================= -->

    <div class="summary">


        <div class="summary-card">

            <div class="summary-icon">
                🎯
            </div>

            <div class="summary-number">
                <?php echo $total_goals; ?>
            </div>

            <div class="summary-title">
                Total Goals
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                🔄
            </div>

            <div class="summary-number">
                <?php echo $active_goals; ?>
            </div>

            <div class="summary-title">
                Active Goals
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                ✅
            </div>

            <div class="summary-number">
                <?php echo $completed_goals; ?>
            </div>

            <div class="summary-title">
                Completed Goals
            </div>

        </div>

    </div>


    <!-- ======================================
         MESSAGE
    ======================================= -->

    <?php if ($message != "") { ?>

        <div class="message">

            <?php
            echo htmlspecialchars($message);
            ?>

        </div>

    <?php } ?>


    <!-- ======================================
         ADD GOAL FORM
    ======================================= -->

    <div class="form-card">

        <h2>
            ➕ Add New Goal
        </h2>


        <form method="POST" action="">


            <div class="form-row">


                <div class="form-group">

                    <label>
                        Goal Title
                    </label>

                    <input
                        type="text"
                        name="goal_title"
                        placeholder="Example: Read 10 Books"
                        required>

                </div>


                <div class="form-group">

                    <label>
                        Target Value
                    </label>

                    <input
                        type="number"
                        name="target_value"
                        min="1"
                        placeholder="Example: 10"
                        required>

                </div>

            </div>


            <div class="form-row">


                <div class="form-group">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        placeholder="Describe your goal..."></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Target Date
                    </label>

                    <input
                        type="date"
                        name="target_date">

                </div>

            </div>


            <button
                type="submit"
                name="add_goal"
                class="btn add-btn">

                ➕ Add Goal

            </button>


        </form>

    </div>


    <!-- ======================================
         GOAL LIST
    ======================================= -->

    <?php if ($total_goals > 0) { ?>


        <div class="goal-grid">


            <?php foreach ($goals as $goal) {


                $target =
                    intval(
                        $goal["target_value"]
                    );


                $current =
                    intval(
                        $goal["current_value"]
                    );


                /* CALCULATE PERCENTAGE */

                if ($target > 0) {

                    $percentage =
                        round(
                            ($current / $target) * 100
                        );

                } else {

                    $percentage = 0;
                }


                if ($percentage > 100) {
                    $percentage = 100;
                }


                if ($percentage < 0) {
                    $percentage = 0;
                }


                $is_completed =
                    (
                        isset($goal["status"]) &&
                        $goal["status"] == "Completed"
                    );

            ?>


                <!-- GOAL CARD -->

                <div class="goal-card

                    <?php
                    if ($is_completed) {
                        echo "completed";
                    }
                    ?>

                ">


                    <!-- TITLE -->

                    <div class="goal-title">

                        🎯

                        <?php
                        echo htmlspecialchars(
                            $goal["goal_title"]
                        );
                        ?>

                    </div>


                    <!-- DESCRIPTION -->

                    <?php if (
                        !empty($goal["description"])
                    ) { ?>

                        <div class="description">

                            <?php
                            echo htmlspecialchars(
                                $goal["description"]
                            );
                            ?>

                        </div>

                    <?php } ?>


                    <!-- VALUES -->

                    <div class="goal-values">

                        <span>
                            Progress:
                            <?php echo $current; ?>
                            /
                            <?php echo $target; ?>
                        </span>


                        <span>
                            <?php echo $percentage; ?>%
                        </span>

                    </div>


                    <!-- PROGRESS BAR -->

                    <div class="progress-bar">

                        <div
                            class="progress-fill"
                            style="width: <?php echo $percentage; ?>%;">

                        </div>

                    </div>


                    <!-- DATE -->

                    <?php if (
                        !empty($goal["target_date"])
                    ) { ?>

                        <div class="target-date">

                            📅 <strong>Target Date:</strong>

                            <?php
                            echo htmlspecialchars(
                                $goal["target_date"]
                            );
                            ?>

                        </div>

                    <?php } ?>


                    <!-- STATUS -->

                    <?php if ($is_completed) { ?>

                        <span class="status completed-status">

                            ✅ Completed

                        </span>

                    <?php } else { ?>

                        <span class="status active">

                            🔄 Active

                        </span>

                    <?php } ?>


                    <!-- UPDATE FORM -->

                    <?php if (!$is_completed) { ?>

                        <div class="update-form">

                            <form
                                method="POST"
                                action="">


                                <input
                                    type="hidden"
                                    name="goal_id"
                                    value="<?php
                                    echo intval(
                                        $goal["goal_id"]
                                    );
                                    ?>">


                                <label>
                                    Update Progress
                                </label>


                                <input
                                    type="number"
                                    name="current_value"
                                    min="0"
                                    max="<?php
                                    echo $target;
                                    ?>"
                                    value="<?php
                                    echo $current;
                                    ?>"
                                    required>


                                <button
                                    type="submit"
                                    name="update_goal"
                                    class="update-btn">

                                    Update

                                </button>


                            </form>

                        </div>

                    <?php } ?>


                    <!-- DELETE -->

                    <a
                        href="goals.php?delete=<?php
                        echo intval(
                            $goal["goal_id"]
                        );
                        ?>"
                        class="delete-btn"
                        onclick="return confirm('Are you sure you want to delete this goal?');">

                        🗑️ Delete

                    </a>


                </div>


            <?php } ?>


        </div>


    <?php } else { ?>


        <!-- EMPTY -->

        <div class="empty">

            <div class="empty-icon">
                🎯
            </div>

            <h2>
                No Goals Yet
            </h2>

            <p>
                Add your first goal and start tracking your progress.
            </p>

        </div>


    <?php } ?>


</div>


<!-- ==========================================
     FOOTER
========================================== -->

<footer>

    © 2026 Habit Tracker | Stay Consistent 🌱

</footer>


</body>

</html>