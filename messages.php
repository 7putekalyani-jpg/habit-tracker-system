<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

$sql = "SELECT 
            h.habit_id,
            h.name,
            COALESCE(hl.completed, 0) AS completed
        FROM habits h
        LEFT JOIN habit_logs hl
            ON h.habit_id = hl.habit_id
            AND hl.log_date = ?
        WHERE h.user_id = ?
        AND h.status = 'active'
        ORDER BY h.habit_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $today, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$total_tasks = 0;
$completed_tasks = 0;
$pending_tasks = 0;

$tasks = [];

while ($row = mysqli_fetch_assoc($result)) {

    $total_tasks++;

    if ($row['completed'] == 1) {
        $completed_tasks++;
    } else {
        $pending_tasks++;
    }

    $tasks[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daily Messages - Habit Tracker</title>

<link rel="stylesheet" href="style.css">

<style>

/* ===== PAGE ===== */

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef2f7;
    color: #1e293b;
}

/* ===== MAIN CONTAINER ===== */

.message-container {
    max-width: 850px;
    margin: 50px auto;
    padding: 25px;
}

/* ===== MAIN TITLE ===== */

.message-container > h1 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 30px;
    color: #0d0d0d;
}

/* ===== MESSAGE CARD ===== */

.message-box {
    background: linear-gradient(135deg, #81dde7, #6cd7e7);
    color: white;
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    margin-bottom: 35px;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
}

.message-box h2 {
    margin: 0 0 15px;
    font-size: 25px;
    color:red;
}

.message-box p {
    font-size: 17px;
    margin: 10px 0;
}

.message-box strong {
    font-size: 20px;
}

/* ===== TASK SECTION ===== */

.task-list {
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}

.task-list h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #0a0a0a;
}

/* ===== TASK ITEM ===== */

.task-item {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 20px;
    margin-bottom: 12px;

    border-radius: 14px;
    background: #f8fafc;

    border-left: 5px solid #2563eb;

    transition: 0.3s;
}

.task-item:hover {
    transform: translateX(5px);
    background: #eff6ff;
}

/* ===== TASK NAME ===== */

.task-item span:first-child {
    font-size: 17px;
    font-weight: 600;
}

/* ===== COMPLETED ===== */

.completed {
    color: #16a34a;
    font-weight: bold;
    background: #dcfce7;
    padding: 7px 12px;
    border-radius: 20px;
}

/* ===== PENDING ===== */

.pending {
    color: #d97706;
    font-weight: bold;
    background: #fef3c7;
    padding: 7px 12px;
    border-radius: 20px;
}

/* ===== MOBILE ===== */

@media (max-width: 600px) {

    .message-container {
        margin: 20px auto;
        padding: 15px;
    }

    .message-container > h1 {
        font-size: 26px;
    }

    .message-box {
        padding: 22px;
    }

    .task-list {
        padding: 18px;
    }

    .task-item {
        padding: 14px;
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }

    .completed,
    .pending {
        font-size: 14px;
    }
}

</style>

</head>

<body>

<div class="message-container">

    <h1>📩 Daily Messages</h1>

    <?php if ($total_tasks == 0): ?>

        <div class="message-box">
            <h2>📋 No Tasks</h2>
            <p>You have no active habits for today.</p>
        </div>

    <?php elseif ($completed_tasks == $total_tasks): ?>

        <div class="message-box">
            <h2>🎉 Excellent!</h2>

            <p>You completed all your daily tasks!</p>

            <p>
                <?php echo $completed_tasks; ?>
                /
                <?php echo $total_tasks; ?>
                tasks completed.
            </p>
        </div>

    <?php else: ?>

        <div class="message-box">

            <h2>📌 Daily Task Status</h2>

            <p>
                You completed
                <strong><?php echo $completed_tasks; ?></strong>
                out of
                <strong><?php echo $total_tasks; ?></strong>
                tasks.
            </p>

            <p>
                ⏳
                <strong><?php echo $pending_tasks; ?></strong>
                task(s) remaining.
            </p>

        </div>

    <?php endif; ?>


    <?php if ($total_tasks > 0): ?>

        <div class="task-list">

            <h2>Today's Tasks</h2>

            <?php foreach ($tasks as $task): ?>

                <div class="task-item">

                    <span>
                        <?php echo htmlspecialchars($task['name']); ?>
                    </span>

                    <?php if ($task['completed'] == 1): ?>

                        <span class="completed">
                            ✅ Completed
                        </span>

                    <?php else: ?>

                        <span class="pending">
                            ⏳ Pending
                        </span>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>