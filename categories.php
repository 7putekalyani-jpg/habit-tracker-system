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


/* ==========================================
   DELETE CATEGORY
========================================== */

if (isset($_GET["delete"])) {

    $category_id = intval($_GET["delete"]);

    $delete_sql =
        "DELETE FROM habit_categories
         WHERE category_id = ?";

    $stmt =
        mysqli_prepare($conn, $delete_sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $category_id
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header("Location: categories.php");
    exit();

}


/* ==========================================
   ADD CATEGORY
========================================== */

$message = "";

if (isset($_POST["add_category"])) {

    $category_name =
        trim($_POST["category_name"]);

    $description =
        trim($_POST["description"]);


    if ($category_name == "") {

        $message =
            "Please enter category name.";

    } else {

        /* Check duplicate category */

        $check_sql =
            "SELECT category_id
             FROM habit_categories
             WHERE category_name = ?";

        $check_stmt =
            mysqli_prepare(
                $conn,
                $check_sql
            );

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $category_name
        );

        mysqli_stmt_execute($check_stmt);

        mysqli_stmt_store_result(
            $check_stmt
        );


        if (
            mysqli_stmt_num_rows(
                $check_stmt
            ) > 0
        ) {

            $message =
                "Category already exists.";

        } else {

            /* Insert category */

            $insert_sql =
                "INSERT INTO habit_categories
                (category_name, description)
                VALUES (?, ?)";

            $insert_stmt =
                mysqli_prepare(
                    $conn,
                    $insert_sql
                );

            mysqli_stmt_bind_param(
                $insert_stmt,
                "ss",
                $category_name,
                $description
            );

            if (
                mysqli_stmt_execute(
                    $insert_stmt
                )
            ) {

                header(
                    "Location: categories.php"
                );

                exit();

            } else {

                $message =
                    "Unable to add category.";

            }

            mysqli_stmt_close(
                $insert_stmt
            );

        }

        mysqli_stmt_close(
            $check_stmt
        );

    }

}


/* ==========================================
   GET CATEGORIES
========================================== */

$sql =
    "SELECT *
     FROM habit_categories
     ORDER BY category_id DESC";

$result =
    mysqli_query(
        $conn,
        $sql
    );


/* ==========================================
   CATEGORY ICONS
========================================== */

function getCategoryIcon($name)
{

    $name =
        strtolower($name);


    if (strpos($name, "health") !== false) {

        return "❤️";

    }

    if (strpos($name, "fitness") !== false) {

        return "🏃";

    }

    if (strpos($name, "study") !== false) {

        return "📚";

    }

    if (strpos($name, "reading") !== false) {

        return "📖";

    }

    if (strpos($name, "productivity") !== false) {

        return "⚡";

    }

    if (strpos($name, "sleep") !== false) {

        return "😴";

    }

    if (strpos($name, "personal") !== false) {

        return "🌱";

    }

    return "📌";

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Categories | Habit Tracker</title>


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
        rgba(0,0,0,0.08);

}


.logo {

    font-size: 24px;

    font-weight: bold;

    color: #2e7d32;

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

    color: #1b5e20;

    font-size: 32px;

    margin-bottom: 8px;

}


.page-header p {

    color: #777;

}


/* ==========================================
   ADD CATEGORY CARD
========================================== */

.form-card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

    margin-bottom: 30px;

}


.form-card h2 {

    color: #2e7d32;

    margin-bottom: 20px;

}


.form-row {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 15px;

}


.form-group {

    margin-bottom: 15px;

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

    resize: vertical;

    min-height: 90px;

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

    display: inline-block;

    padding: 11px 18px;

    border: none;

    border-radius: 8px;

    font-weight: bold;

    cursor: pointer;

    text-decoration: none;

}


.add-btn {

    background: #4caf50;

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

    margin-bottom: 20px;

    border-radius: 8px;

    background: #ffebee;

    color: #c62828;

    font-weight: bold;

    text-align: center;

}


/* ==========================================
   CATEGORY GRID
========================================== */

.category-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

}


/* ==========================================
   CATEGORY CARD
========================================== */

.category-card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    text-align: center;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

    border-top: 5px solid #4caf50;

    transition: 0.2s;

}


