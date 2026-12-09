<?php

include 'includes/session.php';
include 'config/db.php';

/* =========================
   TOTAL SALES
========================= */

$sales_query = "SELECT SUM(amount) AS total_sales
                FROM transactions";

$sales_result = mysqli_query($conn, $sales_query);
$sales = mysqli_fetch_assoc($sales_result);


/* =========================
   TOTAL TRANSACTIONS
========================= */

$transaction_query = "SELECT COUNT(*) AS total_transactions
                      FROM transactions";

$transaction_result = mysqli_query($conn, $transaction_query);
$transactions = mysqli_fetch_assoc($transaction_result);


/* =========================
   TOTAL USERS
========================= */

$user_query = "SELECT COUNT(*) AS total_users
               FROM users";

$user_result = mysqli_query($conn, $user_query);
$users = mysqli_fetch_assoc($user_result);


/* =========================
   PETROL SALES
========================= */

$petrol_query = "SELECT SUM(amount) AS total
                 FROM transactions
                 WHERE LOWER(TRIM(fuel_type)) = 'petrol'";

$petrol_result = mysqli_query($conn, $petrol_query);
$petrol = mysqli_fetch_assoc($petrol_result);


/* =========================
   DIESEL SALES
========================= */

$diesel_query = "SELECT SUM(amount) AS total
                 FROM transactions
                 WHERE LOWER(TRIM(fuel_type)) = 'diesel'";

$diesel_result = mysqli_query($conn, $diesel_query);
$diesel = mysqli_fetch_assoc($diesel_result);


/* =========================
   DAILY SALES
========================= */

$daily_query = "SELECT
                    SUM(amount) AS daily_total,
                    COUNT(*) AS daily_transactions
                FROM transactions
                WHERE DATE(transaction_time) = CURDATE()";

$daily_result = mysqli_query($conn, $daily_query);
$daily = mysqli_fetch_assoc($daily_result);


/* =========================
   RECENT TRANSACTIONS
========================= */

$recent_query = "SELECT
                    mpesa_code,
                    amount,
                    fuel_type,
                    pump_number,
                    attendant,
                    transaction_time
                 FROM transactions
                 ORDER BY transaction_time DESC
                 LIMIT 5";

$recent_result = mysqli_query($conn, $recent_query);


/* =========================
   SAFE VALUES
========================= */

$total_sales = $sales['total_sales'] ?? 0;
$total_transactions = $transactions['total_transactions'] ?? 0;

$petrol_sales = $petrol['total'] ?? 0;
$diesel_sales = $diesel['total'] ?? 0;

