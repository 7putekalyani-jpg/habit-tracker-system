<?php
session_start();

// Destroy the user session
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Logout | Habit Tracker</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            background: linear-gradient(
                135deg,
                #e8f5e9,
                #c8e6c9
            );

            padding: 20px;
        }

        .logout-card {
            width: 100%;
            max-width: 420px;

            background: white;

            padding: 45px 35px;

            border-radius: 20px;

            text-align: center;

            box-shadow:
                0 15px 40px
                rgba(0, 0, 0, 0.15);
        }

        .icon {
            width: 90px;
            height: 90px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #e8f5e9;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 48px;
        }

        h1 {
            color: #f04747;

            font-size: 30px;

            margin-bottom: 12px;
        }

        p {
            color: #777;

            font-size: 16px;

            line-height: 1.5;

            margin-bottom: 25px;
        }

        .login-btn {
            display: inline-block;

            padding: 13px 30px;

            background: #6136f0;

            color: white;

            text-decoration: none;

            border-radius: 9px;

            font-size: 16px;

            font-weight: bold;

            transition: 0.3s;
        }

        .login-btn:hover {
            background: #6d44f3;

            transform: translateY(-2px);
        }

        .home-link {
            display: block;

            margin-top: 18px;

            color: #0f0f0f;

            text-decoration: none;

            font-size: 14px;
        }

        .home-link:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;

            font-size: 12px;

            color: #aaa;
        }

    </style>

</head>


<body>

    <div class="logout-card">

        <div class="icon">
            👋
        </div>

        <h1>
            Logged Out!
        </h1>

        <p>
            You have successfully logged out
            of your Habit Tracker account.
        </p>

        <a
            href="login.php"
            class="login-btn">

            Login Again

        </a>

        <a
            href="index.php"
            class="home-link">

            ← Back to Home

        </a>

        <div class="footer">

            © 2026 Habit Tracker 🌱

        </div>

    </div>

</body>

</html>