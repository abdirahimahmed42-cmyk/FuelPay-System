<?php

session_start();

include 'config/db.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = MD5($_POST['password']);

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        header("Location: dashboard.php");
        exit();

    } else {

        $error = "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FuelPay Login</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Background decorative waves */

        body::before {
            content: "";
            position: absolute;
            width: 900px;
            height: 900px;
            background: rgba(13, 110, 253, 0.045);
            border-radius: 50%;
            top: -500px;
            left: -250px;
        }

        body::after {
            content: "";
            position: absolute;
            width: 850px;
            height: 850px;
            background: rgba(25, 135, 84, 0.035);
            border-radius: 50%;
            bottom: -500px;
            right: -250px;
        }

        /* Main page */

        .login-wrapper {
            width: 100%;
            max-width: 520px;
            padding: 20px;
            position: relative;
            z-index: 2;
        }

        /* FuelPay Logo */

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            font-size: 62px;
            color: #0d6efd;
            display: block;
            margin-bottom: 4px;
        }

        .brand-name {
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -1.5px;
            line-height: 1;
        }

        .brand-fuel {
            color: #14213d;
        }

        .brand-pay {
            color: #62b356;
        }

        /* Login Card */

        .login-card {
            background: rgba(255, 255, 255, 0.97);
            border: 1px solid #e1e6ef;
            border-radius: 24px;
            padding: 42px 44px 34px;
            box-shadow: 0 15px 45px rgba(25, 45, 75, 0.10);
        }

        .welcome-title {
            text-align: center;
            color: #14213d;
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .welcome-text {
            text-align: center;
            color: #6c778a;
            font-size: 17px;
            margin-bottom: 36px;
        }

        /* Labels */

        .form-label {
            color: #172033;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 9px;
        }

        /* Input containers */

        .input-group-custom {
            position: relative;
            margin-bottom: 24px;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c778a;
            font-size: 20px;
            z-index: 3;
        }

        .custom-input {
            width: 100%;
            height: 62px;
            border: 1px solid #d5dce6;
            border-radius: 13px;
            padding: 0 52px;
            font-size: 17px;
            color: #172033;
            background: #ffffff;
            outline: none;
            transition: all 0.2s ease;
        }

        .custom-input::placeholder {
            color: #8792a5;
        }

        .custom-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.10);
        }

        /* Password eye button */

        .password-toggle {
            position: absolute;
            right: 17px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #657188;
            font-size: 21px;
            cursor: pointer;
            padding: 5px;
        }

        .password-toggle:hover {
            color: #0d6efd;
        }

        /* Login button */

        .login-btn {
            width: 100%;
            height: 62px;
            border: none;
            border-radius: 13px;
            background: #0d6efd;
            color: white;
            font-size: 19px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 4px;
        }

        .login-btn:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.20);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* Error message */

        .error-message {
            background: #fff1f1;
            border: 1px solid #f3c4c4;
            color: #c62828;
            border-radius: 10px;
            padding: 11px 14px;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        /* Footer */

        .footer {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 28px;
            color: #7b8799;
            font-size: 14px;
        }

        .footer::before,
        .footer::after {
            content: "";
            height: 1px;
            background: #dce2ea;
            flex: 1;
        }

        /* Mobile */

        @media (max-width: 576px) {

            .login-wrapper {
                padding: 15px;
            }

            .login-card {
                padding: 32px 24px 28px;
                border-radius: 20px;
            }

            .brand-icon {
                font-size: 52px;
            }

            .brand-name {
                font-size: 36px;
            }

            .welcome-title {
                font-size: 29px;
            }

            .welcome-text {
                font-size: 15px;
                margin-bottom: 28px;
            }

        }

    </style>

</head>

<body>

<div class="login-wrapper">

    <!-- FuelPay Logo -->

    <div class="brand">

        <i class="bi bi-fuel-pump-fill brand-icon"></i>

        <div class="brand-name">
            <span class="brand-fuel">Fuel</span><span class="brand-pay">Pay</span>
        </div>

    </div>


    <!-- Login Card -->

    <div class="login-card">

        <h1 class="welcome-title">
            Welcome Back
        </h1>

        <p class="welcome-text">
            Login to your account
        </p>


        <form method="POST">

            <!-- Username -->

            <label class="form-label">
                Username
            </label>

            <div class="input-group-custom">

                <i class="bi bi-person input-icon"></i>

                <input
                    type="text"
                    name="username"
                    class="custom-input"
                    placeholder="Username"
                    required
                    autocomplete="username">

            </div>


            <!-- Password -->

            <label class="form-label">
                Password
            </label>

            <div class="input-group-custom">

                <i class="bi bi-lock input-icon"></i>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="custom-input"
                    placeholder="Password"
                    required
                    autocomplete="current-password">

                <button
                    type="button"
                    class="password-toggle"
                    onclick="togglePassword()"
                    aria-label="Show or hide password">

                    <i class="bi bi-eye" id="eyeIcon"></i>

                </button>

            </div>


            <!-- Login Button -->

            <button
                type="submit"
                name="login"
                class="login-btn">

                <i class="bi bi-box-arrow-in-right me-2"></i>
                Login

            </button>


            <!-- Error -->

            <?php

            if (isset($error)) {

                echo '<div class="error-message">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        ' . htmlspecialchars($error) . '
                      </div>';

            }

            ?>

        </form>


        <!-- Footer -->

        <div class="footer">
            FuelPay System
        </div>

    </div>

</div>


<!-- Password Show / Hide -->

<script>

function togglePassword() {

    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {

        password.type = "text";

        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");

    } else {

        password.type = "password";

        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");

    }

}

</script>

</body>

</html>