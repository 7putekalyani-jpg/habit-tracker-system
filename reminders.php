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
   DELETE REMINDER
========================================== */

if (isset($_GET["delete"]) && is_numeric($_GET["delete"])) {

    $reminder_id = (int) $_GET["delete"];

    $sql = "DELETE FROM reminders
            WHERE reminder_id = ?
            AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $reminder_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: reminders.php");
    exit();
}


/* ==========================================
   TOGGLE REMINDER
========================================== */

if (isset($_GET["toggle"]) && is_numeric($_GET["toggle"])) {

    $reminder_id = (int) $_GET["toggle"];

    $sql = "UPDATE reminders
            SET status =
                CASE
                    WHEN status = 'Active'
                    THEN 'Inactive'
                    ELSE 'Active'
                END
            WHERE reminder_id = ?
            AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $reminder_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: reminders.php");
    exit();
}


/* ==========================================
   ADD REMINDER
========================================== */

if (isset($_POST["add_reminder"])) {

    $reminder_title = trim(
        $_POST["reminder_title"] ?? ""
    );

    $reminder_time = trim(
        $_POST["reminder_time"] ?? ""
    );

    $repeat_type = trim(
        $_POST["repeat_type"] ?? "Daily"
    );

    $message_text = trim(
        $_POST["message"] ?? ""
    );


    if ($reminder_title === "") {

        $message = "Please enter reminder title.";

    } elseif ($reminder_time === "") {

        $message = "Please select reminder time.";

    } else {

        $sql = "INSERT INTO reminders
                (
                    user_id,
                    reminder_title,
                    reminder_time,
                    repeat_type,
                    message,
                    status
                )
                VALUES
                (?, ?, ?, ?, ?, 'Active')";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "issss",
                $user_id,
                $reminder_title,
                $reminder_time,
                $repeat_type,
                $message_text
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: reminders.php");
                exit();

            } else {

                $message = "Unable to add reminder.";

                mysqli_stmt_close($stmt);
            }

        } else {

            $message = "Database error.";
        }
    }
}


/* ==========================================
   GET REMINDERS
========================================== */

$reminders = [];

$total_reminders = 0;
$active_reminders = 0;
$inactive_reminders = 0;


$sql = "SELECT *
        FROM reminders
        WHERE user_id = ?
        ORDER BY reminder_time ASC";


$stmt = mysqli_prepare($conn, $sql);


if ($stmt) {

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $user_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);


    while ($row = mysqli_fetch_assoc($result)) {

        $reminders[] = $row;

        $total_reminders++;

        if ($row["status"] === "Active") {

            $active_reminders++;

        } else {

            $inactive_reminders++;
        }
    }


    mysqli_stmt_close($stmt);
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Reminders | Habit Tracker</title>


<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    font-family: Arial, sans-serif;

    background: #f1f8f3;

    color: #263238;

    min-height: 100vh;
}


/* NAVBAR */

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

    flex-wrap: wrap;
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


/* CONTAINER */

.container {

    width: 90%;

    max-width: 1100px;

    margin: 35px auto;
}


/* HEADER */

.page-header {

    text-align: center;

    margin-bottom: 30px;
}

.page-header h1 {

    color: #040404;

    font-size: 32px;

    margin-bottom: 8px;
}

.page-header p {

    color: #777;
}


/* SUMMARY */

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

    color: #0d0d0d;
}

.summary-title {

    color: #777;

    margin-top: 5px;
}


/* FORM */

.form-card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    margin-bottom: 30px;

    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
}

