<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please enter email and password.";

    } else {

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user["password"])) {

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["name"] = $user["name"];

                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Incorrect password.";

            }

        } else {

            $message = "Account not found.";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Habit Tracker</title>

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
                #dff5e1,
                #b7e4c7
            );
        }

        .login-container {
            width: 100%;
            max-width: 420px;

            padding: 20px;
        }

        .login-card {
            background: white;

            padding: 40px 35px;

            border-radius: 20px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.15);

            text-align: center;
        }

        .logo {
            width: 80px;
            height: 80px;

            margin: 0 auto 15px;

            border-radius: 50%;

            background: #e8f5e9;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 45px;
        }

        h1 {
            color: #d65bbb;

            font-size: 30px;

            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;

            font-size: 14px;

            margin-bottom: 30px;
        }

        .form-group {
            text-align: left;

            margin-bottom: 20px;
        }

        label {
            display: block;

            font-weight: bold;

            color: #333;

            margin-bottom: 8px;
        }

        input {
            width: 100%;

            padding: 13px 15px;

            border: 1px solid #ccc;

            border-radius: 10px;

            font-size: 15px;

            transition: 0.3s;
        }

        input:focus {
            outline: none;

            border-color: #4caf50;

            box-shadow:
                0 0 5px rgba(76, 175, 80, 0.3);
        }

        .login-btn {
            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 10px;

            background: #634aca;

            color: white;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .login-btn:hover {
            background: #34cb78;

            transform: translateY(-2px);
        }

        .error {
            background: #ffebee;

            color: #d32f2f;

            padding: 12px;ss

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 14px;
        }

        .register-text {
            margin-top: 25px;

            color: #666;

            font-size: 14px;
        }

        .register-text a {
            color: #d23a83;

            text-decoration: none;

            font-weight: bold;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;

            font-size: 12px;

            color: #999;
        }

        @media (max-width: 480px) {

            .login-card {
                padding: 30px 25px;
            }

            h1 {
                font-size: 26px;
            }
        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="logo">
                🌱
            </div>

            <h1>Habit Tracker</h1>

            <p class="subtitle">
                Build good habits, build a better life.
            </p>


            <?php if (!empty($message)) { ?>

                <div class="error">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php } ?>


            <form method="POST" action="">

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


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="login-btn">

                    Login

                </button>

            </form>


            <p class="register-text">

                Don't have an account?

                <a href="register.php">
                    Create Account
                </a>

            </p>


            <p class="footer">
                © 2026 Habit Tracker
            </p>

        </div>

    </div>

</body>

</html>