<?php
session_start();

// If user is already logged in, go to dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Habit Tracker</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(
                135deg,
                #e8f5e9,
                #c8e6c9
            );
            color: #263238;
        }

        /* Navigation */

        nav {
            width: 100%;
            padding: 20px 8%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            background: white;

            box-shadow:
                0 2px 10px rgba(0,0,0,0.08);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;

            font-size: 24px;
            font-weight: bold;

            color: #d70edeb8;
        }

        .logo-icon {
            font-size: 32px;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .nav-buttons a {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;

            font-weight: bold;
        }

        .login-btn {
            color: #f22525;
            border: 2px solid #f22525;
        }

        .register-btn {
            color: white;
            background: #7548f0;
        }

        .nav-buttons a:hover {
            opacity: 0.85;
        }

        /* Hero Section */

        .hero {
            min-height: 75vh;

            display: flex;
            justify-content: center;
            align-items: center;

            text-align: center;

            padding: 50px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero-icon {
            font-size: 80px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 52px;
            color: #7a5e0e;
            margin-bottom: 15px;
        }

        .hero h1 span {
            color: #ca9c57;
        }

        .hero p {
            font-size: 20px;
            color: #546e7a;
            line-height: 1.6;

            margin-bottom: 30px;
        }

        .start-btn {
            display: inline-block;

            padding: 15px 35px;

            background: #474ee2;
            color: white;

            text-decoration: none;

            border-radius: 10px;

            font-size: 18px;
            font-weight: bold;

            box-shadow:
                0 5px 15px
                rgba(76,175,80,0.3);

            transition: 0.3s;
        }

        .start-btn:hover {
            background: #3eca4c;
            transform: translateY(-3px);
        }

        /* Features */

        .features {
            background: white;

            padding: 60px 8%;

            text-align: center;
        }

        .features h2 {
            font-size: 32px;

            color: #0b0b0b;

            margin-bottom: 35px;
        }

        .feature-container {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 25px;

            max-width: 1100px;

            margin: auto;
        }

        .feature-card {
            padding: 30px 20px;

            background: #f9fff9;

            border-radius: 15px;

            border: 1px solid #dcedc8;

            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 8px 20px
                rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 40px;

            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #333;

            margin-bottom: 10px;
        }

        .feature-card p {
            color: #777;

            line-height: 1.5;

            font-size: 14px;
        }

        /* Footer */

        footer {
            background: #4b3f07;

            color: white;

            text-align: center;

            padding: 20px;
        }

        footer p {
            font-size: 14px;
        }

        /* Responsive */

        @media (max-width: 800px) {

            .feature-container {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 40px;
            }
        }

        @media (max-width: 500px) {

            nav {
                padding: 15px 5%;
            }

            .logo {
                font-size: 19px;
            }

            .logo-icon {
                font-size: 25px;
            }

            .nav-buttons a {
                padding: 8px 12px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .feature-container {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>


<body>


<!-- Navigation -->

<nav>

    <div class="logo">

        <span class="logo-icon">🌱</span>

        Habit Tracker

    </div>


    <div class="nav-buttons">

        <a
            href="login.php"
            class="login-btn">

            Login

        </a>


        <a
            href="register.php"
            class="register-btn">

            Register

        </a>

    </div>

</nav>


<!-- Hero Section -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-icon">
            🌱
        </div>


        <h1>

            Build Better
            <span>Habits</span>

        </h1>


        <p>

            Track your daily habits, maintain your
            streaks, monitor your progress and
            become a better version of yourself.

        </p>


        <a
            href="register.php"
            class="start-btn">

            Get Started →

        </a>

    </div>

</section>


<!-- Features Section -->

<section class="features">

    <h2>
        Why Use Habit Tracker?
    </h2>


    <div class="feature-container">


        <div class="feature-card">

            <div class="feature-icon">
                📅
            </div>

            <h3>
                Daily Tracking
            </h3>

            <p>
                Track your daily habits
                and keep your routine
                organized.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🔥
            </div>

            <h3>
                Streaks
            </h3>

            <p>
                Maintain your habit streak
                and stay motivated every day.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                📊
            </div>

            <h3>
                Progress
            </h3>

            <p>
                Check your progress and
                understand your daily
                performance.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🏆
            </div>

            <h3>
                Achievements
            </h3>

            <p>
                Complete your goals and
                earn achievements for
                your progress.
            </p>

        </div>


    </div>

</section>


<!-- Footer -->

<footer>

    <p>
        © 2026 Habit Tracker |
        Build Good Habits, Build a Better Life 🌱
    </p>

</footer>


</body>

</html>