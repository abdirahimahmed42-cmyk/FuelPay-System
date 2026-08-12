<?php

session_start();

include 'config/db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];

    $password = MD5($_POST['password']);

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $user['full_name'];

        $_SESSION['role'] = $user['role'];

        header("Location: dashboard.php");

    } else {

        $error = "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>FuelPay Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-dark">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card mt-5 shadow">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        FuelPay Login
                    </h2>

                    <form method="POST">

                        <div class="mb-3">

                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   placeholder="Username"
                                   required>

                        </div>

                        <div class="mb-3">

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Password"
                                   required>

                        </div>

                        <button type="submit"
                                name="login"
                                class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                    <?php

                    if(isset($error)){

                        echo "<p class='text-danger mt-3'>$error</p>";

                    }

                    ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>