.category-card:hover {

    transform: translateY(-4px);

}


/* ==========================================
   ICON
========================================== */

.category-icon {

    width: 75px;

    height: 75px;

    background: #e8f5e9;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 15px;

    font-size: 38px;

}


/* ==========================================
   CATEGORY NAME
========================================== */

.category-card h2 {

    color: #2e7d32;

    font-size: 20px;

    margin-bottom: 10px;

}


/* ==========================================
   DESCRIPTION
========================================== */

.category-card p {

    color: #777;

    font-size: 14px;

    line-height: 1.5;

    min-height: 42px;

}


/* ==========================================
   DELETE
========================================== */

.delete-btn {

    display: inline-block;

    margin-top: 18px;

    padding: 8px 14px;

    background: #ffebee;

    color: #c62828;

    border-radius: 7px;

    text-decoration: none;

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

    .category-grid {

        grid-template-columns:
            repeat(2, 1fr);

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

        font-size: 12px;

        padding: 7px 8px;

    }


    .container {

        width: 94%;

    }


    .form-row {

        grid-template-columns: 1fr;

    }


    .category-grid {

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

            Dashboard

        </a>


        <a href="progress.php">

            Progress

        </a>


        <a href="categories.php">

            Categories

        </a>


        <a href="goals.php">

            Goals

        </a>


        <a href="achievements.php">

            🏆 Achievements

        </a>


        <a href="profile.php">

            Profile

        </a>


        <a
            href="logout.php"
            class="logout">

            Logout

        </a>


    </div>


</nav>


<!-- ==========================================
     MAIN CONTAINER
========================================== -->

<div class="container">


    <!-- HEADER -->

    <div class="page-header">

        <h1>

            📂 Habit Categories

        </h1>

        <p>

            Organize your habits into different
            categories.

        </p>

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
         ADD CATEGORY FORM
    ======================================= -->

    <div class="form-card">


        <h2>

            ➕ Add New Category

        </h2>


        <form
            method="POST"
            action="">


            <div class="form-row">


                <div class="form-group">

                    <label>
                        Category Name
                    </label>

                    <input
                        type="text"
                        name="category_name"
                        placeholder="Example: Health"
                        required>

                </div>


                <div class="form-group">

                    <label>
                        Description
                    </label>

                    <input
                        type="text"
                        name="description"
                        placeholder="Category description">

                </div>


            </div>


            <button
                type="submit"
                name="add_category"
                class="btn add-btn">

                ➕ Add Category

            </button>


        </form>


    </div>


    <!-- ======================================
         CATEGORY LIST
    ======================================= -->

    <?php if (
        mysqli_num_rows($result) > 0
    ) { ?>


        <div class="category-grid">


            <?php while (
                $category =
                mysqli_fetch_assoc($result)
            ) { ?>


                <div class="category-card">


                    <!-- ICON -->

                    <div class="category-icon">

                        <?php

                        echo getCategoryIcon(
                            $category[
                                "category_name"
                            ]
                        );

                        ?>

                    </div>


                    <!-- NAME -->

                    <h2>

                        <?php

                        echo htmlspecialchars(
                            $category[
                                "category_name"
                            ]
                        );

                        ?>

                    </h2>


                    <!-- DESCRIPTION -->

                    <p>

                        <?php

                        if (
                            !empty(
                                $category[
                                    "description"
                                ]
                            )
                        ) {

                            echo htmlspecialchars(
                                $category[
                                    "description"
                                ]
                            );

                        } else {

                            echo
                                "No description available.";

                        }

                        ?>

                    </p>


                    <!-- DELETE -->

                    <a
                        href="categories.php?delete=<?php
                            echo $category[
                                "category_id"
                            ];
                        ?>"
                        class="delete-btn"
                        onclick="return confirm(
                            'Are you sure you want to delete this category?'
                        );">

                        🗑️ Delete

                    </a>


                </div>


            <?php } ?>


        </div>


    <?php } else { ?>


        <!-- EMPTY STATE -->

        <div class="empty">

            <div class="empty-icon">

                📂

            </div>


            <h2>

                No Categories Found

            </h2>


            <p>

                Add your first habit category
                using the form above.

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