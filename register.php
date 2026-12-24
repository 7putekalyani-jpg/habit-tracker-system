<?php
session_start();
include "db.php";

$message = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check empty fields
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {

        $message = "Please fill all fields.";

    }
    // Check password
    elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    }
    // Password minimum length
    elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";

    }
    else {

        // Check email already exists
        $check_sql = "SELECT user_id FROM users WHERE email = ?";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        mysqli_stmt_bind_param($check_stmt, "s", $email);

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Email already registered.";

        }
        else {

            // Secure password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert user
            $sql = "INSERT INTO users
                    (name, email, password)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                $success = "Registration successful! You can login now.";

            }
            else {

                $message = "Registration failed. Please try again.";

            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | Habit Tracker</title>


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

            padding: 20px;

            background: linear-gradient(
                135deg,
                #f6e8f452,
                #cce4a5,
                #bbdcde
            );
        }


        .register-container {

            width: 100%;

            max-width: 450px;
        }


        .register-card {

            background: white;

            padding: 40px 35px;
            background: rgba(255,255,255,0.94);
            border-radius: 20px;

            box-shadow:
                0 15px 40px
                rgba(0, 0, 0, 0.15);

            text-align: center;
        }


        .logo {

            width: 80px;

            height: 80px;

            margin: 0 auto 15px;

            border-radius: 50%;

            background: #e0f7f0;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 45px;
        }


        h1 {

            color: #f07122;

            font-size: 30px;

            margin-bottom: 8px;
        }


        .subtitle {

            color: #65758b;

            font-size: 14px;

            margin-bottom: 30px;
        }


        .form-group {

            text-align: left;

            margin-bottom: 18px;
        }


        label {

            display: block;

            font-weight: bold;

            color: #243b53;

            margin-bottom: 8px;
        }


        input {

            width: 100%;

            padding: 13px 15px;

            border: 1px solid #dce3ed;

            border-radius: 10px;

            font-size: 15px;

            transition: 0.3s;
        }


        input:focus {

            outline: none;

            border-color: #334e68;

            box-shadow:
                0 0 5px
                rgba(76, 175, 80, 0.3);
        }


        .register-btn {

            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 10px;

            background: linear-gradient(
                90deg,
                #f567a9,
                #329fc7
            );

            color: white;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }


        .register-btn:hover {

            background: #e78336;

            transform: translateY(-2px);
        }


        .error {

            background: #ffebee;

            color: #d32f2f;

            padding: 12px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 14px;
        }


        .success {

            background: #e8f5e9;

            color: #2e7d32;

            padding: 12px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 14px;
        }


        .login-text {

            margin-top: 25px;

            color: #666;

            font-size: 14px;
        }


        .login-text a {

            color: #940a79;

            text-decoration: none;

            font-weight: bold;
        }


        .login-text a:hover {

            text-decoration: underline;
        }


        .footer {

            margin-top: 25px;

            font-size: 12px;

            color: #999;
        }


        @media (max-width: 480px) {

            .register-card {

                padding: 30px 25px;
            }

            h1 {

                font-size: 26px;
            }
        }

    </style>

</head>


<body>


<div class="register-container">


    <div class="register-card">


        <!-- Logo -->

        <div class="logo">
            🌱
        </div>


        <!-- Title -->

        <h1>
            Create Account
        </h1>


        <p class="subtitle">
            Start building better habits today.
        </p>


        <!-- Error Message -->

        <?php if (!empty($message)) { ?>

            <div class="error">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php } ?>


        <!-- Success Message -->

        <?php if (!empty($success)) { ?>

            <div class="success">

                <?php
                echo htmlspecialchars($success);
                ?>

            </div>

        <?php } ?>


        <!-- Registration Form -->

        <form method="POST" action="">


            <!-- Name -->

            <div class="form-group">

                <label for="name">
                    Full Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

            </div>


            <!-- Email -->

            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>


            <!-- Password -->

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create password"
                    minlength="6"
                    required
                >

            </div>


            <!-- Confirm Password -->

            <div class="form-group">

                <label for="confirm_password">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    minlength="6"
                    required
                >

            </div>


            <!-- Register Button -->

            <button
                type="submit"
                class="register-btn">

                Create Account

            </button>


        </form>


        <!-- Login Link -->

        <p class="login-text">

            Already have an account?

            <a href="login.php">
                Login
            </a>

        </p>


        <p class="footer">
            © 2026 Habit Tracker
        </p>


    </div>


</div>


</body>

</html>