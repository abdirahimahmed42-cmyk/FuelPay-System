<?php

include 'includes/session.php';

include 'config/db.php';

// TOTAL SALES

$sales_query = "SELECT SUM(amount) AS total_sales
                FROM transactions";

$sales_result = mysqli_query($conn, $sales_query);

$sales = mysqli_fetch_assoc($sales_result);

// TOTAL TRANSACTIONS

$transaction_query = "SELECT COUNT(*) AS total_transactions
                      FROM transactions";

$transaction_result = mysqli_query($conn, $transaction_query);

$transactions = mysqli_fetch_assoc($transaction_result);

// TOTAL USERS

$user_query = "SELECT COUNT(*) AS total_users
               FROM users";

$user_result = mysqli_query($conn, $user_query);

$users = mysqli_fetch_assoc($user_result);

// PETROL SALES

$petrol_query = "SELECT SUM(amount) AS total
                 FROM transactions
                 WHERE LOWER(TRIM(fuel_type))='petrol'";

$petrol_result = mysqli_query($conn, $petrol_query);

$petrol = mysqli_fetch_assoc($petrol_result);

// DIESEL SALES

$diesel_query = "SELECT SUM(amount) AS total
                 FROM transactions
                 WHERE LOWER(TRIM(fuel_type))='diesel'";

$diesel_result = mysqli_query($conn, $diesel_query);

$diesel = mysqli_fetch_assoc($diesel_result);

// DAILY SALES

$daily_query = "SELECT SUM(amount) AS daily_total,
                COUNT(*) AS daily_transactions
                FROM transactions
                WHERE DATE(transaction_time)=CURDATE()";

$daily_result = mysqli_query($conn, $daily_query);

$daily = mysqli_fetch_assoc($daily_result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid">

        <span class="navbar-brand">
            FuelPay System
        </span>

        <span class="text-white">

            Welcome,
            <?php echo $_SESSION['user']; ?>

        </span>

    </div>

</nav>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-4">

            <div class="card text-white bg-primary shadow">

                <div class="card-body">

                    <h5>Total Sales</h5>

                    <h2>
                        KES <?php echo $sales['total_sales'] ?? 0; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-white bg-success shadow">

                <div class="card-body">

                    <h5>Total Transactions</h5>

                    <h2>
                        <?php echo $transactions['total_transactions']; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-white bg-dark shadow">

                <div class="card-body">

                    <h5>Total Users</h5>

                    <h2>
                        <?php echo $users['total_users']; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- DAILY REPORT -->

    <div class="row mt-4">

        <div class="col-md-12">

            <div class="card shadow">

                <div class="card-body">

                    <h3>
                        Daily Sales Report
                    </h3>

                    <hr>

                    <h5>
                        Today's Total Sales:
                        KES <?php echo $daily['daily_total'] ?? 0; ?>
                    </h5>

                    <h5>
                        Today's Transactions:
                        <?php echo $daily['daily_transactions']; ?>
                    </h5>

                </div>

            </div>

        </div>

    </div>

    <!-- ACTION CARDS -->

    <div class="row mt-5">

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body text-center">

                    <h3>Add Transaction</h3>

                    <a href="add_transaction.php"
                       class="btn btn-primary">

                        Open

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body text-center">

                    <h3>View Transactions</h3>

                    <a href="transactions.php"
                       class="btn btn-success">

                        Open

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body text-center">

                    <h3>Logout</h3>

                    <a href="logout.php"
                       class="btn btn-danger">

                        Logout

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- CHART SECTION -->

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-body">

            <h3 class="mb-4">
                Fuel Sales Chart
            </h3>

            <canvas id="salesChart"></canvas>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: ['Petrol', 'Diesel'],

        datasets: [{

            label: 'Fuel Sales',

            data: [

                <?php echo $petrol['total'] ?? 0; ?>,

                <?php echo $diesel['total'] ?? 0; ?>

            ],

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>

</body>
</html>