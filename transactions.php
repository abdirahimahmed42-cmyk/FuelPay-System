<?php

include 'includes/session.php';

include 'config/db.php';

// SEARCH FUNCTIONALITY

$search = "";

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $query = "SELECT * FROM transactions
              WHERE mpesa_code LIKE '%$search%'
              ORDER BY transaction_time DESC";

} else {

    $query = "SELECT * FROM transactions
              ORDER BY transaction_time DESC";

}

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Transactions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid">

        <span class="navbar-brand">

            FuelPay System

        </span>

        <a href="dashboard.php"
           class="btn btn-light">

            Dashboard

        </a>

    </div>

</nav>

<!-- MAIN CONTENT -->

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="mb-4">

                All Transactions

            </h2>

            <!-- SEARCH FORM -->

            <form method="GET" class="mb-4">

                <div class="row">

                    <div class="col-md-10">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search M-Pesa Code"
                               value="<?php echo $search; ?>">

                    </div>

                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

            <!-- TRANSACTIONS TABLE -->

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>M-Pesa Code</th>
                        <th>Amount</th>
                        <th>Fuel Type</th>
                        <th>Pump</th>
                        <th>Vehicle Plate</th>
                        <th>Attendant</th>
                        <th>Time</th>
                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                ?>

                    <tr>

                        <td>
                            <?php echo $row['transaction_id']; ?>
                        </td>

                        <td>
                            <?php echo $row['mpesa_code']; ?>
                        </td>

                        <td>
                            KES <?php echo $row['amount']; ?>
                        </td>

                        <td>
                            <?php echo $row['fuel_type']; ?>
                        </td>

                        <td>
                            <?php echo $row['pump_number']; ?>
                        </td>

                        <td>
                            <?php echo $row['vehicle_plate']; ?>
                        </td>

                        <td>
                            <?php echo $row['attendant']; ?>
                        </td>

                        <td>
                            <?php echo $row['transaction_time']; ?>
                        </td>

                        <td>

                            <a href="edit_transaction.php?id=<?php echo $row['transaction_id']; ?>"
                               class="btn btn-primary btn-sm">

                                Edit

                            </a>

                            <a href="delete_transaction.php?id=<?php echo $row['transaction_id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this transaction?')">

                                Delete

                            </a>

                        </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td colspan="9"
                            class="text-center text-danger">

                            No Transactions Found

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>