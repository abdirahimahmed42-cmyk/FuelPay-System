<?php

include 'includes/session.php';

include 'config/db.php';

// CHECK ID

if(!isset($_GET['id'])){

    header("Location: transactions.php");

}

$id = $_GET['id'];

// FETCH TRANSACTION

$query = "SELECT * FROM transactions
          WHERE transaction_id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

// UPDATE TRANSACTION

$message = "";

if(isset($_POST['update'])){

    $mpesa = $_POST['mpesa_code'];

    $amount = $_POST['amount'];

    $fuel = $_POST['fuel_type'];

    $pump = $_POST['pump_number'];

    $plate = $_POST['vehicle_plate'];

    $update = "UPDATE transactions SET

                mpesa_code='$mpesa',
                amount='$amount',
                fuel_type='$fuel',
                pump_number='$pump',
                vehicle_plate='$plate'

               WHERE transaction_id='$id'";

    if(mysqli_query($conn, $update)){

        $message = "<div class='alert alert-success'>
                    Transaction Updated Successfully
                    </div>";

        // REFRESH DATA

        $query = "SELECT * FROM transactions
                  WHERE transaction_id='$id'";

        $result = mysqli_query($conn, $query);

        $row = mysqli_fetch_assoc($result);

    } else {

        $message = "<div class='alert alert-danger'>
                    Error Updating Transaction
                    </div>";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Transaction</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid">

        <span class="navbar-brand">
            FuelPay System
        </span>

        <a href="transactions.php"
           class="btn btn-light">

            Back

        </a>

    </div>

</nav>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="mb-4">
                Edit Transaction
            </h2>

            <?php echo $message; ?>

            <form method="POST">

                <div class="mb-3">

                    <label>M-Pesa Code</label>

                    <input type="text"
                           name="mpesa_code"
                           class="form-control"
                           value="<?php echo $row['mpesa_code']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label>Amount</label>

                    <input type="number"
                           name="amount"
                           class="form-control"
                           value="<?php echo $row['amount']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label>Fuel Type</label>

                    <select name="fuel_type"
                            class="form-control"
                            required>

                        <option value="Petrol"
                            <?php
                            if($row['fuel_type']=="Petrol"){
                                echo "selected";
                            }
                            ?>>
                            Petrol
                        </option>

                        <option value="Diesel"
                            <?php
                            if($row['fuel_type']=="Diesel"){
                                echo "selected";
                            }
                            ?>>
                            Diesel
                        </option>

                        <option value="Super"
                            <?php
                            if($row['fuel_type']=="Super"){
                                echo "selected";
                            }
                            ?>>
                            Super
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Pump Number</label>

                    <select name="pump_number"
                            class="form-control"
                            required>

                        <option value="Pump 1"
                            <?php
                            if($row['pump_number']=="Pump 1"){
                                echo "selected";
                            }
                            ?>>
                            Pump 1
                        </option>

                        <option value="Pump 2"
                            <?php
                            if($row['pump_number']=="Pump 2"){
                                echo "selected";
                            }
                            ?>>
                            Pump 2
                        </option>

                        <option value="Pump 3"
                            <?php
                            if($row['pump_number']=="Pump 3"){
                                echo "selected";
                            }
                            ?>>
                            Pump 3
                        </option>

                        <option value="Pump 4"
                            <?php
                            if($row['pump_number']=="Pump 4"){
                                echo "selected";
                            }
                            ?>>
                            Pump 4
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Vehicle Plate</label>

                    <input type="text"
                           name="vehicle_plate"
                           class="form-control"
                           value="<?php echo $row['vehicle_plate']; ?>">

                </div>

                <button type="submit"
                        name="update"
                        class="btn btn-primary">

                    Update Transaction

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>