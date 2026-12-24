<?php

/* =====================================
   DATABASE CONNECTION
   Habit Tracker Project
   ===================================== */

$host = "localhost";
$username = "root";
$password = "";
$database = "habit_tracker";


/* =====================================
   CONNECT TO MYSQL
   ===================================== */

$conn = mysqli_connect(
    $host,
    $username,
    $password
);


/* =====================================
   CHECK CONNECTION
   ===================================== */

if (!$conn) {
    die("MySQL Connection Failed: " . mysqli_connect_error());
}


/* =====================================
   CREATE DATABASE
   ===================================== */

$sql = "CREATE DATABASE IF NOT EXISTS `$database`";

if (!mysqli_query($conn, $sql)) {
    die("Database Creation Failed: " . mysqli_error($conn));
}


/* =====================================
   SELECT DATABASE
   ===================================== */

mysqli_select_db($conn, $database);


/* =====================================
   CHARACTER SET
   ===================================== */

mysqli_set_charset($conn, "utf8mb4");

?>