$daily_total = $daily['daily_total'] ?? 0;
$daily_transactions = $daily['daily_transactions'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FuelPay Dashboard</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Chart.js -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
        }


        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            z-index: 1000;
        }


        /* Logo */

        .sidebar-brand {
            height: 75px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            border-bottom: 1px solid #eeeeee;
        }

        .brand-icon {
            font-size: 30px;
            color: #0d6efd;
            margin-right: 10px;
        }

        .brand-text {
            font-size: 22px;
            font-weight: 700;
            color: #172033;
        }

        .brand-pay {
            color: #198754;
        }


        /* Navigation */

        .sidebar-nav {
            padding: 22px 14px;
        }

        .nav-title {
            font-size: 12px;
            color: #9aa3b2;
            text-transform: uppercase;
            font-weight: 600;
            padding: 0 12px;
            margin-bottom: 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 6px;
            color: #5d687a;
            text-decoration: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .sidebar-link i {
            font-size: 19px;
        }

        .sidebar-link:hover {
            background: #f0f4f9;
            color: #0d6efd;
        }

        .sidebar-link.active {
            background: #eaf2ff;
            color: #0d6efd;
            font-weight: 600;
        }

        .logout-link {
            color: #dc3545;
        }

        .logout-link:hover {
            color: #dc3545;
            background: #fff1f2;
        }


        /* =========================
           MAIN CONTENT
        ========================= */

        .main-content {
            margin-left: 240px;
            min-height: 100vh;
        }


        /* =========================
           TOP BAR
        ========================= */

        .topbar {
            height: 75px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 600;
            color: #172033;
        }

        .welcome-user {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #5d687a;
            font-size: 15px;
        }

        .user-icon {
            width: 38px;
            height: 38px;
            background: #eaf2ff;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }


        /* =========================
           PAGE AREA
        ========================= */

        .page-content {
            padding: 30px 35px 50px;
        }

        .welcome-heading {
            font-size: 27px;
            font-weight: 700;
            color: #172033;
            margin-bottom: 5px;
        }

        .welcome-subtitle {
            color: #7a8597;
            margin-bottom: 28px;
        }


        /* =========================
           STAT CARDS
        ========================= */

        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 14px rgba(20, 35, 60, 0.05);
            transition: 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(20, 35, 60, 0.08);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .icon-blue {
            background: #eaf2ff;
            color: #0d6efd;
        }

        .icon-green {
            background: #e9f8f0;
            color: #198754;
        }

        .icon-orange {
            background: #fff4e5;
            color: #f59e0b;
        }

        .icon-purple {
            background: #f1edff;
            color: #6f42c1;
        }

        .stat-label {
            color: #697586;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            color: #172033;
            margin: 0;
        }


        /* =========================
           SECTION CARDS
        ========================= */

        .section-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            box-shadow: 0 4px 14px rgba(20, 35, 60, 0.05);
        }

        .section-header {
            padding: 22px 24px;
            border-bottom: 1px solid #edf0f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-title {
            margin: 0;
            font-size: 19px;
            font-weight: 650;
            color: #172033;
        }

        .section-title i {
            color: #0d6efd;
            margin-right: 8px;
        }


        /* =========================
           DAILY REPORT
        ========================= */

        .daily-report {
            padding: 24px;
        }

        .daily-box {
            background: #f7f9fc;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            height: 100%;
        }

        .daily-label {
            color: #7a8597;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .daily-value {
            font-size: 23px;
            font-weight: 700;
            color: #172033;
        }


        /* =========================
           QUICK ACTIONS
        ========================= */

        .action-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 4px 14px rgba(20, 35, 60, 0.05);
        }

        .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .action-title {
            font-size: 17px;
            font-weight: 650;
            margin-bottom: 7px;
        }

        .action-text {
            color: #7a8597;
            font-size: 14px;
            margin-bottom: 17px;
        }

        .action-btn {
            border-radius: 9px;
            padding: 9px 17px;
            font-size: 14px;
            font-weight: 600;
        }


        /* =========================
           CHART
        ========================= */

        .chart-container {
            padding: 24px;
            height: 390px;
        }


        /* =========================
           TABLE
        ========================= */

        .table-container {
            padding: 0 24px 24px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f7f9fc;
            color: #697586;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid #e5e7eb;
            padding: 13px;
        }

        .table tbody td {
            padding: 14px 13px;
            color: #4b5563;
            font-size: 14px;
            vertical-align: middle;
        }

        .fuel-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .petrol-badge {
            background: #eaf2ff;
            color: #0d6efd;
        }

        .diesel-badge {
            background: #fff4e5;
            color: #d97706;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 992px) {

            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .page-content {
                padding: 25px 20px;
            }

            .topbar {
                padding: 0 20px;
            }

        }


        @media (max-width: 768px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar-brand {
                height: 65px;
            }

            .sidebar-nav {
                padding: 10px;
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .nav-title {
                display: none;
            }

            .sidebar-link {
                white-space: nowrap;
                margin: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                height: 65px;
            }

            .welcome-user span {
                display: none;
            }

            .page-content {
                padding: 20px 15px;
            }

            .welcome-heading {
                font-size: 23px;
            }

            .chart-container {
                height: 320px;
            }

        }

    </style>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">

    <div class="sidebar-brand">

        <i class="bi bi-fuel-pump-fill brand-icon"></i>

        <span class="brand-text">
            Fuel<span class="brand-pay">Pay</span>
        </span>

    </div>


    <nav class="sidebar-nav">

        <div class="nav-title">
            Main Menu
        </div>

        <a href="dashboard.php" class="sidebar-link active">

            <i class="bi bi-grid-1x2-fill"></i>

            Dashboard

        </a>


        <a href="add_transaction.php" class="sidebar-link">

            <i class="bi bi-plus-circle"></i>

            Add Transaction

        </a>


        <a href="transactions.php" class="sidebar-link">

            <i class="bi bi-receipt"></i>

            Transactions

        </a>


        <a href="#reports" class="sidebar-link">

            <i class="bi bi-bar-chart-line"></i>

            Reports

        </a>


        <a href="logout.php" class="sidebar-link logout-link">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </nav>

</aside>



<!-- =========================
     MAIN CONTENT
========================= -->

<main class="main-content">


    <!-- TOP BAR -->

    <header class="topbar">

        <div class="page-title">

            Dashboard

        </div>


        <div class="welcome-user">

            <div class="user-icon">

                <i class="bi bi-person-fill"></i>

            </div>

            <span>
                Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>
            </span>

        </div>

    </header>



    <!-- PAGE CONTENT -->

    <div class="page-content">


        <!-- WELCOME -->

        <h1 class="welcome-heading">

            FuelPay Dashboard

        </h1>

        <p class="welcome-subtitle">

            Overview of your fuel sales and transactions.

        </p>



        <!-- =========================
             STAT CARDS
        ========================= -->

        <div class="row g-4 mb-4">


            <!-- TOTAL SALES -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Sales
                        </span>

                        <div class="stat-icon icon-blue">

                            <i class="bi bi-cash-stack"></i>

                        </div>

                    </div>

                    <p class="stat-value">

                        KSh <?php echo number_format($total_sales, 2); ?>

                    </p>

                </div>

            </div>



            <!-- TOTAL TRANSACTIONS -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Transactions
                        </span>

                        <div class="stat-icon icon-green">

                            <i class="bi bi-receipt"></i>

                        </div>

                    </div>

                    <p class="stat-value">

                        <?php echo number_format($total_transactions); ?>

                    </p>

                </div>

            </div>



            <!-- PETROL SALES -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Petrol Sales
                        </span>

                        <div class="stat-icon icon-orange">

                            <i class="bi bi-fuel-pump"></i>

                        </div>

                    </div>

                    <p class="stat-value">

                        KSh <?php echo number_format($petrol_sales, 2); ?>

                    </p>

                </div>

            </div>



            <!-- DIESEL SALES -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Diesel Sales
                        </span>

                        <div class="stat-icon icon-purple">

                            <i class="bi bi-fuel-pump-fill"></i>

                        </div>

                    </div>

                    <p class="stat-value">

                        KSh <?php echo number_format($diesel_sales, 2); ?>

                    </p>

                </div>

            </div>

        </div>



        <!-- =========================
             DAILY REPORT
        ========================= -->

        <div class="section-card mb-4">

            <div class="section-header">

                <h2 class="section-title">

                    <i class="bi bi-calendar-day"></i>

                    Today's Sales Report

                </h2>

                <span class="text-muted small">

                    <?php echo date("d M Y"); ?>

                </span>

            </div>


            <div class="daily-report">

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="daily-box">

                            <div class="daily-label">
                                Today's Total Sales
                            </div>

                            <div class="daily-value">

                                KSh <?php echo number_format($daily_total, 2); ?>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="daily-box">

                            <div class="daily-label">
                                Today's Transactions
                            </div>

                            <div class="daily-value">

                                <?php echo number_format($daily_transactions); ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- =========================
             QUICK ACTIONS
        ========================= -->

        <div class="row g-4 mb-4">


            <!-- ADD TRANSACTION -->

            <div class="col-md-4">

                <div class="action-card">

                    <div class="action-icon icon-blue">

                        <i class="bi bi-plus-circle"></i>

                    </div>

                    <div class="action-title">
                        Add Transaction
                    </div>

                    <div class="action-text">
                        Record a new M-Pesa fuel payment.
                    </div>

                    <a
                        href="add_transaction.php"
                        class="btn btn-primary action-btn">

                        Add Transaction

                    </a>

                </div>

            </div>



            <!-- VIEW TRANSACTIONS -->

            <div class="col-md-4">

                <div class="action-card">

                    <div class="action-icon icon-green">

                        <i class="bi bi-receipt"></i>

                    </div>

                    <div class="action-title">
                        View Transactions
                    </div>

                    <div class="action-text">
                        Search, edit and manage fuel transactions.
                    </div>

                    <a
                        href="transactions.php"
                        class="btn btn-success action-btn">

                        View Transactions

                    </a>

                </div>

            </div>



            <!-- LOGOUT -->

            <div class="col-md-4">

                <div class="action-card">

                    <div class="action-icon"
                         style="background:#fff1f2;color:#dc3545;">

                        <i class="bi bi-box-arrow-right"></i>

                    </div>

                    <div class="action-title">
                        Logout
                    </div>

                    <div class="action-text">
                        Safely end your FuelPay session.
                    </div>

                    <a
                        href="logout.php"
                        class="btn btn-outline-danger action-btn">

                        Logout

                    </a>

                </div>

            </div>

        </div>



        <!-- =========================
             FUEL SALES CHART
        ========================= -->

        <div class="section-card mb-4" id="reports">

            <div class="section-header">

                <h2 class="section-title">

                    <i class="bi bi-bar-chart-fill"></i>

                    Fuel Sales Overview

                </h2>

                <span class="text-muted small">
                    Petrol vs Diesel
                </span>

            </div>


            <div class="chart-container">

                <canvas id="salesChart"></canvas>

            </div>

        </div>



        <!-- =========================
             RECENT TRANSACTIONS
        ========================= -->

        <div class="section-card">

            <div class="section-header">

                <h2 class="section-title">

                    <i class="bi bi-clock-history"></i>

                    Recent Transactions

                </h2>

                <a
                    href="transactions.php"
                    class="btn btn-sm btn-outline-primary">

                    View All

                </a>

            </div>


            <div class="table-container">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>M-Pesa Code</th>

                                <th>Fuel Type</th>

                                <th>Amount</th>

                                <th>Pump</th>

                                <th>Attendant</th>

                                <th>Date</th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        if (mysqli_num_rows($recent_result) > 0) {

                            while ($row = mysqli_fetch_assoc($recent_result)) {

                                $fuel_type = strtolower(trim($row['fuel_type']));

                                if ($fuel_type === 'petrol') {

                                    $badge_class = 'petrol-badge';

                                } else {

                                    $badge_class = 'diesel-badge';

                                }

                        ?>

                            <tr>

                                <td>

                                    <strong>
                                        <?php echo htmlspecialchars($row['mpesa_code']); ?>
                                    </strong>

                                </td>


                                <td>

                                    <span class="fuel-badge <?php echo $badge_class; ?>">

                                        <?php echo htmlspecialchars($row['fuel_type']); ?>

                                    </span>

                                </td>


                                <td>

                                    <strong>

                                        KSh <?php echo number_format($row['amount'], 2); ?>

                                    </strong>

                                </td>


                                <td>

                                    <?php echo htmlspecialchars($row['pump_number']); ?>

                                </td>


                                <td>

                                    <?php echo htmlspecialchars($row['attendant']); ?>

                                </td>


                                <td>

                                    <?php echo date(
                                        'd M Y, H:i',
                                        strtotime($row['transaction_time'])
                                    ); ?>

                                </td>

                            </tr>

                        <?php

                            }

                        } else {

                        ?>

                            <tr>

                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    No transactions recorded yet.

                                </td>

                            </tr>

                        <?php

                        }

                        ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


    </div>

</main>



<!-- =========================
     CHART SCRIPT
========================= -->

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: ['Petrol', 'Diesel'],

        datasets: [{

            label: 'Fuel Sales (KSh)',

            data: [

                <?php echo $petrol_sales; ?>,
                <?php echo $diesel_sales; ?>

            ],

            backgroundColor: [
                '#0d6efd',
                '#f59e0b'
            ],

            borderRadius: 8,

            borderWidth: 0,

            barThickness: 70

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                display: false

            },

            tooltip: {

                callbacks: {

                    label: function(context) {

                        return ' KSh ' +
                            Number(context.raw).toLocaleString();

                    }

                }

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {

                    callback: function(value) {

                        return 'KSh ' +
                            Number(value).toLocaleString();

                    }

                }

            },

            x: {

                grid: {

                    display: false

                }

            }

        }

    }

});

</script>


</body>

</html>