.form-card h2 {

    color: #080808;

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
select {

    width: 100%;

    padding: 12px;

    border: 1px solid #ccc;

    border-radius: 8px;

    font-size: 15px;
}

input:focus,
select:focus {

    outline: none;

    border-color: #4caf50;
}


/* ADD BUTTON */

.add-btn {

    padding: 11px 18px;

    border: none;

    border-radius: 8px;

    background: #5d6de3;

    color: white;

    font-weight: bold;

    cursor: pointer;
}

.add-btn:hover {

    background: #388e3c;
}


/* MESSAGE */

.message {

    padding: 12px;

    background: #ffebee;

    color: #c62828;

    border-radius: 8px;

    margin-bottom: 20px;

    text-align: center;

    font-weight: bold;
}


/* REMINDER GRID */

.reminder-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 20px;
}


/* REMINDER CARD */

.reminder-card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    box-shadow: 0 5px 18px rgba(0,0,0,0.08);

    border-left: 5px solid #4caf50;
}

.reminder-card.inactive {

    border-left-color: #9e9e9e;

    opacity: 0.75;
}


/* TOP */

.reminder-top {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 10px;
}

.reminder-title {

    color: #f34343;

    font-size: 20px;

    font-weight: bold;
}


/* TIME */

.reminder-time {

    font-size: 32px;

    font-weight: bold;

    color: #1565c0;

    margin: 18px 0;
}


/* INFO */

.info {

    color: #666;

    font-size: 14px;

    line-height: 1.8;
}


/* STATUS */

.status {

    display: inline-block;

    padding: 7px 13px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}

.active {

    background: #e8f5e9;

    color: #1dd868;
}

.inactive-status {

    background: #eeeeee;

    color: #757575;
}


/* ACTIONS */

.actions {

    display: flex;

    gap: 10px;

    margin-top: 20px;

    flex-wrap: wrap;
}

.action-btn {

    padding: 8px 13px;

    border-radius: 7px;

    text-decoration: none;

    font-size: 13px;

    font-weight: bold;
}

.toggle-btn {

    background: #e3f2fd;

    color: #1565c0;
}

.delete-btn {

    background: #ffebee;

    color: #c62828;
}


/* EMPTY */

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

    color: #f9344b;

    margin-bottom: 8px;
}

.empty p {

    color: #777;
}


/* FOOTER */

footer {

    text-align: center;

    padding: 30px;

    color: #777;

    font-size: 13px;
}


/* MOBILE */

@media (max-width: 900px) {

    .reminder-grid {

        grid-template-columns: 1fr;
    }
}


@media (max-width: 700px) {

    .navbar {

        flex-direction: column;

        gap: 12px;
    }

    .summary {

        grid-template-columns: 1fr;
    }

    .form-row {

        grid-template-columns: 1fr;
    }

    .container {

        width: 94%;
    }

    .nav-links a {

        font-size: 11px;

        padding: 7px 8px;
    }
}

</style>

</head>


<body>


<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        🌱 Habit Tracker
    </div>

    <div class="nav-links">

        <a href="dashboard.php">🏠Dashboard</a>

        <a href="progress.php">📊Progress</a>

        <a href="categories.php">🏷️Categories</a>

        <a href="goals.php">🎯Goals</a>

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
            Logout
        </a>

    </div>

</nav>


<!-- MAIN -->

<div class="container">


    <!-- HEADER -->

    <div class="page-header">

        <h1>
            🔔 My Reminders
        </h1>

        <p>
            Create reminders to stay consistent
            with your habits.
        </p>

    </div>


    <!-- SUMMARY -->

    <div class="summary">


        <div class="summary-card">

            <div class="summary-icon">
                🔔
            </div>

            <div class="summary-number">
                <?php echo $total_reminders; ?>
            </div>

            <div class="summary-title">
                Total Reminders
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                🟢
            </div>

            <div class="summary-number">
                <?php echo $active_reminders; ?>
            </div>

            <div class="summary-title">
                Active
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                ⚪
            </div>

            <div class="summary-number">
                <?php echo $inactive_reminders; ?>
            </div>

            <div class="summary-title">
                Inactive
            </div>

        </div>

    </div>


    <!-- MESSAGE -->

    <?php if ($message !== "") { ?>

        <div class="message">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>


    <!-- ADD REMINDER -->

    <div class="form-card">

        <h2>
            ➕ Add New Reminder
        </h2>


        <form method="POST" action="">


            <div class="form-row">


                <div class="form-group">

                    <label>
                        Reminder Title
                    </label>

                    <input
                        type="text"
                        name="reminder_title"
                        placeholder="Example: Morning Exercise"
                        required>

                </div>


                <div class="form-group">

                    <label>
                        Reminder Time
                    </label>

                    <input
                        type="time"
                        name="reminder_time"
                        required>

                </div>

            </div>


            <div class="form-row">


                <div class="form-group">

                    <label>
                        Repeat
                    </label>

                    <select name="repeat_type">

                        <option value="Daily">
                            Daily
                        </option>

                        <option value="Weekly">
                            Weekly
                        </option>

                        <option value="Monthly">
                            Monthly
                        </option>

                        <option value="Once">
                            Once
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Message
                    </label>

                    <input
                        type="text"
                        name="message"
                        placeholder="Example: Time to exercise!">

                </div>

            </div>


            <button
                type="submit"
                name="add_reminder"
                class="add-btn">

                🔔 Add Reminder

            </button>


        </form>

    </div>


    <!-- REMINDER LIST -->

    <?php if ($total_reminders > 0) { ?>


        <div class="reminder-grid">


            <?php foreach ($reminders as $reminder) { ?>


                <?php

                $is_active =
                    ($reminder["status"] === "Active");

                ?>


                <div class="reminder-card
                    <?php
                    echo $is_active ? "" : "inactive";
                    ?>">


                    <div class="reminder-top">


                        <div class="reminder-title">

                            🔔

                            <?php
                            echo htmlspecialchars(
                                $reminder["reminder_title"]
                            );
                            ?>

                        </div>


                        <?php if ($is_active) { ?>

                            <span class="status active">
                                Active
                            </span>

                        <?php } else { ?>

                            <span class="status inactive-status">
                                Inactive
                            </span>

                        <?php } ?>


                    </div>


                    <!-- TIME -->

                    <div class="reminder-time">

                        ⏰

                        <?php

                        echo date(
                            "h:i A",
                            strtotime(
                                $reminder["reminder_time"]
                            )
                        );

                        ?>

                    </div>


                    <!-- INFO -->

                    <div class="info">

                        <div>

                            🔄 <strong>Repeat:</strong>

                            <?php

                            echo htmlspecialchars(
                                $reminder["repeat_type"]
                            );

                            ?>

                        </div>


                        <?php if (!empty($reminder["message"])) { ?>

                            <div>

                                💬 <strong>Message:</strong>

                                <?php

                                echo htmlspecialchars(
                                    $reminder["message"]
                                );

                                ?>

                            </div>

                        <?php } ?>

                    </div>


                    <!-- ACTIONS -->

                    <div class="actions">


                        <a
                            href="reminders.php?toggle=<?php echo (int)$reminder["reminder_id"]; ?>"
                            class="action-btn toggle-btn">

                            <?php

                            echo $is_active
                                ? "⏸ Deactivate"
                                : "▶ Activate";

                            ?>

                        </a>


                        <a
                            href="reminders.php?delete=<?php echo (int)$reminder["reminder_id"]; ?>"
                            class="action-btn delete-btn"
                            onclick="return confirm('Are you sure you want to delete this reminder?');">

                            🗑 Delete

                        </a>


                    </div>


                </div>


            <?php } ?>


        </div>


    <?php } else { ?>


        <div class="empty">

            <div class="empty-icon">
                🔔
            </div>

            <h2>
                No Reminders Yet
            </h2>

            <p>
                Add your first reminder to stay
                consistent with your habits.
            </p>

        </div>


    <?php } ?>


</div>


<!-- FOOTER -->

<footer>

    © 2026 Habit Tracker | Stay Consistent 🌱

</footer>


</body>

</html>